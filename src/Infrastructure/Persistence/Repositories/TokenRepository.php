<?php

namespace SlimSeed\Infrastructure\Persistence\Repositories;

use Doctrine\ORM\EntityManagerInterface;
use SlimSeed\Domain\Repositories\TokenRepositoryInterface;
use SlimSeed\Infrastructure\Persistence\Doctrine\TokenEntity;

/**
 * Implementación del repositorio de tokens usando Doctrine
 */
class TokenRepository implements TokenRepositoryInterface
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function findByToken(string $token): ?TokenEntity
    {
        return $this->entityManager
            ->getRepository(TokenEntity::class)
            ->findOneBy(['token' => $token]);
    }

    public function findActiveByClient(string $clientName): array
    {
        return $this->entityManager
            ->getRepository(TokenEntity::class)
            ->createQueryBuilder('t')
            ->where('t.clientName = :clientName')
            ->andWhere('t.isActive = :isActive')
            ->andWhere('(t.expiresAt IS NULL OR t.expiresAt > :now)')
            ->setParameter('clientName', $clientName)
            ->setParameter('isActive', true)
            ->setParameter('now', new \DateTime())
            ->getQuery()
            ->getResult();
    }

    public function findAllActive(): array
    {
        return $this->entityManager
            ->getRepository(TokenEntity::class)
            ->createQueryBuilder('t')
            ->where('t.isActive = :isActive')
            ->andWhere('(t.expiresAt IS NULL OR t.expiresAt > :now)')
            ->setParameter('isActive', true)
            ->setParameter('now', new \DateTime())
            ->getQuery()
            ->getResult();
    }

    public function save(TokenEntity $token): void
    {
        $this->entityManager->persist($token);
        $this->entityManager->flush();
    }

    public function update(TokenEntity $token): void
    {
        $this->entityManager->flush();
    }

    public function delete(TokenEntity $token): void
    {
        $this->entityManager->remove($token);
        $this->entityManager->flush();
    }

    public function findExpired(): array
    {
        return $this->entityManager
            ->getRepository(TokenEntity::class)
            ->createQueryBuilder('t')
            ->where('t.expiresAt IS NOT NULL')
            ->andWhere('t.expiresAt < :now')
            ->setParameter('now', new \DateTime())
            ->getQuery()
            ->getResult();
    }

    public function findByDateRange(\DateTime $from, \DateTime $to): array
    {
        return $this->entityManager
            ->getRepository(TokenEntity::class)
            ->createQueryBuilder('t')
            ->where('t.createdAt BETWEEN :from AND :to')
            ->setParameter('from', $from)
            ->setParameter('to', $to)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
