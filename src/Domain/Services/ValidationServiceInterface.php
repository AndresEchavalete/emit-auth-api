<?php

namespace SlimSeed\Domain\Services;

/**
 * Puerto para servicio de validación
 * Define el contrato para validación de datos de autenticación
 */
interface ValidationServiceInterface
{
    /**
     * Valida datos de login
     */
    public function validateLogin(array $data): bool;

    /**
     * Valida datos de registro
     */
    public function validateRegistration(array $data): bool;

    /**
     * Valida datos de recuperación de contraseña
     */
    public function validatePasswordReset(array $data): bool;
}
