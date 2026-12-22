## ruvelo/laravel-dump-server

`dump()` and `dd()` output goes to `php artisan dump-server` when it runs, not into the page or the API response. It replaces `beyondcode/laravel-dump-server`: same command, config and class names (`BeyondCode\DumpServer\…` still resolve). Write new code against `Ruvelo\DumpServer\…`.

- To debug an API or a queued job, ask the user to run `php artisan dump-server` in a terminal, then use `dump($value)`. Each dump shows the request or the command it came from, and its file and line.
- With no server running, `dump()` behaves as Laravel's normally does.
- `DUMP_SERVER_HOST` (default `tcp://127.0.0.1:9912`) sets where it listens; `php artisan dump-server --host=...` for one run. `DUMP_SERVER_ENABLED=false` turns it off. `--format=html > dumps.html` writes HTML.
- Remove `dump()` calls before committing.

### Moving from beyondcode/laravel-dump-server

`composer remove beyondcode/laravel-dump-server && composer require --dev ruvelo/laravel-dump-server`; nothing else changes.
