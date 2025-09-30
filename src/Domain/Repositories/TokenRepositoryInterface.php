<?php

namespace SlimSeed\Domain\Repositories;

use SlimSeed\Infrastructure\Persistence\Doctrine\TokenEntity;

/**
 * Interfaz del repositorio de tokens
 * Define el contrato para el manejo de tokens del CLI
 */
interface TokenRepositoryInterface
{
    /**
     * Busca un token por su valor
     */
    public function findByToken(string $token): ?TokenEntity;

    /**
     * Busca tokens activos por cliente
     */
    public function findActiveByClient(string $clientName): array;

    /**
     * Busca todos los tokens activos
     */
    public function findAllActive(): array;

    /**
     * Guarda un token
     */
    public function save(TokenEntity $token): void;

    /**
     * Actualiza un token
     */
    public function update(TokenEntity $token): void;

    /**
     * Elimina un token
     */
    public function delete(TokenEntity $token): void;

    /**
     * Busca tokens expirados
     */
    public function findExpired(): array;

    /**
     * Busca tokens por rango de fechas
     */
    public function findByDateRange(\DateTime $from, \DateTime $to): array;
}
