<?php

namespace SlimSeed\Presentation\Controllers;

use SlimSeed\Application\UseCases\AuthUseCase;
use SlimSeed\Presentation\Traits\RespondsWithJson;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

/**
 * Controlador para autenticación
 * Maneja login, registro, verificación de email y recuperación de contraseña
 */
class AuthController
{
    use RespondsWithJson;
    
    private AuthUseCase $authUseCase;

    public function __construct(AuthUseCase $authUseCase)
    {
        $this->authUseCase = $authUseCase;
    }

    /**
     * Inicia sesión de un usuario
     */
    public function login(Request $request, Response $response): Response
    {
        $body = json_decode($request->getBody()->getContents(), true);
        
        if (!$this->authUseCase->validateLoginData($body)) {
            return $this->validationErrorResponse($response, [], 'Datos de entrada inválidos');
        }

        try {
            $result = $this->authUseCase->login(
                $body['email'],
                $body['password']
            );

            return $this->successResponse($response, $result, 'Login exitoso');

        } catch (\InvalidArgumentException $e) {
            return $this->errorResponse($response, $e->getMessage(), 401);
        }
    }

    /**
     * Registra un nuevo usuario
     */
    public function register(Request $request, Response $response): Response
    {
        $body = json_decode($request->getBody()->getContents(), true);
        
        if (!$this->authUseCase->validateRegistrationData($body)) {
            $data = [
                'success' => false,
                'message' => 'Datos de entrada inválidos'
            ];
            $response->getBody()->write(json_encode($data));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $result = $this->authUseCase->register(
                $body['name'],
                $body['email'],
                $body['password']
            );

            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['user']->toArray()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(201);

        } catch (\InvalidArgumentException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    /**
     * Refresca un token de acceso
     */
    public function refresh(Request $request, Response $response): Response
    {
        $body = json_decode($request->getBody()->getContents(), true);
        
        if (!isset($body['refresh_token'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Token de refresh requerido'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $result = $this->authUseCase->refreshToken($body['refresh_token']);

            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => 'Token refrescado exitosamente',
                'data' => $result
            ]));
            return $response->withHeader('Content-Type', 'application/json');

        } catch (\InvalidArgumentException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }
    }

    /**
     * Cierra sesión de un usuario
     */
    public function logout(Request $request, Response $response): Response
    {
        $token = $this->getBearerToken($request);
        
        if (!$token) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Token requerido'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }

        try {
            $this->authUseCase->logout($token);

            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => 'Sesión cerrada exitosamente'
            ]));
            return $response->withHeader('Content-Type', 'application/json');

        } catch (\InvalidArgumentException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }
    }

    /**
     * Obtiene información del usuario actual
     */
    public function me(Request $request, Response $response): Response
    {
        $token = $this->getBearerToken($request);
        
        if (!$token) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Token requerido'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }

        try {
            $user = $this->authUseCase->getCurrentUser($token);

            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => 'Usuario obtenido exitosamente',
                'data' => ['user' => $user->toArray()]
            ]));
            return $response->withHeader('Content-Type', 'application/json');

        } catch (\InvalidArgumentException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }
    }

    /**
     * Verifica el email de un usuario
     */
    public function verifyEmail(Request $request, Response $response): Response
    {
        $body = json_decode($request->getBody()->getContents(), true);
        
        if (!isset($body['token'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Token de verificación requerido'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $this->authUseCase->verifyEmail($body['token']);

            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => 'Email verificado exitosamente'
            ]));
            return $response->withHeader('Content-Type', 'application/json');

        } catch (\InvalidArgumentException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    /**
     * Reenvía email de verificación
     */
    public function resendVerification(Request $request, Response $response): Response
    {
        $body = json_decode($request->getBody()->getContents(), true);
        
        if (!isset($body['email'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Email requerido'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $this->authUseCase->resendVerificationEmail($body['email']);

            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => 'Email de verificación enviado'
            ]));
            return $response->withHeader('Content-Type', 'application/json');

        } catch (\InvalidArgumentException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    /**
     * Inicia proceso de recuperación de contraseña
     */
    public function forgotPassword(Request $request, Response $response): Response
    {
        $body = json_decode($request->getBody()->getContents(), true);
        
        if (!isset($body['email'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Email requerido'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $this->authUseCase->forgotPassword($body['email']);

            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => 'Email de recuperación enviado'
            ]));
            return $response->withHeader('Content-Type', 'application/json');

        } catch (\InvalidArgumentException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    /**
     * Resetea la contraseña de un usuario
     */
    public function resetPassword(Request $request, Response $response): Response
    {
        $body = json_decode($request->getBody()->getContents(), true);
        
        if (!$this->authUseCase->validatePasswordResetData($body)) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Datos de entrada inválidos'
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $this->authUseCase->resetPassword($body['token'], $body['password']);

            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => 'Contraseña restablecida exitosamente'
            ]));
            return $response->withHeader('Content-Type', 'application/json');

        } catch (\InvalidArgumentException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    /**
     * Extrae el token Bearer del header Authorization
     */
    private function getBearerToken(Request $request): ?string
    {
        $authHeader = $request->getHeaderLine('Authorization');
        
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
}
