<?php

namespace SlimSeed\Domain\Services;

/**
 * Puerto para servicio de email
 * Define el contrato para envío de emails de verificación y recuperación
 */
interface EmailServiceInterface
{
    /**
     * Envía email de verificación
     */
    public function sendVerificationEmail(string $email, string $token): void;

    /**
     * Envía email de recuperación de contraseña
     */
    public function sendPasswordResetEmail(string $email, string $token): void;
}
