<?php

namespace SlimSeed\Application\UseCases;

use SlimSeed\Domain\Entities\User;
use SlimSeed\Domain\Repositories\UserRepositoryInterface;
use SlimSeed\Domain\Services\JwtServiceInterface;
use SlimSeed\Domain\Services\EmailServiceInterface;
use SlimSeed\Domain\Services\ValidationServiceInterface;
use SlimSeed\Domain\Services\TokenStorageServiceInterface;
use SlimSeed\Domain\Services\AuthService;
use SlimSeed\Domain\Services\PasswordService;
use SlimSeed\Domain\Services\AuthLoggingService;
use SlimSeed\Application\DTOs\User\UserDTO;

/**
 * Caso de uso para autenticación
 * Maneja login, registro, verificación de email y recuperación de contraseña
 */
class AuthUseCase
{
    private UserRepositoryInterface $userRepository;
    private JwtServiceInterface $jwtService;
    private EmailServiceInterface $emailService;
    private ValidationServiceInterface $validationService;
    private TokenStorageServiceInterface $tokenStorageService;
    private AuthService $authService;
    private PasswordService $passwordService;
    private AuthLoggingService $authLoggingService;

    public function __construct(
        UserRepositoryInterface $userRepository,
        JwtServiceInterface $jwtService,
        EmailServiceInterface $emailService,
        ValidationServiceInterface $validationService,
        TokenStorageServiceInterface $tokenStorageService,
        AuthService $authService,
        PasswordService $passwordService,
        AuthLoggingService $authLoggingService
    ) {
        $this->userRepository = $userRepository;
        $this->jwtService = $jwtService;
        $this->emailService = $emailService;
        $this->validationService = $validationService;
        $this->tokenStorageService = $tokenStorageService;
        $this->authService = $authService;
        $this->passwordService = $passwordService;
        $this->authLoggingService = $authLoggingService;
    }

    /**
     * Autentica un usuario
     */
    public function login(string $email, string $password): array
    {
        $user = $this->authService->validateCredentials($email, $password);
        
        if (!$user) {
            throw new \InvalidArgumentException('Credenciales inválidas');
        }

        $tokens = $this->jwtService->generateTokens($user->getId());
        
        // Guardar refresh token en Redis
        $this->tokenStorageService->storeRefreshToken(
            $user->getId(),
            $tokens['refresh_token'],
            (int)$_ENV['JWT_REFRESH_TOKEN_TTL']
        );

        return [
            'user' => new UserDTO(
                id: $user->getId(),
                email: $user->getEmail(),
                name: $user->getName(),
                isActive: $user->isActive(),
                createdAt: $user->getCreatedAt(),
                updatedAt: $user->getUpdatedAt()
            ),
            'access_token' => $tokens['access_token'],
            'refresh_token' => $tokens['refresh_token'],
            'expires_in' => (int)$_ENV['JWT_ACCESS_TOKEN_TTL']
        ];
    }

    /**
     * Registra un nuevo usuario
     */
    public function register(string $name, string $email, string $password): array
    {
        try {
            // Validar contraseña usando reglas de negocio
            if (!$this->passwordService->isValidPassword($password)) {
                throw new \InvalidArgumentException($this->passwordService->getPasswordValidationMessage());
            }

            if (!$this->passwordService->isValidEmail($email)) {
                throw new \InvalidArgumentException('Email inválido');
            }

            if (!$this->passwordService->isValidName($name)) {
                throw new \InvalidArgumentException('Nombre inválido');
            }

            $user = $this->authService->createUserWithVerification($name, $email, $password);

            // Enviar email de verificación
            $this->emailService->sendVerificationEmail($user->getEmail(), $user->getVerificationToken());

            // Log del registro exitoso
            $this->authLoggingService->logRegistration($email, $name, true);

            //var_dump($user);
            //die();
            return [
                'message' => 'Usuario registrado exitosamente. Por favor verifica tu email.',
                'user' => new UserDTO(
                    id: $user->getId(),
                    email: $user->getEmail(),
                    name: $user->getName(),
                    isActive: $user->isActive(),
                    createdAt: $user->getCreatedAt(),
                    updatedAt: $user->getUpdatedAt()
                )
            ];
        } catch (\Exception $e) {
            // Log del error de registro
            $this->authLoggingService->logRegistration($email, $name, false, $e->getMessage());
            throw $e;
        }
    }

    /**
     * Refresca un token de acceso
     */
    public function refreshToken(string $refreshToken): array
    {
        $payload = $this->jwtService->validateToken($refreshToken);
        
        if (!$payload || $payload['type'] !== 'refresh') {
            throw new \InvalidArgumentException('Token de refresh inválido');
        }

        $userId = $payload['user_id'];
        $storedToken = $this->tokenStorageService->getRefreshToken($userId);
        
        if (!$storedToken || $storedToken !== $refreshToken) {
            throw new \InvalidArgumentException('Token de refresh inválido');
        }

        $user = $this->userRepository->findById($userId);
        if (!$user) {
            throw new \InvalidArgumentException('Usuario no encontrado');
        }

        $tokens = $this->jwtService->generateTokens($user->getId());
        
        // Actualizar refresh token en Redis
        $this->tokenStorageService->storeRefreshToken(
            $userId,
            $tokens['refresh_token'],
            (int)$_ENV['JWT_REFRESH_TOKEN_TTL']
        );

        return [
            'access_token' => $tokens['access_token'],
            'refresh_token' => $tokens['refresh_token'],
            'expires_in' => (int)$_ENV['JWT_ACCESS_TOKEN_TTL']
        ];
    }

    /**
     * Cierra sesión de un usuario
     */
    public function logout(string $token): void
    {
        $payload = $this->jwtService->validateToken($token);
        
        if ($payload && isset($payload['user_id'])) {
            $this->tokenStorageService->removeRefreshToken($payload['user_id']);
        }
    }

    /**
     * Obtiene información del usuario desde el token
     */
    public function getCurrentUser(string $token): UserDTO
    {
        $payload = $this->jwtService->validateToken($token);
        
        if (!$payload || $payload['type'] !== 'access') {
            throw new \InvalidArgumentException('Token inválido');
        }

        $user = $this->userRepository->findById($payload['user_id']);
        if (!$user) {
            throw new \InvalidArgumentException('Usuario no encontrado');
        }

        return new UserDTO(
            id: $user->getId(),
            email: $user->getEmail(),
            name: $user->getName(),
            isActive: $user->isActive(),
            createdAt: $user->getCreatedAt(),
            updatedAt: $user->getUpdatedAt()
        );
    }

    /**
     * Verifica el email de un usuario
     */
    public function verifyEmail(string $token): void
    {
        // Necesitamos implementar findByVerificationToken en el repositorio
        $user = $this->findUserByVerificationToken($token);
        
        if (!$user) {
            throw new \InvalidArgumentException('Token de verificación inválido');
        }

        $this->authService->verifyUserEmail($user, $token);
    }

    /**
     * Reenvía email de verificación
     */
    public function resendVerificationEmail(string $email): void
    {
        $user = $this->userRepository->findByEmail($email);
        
        if (!$user) {
            throw new \InvalidArgumentException('Usuario no encontrado');
        }

        $this->authService->resendVerificationToken($user);

        $this->emailService->sendVerificationEmail($user->getEmail(), $user->getVerificationToken());
    }

    /**
     * Inicia proceso de recuperación de contraseña
     */
    public function forgotPassword(string $email): void
    {
        $user = $this->userRepository->findByEmail($email);
        
        if (!$user) {
            // No revelar si el usuario existe o no
            return;
        }

        $this->authService->initiatePasswordReset($user);

        $this->emailService->sendPasswordResetEmail($user->getEmail(), $user->getPasswordResetToken());
    }

    /**
     * Resetea la contraseña de un usuario
     */
    public function resetPassword(string $token, string $newPassword): void
    {
        // Validar nueva contraseña
        if (!$this->passwordService->isValidPassword($newPassword)) {
            throw new \InvalidArgumentException($this->passwordService->getPasswordValidationMessage());
        }

        $user = $this->findUserByPasswordResetToken($token);
        
        if (!$user) {
            throw new \InvalidArgumentException('Token de reset inválido o expirado');
        }

        $this->authService->resetUserPassword($user, $token, $newPassword);
    }

    /**
     * Valida datos de login
     */
    public function validateLoginData(array $data): bool
    {
        return $this->validationService->validateLogin($data);
    }

    /**
     * Valida datos de registro
     */
    public function validateRegistrationData(array $data): bool
    {
        return $this->validationService->validateRegistration($data);
    }

    /**
     * Valida datos de reset de contraseña
     */
    public function validatePasswordResetData(array $data): bool
    {
        return $this->validationService->validatePasswordReset($data);
    }

    /**
     * Busca usuario por token de verificación
     * TODO: Implementar en el repositorio
     */
    private function findUserByVerificationToken(string $token): ?User
    {
        // Por ahora, buscar por email (temporal)
        // En una implementación real, necesitarías findByVerificationToken en el repositorio
        $users = $this->userRepository->findAll();
        foreach ($users as $user) {
            if ($user->getVerificationToken() === $token) {
                return $user;
            }
        }
        return null;
    }

    /**
     * Busca usuario por token de reset de contraseña
     * TODO: Implementar en el repositorio
     */
    private function findUserByPasswordResetToken(string $token): ?User
    {
        // Por ahora, buscar por email (temporal)
        // En una implementación real, necesitarías findByPasswordResetToken en el repositorio
        $users = $this->userRepository->findAll();
        foreach ($users as $user) {
            if ($user->getPasswordResetToken() === $token) {
                return $user;
            }
        }
        return null;
    }
}
