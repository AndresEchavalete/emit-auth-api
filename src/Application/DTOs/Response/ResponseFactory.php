<?php

namespace SlimSeed\Application\DTOs\Response;

/**
 * Factory Pattern para crear respuestas comunes
 * Centraliza la creación de respuestas estándar
 */
class ResponseFactory
{
    public static function success(mixed $data = null, string $message = 'Success'): ApiResponse
    {
        return new ApiResponse(true, $message, $data, 200, [], ['timestamp' => time()]);
    }

    public static function created(mixed $data = null, string $message = 'Resource created successfully'): ApiResponse
    {
        return new ApiResponse(true, $message, $data, 201, [], ['timestamp' => time()]);
    }

    public static function updated(mixed $data = null, string $message = 'Resource updated successfully'): ApiResponse
    {
        return new ApiResponse(true, $message, $data, 200, [], ['timestamp' => time()]);
    }

    public static function deleted(string $message = 'Resource deleted successfully'): ApiResponse
    {
        return new ApiResponse(true, $message, null, 200, [], ['timestamp' => time()]);
    }

    public static function error(string $message, int $statusCode = 400, mixed $data = null): ApiResponse
    {
        return new ApiResponse(false, $message, $data, $statusCode, [], ['timestamp' => time()]);
    }

    public static function validationError(array $errors, string $message = 'Validation failed'): ApiResponse
    {
        return new ApiResponse(false, $message, null, 422, $errors, ['timestamp' => time()]);
    }

    public static function notFound(string $resource = 'Resource'): ApiResponse
    {
        return new ApiResponse(false, "$resource not found", null, 404, [], ['timestamp' => time()]);
    }

    public static function unauthorized(string $message = 'Unauthorized'): ApiResponse
    {
        return new ApiResponse(false, $message, null, 401, [], ['timestamp' => time()]);
    }

    public static function forbidden(string $message = 'Forbidden'): ApiResponse
    {
        return new ApiResponse(false, $message, null, 403, [], ['timestamp' => time()]);
    }

    public static function serverError(string $message = 'Internal server error'): ApiResponse
    {
        return new ApiResponse(false, $message, null, 500, [], ['timestamp' => time()]);
    }

    public static function tooManyRequests(string $message = 'Too many requests'): ApiResponse
    {
        return new ApiResponse(false, $message, null, 429, [], ['timestamp' => time()]);
    }

    public static function paginated(array $data, int $page, int $perPage, int $total, string $message = 'Success'): ApiResponse
    {
        return new ApiResponse(
            true,
            $message,
            $data,
            200,
            [],
            [
                'timestamp' => time(),
                'pagination' => [
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'total_pages' => ceil($total / $perPage)
                ]
            ]
        );
    }
}
