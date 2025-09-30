<?php

declare(strict_types=1);

namespace SlimSeed\Domain\Services;

use SlimSeed\Domain\Entities\Token;

interface TokenGenerationServiceInterface
{
    /**
     * Genera un nuevo token CLI
     *
     * @param string $clientName Nombre del cliente
     * @param int $expiresInDays Días de expiración
     * @param string $createdBy Usuario que crea el token
     * @param string|null $notes Notas adicionales
     * @return Token Token generado
     * @throws \InvalidArgumentException Si los parámetros son inválidos
     */
    public function generateToken(
        string $clientName,
        int $expiresInDays = 30,
        string $createdBy = 'system',
        ?string $notes = null
    ): Token;

    /**
     * Valida los parámetros de generación de token
     *
     * @param string $clientName Nombre del cliente
     * @param int $expiresInDays Días de expiración
     * @return bool True si los parámetros son válidos
     */
    public function validateTokenParameters(string $clientName, int $expiresInDays): bool;
}
