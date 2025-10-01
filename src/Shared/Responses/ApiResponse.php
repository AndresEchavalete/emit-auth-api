<?php

declare(strict_types=1);

namespace SlimSeed\Shared\Responses;

use Psr\Http\Message\ResponseInterface as Response;

/**
 * Clase auxiliar para crear respuestas HTTP JSON estandarizadas
 * Facilita la creación de respuestas consistentes en los controladores
 */
class ApiResponse
{
    /**
     * Crea una respuesta exitosa
     */
    public static function success(Response $response, mixed $data = null, string $message = 'Operación exitosa', int $statusCode = 200): Response
    {
        $payload = [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => time()
        ];

        $response->getBody()->write(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($statusCode);
    }

    /**
     * Crea una respuesta de error
     */
    public static function error(Response $response, string $message = 'Error', int $statusCode = 400, mixed $data = null): Response
    {
        $payload = [
            'success' => false,
            'message' => $message,
            'data' => $data,
            'timestamp' => time()
        ];

        $response->getBody()->write(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($statusCode);
    }

    /**
     * Crea una respuesta de validación con errores
     */
    public static function validationError(Response $response, array $errors, string $message = 'Error de validación'): Response
    {
        $payload = [
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => time()
        ];

        $response->getBody()->write(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(422);
    }

    /**
     * Crea una respuesta de recurso creado
     */
    public static function created(Response $response, mixed $data = null, string $message = 'Recurso creado exitosamente'): Response
    {
        return self::success($response, $data, $message, 201);
    }

    /**
     * Crea una respuesta de no autorizado
     */
    public static function unauthorized(Response $response, string $message = 'No autorizado'): Response
    {
        return self::error($response, $message, 401);
    }

    /**
     * Crea una respuesta de no encontrado
     */
    public static function notFound(Response $response, string $message = 'Recurso no encontrado'): Response
    {
        return self::error($response, $message, 404);
    }

    /**
     * Crea una respuesta de prohibido
     */
    public static function forbidden(Response $response, string $message = 'Acceso prohibido'): Response
    {
        return self::error($response, $message, 403);
    }

    /**
     * Crea una respuesta de error del servidor
     */
    public static function serverError(Response $response, string $message = 'Error interno del servidor'): Response
    {
        return self::error($response, $message, 500);
    }
}

