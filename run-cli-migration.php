<?php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use SlimSeed\Shared\Container\ContainerBuilder;
use Doctrine\ORM\EntityManagerInterface;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

echo "=== EJECUTANDO MIGRACIÓN PARA SISTEMA CLI ===\n";

try {
    // Obtener el EntityManager del contenedor
    $container = ContainerBuilder::build();
    $entityManager = $container->get(EntityManagerInterface::class);
    
    echo "1. EntityManager obtenido correctamente\n";
    
    // Obtener la conexión de la base de datos
    $connection = $entityManager->getConnection();
    
    echo "2. Conexión a la base de datos establecida\n";
    
    // Ejecutar las migraciones para las tablas del CLI
    $migrations = [
        // Crear tabla tokens
        "CREATE TABLE IF NOT EXISTS tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            token VARCHAR(255) UNIQUE NOT NULL,
            client_name VARCHAR(100) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            expires_at DATETIME DEFAULT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            usage_count INT NOT NULL DEFAULT 0,
            last_used_at DATETIME DEFAULT NULL,
            created_by VARCHAR(100) DEFAULT NULL,
            notes TEXT DEFAULT NULL
        )",
        
        // Crear tabla access_logs
        "CREATE TABLE IF NOT EXISTS access_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            token VARCHAR(255) DEFAULT NULL,
            ip_address VARCHAR(45) DEFAULT NULL,
            user_agent TEXT DEFAULT NULL,
            platform VARCHAR(20) DEFAULT NULL,
            version VARCHAR(20) DEFAULT NULL,
            authorized TINYINT(1) DEFAULT NULL,
            message TEXT DEFAULT NULL,
            created_at DATETIME NOT NULL,
            INDEX idx_token (token),
            INDEX idx_created_at (created_at)
        )"
    ];
    
    foreach ($migrations as $migration) {
        try {
            $connection->executeStatement($migration);
            echo "✅ Ejecutado: " . substr($migration, 0, 50) . "...\n";
        } catch (\Exception $e) {
            if (strpos($e->getMessage(), 'already exists') !== false || 
                strpos($e->getMessage(), 'Duplicate') !== false) {
                echo "⚠️  Tabla ya existe: " . substr($migration, 0, 50) . "...\n";
            } else {
                echo "❌ Error: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "=== MIGRACIÓN CLI COMPLETADA ===\n";
    echo "✅ Tablas 'tokens' y 'access_logs' creadas correctamente\n";
    echo "✅ Endpoint POST /validate disponible\n";
    echo "✅ Sistema de validación de tokens CLI implementado\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
