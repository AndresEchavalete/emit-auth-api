<?php

declare(strict_types=1);

namespace SlimSeed\Tests\Unit\Presentation\Controllers;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use SlimSeed\Presentation\Controllers\TokenGenerationController;
use SlimSeed\Domain\Services\TokenGenerationServiceInterface;
use SlimSeed\Domain\Entities\Token;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\StreamInterface;
use Slim\Psr7\Response as SlimResponse;
use DateTime;

class TokenGenerationControllerTest extends TestCase
{
    private TokenGenerationController $controller;
    private TokenGenerationServiceInterface&MockObject $tokenGenerationService;
    private Request&MockObject $request;
    private Response $response;

    protected function setUp(): void
    {
        $this->tokenGenerationService = $this->createMock(TokenGenerationServiceInterface::class);
        $this->controller = new TokenGenerationController($this->tokenGenerationService);
        $this->request = $this->createMock(Request::class);
        $this->response = new SlimResponse();
    }

    public function testGenerateTokenSuccessfully(): void
    {
        $requestData = [
            'client_name' => 'Test Client',
            'expires_in_days' => 60,
            'created_by' => 'admin',
            'notes' => 'Test notes'
        ];

        $tokenEntity = new Token(
            token: 'test-token-uuid',
            clientName: 'Test Client',
            createdAt: new DateTime(),
            expiresAt: new DateTime('+60 days'),
            isActive: true,
            createdBy: 'admin',
            notes: 'Test notes'
        );

        // Mock request
        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        // Mock service
        $this->tokenGenerationService
            ->expects($this->once())
            ->method('generateToken')
            ->with(
                'Test Client',
                60,
                'admin',
                'Test notes'
            )
            ->willReturn($tokenEntity);

        // Execute
        $response = $this->controller->generateToken($this->request, $this->response);

        // Assert
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/json', $response->getHeaderLine('Content-Type'));

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertTrue($data['success']);
        $this->assertEquals('Token CLI generado exitosamente', $data['message']);
        $this->assertArrayHasKey('data', $data);
        $this->assertEquals('test-token-uuid', $data['data']['token']);
        $this->assertEquals('Test Client', $data['data']['client_name']);
        $this->assertTrue($data['data']['is_active']);
    }

    public function testGenerateTokenWithDefaultValues(): void
    {
        $requestData = [
            'client_name' => 'Test Client'
        ];

        $tokenEntity = new Token(
            token: 'test-token-uuid',
            clientName: 'Test Client',
            createdAt: new DateTime(),
            expiresAt: new DateTime('+30 days'),
            isActive: true,
            createdBy: 'system',
            notes: null
        );

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->once())
            ->method('generateToken')
            ->with(
                'Test Client',
                30,
                'system',
                null
            )
            ->willReturn($tokenEntity);

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(200, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertTrue($data['success']);
        $this->assertEquals('system', $data['data']['created_by']);
        $this->assertNull($data['data']['notes']);
    }

    public function testGenerateTokenFailsWithoutAuthorization(): void
    {
        $requestData = [
            'client_name' => 'Test Client'
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn(''); // Sin token

        $this->tokenGenerationService
            ->expects($this->never())
            ->method('generateToken');

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(401, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertFalse($data['success']);
        $this->assertEquals('Token de autorización requerido', $data['message']);
    }

    public function testGenerateTokenFailsWithoutClientName(): void
    {
        $requestData = [
            'expires_in_days' => 30
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->never())
            ->method('generateToken');

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(400, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertFalse($data['success']);
        $this->assertEquals('El campo client_name es requerido', $data['message']);
    }

    public function testGenerateTokenFailsWithEmptyClientName(): void
    {
        $requestData = [
            'client_name' => '   '
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->never())
            ->method('generateToken');

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(400, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertFalse($data['success']);
        $this->assertEquals('El campo client_name es requerido', $data['message']);
    }

    public function testGenerateTokenFailsWithNonNumericExpiresInDays(): void
    {
        $requestData = [
            'client_name' => 'Test Client',
            'expires_in_days' => 'invalid'
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->never())
            ->method('generateToken');

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(400, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertFalse($data['success']);
        $this->assertEquals('El campo expires_in_days debe ser numérico', $data['message']);
    }

    public function testGenerateTokenFailsWithZeroExpiresInDays(): void
    {
        $requestData = [
            'client_name' => 'Test Client',
            'expires_in_days' => 0
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->never())
            ->method('generateToken');

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(400, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertFalse($data['success']);
        $this->assertEquals('El campo expires_in_days debe ser mayor a 0', $data['message']);
    }

    public function testGenerateTokenFailsWithTooManyExpiresInDays(): void
    {
        $requestData = [
            'client_name' => 'Test Client',
            'expires_in_days' => 366
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->never())
            ->method('generateToken');

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(400, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertFalse($data['success']);
        $this->assertEquals('El campo expires_in_days no puede exceder 365 días', $data['message']);
    }

    public function testGenerateTokenHandlesInvalidArgumentException(): void
    {
        $requestData = [
            'client_name' => 'Test Client',
            'expires_in_days' => 30
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->once())
            ->method('generateToken')
            ->willThrowException(new \InvalidArgumentException('Error de argumento inválido'));

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(400, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertFalse($data['success']);
        $this->assertEquals('Error de argumento inválido', $data['message']);
    }

    public function testGenerateTokenHandlesGenericException(): void
    {
        $requestData = [
            'client_name' => 'Test Client',
            'expires_in_days' => 30
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->once())
            ->method('generateToken')
            ->willThrowException(new \Exception('Error inesperado'));

        $response = $this->controller->generateToken($this->request, $this->response);

        $this->assertEquals(500, $response->getStatusCode());
        
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertFalse($data['success']);
        $this->assertEquals('Error interno del servidor', $data['message']);
    }

    public function testGenerateTokenIncludesAllTokenDataInResponse(): void
    {
        $requestData = [
            'client_name' => 'Test Client',
            'expires_in_days' => 45,
            'created_by' => 'test-user',
            'notes' => 'Important notes'
        ];

        $createdAt = new DateTime('2025-01-01 10:00:00');
        $expiresAt = new DateTime('2025-02-15 10:00:00');

        $tokenEntity = new Token(
            token: 'uuid-token-12345',
            clientName: 'Test Client',
            createdAt: $createdAt,
            expiresAt: $expiresAt,
            isActive: true,
            createdBy: 'test-user',
            notes: 'Important notes'
        );

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn('Bearer valid-token');

        $this->tokenGenerationService
            ->expects($this->once())
            ->method('generateToken')
            ->willReturn($tokenEntity);

        $response = $this->controller->generateToken($this->request, $this->response);

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertEquals('uuid-token-12345', $data['data']['token']);
        $this->assertEquals('Test Client', $data['data']['client_name']);
        $this->assertEquals($createdAt->format('c'), $data['data']['created_at']);
        $this->assertEquals($expiresAt->format('c'), $data['data']['expires_at']);
        $this->assertTrue($data['data']['is_active']);
        $this->assertEquals('test-user', $data['data']['created_by']);
        $this->assertEquals('Important notes', $data['data']['notes']);
    }

    public function testGenerateTokenValidationOrder(): void
    {
        // Primero valida autenticación antes que los datos
        $requestData = [
            // Sin client_name intencionalmente
            'expires_in_days' => 30
        ];

        $this->request
            ->method('getParsedBody')
            ->willReturn($requestData);

        $this->request
            ->method('getHeaderLine')
            ->with('Authorization')
            ->willReturn(''); // Sin autorización

        $this->tokenGenerationService
            ->expects($this->never())
            ->method('generateToken');

        $response = $this->controller->generateToken($this->request, $this->response);

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        // Debe fallar por autorización, no por falta de client_name
        $this->assertEquals(401, $response->getStatusCode());
        $this->assertEquals('Token de autorización requerido', $data['message']);
    }
}

