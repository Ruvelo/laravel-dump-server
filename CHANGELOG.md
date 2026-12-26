# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project uses
[Semantic Versioning](https://semver.org/).

## [Unreleased]

## [1.0.1] - 2026-12-26

### Fixed

- `php artisan vendor:publish --provider="BeyondCode\DumpServer\DumpServerServiceProvider"`, as beyondcode's docs have it, publishes the config. Laravel files publishables under the real class name, so the old name published nothing.

## [1.0.0] - 2026-12-22

First release: beyondcode/laravel-dump-server's API, for Laravel 12 and 13 on PHP 8.3+.

### Added

- beyondcode/laravel-dump-server's API: `php artisan dump-server` with `--format=cli|html`, `DUMP_SERVER_HOST`, the `debug-server` config key and file, the `command.dumpserver` binding, and the `Dumper` and `RequestContextProvider` classes.
- Its class names keep working: `BeyondCode\DumpServer\DumpServerServiceProvider`, `DumpServerCommand`, `Dumper` and `RequestContextProvider` answer as this package's classes.
- `--host`, to listen elsewhere than `DUMP_SERVER_HOST` for one run.
- `DUMP_SERVER_ENABLED` (`debug-server.enabled`): false leaves `dump()` to Laravel. Read at each dump.
- Dumps from commands and queue workers say which command made them.
- The `debug-server-config` publish tag.
- Guidelines for Laravel Boost.

### Changed, from beyondcode/laravel-dump-server

- Installs on Laravel 13.
- The request a dump shows is read when `dump()` is called, so Octane workers show the request being handled. Commands and queue workers no longer show Laravel's stand-in console request.
- With no server listening, dumps go to the handler the package replaced, Laravel's dumper with its file and line, not to Symfony's plain one.
- A port already in use, or an unknown `--format`, is reported as an error message, not an exception.
- The connection is made at the first dump, with the host configured then.
- `VAR_DUMPER_FORMAT` is left to decide where dumps go when it's set.

### Removed

- The Lumen `config_path()` helper.
- The conflict with `spatie/laravel-ray`.

[Unreleased]: https://github.com/Ruvelo/laravel-dump-server/compare/v1.0.1...HEAD
[1.0.1]: https://github.com/Ruvelo/laravel-dump-server/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/Ruvelo/laravel-dump-server/releases/tag/v1.0.0
