# 🚀 SlimSeed DDD Framework

**Framework PHP basado en Slim con arquitectura DDD (Domain-Driven Design) y arquitectura hexagonal**

[![PHP Version](https://img.shields.io/badge/PHP-8.3+-blue.svg)](https://php.net)
[![Slim Framework](https://img.shields.io/badge/Slim-4.x-green.svg)](https://www.slimframework.com)
[![Doctrine ORM](https://img.shields.io/badge/Doctrine-ORM-orange.svg)](https://www.doctrine-project.org)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED.svg)](https://docker.com)

## 📋 Tabla de Contenidos

- [Características](#características)
- [Arquitectura](#arquitectura)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Uso](#uso)
- [API Endpoints](#api-endpoints)
- [Testing](#testing)
- [Benchmarking](#benchmarking)
- [Contribuir](#contribuir)

## ✨ Características

### 🏗️ **Arquitectura DDD + Hexagonal**
- **Domain Layer**: Entidades, Value Objects, Servicios de dominio
- **Application Layer**: Casos de uso y DTOs
- **Infrastructure Layer**: Repositorios, servicios externos, persistencia
- **Presentation Layer**: Controladores, middleware, rutas

### 🔧 **Tecnologías**
- **Slim Framework 4**: Micro-framework PHP
- **Doctrine ORM**: Mapeo objeto-relacional
- **PHP-DI**: Inyección de dependencias
- **Monolog**: Sistema de logging
- **Redis**: Almacenamiento de tokens
- **Docker**: Containerización

### 🛡️ **Sistema de Autenticación**
- Registro de usuarios con verificación de email
- Login con JWT (access + refresh tokens)
- Reset de contraseñas
- Middleware de autenticación
- Logging de eventos de seguridad

### 📊 **Sistema de Benchmarking**
- Endpoints específicos para testing de rendimiento
- Scripts automatizados con Apache Bench
- Comparación con Laravel
- Reportes en HTML y CSV

## 🏛️ Arquitectura

```
src/
├── Domain/                 # Capa de Dominio
│   ├── Entities/          # Entidades de negocio
│   ├── Services/          # Servicios de dominio
│   ├── Repositories/      # Interfaces de repositorios
│   └── ValueObjects/      # Objetos de valor
├── Application/           # Capa de Aplicación
│   ├── UseCases/         # Casos de uso
│   └── DTOs/             # Data Transfer Objects
├── Infrastructure/        # Capa de Infraestructura
│   ├── Persistence/      # Repositorios concretos
│   ├── Services/         # Servicios externos
│   └── Config/           # Configuraciones
├── Presentation/         # Capa de Presentación
│   ├── Controllers/      # Controladores HTTP
│   ├── Middleware/       # Middleware
│   └── Routes/           # Definición de rutas
└── Shared/              # Código compartido
    └── Container/       # Inyección de dependencias
```

## 🚀 Instalación

### **Requisitos**
- PHP 8.3+
- Composer
- Docker & Docker Compose
- MySQL 8.0+
- Redis

### **Instalación Rápida**

```bash
# Clonar el repositorio
git clone https://github.com/AndresEchavalete/slim-seed-ddd.git
cd slim-seed-ddd

# Instalar dependencias
composer install

# Configurar variables de entorno
cp .env.example .env

# Iniciar servicios con Docker
docker-compose up -d

# Ejecutar migraciones
composer migrate

# Verificar instalación
curl http://localhost:8080/health
```

## ⚙️ Configuración

### **Variables de Entorno**

```env
# Base de datos
DB_DRIVER=mysql
DB_HOST=db
DB_PORT=3306
DB_NAME=slim_seed
DB_USER=slim_user
DB_PASS=slim_pass

# JWT
JWT_SECRET=your-secret-key
JWT_ALGORITHM=HS256
JWT_ACCESS_TTL=3600
JWT_REFRESH_TTL=86400

# Redis
REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PASSWORD=
REDIS_DATABASE=0

# Email
MAIL_HOST=localhost
MAIL_PORT=1025
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME=SlimSeed DDD

# Logging
LOG_LEVEL=INFO
LOG_CHANNEL=app
LOG_PATH=storage/logs
LOG_FORMAT=json
```

## 📚 Uso

### **Estructura de Respuestas**

El framework incluye un sistema robusto de respuestas con patrones de diseño:

```php
// Value Object Pattern
$response = new ApiResponse(true, 'Success', $data, 200);

// Builder Pattern
$response = (new ResponseBuilder())
    ->success()
    ->message('Operación exitosa')
    ->data($data)
    ->build();

// Factory Pattern
$response = ResponseFactory::success($data, 'Usuario creado');
```

### **Controladores**

```php
class AuthController
{
    use RespondsWithJson;
    
    public function login(Request $request, Response $response): Response
    {
        // Lógica de negocio
        $result = $this->authUseCase->login($email, $password);
        
        // Respuesta estandarizada
        return $this->successResponse($response, $result, 'Login exitoso');
    }
}
```

## 🔌 API Endpoints

### **Autenticación**
- `POST /api/auth/register` - Registro de usuarios
- `POST /api/auth/login` - Login
- `POST /api/auth/refresh` - Refresh token
- `POST /api/auth/verify-email` - Verificación de email
- `POST /api/auth/forgot-password` - Solicitar reset
- `POST /api/auth/reset-password` - Reset de contraseña

### **Usuarios**
- `GET /api/users` - Listar usuarios
- `GET /api/users/{id}` - Obtener usuario
- `PUT /api/users/{id}` - Actualizar usuario
- `DELETE /api/users/{id}` - Eliminar usuario

### **Health Check**
- `GET /health` - Estado del sistema
- `GET /api/health/history` - Historial de estados

### **Benchmarking**
- `GET /api/benchmark/hello` - Test básico
- `GET /api/benchmark/db-query` - Test de BD
- `GET /api/benchmark/calculation` - Test de CPU
- `GET /api/benchmark/complex` - Test complejo

## 🧪 Testing

### **Ejecutar Tests**

```bash
# Tests unitarios
composer test-unit

# Tests de integración
composer test-integration

# Tests de API
composer test-api

# Cobertura completa
composer test-coverage
```

### **Colecciones de Testing**

- **Postman**: `postman/EMIT_Auth_API.postman_collection.json`
- **Bruno**: `postman/bruno-collection.json`
- **Insomnia**: `postman/insomnia-collection.json`
- **HTTP**: `postman/EMIT_Auth_API.http`

## 📊 Benchmarking

### **Ejecutar Benchmarks**

```bash
# Benchmark básico
composer benchmark

# Benchmark avanzado
composer benchmark:advanced

# Crear proyecto Laravel para comparación
composer benchmark:create-laravel
```

### **Herramientas de Benchmark**

- **Apache Bench (ab)**: Tests básicos de rendimiento
- **wrk**: Tests avanzados de carga
- **Reportes HTML**: Análisis visual de resultados
- **Métricas CSV**: Datos para análisis

## 🔧 Desarrollo

### **Comandos Útiles**

```bash
# Logs
composer logs              # Ver logs
composer logs-follow       # Seguir logs en tiempo real
composer logs-error        # Solo errores
composer logs-auth         # Solo autenticación

# Migraciones
composer migrate           # Ejecutar migraciones
composer migrate:status    # Estado de migraciones
composer migrate:generate  # Generar nueva migración

# Calidad de código
composer cs-fix           # Corregir estilo de código
composer cs-check         # Verificar estilo
composer stan             # Análisis estático
```

### **Estructura de Logs**

```
storage/logs/
├── app-2025-01-29.log     # Logs generales
├── error-2025-01-29.log   # Logs de errores
└── auth-2025-01-29.log    # Logs de autenticación
```

## 🎯 Patrones de Diseño Implementados

- **Domain-Driven Design (DDD)**
- **Hexagonal Architecture (Ports & Adapters)**
- **Dependency Injection**
- **Repository Pattern**
- **Factory Pattern**
- **Builder Pattern**
- **Value Object Pattern**
- **Strategy Pattern**

## 📈 Rendimiento

### **Métricas Típicas**
- **Hello World**: ~2,000 RPS
- **DB Query**: ~1,500 RPS
- **Auth Login**: ~800 RPS
- **Memory Usage**: ~8MB base

### **Comparación con Laravel**
- **Startup Time**: 3x más rápido
- **Memory Usage**: 50% menos
- **Simple Operations**: 2x más RPS

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📖 Documentación

Toda la documentación del proyecto está organizada en el directorio [`docs/`](docs/):

### **📑 [Índice Completo de Documentación](docs/README.md)**

#### **Guías de Implementación**
- [📐 Arquitectura Detallada](docs/ARCHITECTURE.md) - Diseño y patrones del sistema
- [🔧 Receta de Instalación](docs/INSTALL-RECIPE.md) - Guía paso a paso de instalación
- [⚡ Cambios del Framework](docs/FRAMEWORK-CHANGES.md) - Evolución y mejoras del framework

#### **Sistemas Específicos**
- [🔑 Sistema de Tokens CLI](docs/CLI-TOKEN-SYSTEM.md) - Validación de tokens para CLI
- [🎯 API de Generación de Tokens](docs/TOKEN-GENERATION-API.md) - Endpoint para generar tokens
- [🗄️ Estructura de Persistencia](docs/PERSISTENCE-STRUCTURE.md) - Organización de la capa de datos

#### **Análisis y Rendimiento**
- [📊 Benchmarks](docs/BENCHMARK.md) - Resultados de pruebas de rendimiento
- [🎓 Lecciones Aprendidas](docs/LESSONS-LEARNED.md) - Aprendizajes del desarrollo
- [🗺️ Roadmap](docs/ROADMAP.md) - Futuro del proyecto

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver `LICENSE` para más detalles.

## 👨‍💻 Autor

**Andrés Echavalete**
- GitHub: [@AndresEchavalete](https://github.com/AndresEchavalete)
- Email: andres.echavalete.dev@gmail.com

## 🙏 Agradecimientos

- [Slim Framework](https://www.slimframework.com/)
- [Doctrine ORM](https://www.doctrine-project.org/)
- [PHP-DI](https://php-di.org/)
- [Monolog](https://github.com/Seldaek/monolog)

---

⭐ **¡Si te gusta este proyecto, dale una estrella!** ⭐