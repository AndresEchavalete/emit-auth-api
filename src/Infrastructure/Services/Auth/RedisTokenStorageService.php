<?php

namespace SlimSeed\Infrastructure\Services\Auth;

use SlimSeed\Domain\Services\TokenStorageServiceInterface;
use Predis\Client;

/**
 * Servicio de almacenamiento de tokens usando Redis
 * Implementa el puerto TokenStorageServiceInterface
 */
class RedisTokenStorageService implements TokenStorageServiceInterface
{
    private Client $redis;

    public function __construct()
    {
        $this->redis = new Client([
            'scheme' => $_ENV['REDIS_SCHEME'] ?? 'tcp',
            'host' => $_ENV['REDIS_HOST'] ?? 'redis',
            'port' => $_ENV['REDIS_PORT'] ?? 6379,
            'password' => $_ENV['REDIS_PASSWORD'] ?? null,
        ]);
    }

    public function storeRefreshToken(int $userId, string $token, int $ttl): void
    {
        $key = "refresh_token:{$userId}";
        $this->redis->setex($key, $ttl, $token);
    }

    public function getRefreshToken(int $userId): ?string
    {
        $key = "refresh_token:{$userId}";
        $token = $this->redis->get($key);
        return $token ?: null;
    }

    public function removeRefreshToken(int $userId): void
    {
        $key = "refresh_token:{$userId}";
        $this->redis->del($key);
    }
}
