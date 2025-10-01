<?php

declare(strict_types=1);

namespace SlimSeed\Shared\Exceptions;

use Exception;

/**
 * Excepción de recurso no encontrado
 * Se lanza cuando un recurso solicitado no existe
 */
class NotFoundException extends Exception
{
    public function __construct(string $message = 'Recurso no encontrado', int $code = 404, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

