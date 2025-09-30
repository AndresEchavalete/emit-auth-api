<?php

namespace SlimSeed\Infrastructure\Services;

use SlimSeed\Domain\Services\CLITokenValidationServiceInterface;
use SlimSeed\Domain\Repositories\TokenRepositoryInterface;
use SlimSeed\Domain\Repositories\AccessLogRepositoryInterface;
use SlimSeed\Infrastructure\Persistence\Doctrine\TokenEntity;
use SlimSeed\Infrastructure\Persistence\Doctrine\AccessLogEntity;
use Psr\Log\LoggerInterface;

/**
 * Servicio de validación de tokens del CLI
 * Implementa la lógica de negocio para validar tokens del CLI de facturación
 */
class CLITokenValidationService implements CLITokenValidationServiceInterface
{
    private TokenRepositoryInterface $tokenRepository;
    private AccessLogRepositoryInterface $accessLogRepository;
    private LoggerInterface $logger;

    public function __construct(
        TokenRepositoryInterface $tokenRepository,
        AccessLogRepositoryInterface $accessLogRepository,
        LoggerInterface $logger
    ) {
        $this->tokenRepository = $tokenRepository;
        $this->accessLogRepository = $accessLogRepository;
        $this->logger = $logger;
    }

    public function validateToken(
        string $token,
        string $version,
        int $timestamp,
        string $platform,
        string $ipAddress,
        string $userAgent
    ): array {
        $startTime = microtime(true);
        
        try {
            // Buscar el token en la base de datos
            $tokenEntity = $this->tokenRepository->findByToken($token);
            
            if (!$tokenEntity) {
                $this->logAccess($token, $ipAddress, $userAgent, $platform, $version, false, 'Token no encontrado');
                return [
                    'authorized' => false,
                    'message' => 'Token inválido o expirado'
                ];
            }

            // Verificar si el token está activo
            if (!$tokenEntity->isActive()) {
                $this->logAccess($token, $ipAddress, $userAgent, $platform, $version, false, 'Token inactivo');
                return [
                    'authorized' => false,
                    'message' => 'Token inactivo'
                ];
            }

            // Verificar si el token ha expirado
            if ($tokenEntity->isExpired()) {
                $this->logAccess($token, $ipAddress, $userAgent, $platform, $version, false, 'Token expirado');
                return [
                    'authorized' => false,
                    'message' => 'Token inválido o expirado'
                ];
            }

            // Verificar si el token es válido
            if (!$tokenEntity->isValid()) {
                $this->logAccess($token, $ipAddress, $userAgent, $platform, $version, false, 'Token no válido');
                return [
                    'authorized' => false,
                    'message' => 'Token inválido o expirado'
                ];
            }

            // Actualizar estadísticas del token
            $tokenEntity->incrementUsageCount();
            $tokenEntity->setLastUsedAt(new \DateTime());
            $this->tokenRepository->update($tokenEntity);

            // Log del acceso exitoso
            $this->logAccess($token, $ipAddress, $userAgent, $platform, $version, true, 'Acceso autorizado');

            // Log de performance
            $executionTime = (microtime(true) - $startTime) * 1000;
            $this->logger->info('Token validation completed', [
                'token' => substr($token, 0, 8) . '...',
                'authorized' => true,
                'execution_time_ms' => round($executionTime, 2),
                'ip_address' => $ipAddress
            ]);

            return [
                'authorized' => true,
                'message' => 'Token válido'
            ];

        } catch (\Exception $e) {
            $this->logger->error('Error validating token', [
                'token' => substr($token, 0, 8) . '...',
                'error' => $e->getMessage(),
                'ip_address' => $ipAddress
            ]);

            $this->logAccess($token, $ipAddress, $userAgent, $platform, $version, false, 'Error interno del servidor');

            return [
                'authorized' => false,
                'message' => 'Error interno del servidor'
            ];
        }
    }

    public function validateInputData(array $data): bool
    {
        // Validar campos requeridos
        $requiredFields = ['token', 'version', 'timestamp', 'platform'];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                return false;
            }
        }

        // Validar tipos de datos
        if (!is_string($data['token']) || strlen($data['token']) < 10) {
            return false;
        }

        if (!is_string($data['version']) || empty($data['version'])) {
            return false;
        }

        if (!is_int($data['timestamp']) || $data['timestamp'] <= 0) {
            return false;
        }

        if (!is_string($data['platform']) || empty($data['platform'])) {
            return false;
        }

        // Validar plataformas permitidas
        $allowedPlatforms = ['linux', 'windows', 'macos'];
        if (!in_array(strtolower($data['platform']), $allowedPlatforms)) {
            return false;
        }

        // Validar timestamp (no debe ser muy antiguo ni futuro)
        $now = time();
        $timestamp = $data['timestamp'];
        
        // Permitir hasta 1 hora de diferencia
        if (abs($now - $timestamp) > 3600) {
            return false;
        }

        return true;
    }

    public function getTokenStatistics(string $token): array
    {
        $tokenEntity = $this->tokenRepository->findByToken($token);
        
        if (!$tokenEntity) {
            return [
                'found' => false,
                'message' => 'Token no encontrado'
            ];
        }

        $logs = $this->accessLogRepository->findByToken($token);
        $authorizedCount = count(array_filter($logs, fn($log) => $log->isAuthorized()));
        $totalCount = count($logs);

        return [
            'found' => true,
            'token' => [
                'client_name' => $tokenEntity->getClientName(),
                'created_at' => $tokenEntity->getCreatedAt()->format('Y-m-d H:i:s'),
                'expires_at' => $tokenEntity->getExpiresAt()?->format('Y-m-d H:i:s'),
                'is_active' => $tokenEntity->isActive(),
                'usage_count' => $tokenEntity->getUsageCount(),
                'last_used_at' => $tokenEntity->getLastUsedAt()?->format('Y-m-d H:i:s'),
                'is_valid' => $tokenEntity->isValid()
            ],
            'statistics' => [
                'total_accesses' => $totalCount,
                'authorized_accesses' => $authorizedCount,
                'unauthorized_accesses' => $totalCount - $authorizedCount,
                'success_rate' => $totalCount > 0 ? round(($authorizedCount / $totalCount) * 100, 2) : 0
            ]
        ];
    }

    private function logAccess(
        string $token,
        string $ipAddress,
        string $userAgent,
        string $platform,
        string $version,
        bool $authorized,
        string $message
    ): void {
        $accessLog = new AccessLogEntity();
        $accessLog->setToken($token);
        $accessLog->setIpAddress($ipAddress);
        $accessLog->setUserAgent($userAgent);
        $accessLog->setPlatform($platform);
        $accessLog->setVersion($version);
        $accessLog->setAuthorized($authorized);
        $accessLog->setMessage($message);
        $accessLog->setCreatedAt(new \DateTime());

        $this->accessLogRepository->save($accessLog);

        // Log estructurado para auditoría
        $this->logger->info('CLI token access', [
            'token' => substr($token, 0, 8) . '...',
            'ip_address' => $ipAddress,
            'platform' => $platform,
            'version' => $version,
            'authorized' => $authorized,
            'message' => $message,
            'timestamp' => (new \DateTime())->format('Y-m-d H:i:s')
        ]);
    }
}
