<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer\Tests\Feature;

use Illuminate\Support\ServiceProvider;
use Orchestra\Testbench\Attributes\DefineEnvironment;
use Ruvelo\DumpServer\DumpServerCommand;
use Ruvelo\DumpServer\Tests\Fixtures\CapturingDumperProvider;
use Ruvelo\DumpServer\Tests\TestCase;
use Symfony\Component\VarDumper\Server\DumpServer;

class SettingsTest extends TestCase
{
    protected function disableServer($app): void
    {
        $app['config']->set('debug-server.enabled', false);
    }

    #[DefineEnvironment('disableServer')]
    public function test_turned_off_dumps_go_where_they_would_have_gone(): void
    {
        dump('kept local');

        $this->assertSame(['kept local'], CapturingDumperProvider::$dumped);
        $this->assertNull($this->receivedDump());
    }

    public function test_the_original_config_key_command_binding_and_host(): void
    {
        $this->assertSame($this->host, config('debug-server.host'));
        $this->assertTrue(config('debug-server.enabled'));
        $this->assertInstanceOf(DumpServerCommand::class, $this->app->make('command.dumpserver'));
        $this->assertSame($this->host, $this->app->make(DumpServer::class)->getHost());
    }

    public function test_the_config_publishes_under_both_tags(): void
    {
        $target = config_path('debug-server.php');

        foreach (['debug-server-config', 'config'] as $tag) {
            $this->assertContains($target, ServiceProvider::pathsToPublish(null, $tag), $tag);
        }
    }
}
