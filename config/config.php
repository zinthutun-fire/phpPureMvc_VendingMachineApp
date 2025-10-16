<?php
return [
    // Database configuration (MySQL only)
    'db' => [
        'driver' => 'mysql',
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'dbname' => getenv('DB_NAME') ?: 'vending_machine',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
        'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
    ],
    // Enable debug mode to show errors during development. Set env var APP_DEBUG=0 to disable.
    'debug' => getenv('APP_DEBUG') !== false ? (bool)intval(getenv('APP_DEBUG')) : true,
];
