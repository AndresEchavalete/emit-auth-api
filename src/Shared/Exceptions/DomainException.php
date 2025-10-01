<?php

declare(strict_types=1);

namespace SlimSeed\Shared\Exceptions;

use Exception;

/**
 * Excepción base de dominio
 * Todas las excepciones del dominio deben heredar de esta clase
 */
class DomainException extends Exception
{
    public function __construct(string $message = 'Error de dominio', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

