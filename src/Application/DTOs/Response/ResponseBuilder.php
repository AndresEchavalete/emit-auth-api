<?php

namespace SlimSeed\Application\DTOs\Response;

/**
 * Builder Pattern para construir respuestas de API
 * Permite construcción fluida y flexible de respuestas
 */
class ResponseBuilder
{
    private bool $success = false;
    private string $message = '';
    private mixed $data = null;
    private int $statusCode = 200;
    private array $errors = [];
    private array $meta = [];

    public function success(): self
    {
        $this->success = true;
        return $this;
    }

    public function error(): self
    {
        $this->success = false;
        return $this;
    }

    public function message(string $message): self
    {
        $this->message = $message;
        return $this;
    }

    public function data(mixed $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function statusCode(int $code): self
    {
        $this->statusCode = $code;
        return $this;
    }

    public function errors(array $errors): self
    {
        $this->errors = $errors;
        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function meta(array $meta): self
    {
        $this->meta = $meta;
        return $this;
    }

    public function addMeta(string $key, mixed $value): self
    {
        $this->meta[$key] = $value;
        return $this;
    }

    public function pagination(int $page, int $perPage, int $total): self
    {
        $this->meta['pagination'] = [
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => ceil($total / $perPage)
        ];
        return $this;
    }

    public function timestamp(): self
    {
        $this->meta['timestamp'] = time();
        return $this;
    }

    public function build(): ApiResponse
    {
        return new ApiResponse(
            $this->success,
            $this->message,
            $this->data,
            $this->statusCode,
            $this->errors,
            $this->meta
        );
    }
}
