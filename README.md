<p align="center">
  <a href="#moving-from-beyondcodelaravel-dump-server"><strong>Moving from beyondcode/laravel-dump-server</strong></a> &nbsp;&nbsp;&nbsp;
  <a href="#usage"><strong>Usage</strong></a> &nbsp;&nbsp;&nbsp;
  <a href="CHANGELOG.md"><strong>Changelog</strong></a>
</p>

<p align="center">
  <a href="https://github.com/Ruvelo/laravel-dump-server/actions/workflows/tests.yml"><img src="https://github.com/Ruvelo/laravel-dump-server/actions/workflows/tests.yml/badge.svg" alt="Tests"></a>
  <img src="https://img.shields.io/badge/Laravel-12%20%7C%2013-3d4eff" alt="Laravel 12 | 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-3d4eff" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/PHPStan-level%208-3d4eff" alt="PHPStan level 8">
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-MIT-3d4eff" alt="MIT license"></a>
</p>

# Laravel Dump Server

Sends `dump()` output to a terminal instead of the page or the API response, with [Symfony's dump server](https://symfony.com/doc/current/components/var_dumper.html#the-dump-server), as `beyondcode/laravel-dump-server` does. That package stops at Laravel 12: it won't install on Laravel 13. This one is for Laravel 12 and 13. Each dump says which request or command made it, Octane and queue workers included, and when no server is listening dumps show as they would without the package.

Built to [the Ruvelo Five](https://ruvelo.github.io/#five): compact, correct, clear, complete, customisable.

## Quick start

```
composer require --dev ruvelo/laravel-dump-server
```

In a terminal:

```
php artisan dump-server
```

Then `dump($order->only('id', 'total'))` anywhere in your app. The page or the JSON response stays clean, and the terminal shows the dump, with the request (or the command) and the file and line it came from:

```
GET https://shop.test/orders/7
------------------------------

 ------------ ---------------------------------------------------
  date         Tue, 22 Dec 2026 10:14:03 +0000
  controller   "OrderController"
  source       OrderController.php on line 31
  file         /var/www/app/Http/Controllers/OrderController.php
 ------------ ---------------------------------------------------

array:2 [
  "id" => 7
  "total" => 42.5
]
```

There's nothing to publish or configure.

Coming from beyondcode/laravel-dump-server? Swap the package; nothing else changes. See [Moving from beyondcode/laravel-dump-server](#moving-from-beyondcodelaravel-dump-server).

## Usage

```
php artisan dump-server                    # dumps in the terminal
php artisan dump-server --format=html > dumps.html
php artisan dump-server --host=tcp://127.0.0.1:9913
```

While it runs, `dump()` and `dd()` go to it, from requests, commands, queued jobs and tests. Stop it, and they show where they did before: in the page, or in the terminal of the command that made them.

Dumps from a request show its method, URL and controller. Dumps from a command or a queue worker show the command (`$ php artisan queue:work`).

## Configuration

Two environment variables:

| Variable | Default | |
|---|---|---|
| `DUMP_SERVER_HOST` | `tcp://127.0.0.1:9912` | Where the server listens and dumps are sent. `--host` overrides it for the server only, so set both when you change it |
| `DUMP_SERVER_ENABLED` | `true` | `false` leaves `dump()` to Laravel, even while a server runs |

Or publish the config file to `config/debug-server.php`:

```
php artisan vendor:publish --tag=debug-server-config
```

`--provider="Ruvelo\DumpServer\DumpServerServiceProvider"` works too, and so does beyondcode's `--provider="BeyondCode\DumpServer\DumpServerServiceProvider"`.

`VAR_DUMPER_FORMAT`, Symfony's own setting, wins when it's set: `html` or `cli` keep dumps local, `server` or a `tcp://` address send them where it says.

## Moving from beyondcode/laravel-dump-server

```
composer remove beyondcode/laravel-dump-server
composer require --dev ruvelo/laravel-dump-server
```

That's all. The command, `DUMP_SERVER_HOST`, the `debug-server` config key, a published `config/debug-server.php`, the `command.dumpserver` binding and the `BeyondCode\DumpServer\…` class names (`DumpServerServiceProvider`, `DumpServerCommand`, `Dumper`, `RequestContextProvider`) all keep working. Nothing loads until an old name is used.

### What changed, on purpose

| | beyondcode/laravel-dump-server | Now |
|---|---|---|
| Laravel 13 | Doesn't install | Supported |
| No server listening | Dumps shown by Symfony's plain dumper, without the file and line Laravel adds | Laravel's own dumper shows them, as without the package |
| The request a dump shows | The one bound when the app booted: under Octane, never the request being handled | The request being handled when `dump()` is called |
| Dumps from commands and queued jobs | Shown under `GET http://localhost`, the stand-in request Laravel makes for the console | Shown under the command that made them |
| Port already in use | An `ErrorException` and a stack trace | "Can't listen on tcp://127.0.0.1:9912: Address already in use. Is another dump server running?" |
| `--format=json` | An `InvalidArgumentException` | An error message naming the formats |
| Where to listen | `DUMP_SERVER_HOST` only | Also `--host` |
| Turning it off | Remove the package | `DUMP_SERVER_ENABLED=false`, read at each dump |
| `DUMP_SERVER_HOST` changed at runtime | Ignored: the connection was made at boot | Read at the first dump |
| Publish tag | `config` | `debug-server-config`; `config` still works |
| Lumen | A `config_path()` helper for Lumen | Not shipped: Lumen is retired |
| `spatie/laravel-ray` | Conflicted | Installs alongside |
| Laravel | 5.6 to 12 | 12 and 13 |

## Laravel Boost

The package ships guidelines for [Laravel Boost](https://github.com/laravel/boost), so AI coding assistants in your project know dumps go to the server. Run `php artisan boost:install` after installing.

## Requirements

- PHP 8.3+
- Laravel 12 or 13

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Run `composer check` before sending a pull request.

## Credits

- [François Bultez](https://github.com/francoisbultez)
- The API is [beyondcode/laravel-dump-server](https://github.com/beyondcode/laravel-dump-server)'s, by Marcel Pociot and Beyond Code GmbH, MIT licensed.
- The server is [Symfony VarDumper](https://symfony.com/doc/current/components/var_dumper.html)'s.

## License

MIT, as the original. See [LICENSE](LICENSE) and [NOTICE](NOTICE).
