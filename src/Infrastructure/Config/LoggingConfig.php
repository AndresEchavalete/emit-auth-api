<?php

declare(strict_types=1);

namespace SlimSeed\Infrastructure\Config;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Formatter\JsonFormatter;
use Monolog\Formatter\LineFormatter;
use Psr\Log\LoggerInterface;

class LoggingConfig
{
    private array $config;

    public function __construct(array $config = [])
    {
        $this->config = array_merge([
            'level' => $_ENV['LOG_LEVEL'] ?? 'debug',
            'channel' => $_ENV['LOG_CHANNEL'] ?? 'file',
            'path' => $_ENV['LOG_PATH'] ?? '/var/www/html/storage/logs',
            'max_files' => $_ENV['LOG_MAX_FILES'] ?? 30,
            'format' => $_ENV['LOG_FORMAT'] ?? 'json',
        ], $config);
    }

    public function createLogger(string $name = 'app'): LoggerInterface
    {
        $logger = new Logger($name);
        
        // Configurar nivel de log
        $level = $this->getLogLevel();
        
        // Handler para stdout (Docker logs)
        $stdoutHandler = new StreamHandler('php://stdout', $level);
        $stdoutHandler->setFormatter(new LineFormatter(
            "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n",
            'Y-m-d H:i:s'
        ));
        $logger->pushHandler($stdoutHandler);
        
        // Handler para archivos (si está habilitado)
        if ($this->config['channel'] === 'file') {
            $this->ensureLogDirectory();
            
            $fileHandler = new RotatingFileHandler(
                $this->config['path'] . '/app.log',
                $this->config['max_files'],
                $level
            );
            
            if ($this->config['format'] === 'json') {
                $fileHandler->setFormatter(new JsonFormatter());
            } else {
                $fileHandler->setFormatter(new LineFormatter(
                    "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n",
                    'Y-m-d H:i:s'
                ));
            }
            
            $logger->pushHandler($fileHandler);
        }
        
        // Handler específico para errores
        $errorHandler = new RotatingFileHandler(
            $this->config['path'] . '/error.log',
            $this->config['max_files'],
            Logger::ERROR
        );
        $errorHandler->setFormatter(new JsonFormatter());
        $logger->pushHandler($errorHandler);
        
        // Handler específico para autenticación
        $authHandler = new RotatingFileHandler(
            $this->config['path'] . '/auth.log',
            $this->config['max_files'],
            Logger::INFO
        );
        $authHandler->setFormatter(new JsonFormatter());
        $logger->pushHandler($authHandler);
        
        return $logger;
    }

    private function getLogLevel(): int
    {
        return match (strtolower($this->config['level'])) {
            'debug' => Logger::DEBUG,
            'info' => Logger::INFO,
            'notice' => Logger::NOTICE,
            'warning' => Logger::WARNING,
            'error' => Logger::ERROR,
            'critical' => Logger::CRITICAL,
            'alert' => Logger::ALERT,
            'emergency' => Logger::EMERGENCY,
            default => Logger::DEBUG,
        };
    }

    private function ensureLogDirectory(): void
    {
        if (!is_dir($this->config['path'])) {
            mkdir($this->config['path'], 0755, true);
        }
    }

    public function getConfig(): array
    {
        return $this->config;
    }
}
