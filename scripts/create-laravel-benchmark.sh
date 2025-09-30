#!/bin/bash

# Script para crear endpoints de benchmark en Laravel
# Genera un controlador y rutas equivalentes para comparación

# Colores para output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

LARAVEL_PATH=${1:-"../laravel-benchmark"}

echo -e "${BLUE}╔════════════════════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   CREANDO BENCHMARK PARA LARAVEL                      ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════════════════════╝${NC}"
echo ""

# Crear directorio si no existe
if [ ! -d "$LARAVEL_PATH" ]; then
    echo -e "${YELLOW}Creando directorio Laravel: $LARAVEL_PATH${NC}"
    mkdir -p "$LARAVEL_PATH"
fi

# Crear controlador de benchmark para Laravel
cat > "$LARAVEL_PATH/app/Http/Controllers/BenchmarkController.php" << 'EOF'
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;

class BenchmarkController extends Controller
{
    /**
     * Endpoint simple para medir overhead del framework
     */
    public function hello(): JsonResponse
    {
        return response()->json([
            'message' => 'Hello World',
            'timestamp' => time(),
            'framework' => 'Laravel'
        ]);
    }

    /**
     * Endpoint con consulta a base de datos
     */
    public function dbQuery(): JsonResponse
    {
        $users = User::all();
        
        return response()->json([
            'total' => $users->count(),
            'timestamp' => time()
        ]);
    }

    /**
     * Endpoint con lógica de negocio simple
     */
    public function calculation(): JsonResponse
    {
        $result = 0;
        for ($i = 0; $i < 1000; $i++) {
            $result += $i * 2;
        }

        return response()->json([
            'result' => $result,
            'timestamp' => time()
        ]);
    }

    /**
     * Endpoint con validación y procesamiento de datos
     */
    public function dataProcessing(Request $request): JsonResponse
    {
        $data = $request->all();
        
        return response()->json([
            'processed' => true,
            'items' => count($data),
            'timestamp' => time()
        ]);
    }

    /**
     * Endpoint con múltiples operaciones (similar a un endpoint real)
     */
    public function complex(): JsonResponse
    {
        // Simulación de operaciones complejas
        $users = User::all();
        
        $result = 0;
        for ($i = 0; $i < 100; $i++) {
            $result += $i * 2;
        }

        return response()->json([
            'users_count' => $users->count(),
            'calculation_result' => $result,
            'timestamp' => time(),
            'framework' => 'Laravel'
        ]);
    }

    /**
     * Endpoint de información del sistema
     */
    public function systemInfo(): JsonResponse
    {
        return response()->json([
            'framework' => 'Laravel',
            'php_version' => PHP_VERSION,
            'memory_usage' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true),
            'timestamp' => time()
        ]);
    }
}
EOF

# Crear rutas de benchmark
cat > "$LARAVEL_PATH/routes/api.php" << 'EOF'
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BenchmarkController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Health check
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

// Benchmark routes
Route::prefix('api/benchmark')->group(function () {
    Route::get('/hello', [BenchmarkController::class, 'hello']);
    Route::get('/db-query', [BenchmarkController::class, 'dbQuery']);
    Route::get('/calculation', [BenchmarkController::class, 'calculation']);
    Route::post('/data-processing', [BenchmarkController::class, 'dataProcessing']);
    Route::get('/complex', [BenchmarkController::class, 'complex']);
    Route::get('/system-info', [BenchmarkController::class, 'systemInfo']);
});
EOF

# Crear modelo User básico
cat > "$LARAVEL_PATH/app/Models/User.php" << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
EOF

# Crear migración para usuarios
cat > "$LARAVEL_PATH/database/migrations/2024_01_01_000000_create_users_table.php" << 'EOF'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_verified')->default(false);
            $table->string('verification_token')->nullable();
            $table->datetime('email_verified_at')->nullable();
            $table->string('password_reset_token')->nullable();
            $table->datetime('password_reset_expires')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
EOF

# Crear seeder para datos de prueba
cat > "$LARAVEL_PATH/database/seeders/UserSeeder.php" << 'EOF'
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Crear 100 usuarios de prueba
        for ($i = 1; $i <= 100; $i++) {
            User::create([
                'name' => "User $i",
                'email' => "user$i@example.com",
                'password' => Hash::make('password'),
                'is_verified' => true,
            ]);
        }
    }
}
EOF

# Crear archivo de configuración de base de datos
cat > "$LARAVEL_PATH/.env.example" << 'EOF'
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_benchmark
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="${APP_NAME}"
VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
EOF

# Crear script de setup
cat > "$LARAVEL_PATH/setup-benchmark.sh" << 'EOF'
#!/bin/bash

# Script de configuración para Laravel Benchmark

echo "Configurando Laravel para benchmarking..."

# Instalar dependencias
composer install

# Copiar archivo de entorno
cp .env.example .env

# Generar clave de aplicación
php artisan key:generate

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders
php artisan db:seed --class=UserSeeder

# Limpiar cache
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "Laravel configurado para benchmarking!"
echo "Ejecuta: php artisan serve --port=8000"
EOF

chmod +x "$LARAVEL_PATH/setup-benchmark.sh"

# Crear README para Laravel
cat > "$LARAVEL_PATH/README-BENCHMARK.md" << 'EOF'
# Laravel Benchmark

Este proyecto Laravel está configurado para comparar rendimiento con SlimSeed DDD.

## Configuración

1. Instalar dependencias:
   ```bash
   composer install
   ```

2. Configurar base de datos:
   ```bash
   cp .env.example .env
   # Editar .env con tu configuración de BD
   ```

3. Ejecutar setup:
   ```bash
   ./setup-benchmark.sh
   ```

4. Iniciar servidor:
   ```bash
   php artisan serve --port=8000
   ```

## Endpoints de Benchmark

- `GET /api/benchmark/hello` - Hello World
- `GET /api/benchmark/db-query` - Consulta a BD
- `GET /api/benchmark/calculation` - Cálculos
- `POST /api/benchmark/data-processing` - Procesamiento de datos
- `GET /api/benchmark/complex` - Operación compleja
- `GET /api/benchmark/system-info` - Info del sistema

## Comparación

Usa los scripts de benchmark del proyecto SlimSeed para comparar rendimiento.
EOF

echo -e "${GREEN}✓ Archivos de Laravel creados en: $LARAVEL_PATH${NC}"
echo ""
echo -e "${YELLOW}Próximos pasos:${NC}"
echo -e "1. cd $LARAVEL_PATH"
echo -e "2. composer install"
echo -e "3. ./setup-benchmark.sh"
echo -e "4. php artisan serve --port=8000"
echo ""
echo -e "${YELLOW}Luego ejecuta el benchmark:${NC}"
echo -e "  ./scripts/benchmark-advanced.sh"
