<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer\Tests\Feature;

use Illuminate\Support\Facades\Route;
use Ruvelo\DumpServer\Dumper;
use Ruvelo\DumpServer\Tests\Fixtures\CapturingDumperProvider;
use Ruvelo\DumpServer\Tests\TestCase;
use Symfony\Component\VarDumper\Dumper\CliDumper;
use Symfony\Component\VarDumper\Server\Connection;

class DumpServerTest extends TestCase
{
    public function test_dump_goes_to_the_server_with_where_it_was_made(): void
    {
        $line = __LINE__ + 1;
        dump(['answer' => 42]);

        [$value, $context] = $this->receivedDump();

        $this->assertSame(['answer' => 42], $value);
        $this->assertSame(__FILE__, $context['source']['file']);
        $this->assertSame($line, $context['source']['line']);
        $this->assertSame([], CapturingDumperProvider::$dumped);
    }

    public function test_a_dump_from_a_command_says_which_command(): void
    {
        dump('from the console');

        [, $context] = $this->receivedDump();

        $this->assertArrayHasKey('cli', $context);
        $this->assertArrayNotHasKey('request', $context);
    }

    public function test_a_dump_from_a_request_says_which_request(): void
    {
        Route::get('/orders/{id}', function (string $id) {
            dump("order {$id}");

            return 'ok';
        });

        $this->get('/orders/7')->assertOk();
        $this->get('/orders/8')->assertOk();

        [$first, $firstContext] = $this->receivedDump();
        [$second, $secondContext] = $this->receivedDump();

        $this->assertSame('order 7', $first);
        $this->assertSame('GET', $firstContext['request']['method']);
        $this->assertStringEndsWith('/orders/7', $firstContext['request']['uri']);
        // Each dump reads the request it's made in, not the first one.
        $this->assertSame('order 8', $second);
        $this->assertStringEndsWith('/orders/8', $secondContext['request']['uri']);
        $this->assertNotSame($firstContext['request']['identifier'], $secondContext['request']['identifier']);
    }

    public function test_with_no_server_dumps_go_where_they_would_have_gone(): void
    {
        fclose($this->server);

        dump('nobody listening');

        $this->assertSame(['nobody listening'], CapturingDumperProvider::$dumped);
    }

    public function test_the_dumper_without_a_fallback_uses_symfony_s_dumper(): void
    {
        $dumper = new Dumper(new Connection('tcp://127.0.0.1:1'));
        $stdout = CliDumper::$defaultOutput;
        CliDumper::$defaultOutput = 'php://output';

        try {
            ob_start();
            $dumper->dump('plain');
            $output = (string) ob_get_clean();
        } finally {
            CliDumper::$defaultOutput = $stdout;
        }

        $this->assertStringContainsString('plain', $output);
    }

    public function test_dd_and_several_values_reach_the_server(): void
    {
        dump('one', 'two');

        $this->assertSame('one', $this->receivedDump()[0] ?? null);
        $this->assertSame('two', $this->receivedDump()[0] ?? null);
    }
}
