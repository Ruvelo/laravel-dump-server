<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\VarDumper\Dumper\ContextProvider\CliContextProvider;
use Symfony\Component\VarDumper\Dumper\ContextProvider\SourceContextProvider;
use Symfony\Component\VarDumper\Server\Connection;
use Symfony\Component\VarDumper\Server\DumpServer;
use Symfony\Component\VarDumper\VarDumper;

class DumpServerServiceProvider extends ServiceProvider
{
    /** beyondcode/laravel-dump-server's name for this provider. */
    private const LEGACY_NAME = 'BeyondCode\\DumpServer\\DumpServerServiceProvider';

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/debug-server.php', 'debug-server');

        $this->app->bind('command.dumpserver', DumpServerCommand::class);
        $this->commands(['command.dumpserver']);

        $this->app->when(DumpServer::class)->needs('$host')->give(fn (): string => $this->host());

        if (! isset($_SERVER['VAR_DUMPER_FORMAT'])) {
            $this->sendDumpsToServer();
        }
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/debug-server.php' => config_path('debug-server.php'),
            ], ['debug-server-config', 'config']);

            // beyondcode/laravel-dump-server's docs publish with its provider's
            // name, but Laravel files publishables under the real class name.
            static::$publishes[self::LEGACY_NAME] = static::$publishes[static::class];
        }
    }

    /**
     * Read at each dump, so it can be turned off at runtime.
     */
    protected function sendsDumps(): bool
    {
        return (bool) $this->app->make('config')->get('debug-server.enabled', true);
    }

    /**
     * dump() goes to the server, unless VAR_DUMPER_FORMAT already says where
     * dumps go (the register() check: Symfony keeps its handler then anyway).
     */
    protected function sendDumpsToServer(): void
    {
        $connection = null;
        $fallback = null;

        // The handler it replaces, Laravel's dumper, shows dumps when no server listens.
        $previous = VarDumper::setHandler(function (mixed $value) use (&$connection, &$fallback): void {
            $server = $this->sendsDumps() ? $connection ??= $this->newConnection() : null;

            $this->app->makeWith(Dumper::class, ['connection' => $server, 'fallback' => $fallback])->dump($value);
        });

        $fallback = $previous === null ? null : Closure::fromCallable($previous);
    }

    /**
     * Made at the first dump, so it uses the host as configured by then.
     */
    protected function newConnection(): Connection
    {
        return new Connection($this->host(), [
            'request' => new RequestContextProvider(fn (): ?Request => $this->currentRequest()),
            'cli' => new CliContextProvider,
            'source' => new SourceContextProvider('utf-8', $this->app->basePath()),
        ]);
    }

    /**
     * The request being handled. None in commands and queue workers: theirs is
     * a stand-in, and the dump says which command it came from instead.
     */
    protected function currentRequest(): ?Request
    {
        if (! $this->app->bound('request')) {
            return null;
        }

        $request = $this->app->make('request');

        if (! $request instanceof Request) {
            return null;
        }

        return ! $this->app->runningInConsole() || $request->route() !== null ? $request : null;
    }

    protected function host(): string
    {
        return (string) $this->app->make('config')->get('debug-server.host', 'tcp://127.0.0.1:9912');
    }
}
