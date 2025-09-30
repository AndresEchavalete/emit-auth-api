<?php

namespace SlimSeed\Domain\Entities;

/**
 * Entidad de dominio User
 * Representa un usuario en el contexto de negocio
 * Sin dependencias de infraestructura
 */
class User
{
    private ?int $id;
    private string $email;
    private string $name;
    private string $passwordHash;
    private bool $isActive;
    private bool $isVerified;
    private ?string $verificationToken;
    private ?\DateTime $emailVerifiedAt;
    private ?string $passwordResetToken;
    private ?\DateTime $passwordResetExpires;
    private \DateTime $createdAt;
    private ?\DateTime $updatedAt;

    public function __construct(
        string $email,
        string $name,
        string $password,
        ?int $id = null,
        bool $isActive = true,
        bool $isVerified = false,
        ?string $verificationToken = null,
        ?\DateTime $emailVerifiedAt = null,
        ?string $passwordResetToken = null,
        ?\DateTime $passwordResetExpires = null,
        ?\DateTime $createdAt = null,
        ?\DateTime $updatedAt = null
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->name = $name;
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $this->isActive = $isActive;
        $this->isVerified = $isVerified;
        $this->verificationToken = $verificationToken;
        $this->emailVerifiedAt = $emailVerifiedAt;
        $this->passwordResetToken = $passwordResetToken;
        $this->passwordResetExpires = $passwordResetExpires;
        $this->createdAt = $createdAt ?? new \DateTime();
        $this->updatedAt = $updatedAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function getVerificationToken(): ?string
    {
        return $this->verificationToken;
    }

    public function getEmailVerifiedAt(): ?\DateTime
    {
        return $this->emailVerifiedAt;
    }

    public function getPasswordResetToken(): ?string
    {
        return $this->passwordResetToken;
    }

    public function getPasswordResetExpires(): ?\DateTime
    {
        return $this->passwordResetExpires;
    }

    public function updateName(string $name): void
    {
        $this->name = $name;
        $this->updatedAt = new \DateTime();
    }

    public function deactivate(): void
    {
        $this->isActive = false;
        $this->updatedAt = new \DateTime();
    }

    public function activate(): void
    {
        $this->isActive = true;
        $this->updatedAt = new \DateTime();
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    public function generateVerificationToken(): void
    {
        $this->verificationToken = bin2hex(random_bytes(32));
        $this->updatedAt = new \DateTime();
    }

    public function verifyEmail(): void
    {
        $this->isVerified = true;
        $this->verificationToken = null;
        $this->emailVerifiedAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    public function generatePasswordResetToken(): void
    {
        $this->passwordResetToken = bin2hex(random_bytes(32));
        $this->passwordResetExpires = new \DateTime('+1 hour');
        $this->updatedAt = new \DateTime();
    }

    public function resetPassword(string $newPassword): void
    {
        $this->passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->passwordResetToken = null;
        $this->passwordResetExpires = null;
        $this->updatedAt = new \DateTime();
    }

    public function isPasswordResetTokenValid(): bool
    {
        return $this->passwordResetToken !== null 
            && $this->passwordResetExpires !== null 
            && $this->passwordResetExpires > new \DateTime();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
            'isActive' => $this->isActive,
            'isVerified' => $this->isVerified,
            'emailVerifiedAt' => $this->emailVerifiedAt?->format('Y-m-d H:i:s'),
            'createdAt' => $this->createdAt->format('Y-m-d H:i:s'),
            'updatedAt' => $this->updatedAt?->format('Y-m-d H:i:s')
        ];
    }

    /**
     * Método estático para crear desde datos de persistencia
     * Útil para mappers y repositorios
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'],
            name: $data['name'],
            password: '', // No se necesita la contraseña para reconstruir
            id: $data['id'] ?? null,
            isActive: $data['isActive'] ?? true,
            isVerified: $data['isVerified'] ?? false,
            verificationToken: $data['verificationToken'] ?? null,
            emailVerifiedAt: isset($data['emailVerifiedAt']) ? new \DateTime($data['emailVerifiedAt']) : null,
            passwordResetToken: $data['passwordResetToken'] ?? null,
            passwordResetExpires: isset($data['passwordResetExpires']) ? new \DateTime($data['passwordResetExpires']) : null,
            createdAt: isset($data['createdAt']) ? new \DateTime($data['createdAt']) : null,
            updatedAt: isset($data['updatedAt']) ? new \DateTime($data['updatedAt']) : null
        );
    }

    // Métodos setter para campos de autenticación
    public function setIsVerified(bool $isVerified): void
    {
        $this->isVerified = $isVerified;
    }

    public function setVerificationToken(?string $verificationToken): void
    {
        $this->verificationToken = $verificationToken;
    }

    public function setEmailVerifiedAt(?\DateTime $emailVerifiedAt): void
    {
        $this->emailVerifiedAt = $emailVerifiedAt;
    }

    public function setPasswordResetToken(?string $passwordResetToken): void
    {
        $this->passwordResetToken = $passwordResetToken;
    }

    public function setPasswordResetExpires(?\DateTime $passwordResetExpires): void
    {
        $this->passwordResetExpires = $passwordResetExpires;
    }
}