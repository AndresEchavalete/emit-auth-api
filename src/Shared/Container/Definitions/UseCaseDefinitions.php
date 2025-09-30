<?php

namespace SlimSeed\Shared\Container\Definitions;

/**
 * Definiciones de casos de uso
 * Centraliza la configuración de casos de uso
 */
class UseCaseDefinitions
{
    public static function getDefinitions(): array
    {
        return [
            // Casos de uso
            'SlimSeed\Application\UseCases\HealthCheckUseCase' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Domain\Services\HealthCheckServiceInterface')),
            
            'SlimSeed\Application\UseCases\HealthHistoryUseCase' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Domain\Repositories\HealthStatusRepositoryInterface')),
            
            'SlimSeed\Application\UseCases\NotificationUseCase' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Domain\Services\NotificationServiceInterface')),
            
            'SlimSeed\Application\UseCases\UserUseCase' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Domain\Repositories\UserRepositoryInterface')),
            
            'SlimSeed\Application\UseCases\AuthUseCase' => \DI\create()
                ->constructor(
                    \DI\get('SlimSeed\Domain\Repositories\UserRepositoryInterface'),
                    \DI\get('SlimSeed\Domain\Services\JwtServiceInterface'),
                    \DI\get('SlimSeed\Domain\Services\EmailServiceInterface'),
                    \DI\get('SlimSeed\Domain\Services\ValidationServiceInterface'),
                    \DI\get('SlimSeed\Domain\Services\TokenStorageServiceInterface'),
                    \DI\get('SlimSeed\Domain\Services\AuthService'),
                    \DI\get('SlimSeed\Domain\Services\PasswordService'),
                    \DI\get('SlimSeed\Domain\Services\AuthLoggingService')
                ),
        ];
    }
}
