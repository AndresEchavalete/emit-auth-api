<?php

namespace SlimSeed\Presentation\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use SlimSeed\Domain\Services\CLITokenValidationServiceInterface;
use Psr\Log\LoggerInterface;

/**
 * Controlador para validación de tokens del CLI
 * Maneja el endpoint POST /validate requerido por el CLI de facturación
 */
class CLITokenValidationController
{
    private CLITokenValidationServiceInterface $validationService;
    private LoggerInterface $logger;

    public function __construct(
        CLITokenValidationServiceInterface $validationService,
        LoggerInterface $logger
    ) {
        $this->validationService = $validationService;
        $this->logger = $logger;
    }

    /**
     * Valida un token del CLI
     * Endpoint: POST /validate
     */
    public function validate(Request $request, Response $response): Response
    {
        $startTime = microtime(true);
        
        try {
            // Obtener datos del cuerpo de la petición
            $body = json_decode($request->getBody()->getContents(), true);
            
            // Validar JSON
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->logger->warning('Invalid JSON in token validation request', [
                    'ip_address' => $this->getClientIp($request),
                    'user_agent' => $request->getHeaderLine('User-Agent')
                ]);
                
                return $this->errorResponse($response, 'JSON inválido', 400);
            }

            // Validar datos de entrada
            if (!$this->validationService->validateInputData($body)) {
                $this->logger->warning('Invalid input data in token validation request', [
                    'ip_address' => $this->getClientIp($request),
                    'user_agent' => $request->getHeaderLine('User-Agent'),
                    'data' => $body
                ]);
                
                return $this->errorResponse($response, 'Datos de entrada inválidos', 400);
            }

            // Validar headers requeridos
            if (!$this->validateHeaders($request)) {
                $this->logger->warning('Missing required headers in token validation request', [
                    'ip_address' => $this->getClientIp($request),
                    'user_agent' => $request->getHeaderLine('User-Agent'),
                    'content_type' => $request->getHeaderLine('Content-Type')
                ]);
                
                return $this->errorResponse($response, 'Headers requeridos faltantes', 400);
            }

            // Obtener información del cliente
            $ipAddress = $this->getClientIp($request);
            $userAgent = $request->getHeaderLine('User-Agent');

            // Validar el token
            $result = $this->validationService->validateToken(
                $body['token'],
                $body['version'],
                $body['timestamp'],
                $body['platform'],
                $ipAddress,
                $userAgent
            );

            // Determinar código de respuesta HTTP
            $httpCode = $result['authorized'] ? 200 : 401;

            // Log de la respuesta
            $executionTime = (microtime(true) - $startTime) * 1000;
            $this->logger->info('Token validation response', [
                'token' => substr($body['token'], 0, 8) . '...',
                'authorized' => $result['authorized'],
                'http_code' => $httpCode,
                'execution_time_ms' => round($executionTime, 2),
                'ip_address' => $ipAddress
            ]);

            // Preparar respuesta
            $response->getBody()->write(json_encode($result));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus($httpCode);

        } catch (\Exception $e) {
            $this->logger->error('Unexpected error in token validation', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'ip_address' => $this->getClientIp($request)
            ]);

            return $this->errorResponse($response, 'Error interno del servidor', 500);
        }
    }

    /**
     * Valida los headers requeridos
     */
    private function validateHeaders(Request $request): bool
    {
        $contentType = $request->getHeaderLine('Content-Type');
        $userAgent = $request->getHeaderLine('User-Agent');

        // Validar Content-Type
        if (strpos($contentType, 'application/json') === false) {
            return false;
        }

        // Validar User-Agent (debe contener "emit-cli")
        if (empty($userAgent) || strpos($userAgent, 'emit-cli') === false) {
            return false;
        }

        return true;
    }

    /**
     * Obtiene la IP del cliente
     */
    private function getClientIp(Request $request): string
    {
        // Intentar obtener IP real considerando proxies
        $headers = [
            'HTTP_CF_CONNECTING_IP',     // Cloudflare
            'HTTP_X_FORWARDED_FOR',      // Proxy estándar
            'HTTP_X_REAL_IP',            // Nginx
            'HTTP_CLIENT_IP',            // Proxy
            'REMOTE_ADDR'                // IP directa
        ];

        foreach ($headers as $header) {
            $ip = $request->getServerParams()[$header] ?? null;
            if ($ip && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }

        // Fallback a REMOTE_ADDR
        return $request->getServerParams()['REMOTE_ADDR'] ?? 'unknown';
    }

    /**
     * Crea una respuesta de error
     */
    private function errorResponse(Response $response, string $message, int $code): Response
    {
        $errorData = [
            'authorized' => false,
            'message' => $message
        ];

        $response->getBody()->write(json_encode($errorData));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($code);
    }
}
