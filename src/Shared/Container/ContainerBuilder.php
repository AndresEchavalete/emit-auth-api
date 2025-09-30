<?php

namespace SlimSeed\Shared\Container;

use DI\ContainerBuilder as DIContainerBuilder;
use PDO;
use Psr\Log\LoggerInterface;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Doctrine\ORM\EntityManagerInterface;

// Domain Interfaces
use SlimSeed\Domain\Services\HealthCheckServiceInterface;
use SlimSeed\Domain\Services\NotificationServiceInterface;
use SlimSeed\Domain\Services\JwtServiceInterface;
use SlimSeed\Domain\Services\EmailServiceInterface;
use SlimSeed\Domain\Services\ValidationServiceInterface;
use SlimSeed\Domain\Services\TokenStorageServiceInterface;
use SlimSeed\Domain\Services\AuthService;
use SlimSeed\Domain\Services\PasswordService;
use SlimSeed\Domain\Services\CLITokenValidationServiceInterface;
use SlimSeed\Domain\Services\TokenGenerationServiceInterface;
use SlimSeed\Domain\Repositories\HealthStatusRepositoryInterface;
use SlimSeed\Domain\Repositories\UserRepositoryInterface;
use SlimSeed\Domain\Repositories\TokenRepositoryInterface;
use SlimSeed\Domain\Repositories\AccessLogRepositoryInterface;

// Infrastructure Adapters
use SlimSeed\Infrastructure\Services\HealthCheckService;
use SlimSeed\Infrastructure\Services\Auth\JwtService;
use SlimSeed\Infrastructure\Services\Auth\EmailService;
use SlimSeed\Infrastructure\Services\Auth\ValidationService;
use SlimSeed\Infrastructure\Services\Auth\RedisTokenStorageService;
use SlimSeed\Infrastructure\Services\CLITokenValidationService;
use SlimSeed\Infrastructure\Services\TokenGenerationService;
use SlimSeed\Infrastructure\External\EmailNotificationService;
use SlimSeed\Infrastructure\External\SlackNotificationService;
use SlimSeed\Infrastructure\Persistence\Repositories\HealthStatusRepository;
use SlimSeed\Infrastructure\Persistence\Repositories\DoctrineHealthStatusRepository;
use SlimSeed\Infrastructure\Persistence\Repositories\DoctrineUserRepository;
use SlimSeed\Infrastructure\Persistence\Repositories\TokenRepository;
use SlimSeed\Infrastructure\Persistence\Repositories\AccessLogRepository;
use SlimSeed\Infrastructure\Config\DatabaseConfig;
use SlimSeed\Infrastructure\Config\DoctrineConfig;
use SlimSeed\Infrastructure\Config\NotificationConfig;
use SlimSeed\Infrastructure\Config\LoggingConfig;
use SlimSeed\Domain\Services\AuthLoggingService;

// Application Use Cases
use SlimSeed\Application\UseCases\HealthCheckUseCase;
use SlimSeed\Application\UseCases\HealthHistoryUseCase;
use SlimSeed\Application\UseCases\NotificationUseCase;
use SlimSeed\Application\UseCases\UserUseCase;
use SlimSeed\Application\UseCases\AuthUseCase;

// Presentation Controllers
use SlimSeed\Presentation\Controllers\HealthController;
use SlimSeed\Presentation\Controllers\WelcomeController;
use SlimSeed\Presentation\Controllers\BenchmarkController;
use SlimSeed\Presentation\Controllers\HealthHistoryController;
use SlimSeed\Presentation\Controllers\NotificationController;
use SlimSeed\Presentation\Controllers\UserController;
use SlimSeed\Presentation\Controllers\AuthController;

/**
 * Constructor del contenedor de inyección de dependencias
 * Configura todos los puertos y adaptadores de la arquitectura hexagonal
 */
class ContainerBuilder
{
    public static function build(): \DI\Container
    {
        $containerBuilder = new DIContainerBuilder();
        
        // Configuración de servicios
        $containerBuilder->addDefinitions([
            
            // === CONFIGURACIONES ===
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
            
            // === INFRAESTRUCTURA ===
            'doctrine.config' => \DI\factory(function () {
                return new DoctrineConfig([
                    'driver' => $_ENV['DB_DRIVER'] ?? 'mysql',
                    'host' => $_ENV['DB_HOST'] ?? 'db',
                    'port' => $_ENV['DB_PORT'] ?? '3306',
                    'database' => $_ENV['DB_NAME'] ?? 'slim_seed',
                    'username' => $_ENV['DB_USER'] ?? 'slim_user',
                    'password' => $_ENV['DB_PASS'] ?? 'slim_pass',
                    'debug' => $_ENV['APP_DEBUG'] ?? false,
                ]);
            }),

            EntityManagerInterface::class => \DI\factory(function (\DI\Container $c) {
                $doctrineConfig = $c->get('doctrine.config');
                return $doctrineConfig->createEntityManager();
            }),

            PDO::class => \DI\factory(function (\DI\Container $c) {
                $dbConfig = $c->get('database.config');
                $pdo = $dbConfig->createConnection();
                $dbConfig->createHealthStatusTable();
                return $pdo;
            }),
            
            'logging.config' => \DI\factory(function () {
                return new LoggingConfig([
                    'level' => $_ENV['LOG_LEVEL'] ?? 'debug',
                    'channel' => $_ENV['LOG_CHANNEL'] ?? 'file',
                    'path' => $_ENV['LOG_PATH'] ?? '/var/www/html/storage/logs',
                    'max_files' => $_ENV['LOG_MAX_FILES'] ?? 30,
                    'format' => $_ENV['LOG_FORMAT'] ?? 'json',
                ]);
            }),

            LoggerInterface::class => \DI\factory(function (\DI\Container $c) {
                $loggingConfig = $c->get('logging.config');
                return $loggingConfig->createLogger('app');
            }),
            
            // === PUERTOS E INTERFACES ===
            // Domain Services
            HealthCheckServiceInterface::class => \DI\create(HealthCheckService::class)
                ->constructor(\DI\get(HealthStatusRepositoryInterface::class)),
            
            // Auth Services
            JwtServiceInterface::class => \DI\create(JwtService::class),
            EmailServiceInterface::class => \DI\create(EmailService::class)
                ->constructor(\DI\get(LoggerInterface::class)),
            ValidationServiceInterface::class => \DI\create(ValidationService::class),
            TokenStorageServiceInterface::class => \DI\create(RedisTokenStorageService::class),
            AuthService::class => \DI\create()
                ->constructor(\DI\get(UserRepositoryInterface::class)),
            PasswordService::class => \DI\create(),
            AuthLoggingService::class => \DI\create(AuthLoggingService::class)
                ->constructor(\DI\get(LoggerInterface::class)),
            
            NotificationServiceInterface::class => \DI\factory(function (\DI\Container $c) {
                $logger = $c->get(LoggerInterface::class);
                $config = $c->get('notification.config');
                
                // Se puede cambiar fácilmente entre Email y Slack
                $notificationType = $_ENV['NOTIFICATION_TYPE'] ?? 'email';
                
                if ($notificationType === 'slack') {
                    return new SlackNotificationService($logger, $config->getSlackConfig());
                }
                
                return new EmailNotificationService($logger, $config->getEmailConfig());
            }),
            
            // Domain Repositories
            HealthStatusRepositoryInterface::class => \DI\create(DoctrineHealthStatusRepository::class)
                ->constructor(\DI\get(EntityManagerInterface::class)),
            
            UserRepositoryInterface::class => \DI\create(DoctrineUserRepository::class)
                ->constructor(\DI\get(EntityManagerInterface::class)),
            
            TokenRepositoryInterface::class => \DI\create(TokenRepository::class)
                ->constructor(\DI\get(EntityManagerInterface::class)),
            
            AccessLogRepositoryInterface::class => \DI\create(AccessLogRepository::class)
                ->constructor(\DI\get(EntityManagerInterface::class)),
            
            // CLI Token Validation Service
            CLITokenValidationServiceInterface::class => \DI\create(CLITokenValidationService::class)
                ->constructor(
                    \DI\get(TokenRepositoryInterface::class),
                    \DI\get(AccessLogRepositoryInterface::class),
                    \DI\get(LoggerInterface::class)
                ),
            
            // Token Generation Service
            TokenGenerationServiceInterface::class => \DI\create(TokenGenerationService::class)
                ->constructor(
                    \DI\get(TokenRepositoryInterface::class),
                    \DI\get(LoggerInterface::class)
                ),
            
            // === CASOS DE USO ===
            HealthCheckUseCase::class => \DI\create()
                ->constructor(\DI\get(HealthCheckServiceInterface::class)),
            
            HealthHistoryUseCase::class => \DI\create()
                ->constructor(\DI\get(HealthStatusRepositoryInterface::class)),
            
            NotificationUseCase::class => \DI\create()
                ->constructor(\DI\get(NotificationServiceInterface::class)),
            
            UserUseCase::class => \DI\create()
                ->constructor(\DI\get(UserRepositoryInterface::class)),
            
            AuthUseCase::class => \DI\create()
                ->constructor(
                    \DI\get(UserRepositoryInterface::class),
                    \DI\get(JwtServiceInterface::class),
                    \DI\get(EmailServiceInterface::class),
                    \DI\get(ValidationServiceInterface::class),
                    \DI\get(TokenStorageServiceInterface::class),
                    \DI\get(AuthService::class),
                    \DI\get(PasswordService::class),
                    \DI\get(AuthLoggingService::class)
                ),
            
            // === CONTROLADORES ===
            HealthController::class => \DI\create()
                ->constructor(\DI\get(HealthCheckUseCase::class)),
            
            HealthHistoryController::class => \DI\create()
                ->constructor(\DI\get(HealthHistoryUseCase::class)),
            
            NotificationController::class => \DI\create()
                ->constructor(\DI\get(NotificationUseCase::class)),
            
            UserController::class => \DI\create()
                ->constructor(\DI\get(UserUseCase::class)),
            
            AuthController::class => \DI\create()
                ->constructor(\DI\get(AuthUseCase::class)),
            
            BenchmarkController::class => \DI\create()
                ->constructor(
                    \DI\get(UserUseCase::class),
                    \DI\get(AuthUseCase::class)
                ),
            
            WelcomeController::class => \DI\create(),
        ]);

        return $containerBuilder->build();
    }
}