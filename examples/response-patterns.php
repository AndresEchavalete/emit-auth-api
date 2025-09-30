<?php

require_once __DIR__ . '/../vendor/autoload.php';

use SlimSeed\Application\DTOs\Response\ApiResponse;
use SlimSeed\Application\DTOs\Response\ResponseBuilder;
use SlimSeed\Application\DTOs\Response\ResponseFactory;
use SlimSeed\Application\DTOs\Response\JsonResponseFormatter;

echo "=== EJEMPLOS DE PATRONES DE DISEÑO EN RESPONSES ===\n\n";

// === 1. VALUE OBJECT PATTERN ===
echo "1. VALUE OBJECT PATTERN\n";
echo "=======================\n";

$response = new ApiResponse(
    success: true,
    message: 'Usuario creado exitosamente',
    data: ['id' => 123, 'name' => 'Juan'],
    statusCode: 201,
    errors: [],
    meta: ['timestamp' => time()]
);

echo "Response creado:\n";
echo $response->toJson() . "\n\n";

// === 2. BUILDER PATTERN ===
echo "2. BUILDER PATTERN\n";
echo "==================\n";

$response = (new ResponseBuilder())
    ->success()
    ->message('Operación completada')
    ->data(['result' => 'ok'])
    ->addMeta('version', '1.0')
    ->timestamp()
    ->build();

echo "Response con Builder:\n";
echo $response->toJson() . "\n\n";

// === 3. FACTORY PATTERN ===
echo "3. FACTORY PATTERN\n";
echo "==================\n";

$successResponse = ResponseFactory::success(['user' => 'Juan'], 'Usuario encontrado');
$errorResponse = ResponseFactory::error('Usuario no encontrado', 404);
$validationResponse = ResponseFactory::validationError(['email' => 'Email inválido']);

echo "Success Response:\n";
echo $successResponse->toJson() . "\n\n";

echo "Error Response:\n";
echo $errorResponse->toJson() . "\n\n";

echo "Validation Response:\n";
echo $validationResponse->toJson() . "\n\n";

// === 4. JSON FORMATTER ===
echo "4. JSON FORMATTER\n";
echo "==================\n";

$response = ResponseFactory::success(['data' => 'test'], 'Test response');
$jsonFormatter = new JsonResponseFormatter();

echo "JSON Format:\n";
echo $jsonFormatter->format($response) . "\n\n";

echo "Content-Type: " . $jsonFormatter->getContentType() . "\n\n";

// === 5. EJEMPLOS DE USO EN CONTROLADORES ===
echo "5. EJEMPLOS DE USO EN CONTROLADORES\n";
echo "===================================\n";

// Simulación de diferentes escenarios
$scenarios = [
    'success' => fn() => ResponseFactory::success(['id' => 1], 'Usuario creado'),
    'error' => fn() => ResponseFactory::error('Error interno', 500),
    'validation' => fn() => ResponseFactory::validationError(['email' => 'Email requerido']),
    'not_found' => fn() => ResponseFactory::notFound('Usuario'),
    'paginated' => fn() => ResponseFactory::paginated(
        ['users' => [['id' => 1], ['id' => 2]]],
        1, 10, 25, 'Usuarios obtenidos'
    )
];

foreach ($scenarios as $name => $factory) {
    echo "Escenario: $name\n";
    echo $factory()->toJson() . "\n\n";
}

// === 6. RESPONSE PERSONALIZADO CON BUILDER ===
echo "6. RESPONSE PERSONALIZADO CON BUILDER\n";
echo "=====================================\n";

$customResponse = (new ResponseBuilder())
    ->success()
    ->message('Operación compleja completada')
    ->data([
        'users' => [
            ['id' => 1, 'name' => 'Juan'],
            ['id' => 2, 'name' => 'María']
        ]
    ])
    ->pagination(1, 10, 25)
    ->addMeta('processing_time', '0.5s')
    ->addMeta('cache_hit', true)
    ->timestamp()
    ->build();

echo "Response personalizado:\n";
echo $customResponse->toJson() . "\n\n";

echo "=== FIN DE EJEMPLOS ===\n";
