<?php

namespace SlimSeed\Shared\Container\Definitions;

/**
 * Definiciones de repositorios
 * Centraliza la configuración de repositorios
 */
class RepositoryDefinitions
{
    public static function getDefinitions(): array
    {
        return [
            // Repositorios
            'SlimSeed\Domain\Repositories\UserRepositoryInterface' => \DI\create('SlimSeed\Infrastructure\Persistence\Repositories\DoctrineUserRepository')
                ->constructor(\DI\get('Doctrine\ORM\EntityManagerInterface')),
            
            'SlimSeed\Domain\Repositories\HealthStatusRepositoryInterface' => \DI\create('SlimSeed\Infrastructure\Persistence\Repositories\DoctrineHealthStatusRepository')
                ->constructor(\DI\get('Doctrine\ORM\EntityManagerInterface')),
            
            'SlimSeed\Domain\Repositories\TokenRepositoryInterface' => \DI\create('SlimSeed\Infrastructure\Persistence\Repositories\TokenRepository')
                ->constructor(\DI\get('PDO')),
            
            'SlimSeed\Domain\Repositories\AccessLogRepositoryInterface' => \DI\create('SlimSeed\Infrastructure\Persistence\Repositories\AccessLogRepository')
                ->constructor(\DI\get('PDO')),
        ];
    }
}
