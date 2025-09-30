<?php

namespace SlimSeed\Presentation\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use SlimSeed\Application\UseCases\UserUseCase;
use SlimSeed\Application\UseCases\AuthUseCase;

/**
 * Controlador para benchmarking
 * Endpoints optimizados para pruebas de rendimiento comparativas
 */
class BenchmarkController
{
    private UserUseCase $userUseCase;
    private AuthUseCase $authUseCase;

    public function __construct(UserUseCase $userUseCase, AuthUseCase $authUseCase)
    {
        $this->userUseCase = $userUseCase;
        $this->authUseCase = $authUseCase;
    }

    /**
     * Endpoint simple para medir overhead del framework
     */
    public function hello(Request $request, Response $response): Response
    {
        $data = [
            'message' => 'Hello World',
            'timestamp' => time(),
            'framework' => 'SlimSeed DDD'
        ];

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    /**
     * Endpoint con consulta a base de datos
     */
    public function dbQuery(Request $request, Response $response): Response
    {
        $users = $this->userUseCase->getAllUsers();
        
        $data = [
            'total' => count($users),
            'timestamp' => time()
        ];

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    /**
     * Endpoint con lógica de negocio simple
     */
    public function calculation(Request $request, Response $response): Response
    {
        $result = 0;
        for ($i = 0; $i < 1000; $i++) {
            $result += $i * 2;
        }

        $data = [
            'result' => $result,
            'timestamp' => time()
        ];

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    /**
     * Endpoint con validación y procesamiento de datos
     */
    public function dataProcessing(Request $request, Response $response): Response
    {
        $body = json_decode($request->getBody()->getContents(), true);
        
        $data = [
            'processed' => true,
            'items' => count($body ?? []),
            'timestamp' => time()
        ];

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    /**
     * Endpoint con múltiples operaciones (similar a un endpoint real)
     */
    public function complex(Request $request, Response $response): Response
    {
        // Simulación de operaciones complejas
        $users = $this->userUseCase->getAllUsers();
        
        $result = 0;
        for ($i = 0; $i < 100; $i++) {
            $result += $i * 2;
        }

        $data = [
            'users_count' => count($users),
            'calculation_result' => $result,
            'timestamp' => time(),
            'framework' => 'SlimSeed DDD'
        ];

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    /**
     * Endpoint de información del sistema
     */
    public function systemInfo(Request $request, Response $response): Response
    {
        $data = [
            'framework' => 'SlimSeed DDD',
            'php_version' => PHP_VERSION,
            'memory_usage' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true),
            'timestamp' => time()
        ];

        $response->getBody()->write(json_encode($data));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
