<?php

return [
    'driver' => env('DB_DRIVER', 'sqlite'),

    'sqlite' => [
        'path' => env('DB_SQLITE_PATH', 'database/db.sqlite'),
    ],

    'mysql' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => (int) env('DB_PORT', 3306),
        'name' => env('DB_NAME', 'ohhyess'),
        'user' => env('DB_USER', 'root'),
        'pass' => env('DB_PASS', ''),
        'charset' => 'utf8mb4',
    ],
];
