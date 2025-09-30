<?php

namespace SlimSeed\Domain\Services;

/**
 * Puerto para almacenamiento de tokens
 * Define el contrato para almacenar y recuperar tokens de refresh
 */
interface TokenStorageServiceInterface
{
    /**
     * Almacena un token de refresh
     */
    public function storeRefreshToken(int $userId, string $token, int $ttl): void;

    /**
     * Obtiene un token de refresh
     */
    public function getRefreshToken(int $userId): ?string;

    /**
     * Elimina un token de refresh
     */
    public function removeRefreshToken(int $userId): void;
}
