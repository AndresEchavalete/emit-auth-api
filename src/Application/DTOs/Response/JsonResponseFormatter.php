<?php

namespace SlimSeed\Application\DTOs\Response;

/**
 * Formateador JSON simple para respuestas
 * Convierte ApiResponse a JSON
 */
class JsonResponseFormatter
{
    public function format(ApiResponse $response): string
    {
        return $response->toJson();
    }

    public function getContentType(): string
    {
        return 'application/json';
    }
}
