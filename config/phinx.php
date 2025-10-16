<?php
// Phinx configuration now placed in config/ so it lives alongside other app configs.
// Run migrations with: ./vendor/bin/phinx migrate -e development --configuration=config/phinx.php

$appConfig = require __DIR__ . '/config.php';
$db = $appConfig['db'] ?? [];

return [
    'paths' => [
        'migrations' => 'app/db/migrations',
        'seeds' => 'app/db/seeds'
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'mysql',
            'host' => $db['host'] ?? '127.0.0.1',
            'name' => $db['dbname'] ?? 'vending_machine',
            'user' => $db['user'] ?? 'root',
            'pass' => $db['pass'] ?? '',
            'port' => $db['port'] ?? '3306',
            'charset' => $db['charset'] ?? 'utf8mb4',
        ]
    ],
];
