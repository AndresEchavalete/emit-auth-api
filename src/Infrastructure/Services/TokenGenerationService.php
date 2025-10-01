<?php

declare(strict_types=1);

namespace SlimSeed\Infrastructure\Services;

use SlimSeed\Domain\Services\TokenGenerationServiceInterface;
use SlimSeed\Domain\Repositories\TokenRepositoryInterface;
use SlimSeed\Domain\Entities\Token;
use SlimSeed\Infrastructure\Persistence\Doctrine\TokenEntity;
use Psr\Log\LoggerInterface;

class TokenGenerationService implements TokenGenerationServiceInterface
{
    public function __construct(
        private TokenRepositoryInterface $tokenRepository,
        private LoggerInterface $logger
    ) {
    }

    public function generateToken(
        string $clientName,
        int $expiresInDays = 30,
        string $createdBy = 'system',
        ?string $notes = null
    ): Token {
        $this->validateTokenParameters($clientName, $expiresInDays);

        // Generar UUID v4
        $token = $this->generateUUID();

        // Verificar que el token no exista (muy improbable con UUID)
        while ($this->tokenRepository->findByToken($token) !== null) {
            $token = $this->generateUUID();
        }

        // Crear entidad del token
        $tokenEntity = new TokenEntity();
        $tokenEntity->setToken($token);
        $tokenEntity->setClientName($clientName);
        $tokenEntity->setCreatedAt(new \DateTime());
        $tokenEntity->setExpiresAt(new \DateTime("+{$expiresInDays} days"));
        $tokenEntity->setIsActive(true);
        $tokenEntity->setCreatedBy($createdBy);
        $tokenEntity->setNotes($notes);

        // Guardar en la base de datos
        $this->tokenRepository->save($tokenEntity);

        $this->logger->info('Token CLI generado', [
            'token' => $token,
            'client_name' => $clientName,
            'expires_in_days' => $expiresInDays,
            'created_by' => $createdBy
        ]);

        // Convertir a entidad de dominio
        return new Token(
            token: $token,
            clientName: $clientName,
            createdAt: $tokenEntity->getCreatedAt(),
            expiresAt: $tokenEntity->getExpiresAt(),
            isActive: $tokenEntity->isActive(),
            createdBy: $createdBy,
            notes: $notes
        );
    }

    public function validateTokenParameters(string $clientName, int $expiresInDays): bool
    {
        if (empty(trim($clientName))) {
            throw new \InvalidArgumentException('El nombre del cliente no puede estar vacío');
        }

        if (strlen($clientName) > 255) {
            throw new \InvalidArgumentException('El nombre del cliente no puede exceder 255 caracteres');
        }

        if ($expiresInDays < 1) {
            throw new \InvalidArgumentException('Los días de expiración deben ser al menos 1');
        }

        if ($expiresInDays > 365) {
            throw new \InvalidArgumentException('Los días de expiración no pueden exceder 365');
        }

        return true;
    }

    /**
     * Genera un UUID v4
     */
    private function generateUUID(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
}
