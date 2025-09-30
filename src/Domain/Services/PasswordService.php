<?php

namespace SlimSeed\Domain\Services;

/**
 * Servicio de dominio para manejo de contraseñas
 * Contiene reglas de negocio para validación de contraseñas
 */
class PasswordService
{
    private const MIN_LENGTH = 8;
    private const MAX_LENGTH = 100;

    /**
     * Valida si una contraseña cumple con las reglas de negocio
     */
    public function isValidPassword(string $password): bool
    {
        if (strlen($password) < self::MIN_LENGTH || strlen($password) > self::MAX_LENGTH) {
            return false;
        }

        // Verificar que tenga al menos una letra mayúscula
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }

        // Verificar que tenga al menos una letra minúscula
        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }

        // Verificar que tenga al menos un número
        if (!preg_match('/[0-9]/', $password)) {
            return false;
        }

        return true;
    }

    /**
     * Obtiene el mensaje de error para contraseña inválida
     */
    public function getPasswordValidationMessage(): string
    {
        return sprintf(
            'La contraseña debe tener entre %d y %d caracteres, incluir al menos una letra mayúscula, una minúscula y un número',
            self::MIN_LENGTH,
            self::MAX_LENGTH
        );
    }

    /**
     * Valida si un email tiene formato válido
     */
    public function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valida si un nombre es válido
     */
    public function isValidName(string $name): bool
    {
        $length = strlen(trim($name));
        return $length >= 2 && $length <= 100;
    }
}
