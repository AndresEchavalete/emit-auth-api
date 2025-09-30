<?php

namespace SlimSeed\Infrastructure\Persistence\Repositories;

use Doctrine\ORM\EntityManagerInterface;
use SlimSeed\Domain\Repositories\AccessLogRepositoryInterface;
use SlimSeed\Infrastructure\Persistence\Doctrine\AccessLogEntity;

/**
 * Implementación del repositorio de logs de acceso usando Doctrine
 */
class AccessLogRepository implements AccessLogRepositoryInterface
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function save(AccessLogEntity $accessLog): void
    {
        $this->entityManager->persist($accessLog);
        $this->entityManager->flush();
    }

    public function findByToken(string $token): array
    {
        return $this->entityManager
            ->getRepository(AccessLogEntity::class)
            ->createQueryBuilder('al')
            ->where('al.token = :token')
            ->setParameter('token', $token)
            ->orderBy('al.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByDateRange(\DateTime $from, \DateTime $to): array
    {
        return $this->entityManager
            ->getRepository(AccessLogEntity::class)
            ->createQueryBuilder('al')
            ->where('al.createdAt BETWEEN :from AND :to')
            ->setParameter('from', $from)
            ->setParameter('to', $to)
            ->orderBy('al.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByIpAddress(string $ipAddress): array
    {
        return $this->entityManager
            ->getRepository(AccessLogEntity::class)
            ->createQueryBuilder('al')
            ->where('al.ipAddress = :ipAddress')
            ->setParameter('ipAddress', $ipAddress)
            ->orderBy('al.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAuthorized(): array
    {
        return $this->entityManager
            ->getRepository(AccessLogEntity::class)
            ->createQueryBuilder('al')
            ->where('al.authorized = :authorized')
            ->setParameter('authorized', true)
            ->orderBy('al.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findUnauthorized(): array
    {
        return $this->entityManager
            ->getRepository(AccessLogEntity::class)
            ->createQueryBuilder('al')
            ->where('al.authorized = :authorized')
            ->setParameter('authorized', false)
            ->orderBy('al.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function countByToken(string $token): int
    {
        return $this->entityManager
            ->getRepository(AccessLogEntity::class)
            ->createQueryBuilder('al')
            ->select('COUNT(al.id)')
            ->where('al.token = :token')
            ->setParameter('token', $token)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countByIpInPeriod(string $ipAddress, \DateTime $from, \DateTime $to): int
    {
        return $this->entityManager
            ->getRepository(AccessLogEntity::class)
            ->createQueryBuilder('al')
            ->select('COUNT(al.id)')
            ->where('al.ipAddress = :ipAddress')
            ->andWhere('al.createdAt BETWEEN :from AND :to')
            ->setParameter('ipAddress', $ipAddress)
            ->setParameter('from', $from)
            ->setParameter('to', $to)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getAccessStatistics(\DateTime $from, \DateTime $to): array
    {
        $qb = $this->entityManager
            ->getRepository(AccessLogEntity::class)
            ->createQueryBuilder('al');

        $stats = $qb
            ->select([
                'COUNT(al.id) as total_requests',
                'SUM(CASE WHEN al.authorized = true THEN 1 ELSE 0 END) as authorized_requests',
                'SUM(CASE WHEN al.authorized = false THEN 1 ELSE 0 END) as unauthorized_requests'
            ])
            ->where('al.createdAt BETWEEN :from AND :to')
            ->setParameter('from', $from)
            ->setParameter('to', $to)
            ->getQuery()
            ->getSingleResult();

        return [
            'total_requests' => (int) $stats['total_requests'],
            'authorized_requests' => (int) $stats['authorized_requests'],
            'unauthorized_requests' => (int) $stats['unauthorized_requests'],
            'success_rate' => $stats['total_requests'] > 0 
                ? round(($stats['authorized_requests'] / $stats['total_requests']) * 100, 2)
                : 0
        ];
    }
}
