<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer;

use Closure;
use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\CliDumper;
use Symfony\Component\VarDumper\Dumper\HtmlDumper;
use Symfony\Component\VarDumper\Server\Connection;

/**
 * Sends a dump to the dump server. When none is listening, the dump goes
 * where it would have gone without this package: to the fallback, Laravel's
 * own dumper, or else to Symfony's.
 */
class Dumper
{
    /**
     * @param  (Closure(mixed): mixed)|null  $fallback
     */
    public function __construct(
        private ?Connection $connection = null,
        private ?Closure $fallback = null,
    ) {}

    public function dump(mixed $value): void
    {
        if ($this->connection?->write($this->createVarCloner()->cloneVar($value))) {
            return;
        }

        if ($this->fallback !== null) {
            ($this->fallback)($value);

            return;
        }

        $dumper = in_array(PHP_SAPI, ['cli', 'phpdbg'], true) ? new CliDumper : new HtmlDumper;
        $dumper->dump($this->createVarCloner()->cloneVar($value));
    }

    protected function createVarCloner(): VarCloner
    {
        return new VarCloner;
    }
}
