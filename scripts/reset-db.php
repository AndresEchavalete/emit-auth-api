<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Doctrine\ORM\Tools\SchemaTool;
use SlimSeed\Infrastructure\Config\DoctrineConfig;

// Cargar .env si existe
if (file_exists(dirname(__DIR__) . '/.env')) {
    Dotenv\Dotenv::createImmutable(dirname(__DIR__))->safeLoad();
}

 = new DoctrineConfig([
    'driver'   => ['DB_DRIVER'] ?? 'mysql',
    'host'     => ['DB_HOST'] ?? 'db',
    'port'     => ['DB_PORT'] ?? '3306',
    'database' => ['DB_NAME'] ?? 'emit_auth_api',
    'username' => ['DB_USER'] ?? 'slim_user',
    'password' => ['DB_PASS'] ?? 'slim_pass',
    'debug'    => ['APP_DEBUG'] ?? false,
]);

 = ->createEntityManager();
 = new SchemaTool();

 = [
    ->getClassMetadata(\SlimSeed\Infrastructure\Persistence\Doctrine\HealthStatusEntity::class),
    ->getClassMetadata(\SlimSeed\Infrastructure\Persistence\Doctrine\UserEntity::class),
];

try {
    ->dropSchema();
    echo ✅
