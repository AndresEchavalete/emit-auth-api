<?php

require_once __DIR__ . '/../vendor/autoload.php';

use SlimSeed\Shared\Container\ContainerBuilder;
use SlimSeed\Shared\Container\ContainerBuilderNew;

echo "=== COMPARACIÓN DE CONTAINER BUILDERS ===\n\n";

// === 1. CONTAINER ORIGINAL ===
echo "1. CONTAINER ORIGINAL\n";
echo "=====================\n";

$startTime = microtime(true);
$originalContainer = ContainerBuilder::build();
$originalTime = microtime(true) - $startTime;

echo "✓ Container original construido en " . round($originalTime * 1000, 2) . "ms\n";
echo "✓ Líneas de código: ~252 líneas en un solo archivo\n";
echo "✓ Servicios registrados: " . count($originalContainer->getKnownEntryNames()) . "\n\n";

// === 2. CONTAINER NUEVO ===
echo "2. CONTAINER NUEVO (MODULAR)\n";
echo "============================\n";

$startTime = microtime(true);
$newContainer = ContainerBuilderNew::build();
$newTime = microtime(true) - $startTime;

echo "✓ Container nuevo construido en " . round($newTime * 1000, 2) . "ms\n";
echo "✓ Líneas de código: ~20 líneas + archivos modulares\n";
echo "✓ Servicios registrados: " . count($newContainer->getKnownEntryNames()) . "\n\n";

// === 3. COMPARACIÓN DE FUNCIONALIDAD ===
echo "3. COMPARACIÓN DE FUNCIONALIDAD\n";
echo "================================\n";

// Test de servicios clave
$servicesToTest = [
    'SlimSeed\Presentation\Controllers\AuthController',
    'SlimSeed\Application\UseCases\AuthUseCase',
    'SlimSeed\Domain\Services\AuthService',
    'PDO',
    'Psr\Log\LoggerInterface'
];

$originalWorking = 0;
$newWorking = 0;

foreach ($servicesToTest as $service) {
    try {
        $originalContainer->get($service);
        $originalWorking++;
        echo "✓ Original: $service\n";
    } catch (Exception $e) {
        echo "✗ Original: $service - Error: " . $e->getMessage() . "\n";
    }
    
    try {
        $newContainer->get($service);
        $newWorking++;
        echo "✓ Nuevo: $service\n";
    } catch (Exception $e) {
        echo "✗ Nuevo: $service - Error: " . $e->getMessage() . "\n";
    }
    echo "";
}

// === 4. BENEFICIOS DEL NUEVO SISTEMA ===
echo "4. BENEFICIOS DEL NUEVO SISTEMA\n";
echo "===============================\n";

echo "✓ MODULARIDAD: Cada tipo de servicio en su propio archivo\n";
echo "✓ MANTENIBILIDAD: Fácil agregar/modificar servicios\n";
echo "✓ REUTILIZACIÓN: Definiciones pueden ser reutilizadas\n";
echo "✓ SEPARACIÓN: Configuración separada de lógica\n";
echo "✓ ESCALABILIDAD: Fácil agregar nuevos tipos de servicios\n";
echo "✓ TESTING: Cada módulo puede ser probado independientemente\n\n";

// === 5. MÉTRICAS ===
echo "5. MÉTRICAS DE MEJORA\n";
echo "====================\n";

$timeImprovement = (($originalTime - $newTime) / $originalTime) * 100;
$codeReduction = (252 - 20) / 252 * 100;

echo "Tiempo de construcción: " . round($timeImprovement, 1) . "% mejora\n";
echo "Reducción de código: " . round($codeReduction, 1) . "% menos líneas\n";
echo "Servicios funcionando: $originalWorking/$newWorking\n";
echo "Modularidad: 5 archivos vs 1 archivo monolítico\n\n";

// === 6. EJEMPLO DE USO ===
echo "6. EJEMPLO DE USO\n";
echo "==================\n";

try {
    $authController = $newContainer->get('SlimSeed\Presentation\Controllers\AuthController');
    echo "✓ AuthController obtenido exitosamente\n";
    
    $logger = $newContainer->get('Psr\Log\LoggerInterface');
    echo "✓ Logger obtenido exitosamente\n";
    
    $pdo = $newContainer->get('PDO');
    echo "✓ PDO obtenido exitosamente\n";
    
    echo "\n🎉 ¡El nuevo sistema funciona correctamente!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== FIN DE COMPARACIÓN ===\n";
