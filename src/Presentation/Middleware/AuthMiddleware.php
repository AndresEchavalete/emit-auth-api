<?php

namespace SlimSeed\Presentation\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use SlimSeed\Domain\Services\JwtServiceInterface;

/**
 * Middleware de autenticación
 * Valida tokens JWT en rutas protegidas
 */
class AuthMiddleware
{
    private JwtServiceInterface $jwtService;

    public function __construct(JwtServiceInterface $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        $token = $this->getBearerToken($request);
        
        if (!$token) {
            return $this->unauthorizedResponse('Token de autenticación requerido');
        }

        $payload = $this->jwtService->validateToken($token);
        
        if (!$payload || $payload['type'] !== 'access') {
            return $this->unauthorizedResponse('Token inválido');
        }

        // Agregar información del usuario a la request
        $request = $request->withAttribute('user_id', $payload['user_id']);
        $request = $request->withAttribute('token_payload', $payload);

        return $handler->handle($request);
    }

    private function getBearerToken(Request $request): ?string
    {
        $authHeader = $request->getHeaderLine('Authorization');
        
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }
        
        return null;
    }

    private function unauthorizedResponse(string $message): Response
    {
        $response = new \Slim\Psr7\Response();
        $response->getBody()->write(json_encode([
            'success' => false,
            'message' => $message,
            'error' => 'UNAUTHORIZED'
        ]));
        
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(401);
    }
}
