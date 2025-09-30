<?php

namespace SlimSeed\Domain\Repositories;

use SlimSeed\Infrastructure\Persistence\Doctrine\AccessLogEntity;

/**
 * Interfaz del repositorio de logs de acceso
 * Define el contrato para el manejo de logs de acceso
 */
interface AccessLogRepositoryInterface
{
    /**
     * Guarda un log de acceso
     */
    public function save(AccessLogEntity $accessLog): void;

    /**
     * Busca logs por token
     */
    public function findByToken(string $token): array;

    /**
     * Busca logs por rango de fechas
     */
    public function findByDateRange(\DateTime $from, \DateTime $to): array;

    /**
     * Busca logs por IP
     */
    public function findByIpAddress(string $ipAddress): array;

    /**
     * Busca logs autorizados
     */
    public function findAuthorized(): array;

    /**
     * Busca logs no autorizados
     */
    public function findUnauthorized(): array;

    /**
     * Cuenta logs por token
     */
    public function countByToken(string $token): int;

    /**
     * Cuenta logs por IP en un período
     */
    public function countByIpInPeriod(string $ipAddress, \DateTime $from, \DateTime $to): int;

    /**
     * Obtiene estadísticas de acceso
     */
    public function getAccessStatistics(\DateTime $from, \DateTime $to): array;
}
