<?php

namespace SlimSeed\Presentation\Traits;

use SlimSeed\Application\DTOs\Response\ApiResponse;
use SlimSeed\Application\DTOs\Response\ResponseBuilder;
use SlimSeed\Application\DTOs\Response\ResponseFactory;
use SlimSeed\Application\DTOs\Response\JsonResponseFormatter;
use Psr\Http\Message\ResponseInterface as Response;

/**
 * Trait para facilitar respuestas JSON en controladores
 * Implementa el patrón Template Method
 */
trait RespondsWithJson
{
    /**
     * Respuesta exitosa simple
     */
    protected function successResponse(Response $response, mixed $data = null, string $message = 'Success'): Response
    {
        $apiResponse = ResponseFactory::success($data, $message);
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta de error simple
     */
    protected function errorResponse(Response $response, string $message, int $statusCode = 400): Response
    {
        $apiResponse = ResponseFactory::error($message, $statusCode);
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta de validación
     */
    protected function validationErrorResponse(Response $response, array $errors, string $message = 'Validation failed'): Response
    {
        $apiResponse = ResponseFactory::validationError($errors, $message);
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta no encontrada
     */
    protected function notFoundResponse(Response $response, string $resource = 'Resource'): Response
    {
        $apiResponse = ResponseFactory::notFound($resource);
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta no autorizada
     */
    protected function unauthorizedResponse(Response $response, string $message = 'Unauthorized'): Response
    {
        $apiResponse = ResponseFactory::unauthorized($message);
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta prohibida
     */
    protected function forbiddenResponse(Response $response, string $message = 'Forbidden'): Response
    {
        $apiResponse = ResponseFactory::forbidden($message);
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta de servidor
     */
    protected function serverErrorResponse(Response $response, string $message = 'Internal server error'): Response
    {
        $apiResponse = ResponseFactory::serverError($message);
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta paginada
     */
    protected function paginatedResponse(
        Response $response,
        array $data,
        int $page,
        int $perPage,
        int $total,
        string $message = 'Success'
    ): Response {
        $apiResponse = ResponseFactory::paginated($data, $page, $perPage, $total, $message);
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta personalizada con builder
     */
    protected function customResponse(Response $response, callable $builder): Response
    {
        $responseBuilder = new ResponseBuilder();
        $apiResponse = $builder($responseBuilder)->build();
        return $this->jsonResponse($response, $apiResponse);
    }

    /**
     * Respuesta JSON estándar
     */
    protected function jsonResponse(Response $response, ApiResponse $apiResponse): Response
    {
        $formatter = new JsonResponseFormatter();
        $content = $formatter->format($apiResponse);
        
        $response->getBody()->write($content);
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($apiResponse->getStatusCode());
    }
}
