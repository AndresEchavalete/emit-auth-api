<?php

declare(strict_types=1);

namespace SlimSeed\Presentation\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use SlimSeed\Domain\Services\TokenGenerationServiceInterface;
use SlimSeed\Domain\Entities\Token;
use SlimSeed\Shared\Responses\ApiResponse;
use SlimSeed\Shared\Exceptions\ValidationException;
use SlimSeed\Shared\Exceptions\UnauthorizedException;

class TokenGenerationController
{
    public function __construct(
        private TokenGenerationServiceInterface $tokenGenerationService
    ) {
    }

    /**
     * Genera un nuevo token CLI
     */
    public function generateToken(Request $request, Response $response): Response
    {
        try {
            // Obtener datos del request
            $data = $request->getParsedBody();
            
            // Validar que el usuario esté autenticado
            $this->validateAuthentication($request);
            
            // Validar datos requeridos
            $this->validateRequestData($data);
            
            // Generar token
            $tokenEntity = $this->tokenGenerationService->generateToken(
                clientName: $data['client_name'],
                expiresInDays: (int) ($data['expires_in_days'] ?? 30),
                createdBy: $data['created_by'] ?? 'system',
                notes: $data['notes'] ?? null
            );
            
            // Preparar respuesta
            $tokenData = [
                'token' => $tokenEntity->getToken(),
                'client_name' => $tokenEntity->getClientName(),
                'expires_at' => $tokenEntity->getExpiresAt()->format('c'),
                'created_at' => $tokenEntity->getCreatedAt()->format('c'),
                'is_active' => $tokenEntity->getIsActive(),
                'created_by' => $tokenEntity->getCreatedBy(),
                'notes' => $tokenEntity->getNotes()
            ];
            
            return ApiResponse::success($response, $tokenData, 'Token CLI generado exitosamente');
            
        } catch (ValidationException $e) {
            return ApiResponse::error($response, $e->getMessage(), 400);
        } catch (UnauthorizedException $e) {
            return ApiResponse::error($response, $e->getMessage(), 401);
        } catch (\InvalidArgumentException $e) {
            return ApiResponse::error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            return ApiResponse::error($response, 'Error interno del servidor', 500);
        }
    }

    /**
     * Valida que el usuario esté autenticado
     */
    private function validateAuthentication(Request $request): void
    {
        // TODO: Implementar validación JWT real
        // Por ahora, validamos que exista el header Authorization
        $authHeader = $request->getHeaderLine('Authorization');
        
        if (empty($authHeader)) {
            throw new UnauthorizedException('Token de autorización requerido');
        }
        
        // TODO: Validar JWT token aquí
        // $this->jwtService->validateToken($authHeader);
    }

    /**
     * Valida los datos del request
     */
    private function validateRequestData(array $data): void
    {
        if (!isset($data['client_name']) || empty(trim($data['client_name']))) {
            throw new ValidationException('El campo client_name es requerido');
        }
        
        if (isset($data['expires_in_days']) && !is_numeric($data['expires_in_days'])) {
            throw new ValidationException('El campo expires_in_days debe ser numérico');
        }
        
        if (isset($data['expires_in_days']) && (int)$data['expires_in_days'] < 1) {
            throw new ValidationException('El campo expires_in_days debe ser mayor a 0');
        }
        
        if (isset($data['expires_in_days']) && (int)$data['expires_in_days'] > 365) {
            throw new ValidationException('El campo expires_in_days no puede exceder 365 días');
        }
    }
}
