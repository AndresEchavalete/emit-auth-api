<?php

namespace SlimSeed\Domain\Services;

use SlimSeed\Domain\Entities\User;
use SlimSeed\Domain\Repositories\UserRepositoryInterface;

/**
 * Servicio de dominio para autenticación
 * Contiene la lógica de negocio para autenticación sin dependencias de infraestructura
 */
class AuthService
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Valida las credenciales de un usuario
     */
    public function validateCredentials(string $email, string $password): ?User
    {
        $user = $this->userRepository->findByEmail($email);
        
        if (!$user || !$user->verifyPassword($password)) {
            return null;
        }

        if (!$user->isActive()) {
            return null;
        }

        if (!$user->isVerified()) {
            return null;
        }

        return $user;
    }

    /**
     * Crea un nuevo usuario con verificación pendiente
     */
    public function createUserWithVerification(string $name, string $email, string $password): User
    {
        if ($this->userRepository->findByEmail($email)) {
            throw new \InvalidArgumentException('El usuario ya existe');
        }

        $user = new User($email, $name, $password);
        $user->generateVerificationToken();
        
        $this->userRepository->save($user);

        return $user;
    }

    /**
     * Verifica el email de un usuario
     */
    public function verifyUserEmail(User $user, string $token): void
    {
        if ($user->getVerificationToken() !== $token) {
            throw new \InvalidArgumentException('Token de verificación inválido');
        }

        $user->verifyEmail();
        $this->userRepository->save($user);
    }

    /**
     * Inicia proceso de recuperación de contraseña
     */
    public function initiatePasswordReset(User $user): void
    {
        $user->generatePasswordResetToken();
        $this->userRepository->save($user);
    }

    /**
     * Resetea la contraseña de un usuario
     */
    public function resetUserPassword(User $user, string $token, string $newPassword): void
    {
        if ($user->getPasswordResetToken() !== $token || !$user->isPasswordResetTokenValid()) {
            throw new \InvalidArgumentException('Token de reset inválido o expirado');
        }

        $user->resetPassword($newPassword);
        $this->userRepository->save($user);
    }

    /**
     * Reenvía token de verificación
     */
    public function resendVerificationToken(User $user): void
    {
        if ($user->isVerified()) {
            throw new \InvalidArgumentException('Email ya verificado');
        }

        $user->generateVerificationToken();
        $this->userRepository->save($user);
    }
}
