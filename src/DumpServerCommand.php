<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer;

use Illuminate\Console\Command;
use RuntimeException;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\VarDumper\Cloner\Data;
use Symfony\Component\VarDumper\Command\Descriptor\CliDescriptor;
use Symfony\Component\VarDumper\Command\Descriptor\HtmlDescriptor;
use Symfony\Component\VarDumper\Dumper\CliDumper;
use Symfony\Component\VarDumper\Dumper\HtmlDumper;
use Symfony\Component\VarDumper\Server\DumpServer;

class DumpServerCommand extends Command
{
    /** @var string */
    protected $signature = 'dump-server
        {--format=cli : The output format (cli, html)}
        {--host= : Where to listen, instead of DUMP_SERVER_HOST (tcp://127.0.0.1:9912)}';

    /** @var string */
    protected $description = 'Start the dump server to collect dump information.';

    public function __construct(protected DumpServer $server)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $format = $this->option('format');

        $descriptor = match ($format) {
            'cli' => new CliDescriptor(new CliDumper),
            'html' => new HtmlDescriptor(new HtmlDumper),
            default => null,
        };

        $io = new SymfonyStyle($this->input, $this->output);
        $errorIo = $io->getErrorStyle();

        if ($descriptor === null) {
            $errorIo->error(sprintf('Unsupported format "%s": use cli or html.', is_string($format) ? $format : ''));

            return self::FAILURE;
        }

        $host = $this->option('host');
        $server = is_string($host) && $host !== '' ? new DumpServer($host) : $this->server;

        $errorIo->title('Laravel Var Dump Server');

        // Laravel turns the warning stream_socket_server() raises into an exception: keep Symfony's.
        set_error_handler(static fn (): bool => true);

        try {
            $server->start();
        } catch (RuntimeException $e) {
            $reason = (string) preg_replace('/\s+\d+$/', '', trim(str_replace(sprintf('Server start failed on "%s": ', $server->getHost()), '', $e->getMessage())));

            $errorIo->error([
                sprintf("Can't listen on %s: %s.", $server->getHost(), $reason),
                'Is another dump server running? Stop it, or listen elsewhere with --host and set DUMP_SERVER_HOST to match.',
            ]);

            return self::FAILURE;
        } finally {
            restore_error_handler();
        }

        $errorIo->success(sprintf('Server listening on %s', $server->getHost()));
        $errorIo->comment('Quit the server with CONTROL-C.');

        $server->listen(function (Data $data, array $context, int $clientId) use ($descriptor, $io): void {
            $descriptor->describe($io, $data, $context, $clientId);
        });

        return self::SUCCESS;
    }
}
