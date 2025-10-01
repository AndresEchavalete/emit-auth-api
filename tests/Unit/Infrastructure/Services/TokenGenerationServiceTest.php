<?php

declare(strict_types=1);

namespace SlimSeed\Tests\Unit\Infrastructure\Services;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use SlimSeed\Infrastructure\Services\TokenGenerationService;
use SlimSeed\Domain\Repositories\TokenRepositoryInterface;
use SlimSeed\Domain\Entities\Token;
use SlimSeed\Infrastructure\Persistence\Doctrine\TokenEntity;
use Psr\Log\LoggerInterface;

class TokenGenerationServiceTest extends TestCase
{
    private TokenGenerationService $service;
    private TokenRepositoryInterface&MockObject $tokenRepository;
    private LoggerInterface&MockObject $logger;

    protected function setUp(): void
    {
        $this->tokenRepository = $this->createMock(TokenRepositoryInterface::class);
        $this->logger = $this->createMock(LoggerInterface::class);
        
        $this->service = new TokenGenerationService(
            $this->tokenRepository,
            $this->logger
        );
    }

    public function testGenerateTokenWithValidParameters(): void
    {
        $clientName = 'Test Client';
        $expiresInDays = 30;
        $createdBy = 'admin';
        $notes = 'Test notes';

        // Mock del repositorio para indicar que el token no existe
        $this->tokenRepository
            ->expects($this->once())
            ->method('findByToken')
            ->willReturn(null);

        // Mock del save
        $this->tokenRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->callback(function (TokenEntity $entity) use ($clientName, $createdBy, $notes) {
                return $entity->getClientName() === $clientName
                    && $entity->getCreatedBy() === $createdBy
                    && $entity->getNotes() === $notes
                    && $entity->isActive() === true;
            }));

        // Mock del logger
        $this->logger
            ->expects($this->once())
            ->method('info')
            ->with(
                'Token CLI generado',
                $this->callback(function (array $context) use ($clientName, $expiresInDays, $createdBy) {
                    return isset($context['token'])
                        && $context['client_name'] === $clientName
                        && $context['expires_in_days'] === $expiresInDays
                        && $context['created_by'] === $createdBy;
                })
            );

        $token = $this->service->generateToken(
            clientName: $clientName,
            expiresInDays: $expiresInDays,
            createdBy: $createdBy,
            notes: $notes
        );

        $this->assertInstanceOf(Token::class, $token);
        $this->assertEquals($clientName, $token->getClientName());
        $this->assertEquals($createdBy, $token->getCreatedBy());
        $this->assertEquals($notes, $token->getNotes());
        $this->assertTrue($token->getIsActive());
        $this->assertNotEmpty($token->getToken());
    }

    public function testGenerateTokenWithDefaultParameters(): void
    {
        $clientName = 'Test Client';

        $this->tokenRepository
            ->expects($this->once())
            ->method('findByToken')
            ->willReturn(null);

        $this->tokenRepository
            ->expects($this->once())
            ->method('save');

        $this->logger
            ->expects($this->once())
            ->method('info');

        $token = $this->service->generateToken($clientName);

        $this->assertInstanceOf(Token::class, $token);
        $this->assertEquals($clientName, $token->getClientName());
        $this->assertEquals('system', $token->getCreatedBy());
        $this->assertNull($token->getNotes());
    }

    public function testGenerateTokenCreatesUniqueToken(): void
    {
        $clientName = 'Test Client';
        
        // Simular que el primer token ya existe
        $this->tokenRepository
            ->expects($this->exactly(2))
            ->method('findByToken')
            ->willReturnOnConsecutiveCalls(
                $this->createMock(TokenEntity::class), // Primera vez: token existe
                null // Segunda vez: token no existe
            );

        $this->tokenRepository
            ->expects($this->once())
            ->method('save');

        $this->logger
            ->expects($this->once())
            ->method('info');

        $token = $this->service->generateToken($clientName);

        $this->assertInstanceOf(Token::class, $token);
    }

    public function testGenerateTokenValidatesExpirationDate(): void
    {
        $clientName = 'Test Client';
        $expiresInDays = 60;

        $this->tokenRepository
            ->expects($this->once())
            ->method('findByToken')
            ->willReturn(null);

        $this->tokenRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->callback(function (TokenEntity $entity) use ($expiresInDays) {
                $expectedDate = new \DateTime("+{$expiresInDays} days");
                $actualDate = $entity->getExpiresAt();
                
                // Verificar que la diferencia sea menor a 5 segundos
                $diff = abs($expectedDate->getTimestamp() - $actualDate->getTimestamp());
                return $diff < 5;
            }));

        $this->logger
            ->expects($this->once())
            ->method('info');

        $token = $this->service->generateToken($clientName, $expiresInDays);

        $this->assertInstanceOf(Token::class, $token);
    }

    public function testValidateTokenParametersWithValidData(): void
    {
        $result = $this->service->validateTokenParameters('Valid Client', 30);
        $this->assertTrue($result);
    }

    public function testValidateTokenParametersThrowsExceptionForEmptyClientName(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('El nombre del cliente no puede estar vacío');

        $this->service->validateTokenParameters('', 30);
    }

    public function testValidateTokenParametersThrowsExceptionForWhitespaceClientName(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('El nombre del cliente no puede estar vacío');

        $this->service->validateTokenParameters('   ', 30);
    }

    public function testValidateTokenParametersThrowsExceptionForTooLongClientName(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('El nombre del cliente no puede exceder 255 caracteres');

        $longClientName = str_repeat('a', 256);
        $this->service->validateTokenParameters($longClientName, 30);
    }

    public function testValidateTokenParametersThrowsExceptionForZeroDays(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Los días de expiración deben ser al menos 1');

        $this->service->validateTokenParameters('Valid Client', 0);
    }

    public function testValidateTokenParametersThrowsExceptionForNegativeDays(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Los días de expiración deben ser al menos 1');

        $this->service->validateTokenParameters('Valid Client', -5);
    }

    public function testValidateTokenParametersThrowsExceptionForTooManyDays(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Los días de expiración no pueden exceder 365');

        $this->service->validateTokenParameters('Valid Client', 366);
    }

    public function testValidateTokenParametersWithBoundaryValues(): void
    {
        // Valor mínimo válido
        $result = $this->service->validateTokenParameters('Client', 1);
        $this->assertTrue($result);

        // Valor máximo válido
        $result = $this->service->validateTokenParameters('Client', 365);
        $this->assertTrue($result);

        // Valor exacto de 255 caracteres (límite)
        $maxLengthName = str_repeat('a', 255);
        $result = $this->service->validateTokenParameters($maxLengthName, 30);
        $this->assertTrue($result);
    }

    public function testGenerateTokenFormatsCorrectly(): void
    {
        $clientName = 'Test Client';

        $this->tokenRepository
            ->expects($this->once())
            ->method('findByToken')
            ->willReturn(null);

        $this->tokenRepository
            ->expects($this->once())
            ->method('save');

        $this->logger
            ->expects($this->once())
            ->method('info');

        $token = $this->service->generateToken($clientName);

        // Verificar que el token tiene formato UUID v4
        $uuidPattern = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';
        $this->assertMatchesRegularExpression($uuidPattern, $token->getToken());
    }

    public function testGenerateTokenSetsCreatedAtCorrectly(): void
    {
        $clientName = 'Test Client';
        $beforeCreation = new \DateTime();

        $this->tokenRepository
            ->expects($this->once())
            ->method('findByToken')
            ->willReturn(null);

        $this->tokenRepository
            ->expects($this->once())
            ->method('save');

        $this->logger
            ->expects($this->once())
            ->method('info');

        $token = $this->service->generateToken($clientName);
        
        $afterCreation = new \DateTime();

        // Verificar que createdAt está entre antes y después de la creación
        $this->assertGreaterThanOrEqual(
            $beforeCreation->getTimestamp(),
            $token->getCreatedAt()->getTimestamp()
        );
        $this->assertLessThanOrEqual(
            $afterCreation->getTimestamp(),
            $token->getCreatedAt()->getTimestamp()
        );
    }

    public function testGenerateTokenCallsValidation(): void
    {
        $clientName = 'Test Client';
        $expiresInDays = 30;

        $this->tokenRepository
            ->expects($this->once())
            ->method('findByToken')
            ->willReturn(null);

        $this->tokenRepository
            ->expects($this->once())
            ->method('save');

        $this->logger
            ->expects($this->once())
            ->method('info');

        // Si la validación no se llamara, no habría excepción con parámetros inválidos
        $token = $this->service->generateToken($clientName, $expiresInDays);
        $this->assertInstanceOf(Token::class, $token);

        // Verificar que con parámetros inválidos sí lanza excepción
        $this->expectException(\InvalidArgumentException::class);
        $this->service->generateToken('', $expiresInDays);
    }
}

