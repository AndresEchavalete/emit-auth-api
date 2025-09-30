<?php

namespace SlimSeed\Shared\Container\Definitions;

/**
 * Definiciones de controladores
 * Centraliza la configuración de controladores
 */
class ControllerDefinitions
{
    public static function getDefinitions(): array
    {
        return [
            // Controladores
            'SlimSeed\Presentation\Controllers\HealthController' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Application\UseCases\HealthCheckUseCase')),
            
            'SlimSeed\Presentation\Controllers\HealthHistoryController' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Application\UseCases\HealthHistoryUseCase')),
            
            'SlimSeed\Presentation\Controllers\NotificationController' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Application\UseCases\NotificationUseCase')),
            
            'SlimSeed\Presentation\Controllers\UserController' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Application\UseCases\UserUseCase')),
            
            'SlimSeed\Presentation\Controllers\AuthController' => \DI\create()
                ->constructor(\DI\get('SlimSeed\Application\UseCases\AuthUseCase')),
            
            'SlimSeed\Presentation\Controllers\BenchmarkController' => \DI\create()
                ->constructor(
                    \DI\get('SlimSeed\Application\UseCases\UserUseCase'),
                    \DI\get('SlimSeed\Application\UseCases\AuthUseCase')
                ),
            
            'SlimSeed\Presentation\Controllers\WelcomeController' => \DI\create(),
        ];
    }
}
