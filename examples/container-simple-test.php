<?php

require_once __DIR__ . '/../vendor/autoload.php';

use SlimSeed\Shared\Container\ContainerBuilder;

echo "=== TEST SIMPLE DEL CONTAINER ===\n\n";

try {
    $container = ContainerBuilder::build();
    echo "✓ Container construido exitosamente\n";
    
    // Test de servicios básicos
    $authController = $container->get('SlimSeed\Presentation\Controllers\AuthController');
    echo "✓ AuthController obtenido\n";
    
    $logger = $container->get('Psr\Log\LoggerInterface');
    echo "✓ Logger obtenido\n";
    
    $pdo = $container->get('PDO');
    echo "✓ PDO obtenido\n";
    
    echo "\n🎉 ¡Container funcionando correctamente!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n=== FIN DEL TEST ===\n";
