<?php

return [
    'dbname' => $_ENV['DB_NAME'] ?? 'emit_auth_api',
    'user' => $_ENV['DB_USER'] ?? 'slim_user',
    'password' => $_ENV['DB_PASS'] ?? 'slim_pass',
    'host' => $_ENV['DB_HOST'] ?? 'db',
    'port' => $_ENV['DB_PORT'] ?? '3306',
    'driver' => 'pdo_mysql',
];
