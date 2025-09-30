<?php

namespace SlimSeed\Infrastructure\Services\Auth;

use SlimSeed\Domain\Services\JwtServiceInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Servicio de JWT usando Firebase JWT
 * Implementa el puerto JwtServiceInterface
 */
class JwtService implements JwtServiceInterface
{
    private string $secret;
    private string $algorithm;
    private int $accessTokenTtl;
    private int $refreshTokenTtl;

    public function __construct()
    {
        $this->secret = $_ENV['JWT_SECRET'] ?? 'default-secret';
        $this->algorithm = $_ENV['JWT_ALGORITHM'] ?? 'HS256';
        $this->accessTokenTtl = (int)($_ENV['JWT_ACCESS_TOKEN_TTL'] ?? 3600);
        $this->refreshTokenTtl = (int)($_ENV['JWT_REFRESH_TOKEN_TTL'] ?? 86400);
    }

    public function generateTokens(int $userId): array
    {
        $now = time();
        
        $accessPayload = [
            'user_id' => $userId,
            'type' => 'access',
            'iat' => $now,
            'exp' => $now + $this->accessTokenTtl,
            'jti' => bin2hex(random_bytes(16))
        ];

        $refreshPayload = [
            'user_id' => $userId,
            'type' => 'refresh',
            'iat' => $now,
            'exp' => $now + $this->refreshTokenTtl,
            'jti' => bin2hex(random_bytes(16))
        ];

        $accessToken = JWT::encode($accessPayload, $this->secret, $this->algorithm);
        $refreshToken = JWT::encode($refreshPayload, $this->secret, $this->algorithm);

        return [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken
        ];
    }

    public function validateToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algorithm));
            return (array) $decoded;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function generateAccessToken(int $userId): string
    {
        $now = time();
        
        $payload = [
            'user_id' => $userId,
            'type' => 'access',
            'iat' => $now,
            'exp' => $now + $this->accessTokenTtl,
            'jti' => bin2hex(random_bytes(16))
        ];

        return JWT::encode($payload, $this->secret, $this->algorithm);
    }
}
