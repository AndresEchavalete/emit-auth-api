<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Crear tablas para el sistema de validación de tokens del CLI
 */
final class Version20250929070000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create tokens and access_logs tables for CLI token validation system';
    }

    public function up(Schema $schema): void
    {
        // Crear tabla tokens
        $this->addSql('
            CREATE TABLE tokens (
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
            )
        ');

        // Crear tabla access_logs
        $this->addSql('
            CREATE TABLE access_logs (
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
            )
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE access_logs');
        $this->addSql('DROP TABLE tokens');
    }
}
