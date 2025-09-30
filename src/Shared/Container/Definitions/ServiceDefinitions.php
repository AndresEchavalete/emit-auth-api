<?php

namespace SlimSeed\Shared\Container\Definitions;

use DI\ContainerBuilder as DIContainerBuilder;

/**
 * Definiciones de servicios del contenedor
 * Centraliza la configuración de servicios por categorías
 */
class ServiceDefinitions
{
    public static function addDefinitions(DIContainerBuilder $containerBuilder): void
    {
        $containerBuilder->addDefinitions([
            // Configuraciones
            ...ConfigDefinitions::getDefinitions(),
            
            // Servicios de dominio
            ...DomainServiceDefinitions::getDefinitions(),
            
            // Servicios de infraestructura
            ...InfrastructureServiceDefinitions::getDefinitions(),
            
            // Repositorios
            ...RepositoryDefinitions::getDefinitions(),
            
            // Casos de uso
            ...UseCaseDefinitions::getDefinitions(),
            
            // Controladores
            ...ControllerDefinitions::getDefinitions(),
        ]);
    }
}
