<?php

namespace SlimSeed\Shared\Container\Definitions;

use SlimSeed\Domain\Services\AuthService;
use SlimSeed\Domain\Services\PasswordService;
use SlimSeed\Domain\Services\AuthLoggingService;
use Psr\Log\LoggerInterface;

/**
 * Definiciones de servicios de dominio
 * Centraliza la configuración de servicios de dominio
 */
class DomainServiceDefinitions
{
    public static function getDefinitions(): array
    {
        return [
            // Servicios de dominio
            AuthService::class => \DI\create()
                ->constructor(
                    \DI\get('SlimSeed\Domain\Repositories\UserRepositoryInterface'),
                    \DI\get('SlimSeed\Domain\Services\JwtServiceInterface'),
                    \DI\get('SlimSeed\Domain\Services\EmailServiceInterface'),
                    \DI\get('SlimSeed\Domain\Services\TokenStorageServiceInterface')
                ),
            
            PasswordService::class => \DI\create(),
            
            AuthLoggingService::class => \DI\create()
                ->constructor(\DI\get(LoggerInterface::class)),
        ];
    }
}
