# Contributing to Laravel Dump Server

Thanks for helping! Bug reports, docs fixes and features are all welcome.

## Before you start

- **Dumps not arriving, or in the wrong place:** [open an issue](https://github.com/Ruvelo/laravel-dump-server/issues/new) with where `dump()` was called (request, command, queued job, Octane), what you saw, and your Laravel version.
- **Features:** open an issue first if it's more than a small change, so we can agree on the shape before you spend time on it.
- **Security issues:** don't open an issue. See [SECURITY.md](https://github.com/Ruvelo/.github/blob/main/SECURITY.md).

## Setup

You need PHP 8.3+ and Composer. The tests open a server on a free local port.

```bash
git clone https://github.com/<you>/laravel-dump-server && cd laravel-dump-server
composer install
composer check
```

`composer check` runs exactly what CI runs:

| Command | What it does |
|---|---|
| `composer test` | PHPUnit, through Orchestra Testbench |
| `composer lint` | Code style check (Laravel Pint) |
| `composer format` | Fix code style |
| `composer analyse` | Static analysis (PHPStan level 8 with Larastan) |

## Making a change

1. Branch from `main`.
2. Write a test that fails without your change. `TestCase::receivedDump()` reads what the app sent to the test's server.
3. Keep beyondcode/laravel-dump-server's API working: its command, config, binding and class names are what apps moving over rely on. If a change alters where dumps go, add it to the table in the README.
4. Run `composer format` and `composer check`.
5. Add a line under **Unreleased** in [CHANGELOG.md](CHANGELOG.md).
6. Open the pull request.

## Where things live

| Path | What |
|---|---|
| `src/DumpServerServiceProvider.php` | Sends `dump()` to the server, and the dump's context |
| `src/Dumper.php` | One dump: to the server, or to the fallback |
| `src/RequestContextProvider.php` | The request shown above a dump |
| `src/DumpServerCommand.php` | `php artisan dump-server` |
| `src/LegacyAliases.php` | beyondcode/laravel-dump-server's class names |
