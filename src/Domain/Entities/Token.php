<?php

declare(strict_types=1);

namespace SlimSeed\Domain\Entities;

use DateTime;

class Token
{
    private string $token;
    private string $clientName;
    private DateTime $createdAt;
    private DateTime $expiresAt;
    private bool $isActive;
    private string $createdBy;
    private ?string $notes;

    public function __construct(
        string $token,
        string $clientName,
        DateTime $createdAt,
        DateTime $expiresAt,
        bool $isActive = true,
        string $createdBy = 'system',
        ?string $notes = null
    ) {
        $this->token = $token;
        $this->clientName = $clientName;
        $this->createdAt = $createdAt;
        $this->expiresAt = $expiresAt;
        $this->isActive = $isActive;
        $this->createdBy = $createdBy;
        $this->notes = $notes;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function getClientName(): string
    {
        return $this->clientName;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getExpiresAt(): DateTime
    {
        return $this->expiresAt;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function getCreatedBy(): string
    {
        return $this->createdBy;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function isExpired(): bool
    {
        return new DateTime() > $this->expiresAt;
    }

    public function isActive(): bool
    {
        return $this->isActive && !$this->isExpired();
    }
}
