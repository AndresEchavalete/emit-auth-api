<?php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use SlimSeed\Shared\Container\ContainerBuilder;
use SlimSeed\Domain\Repositories\TokenRepositoryInterface;
use SlimSeed\Infrastructure\Persistence\Doctrine\TokenEntity;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

echo "=== CONFIGURANDO TOKENS DE PRUEBA ===\n";

try {
    // Obtener el contenedor
    $container = ContainerBuilder::build();
    $tokenRepository = $container->get(TokenRepositoryInterface::class);
    
    echo "1. Contenedor obtenido correctamente\n";
    
    // Función para generar UUID v4
    function generateUUID() {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
    
    // Crear tokens de prueba con UUIDs reales
    $testTokens = [
        [
            'token' => '550e8400-e29b-41d4-a716-446655440000',
            'client_name' => 'Cliente de Prueba Válido',
            'expires_at' => new DateTime('+30 days'),
            'created_by' => 'admin',
            'notes' => 'Token de prueba válido con UUID'
        ],
        [
            'token' => '6ba7b810-9dad-11d1-80b4-00c04fd430c8',
            'client_name' => 'Cliente Expirado',
            'expires_at' => new DateTime('-1 day'),
            'created_by' => 'admin',
            'notes' => 'Token de prueba expirado con UUID'
        ],
        [
            'token' => '6ba7b811-9dad-11d1-80b4-00c04fd430c8',
            'client_name' => 'Cliente Inactivo',
            'expires_at' => new DateTime('+30 days'),
            'is_active' => false,
            'created_by' => 'admin',
            'notes' => 'Token de prueba inactivo con UUID'
        ]
    ];
    
    foreach ($testTokens as $tokenData) {
        $token = new TokenEntity();
        $token->setToken($tokenData['token']);
        $token->setClientName($tokenData['client_name']);
        $token->setCreatedAt(new DateTime());
        $token->setExpiresAt($tokenData['expires_at']);
        $token->setIsActive($tokenData['is_active'] ?? true);
        $token->setCreatedBy($tokenData['created_by']);
        $token->setNotes($tokenData['notes']);
        
        try {
            $tokenRepository->save($token);
            echo "✅ Token creado: " . $tokenData['token'] . "\n";
        } catch (\Exception $e) {
            echo "⚠️  Token ya existe: " . $tokenData['token'] . "\n";
        }
    }
    
    echo "\n=== TOKENS DE PRUEBA CONFIGURADOS ===\n";
    echo "✅ 550e8400-e29b-41d4-a716-446655440000 - Token válido\n";
    echo "✅ 6ba7b810-9dad-11d1-80b4-00c04fd430c8 - Token expirado\n";
    echo "✅ 6ba7b811-9dad-11d1-80b4-00c04fd430c8 - Token inactivo\n";
    
    echo "\n=== CASOS DE PRUEBA PARA EL ENDPOINT ===\n";
    echo "1. Token válido:\n";
    echo "curl -X POST http://auth-api.emit.local/validate \\\n";
    echo "  -H \"Content-Type: application/json\" \\\n";
    echo "  -H \"User-Agent: emit-cli/0.3.0\" \\\n";
    echo "  -d '{\n";
    echo "    \"token\": \"550e8400-e29b-41d4-a716-446655440000\",\n";
    echo "    \"version\": \"0.3.0\",\n";
    echo "    \"timestamp\": " . time() . ",\n";
    echo "    \"platform\": \"linux\"\n";
    echo "  }'\n\n";
    
    echo "2. Token expirado:\n";
    echo "curl -X POST http://auth-api.emit.local/validate \\\n";
    echo "  -H \"Content-Type: application/json\" \\\n";
    echo "  -H \"User-Agent: emit-cli/0.3.0\" \\\n";
    echo "  -d '{\n";
    echo "    \"token\": \"6ba7b810-9dad-11d1-80b4-00c04fd430c8\",\n";
    echo "    \"version\": \"0.3.0\",\n";
    echo "    \"timestamp\": " . time() . ",\n";
    echo "    \"platform\": \"linux\"\n";
    echo "  }'\n\n";
    
    echo "3. Token inválido:\n";
    echo "curl -X POST http://auth-api.emit.local/validate \\\n";
    echo "  -H \"Content-Type: application/json\" \\\n";
    echo "  -H \"User-Agent: emit-cli/0.3.0\" \\\n";
    echo "  -d '{\n";
    echo "    \"token\": \"00000000-0000-0000-0000-000000000000\",\n";
    echo "    \"version\": \"0.3.0\",\n";
    echo "    \"timestamp\": " . time() . ",\n";
    echo "    \"platform\": \"linux\"\n";
    echo "  }'\n\n";
    
    echo "4. JSON inválido:\n";
    echo "curl -X POST http://auth-api.emit.local/validate \\\n";
    echo "  -H \"Content-Type: application/json\" \\\n";
    echo "  -H \"User-Agent: emit-cli/0.3.0\" \\\n";
    echo "  -d '{\"invalid\": \"json\"'\n\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
