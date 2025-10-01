<?php

declare(strict_types=1);

namespace SlimSeed\Shared\Exceptions;

use Exception;

/**
 * Excepción de no autorización
 * Se lanza cuando un usuario no está autorizado para realizar una acción
 */
class UnauthorizedException extends Exception
{
    public function __construct(string $message = 'No autorizado', int $code = 401, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

