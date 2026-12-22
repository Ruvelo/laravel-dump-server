<?php

declare(strict_types=1);

return [

    /*
     * Where `php artisan dump-server` listens, and where dump() sends to.
     */
    'host' => env('DUMP_SERVER_HOST', 'tcp://127.0.0.1:9912'),

    /*
     * False leaves dump() to Laravel: output in the page or the terminal,
     * even while a dump server is running.
     */
    'enabled' => env('DUMP_SERVER_ENABLED', true),

];
