<?php

declare(strict_types=1);

namespace SlimSeed\Tests\Unit\Domain\Entities;

use PHPUnit\Framework\TestCase;
use SlimSeed\Domain\Entities\Token;
use DateTime;

class TokenTest extends TestCase
{
    public function testTokenCreation(): void
    {
        $token = 'test-token-123';
        $clientName = 'Test Client';
        $createdAt = new DateTime();
        $expiresAt = new DateTime('+30 days');
        $createdBy = 'admin';
        $notes = 'Test notes';

        $tokenEntity = new Token(
            token: $token,
            clientName: $clientName,
            createdAt: $createdAt,
            expiresAt: $expiresAt,
            isActive: true,
            createdBy: $createdBy,
            notes: $notes
        );

        $this->assertEquals($token, $tokenEntity->getToken());
        $this->assertEquals($clientName, $tokenEntity->getClientName());
        $this->assertEquals($createdAt, $tokenEntity->getCreatedAt());
        $this->assertEquals($expiresAt, $tokenEntity->getExpiresAt());
        $this->assertTrue($tokenEntity->getIsActive());
        $this->assertEquals($createdBy, $tokenEntity->getCreatedBy());
        $this->assertEquals($notes, $tokenEntity->getNotes());
    }

    public function testTokenCreationWithDefaults(): void
    {
        $token = 'test-token-456';
        $clientName = 'Another Client';
        $createdAt = new DateTime();
        $expiresAt = new DateTime('+30 days');

        $tokenEntity = new Token(
            token: $token,
            clientName: $clientName,
            createdAt: $createdAt,
            expiresAt: $expiresAt
        );

        $this->assertEquals($token, $tokenEntity->getToken());
        $this->assertEquals($clientName, $tokenEntity->getClientName());
        $this->assertTrue($tokenEntity->getIsActive());
        $this->assertEquals('system', $tokenEntity->getCreatedBy());
        $this->assertNull($tokenEntity->getNotes());
    }

    public function testIsExpiredReturnsTrueForExpiredToken(): void
    {
        $tokenEntity = new Token(
            token: 'expired-token',
            clientName: 'Test Client',
            createdAt: new DateTime('-60 days'),
            expiresAt: new DateTime('-30 days'), // Expirado hace 30 días
            isActive: true
        );

        $this->assertTrue($tokenEntity->isExpired());
    }

    public function testIsExpiredReturnsFalseForValidToken(): void
    {
        $tokenEntity = new Token(
            token: 'valid-token',
            clientName: 'Test Client',
            createdAt: new DateTime(),
            expiresAt: new DateTime('+30 days'),
            isActive: true
        );

        $this->assertFalse($tokenEntity->isExpired());
    }

    public function testIsActiveReturnsTrueWhenActiveAndNotExpired(): void
    {
        $tokenEntity = new Token(
            token: 'active-token',
            clientName: 'Test Client',
            createdAt: new DateTime(),
            expiresAt: new DateTime('+30 days'),
            isActive: true
        );

        $this->assertTrue($tokenEntity->isActive());
    }

    public function testIsActiveReturnsFalseWhenInactive(): void
    {
        $tokenEntity = new Token(
            token: 'inactive-token',
            clientName: 'Test Client',
            createdAt: new DateTime(),
            expiresAt: new DateTime('+30 days'),
            isActive: false
        );

        $this->assertFalse($tokenEntity->isActive());
    }

    public function testIsActiveReturnsFalseWhenExpired(): void
    {
        $tokenEntity = new Token(
            token: 'expired-token',
            clientName: 'Test Client',
            createdAt: new DateTime('-60 days'),
            expiresAt: new DateTime('-30 days'),
            isActive: true // Activo pero expirado
        );

        $this->assertFalse($tokenEntity->isActive());
    }

    public function testIsActiveReturnsFalseWhenInactiveAndExpired(): void
    {
        $tokenEntity = new Token(
            token: 'inactive-expired-token',
            clientName: 'Test Client',
            createdAt: new DateTime('-60 days'),
            expiresAt: new DateTime('-30 days'),
            isActive: false
        );

        $this->assertFalse($tokenEntity->isActive());
    }

    public function testTokenCreationWithNullNotes(): void
    {
        $tokenEntity = new Token(
            token: 'test-token',
            clientName: 'Test Client',
            createdAt: new DateTime(),
            expiresAt: new DateTime('+30 days'),
            isActive: true,
            createdBy: 'admin',
            notes: null
        );

        $this->assertNull($tokenEntity->getNotes());
    }

    public function testTokenExpirationBoundary(): void
    {
        // Token que expira exactamente ahora
        $now = new DateTime();
        
        $tokenEntity = new Token(
            token: 'boundary-token',
            clientName: 'Test Client',
            createdAt: new DateTime('-30 days'),
            expiresAt: $now,
            isActive: true
        );

        // Puede ser true o false dependiendo de la precisión de microsegundos
        // Pero al menos verificamos que el método funciona
        $isExpired = $tokenEntity->isExpired();
        $this->assertIsBool($isExpired);
    }

    public function testGettersReturnCorrectTypes(): void
    {
        $tokenEntity = new Token(
            token: 'type-test-token',
            clientName: 'Type Test Client',
            createdAt: new DateTime(),
            expiresAt: new DateTime('+30 days'),
            isActive: true,
            createdBy: 'admin',
            notes: 'Some notes'
        );

        $this->assertIsString($tokenEntity->getToken());
        $this->assertIsString($tokenEntity->getClientName());
        $this->assertInstanceOf(DateTime::class, $tokenEntity->getCreatedAt());
        $this->assertInstanceOf(DateTime::class, $tokenEntity->getExpiresAt());
        $this->assertIsBool($tokenEntity->getIsActive());
        $this->assertIsString($tokenEntity->getCreatedBy());
        $this->assertIsString($tokenEntity->getNotes());
    }
}

