<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer\Tests\Feature;

use Illuminate\Http\Request;
use Ruvelo\DumpServer\Dumper;
use Ruvelo\DumpServer\DumpServerCommand;
use Ruvelo\DumpServer\DumpServerServiceProvider;
use Ruvelo\DumpServer\RequestContextProvider;
use Ruvelo\DumpServer\Tests\TestCase;

class LegacyNamesTest extends TestCase
{
    public function test_beyondcode_names_are_this_package_s_classes(): void
    {
        $this->assertSame(DumpServerServiceProvider::class, get_class(new \BeyondCode\DumpServer\DumpServerServiceProvider($this->app)));
        $this->assertTrue(is_a(\BeyondCode\DumpServer\Dumper::class, Dumper::class, true));
        $this->assertTrue(is_a(\BeyondCode\DumpServer\DumpServerCommand::class, DumpServerCommand::class, true));
        $this->assertTrue(is_a(\BeyondCode\DumpServer\RequestContextProvider::class, RequestContextProvider::class, true));
    }

    public function test_the_old_request_context_provider_still_takes_a_request(): void
    {
        $context = (new \BeyondCode\DumpServer\RequestContextProvider(Request::create('https://example.test/a', 'POST')))->getContext();

        $this->assertSame('https://example.test/a', $context['uri'] ?? null);
        $this->assertSame('POST', $context['method'] ?? null);
        $this->assertNull((new \BeyondCode\DumpServer\RequestContextProvider)->getContext());
    }
}
