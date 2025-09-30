<?php

namespace SlimSeed\Application\DTOs\Response;

/**
 * Value Object para respuestas de API
 * Implementa el patrón Value Object - inmutable y autocontenido
 */
class ApiResponse
{
    private bool $success;
    private string $message;
    private mixed $data;
    private int $statusCode;
    private array $errors;
    private array $meta;

    public function __construct(
        bool $success,
        string $message,
        mixed $data = null,
        int $statusCode = 200,
        array $errors = [],
        array $meta = []
    ) {
        $this->success = $success;
        $this->message = $message;
        $this->data = $data;
        $this->statusCode = $statusCode;
        $this->errors = $errors;
        $this->meta = $meta;
    }

    // Getters (Value Object es inmutable)
    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getData(): mixed
    {
        return $this->data;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getMeta(): array
    {
        return $this->meta;
    }

    // Método para serialización
    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'data' => $this->data,
            'status_code' => $this->statusCode,
            'errors' => $this->errors,
            'meta' => $this->meta
        ];
    }

    // Método para JSON
    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT);
    }
}
