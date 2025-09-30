<?php

declare(strict_types=1);

namespace SlimSeed\Domain\Services;

use Psr\Log\LoggerInterface;

class AuthLoggingService
{
    private LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function logLoginAttempt(string $email, bool $success, ?string $error = null): void
    {
        $context = [
            'email' => $email,
            'success' => $success,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        if ($error) {
            $context['error'] = $error;
        }

        if ($success) {
            $this->logger->info('Login successful', $context);
        } else {
            $this->logger->warning('Login failed', $context);
        }
    }

    public function logRegistration(string $email, string $name, bool $success, ?string $error = null): void
    {
        $context = [
            'email' => $email,
            'name' => $name,
            'success' => $success,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        if ($error) {
            $context['error'] = $error;
        }

        if ($success) {
            $this->logger->info('User registration successful', $context);
        } else {
            $this->logger->error('User registration failed', $context);
        }
    }

    public function logLogout(string $userId, string $email): void
    {
        $context = [
            'user_id' => $userId,
            'email' => $email,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        $this->logger->info('User logout', $context);
    }

    public function logTokenRefresh(string $userId, string $email, bool $success, ?string $error = null): void
    {
        $context = [
            'user_id' => $userId,
            'email' => $email,
            'success' => $success,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        if ($error) {
            $context['error'] = $error;
        }

        if ($success) {
            $this->logger->info('Token refresh successful', $context);
        } else {
            $this->logger->warning('Token refresh failed', $context);
        }
    }

    public function logEmailVerification(string $email, string $token, bool $success, ?string $error = null): void
    {
        $context = [
            'email' => $email,
            'token' => substr($token, 0, 8) . '...', // Solo primeros 8 caracteres por seguridad
            'success' => $success,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        if ($error) {
            $context['error'] = $error;
        }

        if ($success) {
            $this->logger->info('Email verification successful', $context);
        } else {
            $this->logger->warning('Email verification failed', $context);
        }
    }

    public function logPasswordReset(string $email, bool $success, ?string $error = null): void
    {
        $context = [
            'email' => $email,
            'success' => $success,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        if ($error) {
            $context['error'] = $error;
        }

        if ($success) {
            $this->logger->info('Password reset requested', $context);
        } else {
            $this->logger->warning('Password reset request failed', $context);
        }
    }

    public function logPasswordResetComplete(string $email, bool $success, ?string $error = null): void
    {
        $context = [
            'email' => $email,
            'success' => $success,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        if ($error) {
            $context['error'] = $error;
        }

        if ($success) {
            $this->logger->info('Password reset completed', $context);
        } else {
            $this->logger->error('Password reset completion failed', $context);
        }
    }

    public function logSecurityEvent(string $event, array $context = []): void
    {
        $context = array_merge([
            'event' => $event,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ], $context);

        $this->logger->warning('Security event', $context);
    }

    public function logError(string $message, array $context = []): void
    {
        $context = array_merge([
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s'),
        ], $context);

        $this->logger->error($message, $context);
    }
}
