<?php

namespace SlimSeed\Shared\Container;

use DI\ContainerBuilder as DIContainerBuilder;
use SlimSeed\Shared\Container\Definitions\ServiceDefinitions;

/**
 * Constructor del contenedor de inyección de dependencias
 * Versión refactorizada con arquitectura modular
 * 
 * Beneficios:
 * - Separación de responsabilidades
 * - Fácil mantenimiento
 * - Configuración modular
 * - Reutilización de definiciones
 */
class ContainerBuilderNew
{
    public static function build(): \DI\Container
    {
        $containerBuilder = new DIContainerBuilder();
        
        // Configurar definiciones de servicios
        ServiceDefinitions::addDefinitions($containerBuilder);
        
        return $containerBuilder->build();
    }
}
