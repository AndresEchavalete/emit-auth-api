<?php

namespace SlimSeed\Infrastructure\Services\Auth;

use SlimSeed\Domain\Services\ValidationServiceInterface;
use Respect\Validation\Validator as v;

/**
 * Servicio de validación usando Respect/Validation
 * Implementa el puerto ValidationServiceInterface
 */
class ValidationService implements ValidationServiceInterface
{
    public function validateLogin(array $data): bool
    {
        try {
            v::key('email', v::email())
              ->key('password', v::stringType()->notEmpty())
              ->assert($data);
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function validateRegistration(array $data): bool
    {
        try {
            v::key('name', v::stringType()->notEmpty()->length(2, 100))
              ->key('email', v::email())
              ->key('password', v::stringType()->notEmpty()->length(8, 100))
              ->assert($data);
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function validatePasswordReset(array $data): bool
    {
        try {
            v::key('token', v::stringType()->notEmpty())
              ->key('password', v::stringType()->notEmpty()->length(8, 100))
              ->assert($data);
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
