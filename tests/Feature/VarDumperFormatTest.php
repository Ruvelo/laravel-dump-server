<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer\Tests\Feature;

use Ruvelo\DumpServer\Tests\TestCase;
use Symfony\Component\VarDumper\Dumper\CliDumper;

class VarDumperFormatTest extends TestCase
{
    protected function setUp(): void
    {
        $_SERVER['VAR_DUMPER_FORMAT'] = 'cli';

        parent::setUp();
    }

    protected function tearDown(): void
    {
        unset($_SERVER['VAR_DUMPER_FORMAT']);

        parent::tearDown();
    }

    public function test_var_dumper_format_keeps_dumps_where_it_says(): void
    {
        $stdout = CliDumper::$defaultOutput;
        CliDumper::$defaultOutput = 'php://output';

        try {
            ob_start();
            dump('to the terminal');
            $output = (string) ob_get_clean();
        } finally {
            CliDumper::$defaultOutput = $stdout;
        }

        $this->assertStringContainsString('to the terminal', $output);
        $this->assertNull($this->receivedDump());
    }
}
