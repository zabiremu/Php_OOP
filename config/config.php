<?php

declare(strict_types=1);

return [
    'app_name'        => env('APP_NAME', 'PHP OOP Projects'),
    'app_env'         => env('APP_ENV', 'local'),
    'app_debug'       => env('APP_DEBUG', true),
    'app_version'     => '1.0.0',
    'app_description' => 'A modular PHP OOP application',
    'app_author'      => 'Zabir Raihan',
    'app_email'       => 'zabirraihan570@gmail.com',
    'timezone'        => env('APP_TIMEZONE', 'Asia/Dhaka'),

    'storage' => [
        'path'  => STORAGE_PATH,
        'cache' => STORAGE_PATH . '/cache',
    ],

    'logging' => [
        'path' => LOGS_PATH,
        'file' => env('LOG_FILE', 'app.log'),
    ],

    'database' => [
        'mysql' => [
            'host'     => env('DB_HOST', '127.0.0.1'),
            'port'     => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'my_database'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset'  => env('DB_CHARSET', 'utf8mb4'),
        ],
    ],
];
