<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Ruvelo\DumpServer\DumpServerServiceProvider;
use Ruvelo\DumpServer\Tests\Fixtures\CapturingDumperProvider;
use Symfony\Component\VarDumper\Cloner\Data;
use Symfony\Component\VarDumper\Cloner\Stub;
use Symfony\Component\VarDumper\VarDumper;

abstract class TestCase extends Orchestra
{
    /** @var resource|null A stand-in dump server, listening on a free port */
    protected $server;

    protected string $host = '';

    /** @var resource|null The app's connection to it */
    private $client;

    protected function setUp(): void
    {
        CapturingDumperProvider::$dumped = [];
        $this->server = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr) ?: null;
        $this->host = 'tcp://'.stream_socket_get_name($this->server, false);

        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        if (is_resource($this->client)) {
            fclose($this->client);
        }
        $this->client = null;

        if (is_resource($this->server)) {
            fclose($this->server);
        }

        VarDumper::setHandler(null);
    }

    protected function getPackageProviders($app): array
    {
        return [CapturingDumperProvider::class, DumpServerServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('debug-server.host', $this->host);
    }

    /**
     * The next dump the stand-in server received: its value and context.
     *
     * @return array{0: mixed, 1: array<string, mixed>}|null
     */
    protected function receivedDump(): ?array
    {
        if ($this->client === null) {
            $client = @stream_socket_accept($this->server, 1);

            if ($client === false) {
                return null;
            }

            stream_set_timeout($client, 1);
            $this->client = $client;
        }

        $line = fgets($this->client);

        if ($line === false) {
            return null;
        }

        [$data, $context] = unserialize(base64_decode($line), ['allowed_classes' => [Data::class, Stub::class]]);

        return [$data->getValue(true), $context];
    }
}
