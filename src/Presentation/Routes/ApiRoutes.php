<?php

namespace SlimSeed\Presentation\Routes;

use Slim\App;
use SlimSeed\Presentation\Controllers\HealthController;
use SlimSeed\Presentation\Controllers\WelcomeController;
use SlimSeed\Presentation\Controllers\HealthHistoryController;
use SlimSeed\Presentation\Controllers\NotificationController;
use SlimSeed\Presentation\Controllers\UserController;
use SlimSeed\Presentation\Controllers\AuthController;
use SlimSeed\Presentation\Controllers\BenchmarkController;
use SlimSeed\Presentation\Controllers\CLITokenValidationController;
use SlimSeed\Presentation\Controllers\TokenGenerationController;

/**
 * Configuración de rutas de la API
 * Demuestra el uso de controladores con inyección de dependencias
 */
class ApiRoutes
{
    public static function register(App $app): void
    {
        // === RUTAS PÚBLICAS ===
        // Welcome route
        $app->get('/', WelcomeController::class . ':welcome');
        
        // Health check routes
        $app->get('/health', HealthController::class . ':check');
        $app->get('/api/status', HealthController::class . ':check');
        
        // === RUTAS DE TOKENS CLI ===
        // Validar token del CLI de facturación
        $app->post('/validate', CLITokenValidationController::class . ':validate');
        
        // Generar nuevo token CLI (requiere autenticación)
        $app->post('/api/tokens', TokenGenerationController::class . ':generateToken');
        
        // === RUTAS DE HISTORIAL ===
        // Último estado de salud
        $app->get('/api/health/latest', HealthHistoryController::class . ':getLatest');
        
        // Historial por rango de fechas
        $app->get('/api/health/history', HealthHistoryController::class . ':getHistory');
        
        // === RUTAS DE NOTIFICACIONES ===
        // Enviar alerta manual
        $app->post('/api/notifications/alert', NotificationController::class . ':sendAlert');
        
        // Enviar notificación de prueba
        $app->post('/api/notifications/test', NotificationController::class . ':sendTest');
        
        // === RUTAS DE USUARIOS ===
        // Obtener usuarios activos (debe ir antes de la ruta con parámetro)
        $app->get('/api/users/active', UserController::class . ':getActiveUsers');
        
        // Crear usuario
        $app->post('/api/users', UserController::class . ':create');
        
        // Obtener usuario por ID
        $app->get('/api/users/{id}', UserController::class . ':getById');
        
        // Actualizar nombre de usuario
        $app->put('/api/users/{id}/name', UserController::class . ':updateName');
        
        // Autenticar usuario
        $app->post('/api/users/authenticate', UserController::class . ':authenticate');
        
        // === RUTAS DE AUTENTICACIÓN ===
        // Login
        $app->post('/api/auth/login', AuthController::class . ':login');
        
        // Registro
        $app->post('/api/auth/register', AuthController::class . ':register');
        
        // Refresh token
        $app->post('/api/auth/refresh', AuthController::class . ':refresh');
        
        // Logout
        $app->post('/api/auth/logout', AuthController::class . ':logout');
        
        // Obtener usuario actual
        $app->get('/api/auth/me', AuthController::class . ':me');
        
        // Verificar email
        $app->post('/api/auth/verify-email', AuthController::class . ':verifyEmail');
        
        // Reenviar verificación
        $app->post('/api/auth/resend-verification', AuthController::class . ':resendVerification');
        
        // Recuperar contraseña
        $app->post('/api/auth/forgot-password', AuthController::class . ':forgotPassword');
        
        // Resetear contraseña
        $app->post('/api/auth/reset-password', AuthController::class . ':resetPassword');
        
        // === RUTAS DE BENCHMARK ===
        $app->get('/api/benchmark/hello', BenchmarkController::class . ':hello');
        $app->get('/api/benchmark/db-query', BenchmarkController::class . ':dbQuery');
        $app->get('/api/benchmark/calculation', BenchmarkController::class . ':calculation');
        $app->post('/api/benchmark/data-processing', BenchmarkController::class . ':dataProcessing');
        $app->get('/api/benchmark/complex', BenchmarkController::class . ':complex');
        $app->get('/api/benchmark/system-info', BenchmarkController::class . ':systemInfo');
    }
}