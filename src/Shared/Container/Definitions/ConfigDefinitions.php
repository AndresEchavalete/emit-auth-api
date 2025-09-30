<?php

namespace SlimSeed\Shared\Container\Definitions;

use SlimSeed\Infrastructure\Config\DatabaseConfig;
use SlimSeed\Infrastructure\Config\DoctrineConfig;
use SlimSeed\Infrastructure\Config\NotificationConfig;
use SlimSeed\Infrastructure\Config\LoggingConfig;

/**
 * Definiciones de configuraciones
 * Centraliza la configuración de servicios de configuración
 */
class ConfigDefinitions
{
    public static function getDefinitions(): array
    {
        return [
            'database.config' => \DI\factory(function () {
                return new DatabaseConfig([
                    'driver' => $_ENV['DB_DRIVER'] ?? 'mysql',
                    'host' => $_ENV['DB_HOST'] ?? 'db',
                    'port' => $_ENV['DB_PORT'] ?? '3306',
                    'database' => $_ENV['DB_NAME'] ?? 'slim_seed',
                    'username' => $_ENV['DB_USER'] ?? 'slim_user',
                    'password' => $_ENV['DB_PASS'] ?? 'slim_pass',
                ]);
            }),
            
            'doctrine.config' => \DI\factory(function () {
                return new DoctrineConfig([
                    'driver' => $_ENV['DB_DRIVER'] ?? 'mysql',
                    'host' => $_ENV['DB_HOST'] ?? 'db',
                    'port' => $_ENV['DB_PORT'] ?? '3306',
                    'dbname' => $_ENV['DB_NAME'] ?? 'slim_seed',
                    'user' => $_ENV['DB_USER'] ?? 'slim_user',
                    'password' => $_ENV['DB_PASS'] ?? 'slim_pass',
                ]);
            }),
            
            'notification.config' => \DI\factory(function () {
                return new NotificationConfig(
                    [
                        'admin_email' => $_ENV['ADMIN_EMAIL'] ?? 'admin@example.com',
                    ],
                    [
                        'webhook_url' => $_ENV['SLACK_WEBHOOK'] ?? '',
                    ]
                );
            }),
            
            'logging.config' => \DI\factory(function () {
                return new LoggingConfig(
                    $_ENV['LOG_LEVEL'] ?? 'INFO',
                    $_ENV['LOG_CHANNEL'] ?? 'app',
                    $_ENV['LOG_PATH'] ?? 'storage/logs',
                    (int)($_ENV['LOG_MAX_FILES'] ?? 5),
                    $_ENV['LOG_FORMAT'] ?? 'json'
                );
            }),
        ];
    }
}
