<?php

declare(strict_types=1);

namespace SlimSeed\Shared\Exceptions;

use Exception;

/**
 * Excepción de validación
 * Se lanza cuando los datos no cumplen con las reglas de validación
 */
class ValidationException extends Exception
{
    private array $errors;

    public function __construct(string $message = 'Error de validación', array $errors = [], int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function toArray(): array
    {
        return [
            'message' => $this->getMessage(),
            'errors' => $this->errors,
            'code' => $this->getCode()
        ];
    }
}

