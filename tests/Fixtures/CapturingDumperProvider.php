<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer\Tests\Fixtures;

use Illuminate\Support\ServiceProvider;
use Symfony\Component\VarDumper\VarDumper;

/**
 * Stands in for Laravel's dumper, registered before the package, so tests see
 * what dump() does when no server takes the dump.
 */
class CapturingDumperProvider extends ServiceProvider
{
    /** @var list<mixed> */
    public static array $dumped = [];

    public function register(): void
    {
        VarDumper::setHandler(static function (mixed $value): void {
            self::$dumped[] = $value;
        });
    }
}
