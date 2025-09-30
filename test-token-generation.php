<?php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use SlimSeed\Shared\Container\ContainerBuilder;
use SlimSeed\Domain\Services\TokenGenerationServiceInterface;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

echo "=== PROBANDO GENERACIÓN DE TOKENS CLI ===\n";

try {
    // Obtener el contenedor
    $container = ContainerBuilder::build();
    $tokenGenerationService = $container->get(TokenGenerationServiceInterface::class);
    
    echo "1. Contenedor obtenido correctamente\n";
    
    // Casos de prueba
    $testCases = [
        [
            'name' => 'Token de Prueba Básico',
            'client_name' => 'Cliente de Prueba',
            'expires_in_days' => 30,
            'created_by' => 'admin',
            'notes' => 'Token de prueba para desarrollo'
        ],
        [
            'name' => 'Token de Corta Duración',
            'client_name' => 'Cliente Temporal',
            'expires_in_days' => 7,
            'created_by' => 'admin',
            'notes' => 'Token temporal para pruebas'
        ],
        [
            'name' => 'Token de Larga Duración',
            'client_name' => 'Cliente de Producción',
            'expires_in_days' => 365,
            'created_by' => 'admin',
            'notes' => 'Token para integración de producción'
        ]
    ];
    
    echo "\n=== GENERANDO TOKENS DE PRUEBA ===\n";
    
    foreach ($testCases as $index => $testCase) {
        echo "\n" . ($index + 1) . ". " . $testCase['name'] . ":\n";
        
        try {
            $token = $tokenGenerationService->generateToken(
                clientName: $testCase['client_name'],
                expiresInDays: $testCase['expires_in_days'],
                createdBy: $testCase['created_by'],
                notes: $testCase['notes']
            );
            
            echo "   ✅ Token generado: " . $token->getToken() . "\n";
            echo "   📅 Expira: " . $token->getExpiresAt()->format('Y-m-d H:i:s') . "\n";
            echo "   👤 Creado por: " . $token->getCreatedBy() . "\n";
            echo "   📝 Notas: " . ($token->getNotes() ?? 'Sin notas') . "\n";
            
        } catch (\Exception $e) {
            echo "   ❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n=== CASOS DE PRUEBA PARA EL ENDPOINT ===\n";
    echo "1. Generar token válido:\n";
    echo "curl -X POST http://auth-api.emit.local/api/tokens \\\n";
    echo "  -H \"Content-Type: application/json\" \\\n";
    echo "  -H \"Authorization: Bearer YOUR_JWT_TOKEN\" \\\n";
    echo "  -d '{\n";
    echo "    \"client_name\": \"Cliente de Prueba\",\n";
    echo "    \"expires_in_days\": 30,\n";
    echo "    \"created_by\": \"admin\",\n";
    echo "    \"notes\": \"Token de prueba\"\n";
    echo "  }'\n\n";
    
    echo "2. Generar token sin autorización (debería fallar):\n";
    echo "curl -X POST http://auth-api.emit.local/api/tokens \\\n";
    echo "  -H \"Content-Type: application/json\" \\\n";
    echo "  -d '{\n";
    echo "    \"client_name\": \"Cliente Sin Auth\",\n";
    echo "    \"expires_in_days\": 30\n";
    echo "  }'\n\n";
    
    echo "3. Generar token con datos inválidos (debería fallar):\n";
    echo "curl -X POST http://auth-api.emit.local/api/tokens \\\n";
    echo "  -H \"Content-Type: application/json\" \\\n";
    echo "  -H \"Authorization: Bearer YOUR_JWT_TOKEN\" \\\n";
    echo "  -d '{\n";
    echo "    \"expires_in_days\": -5\n";
    echo "  }'\n\n";
    
    echo "=== PRUEBAS COMPLETADAS ===\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
