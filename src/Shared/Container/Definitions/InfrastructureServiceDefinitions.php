<?php

namespace SlimSeed\Shared\Container\Definitions;

use PDO;
use Psr\Log\LoggerInterface;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Formatter\LineFormatter;
use Monolog\Formatter\JsonFormatter;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Definiciones de servicios de infraestructura
 * Centraliza la configuración de servicios de infraestructura
 */
class InfrastructureServiceDefinitions
{
    public static function getDefinitions(): array
    {
        return [
            // PDO
            PDO::class => \DI\factory(function () {
                $config = \DI\get('database.config');
                $dsn = sprintf(
                    '%s:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                    $config->getDriver(),
                    $config->getHost(),
                    $config->getPort(),
                    $config->getDatabase()
                );
                
                return new PDO($dsn, $config->getUsername(), $config->getPassword(), [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            }),
            
            // EntityManager
            EntityManagerInterface::class => \DI\factory(function () {
                $config = new \SlimSeed\Infrastructure\Config\DoctrineConfig([
                    'driver' => $_ENV['DB_DRIVER'] ?? 'mysql',
                    'host' => $_ENV['DB_HOST'] ?? 'db',
                    'port' => $_ENV['DB_PORT'] ?? '3306',
                    'dbname' => $_ENV['DB_NAME'] ?? 'slim_seed',
                    'user' => $_ENV['DB_USER'] ?? 'slim_user',
                    'password' => $_ENV['DB_PASS'] ?? 'slim_pass',
                ]);
                return $config->createEntityManager();
            }),
            
            // Logger
            LoggerInterface::class => \DI\factory(function () {
                $config = \DI\get('logging.config');
                return $config->createLogger('app');
            }),
            
            // Servicios de autenticación
            'SlimSeed\Domain\Services\JwtServiceInterface' => \DI\create('SlimSeed\Infrastructure\Services\Auth\JwtService')
                ->constructor(
                    $_ENV['JWT_SECRET'] ?? 'your-secret-key',
                    $_ENV['JWT_ALGORITHM'] ?? 'HS256',
                    (int)($_ENV['JWT_ACCESS_TTL'] ?? 3600),
                    (int)($_ENV['JWT_REFRESH_TTL'] ?? 86400)
                ),
            
            'SlimSeed\Domain\Services\EmailServiceInterface' => \DI\create('SlimSeed\Infrastructure\Services\Auth\EmailService')
                ->constructor(
                    \DI\get(LoggerInterface::class),
                    $_ENV['MAIL_HOST'] ?? 'localhost',
                    (int)($_ENV['MAIL_PORT'] ?? 1025),
                    $_ENV['MAIL_USERNAME'] ?? '',
                    $_ENV['MAIL_PASSWORD'] ?? '',
                    $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply@example.com',
                    $_ENV['MAIL_FROM_NAME'] ?? 'SlimSeed DDD'
                ),
            
            'SlimSeed\Domain\Services\ValidationServiceInterface' => \DI\create('SlimSeed\Infrastructure\Services\Auth\ValidationService'),
            
            'SlimSeed\Domain\Services\TokenStorageServiceInterface' => \DI\create('SlimSeed\Infrastructure\Services\Auth\RedisTokenStorageService')
                ->constructor(
                    $_ENV['REDIS_HOST'] ?? 'redis',
                    (int)($_ENV['REDIS_PORT'] ?? 6379),
                    $_ENV['REDIS_PASSWORD'] ?? null,
                    (int)($_ENV['REDIS_DATABASE'] ?? 0)
                ),
            
            // Servicios de notificación
            'SlimSeed\Domain\Services\NotificationServiceInterface' => \DI\factory(function () {
                $config = \DI\get('notification.config');
                $emailService = new \SlimSeed\Infrastructure\External\EmailNotificationService($config);
                $slackService = new \SlimSeed\Infrastructure\External\SlackNotificationService($config);
                
                return new \SlimSeed\Infrastructure\Services\NotificationService($emailService, $slackService);
            }),
            
            // Servicios de health check
            'SlimSeed\Domain\Services\HealthCheckServiceInterface' => \DI\create('SlimSeed\Infrastructure\Services\HealthCheckService')
                ->constructor(\DI\get(PDO::class)),
            
            // Servicios CLI
            'SlimSeed\Domain\Services\CLITokenValidationServiceInterface' => \DI\create('SlimSeed\Infrastructure\Services\CLITokenValidationService')
                ->constructor(\DI\get('SlimSeed\Domain\Repositories\TokenRepositoryInterface')),
            
            'SlimSeed\Domain\Services\TokenGenerationServiceInterface' => \DI\create('SlimSeed\Infrastructure\Services\TokenGenerationService')
                ->constructor(\DI\get('SlimSeed\Domain\Repositories\TokenRepositoryInterface')),
        ];
    }
}
