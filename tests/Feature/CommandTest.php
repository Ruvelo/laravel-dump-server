<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer\Tests\Feature;

use Ruvelo\DumpServer\Tests\TestCase;

class CommandTest extends TestCase
{
    public function test_a_port_in_use_is_explained(): void
    {
        // The stand-in server already listens on the configured host.
        $this->artisan('dump-server')
            ->expectsOutputToContain("Can't listen on {$this->host}")
            ->expectsOutputToContain('Is another dump server running?')
            ->assertFailed();
    }

    public function test_host_option_overrides_the_config(): void
    {
        $this->artisan('dump-server', ['--host' => $this->host, '--format' => 'html'])
            ->expectsOutputToContain("Can't listen on {$this->host}")
            ->assertFailed();
    }

    public function test_an_unknown_format_is_explained(): void
    {
        $this->artisan('dump-server', ['--format' => 'json'])
            ->expectsOutputToContain('Unsupported format "json": use cli or html.')
            ->assertFailed();
    }
}
