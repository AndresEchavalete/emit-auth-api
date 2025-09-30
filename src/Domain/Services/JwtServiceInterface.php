<?php

namespace SlimSeed\Domain\Services;

/**
 * Puerto para servicio de JWT
 * Define el contrato para generación y validación de tokens JWT
 */
interface JwtServiceInterface
{
    /**
     * Genera tokens de acceso y refresh para un usuario
     */
    public function generateTokens(int $userId): array;

    /**
     * Valida un token JWT
     */
    public function validateToken(string $token): ?array;

    /**
     * Genera un token de acceso
     */
    public function generateAccessToken(int $userId): string;
}
