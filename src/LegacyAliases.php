<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer;

/**
 * Answers for beyondcode/laravel-dump-server's class names, so code written
 * for it runs unchanged: `BeyondCode\DumpServer\Dumper` is this package's.
 *
 * Registered by Composer's autoloader. Lazy: nothing loads until an old name
 * is used. composer.json conflicts with the old package, so the names are
 * free.
 *
 * @internal
 */
final class LegacyAliases
{
    private const NAMESPACE = 'beyondcode\\dumpserver\\';

    /** @var array<string, class-string> Lower-case name, after the namespace => class */
    private const CLASSES = [
        'dumpserverserviceprovider' => DumpServerServiceProvider::class,
        'dumpservercommand' => DumpServerCommand::class,
        'dumper' => Dumper::class,
        'requestcontextprovider' => RequestContextProvider::class,
    ];

    private static bool $registered = false;

    public static function register(): void
    {
        if (self::$registered) {
            return;
        }

        self::$registered = true;

        spl_autoload_register(static function (string $class): void {
            $name = strtolower(ltrim($class, '\\'));

            if (str_starts_with($name, self::NAMESPACE) && isset(self::CLASSES[$name = substr($name, strlen(self::NAMESPACE))])) {
                class_alias(self::CLASSES[$name], $class);
            }
        });
    }
}
