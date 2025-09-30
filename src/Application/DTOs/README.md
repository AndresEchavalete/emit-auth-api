# 📁 DTOs (Data Transfer Objects)

Este directorio contiene todos los DTOs organizados por funcionalidad para mantener una estructura limpia y escalable.

## 🗂️ Estructura de Directorios

```
DTOs/
├── Response/           # DTOs relacionados con respuestas de API
│   ├── ApiResponse.php         # Value Object para respuestas
│   ├── ResponseBuilder.php     # Builder Pattern para construcción
│   ├── ResponseFactory.php     # Factory Pattern para respuestas comunes
│   ├── JsonResponseFormatter.php # Formateador JSON simple
│   └── index.php              # Índice de importaciones
├── User/               # DTOs relacionados con usuarios
│   ├── UserDTO.php            # DTO para datos de usuario
│   └── index.php              # Índice de importaciones
├── Health/             # DTOs relacionados con health checks
│   ├── HealthCheckDTO.php     # DTO para health checks
│   └── index.php              # Índice de importaciones
└── README.md           # Este archivo
```

## 🎯 Patrones de Diseño Implementados

### 1. **Value Object Pattern**
- **Archivo**: `Response/ApiResponse.php`
- **Propósito**: Representar respuestas de API de forma inmutable
- **Características**: 
  - Inmutable (no setters)
  - Autocontenido
  - Métodos de serialización

### 2. **Builder Pattern**
- **Archivo**: `Response/ResponseBuilder.php`
- **Propósito**: Construcción fluida de respuestas complejas
- **Características**:
  - Métodos encadenables
  - Construcción flexible
  - Validación en el build()

### 3. **Factory Pattern**
- **Archivo**: `Response/ResponseFactory.php`
- **Propósito**: Crear respuestas comunes de forma centralizada
- **Características**:
  - Métodos estáticos
  - Respuestas predefinidas
  - Configuración consistente

### 4. **JSON Formatter**
- **Archivo**: `Response/JsonResponseFormatter.php`
- **Propósito**: Formatear respuestas a JSON
- **Características**:
  - Conversión simple a JSON
  - Content-Type apropiado
  - Integración con ApiResponse

## 📝 Uso Recomendado

### Importaciones Simples
```php
use SlimSeed\Application\DTOs\Response\ApiResponse;
use SlimSeed\Application\DTOs\Response\ResponseFactory;
use SlimSeed\Application\DTOs\Response\JsonResponseFormatter;
use SlimSeed\Application\DTOs\User\UserDTO;
```

### Uso en Controladores
```php
// Usando Factory (recomendado para casos comunes)
return $this->successResponse($response, $data, 'Operación exitosa');

// Usando Builder (para casos complejos)
$response = (new ResponseBuilder())
    ->success()
    ->message('Operación compleja')
    ->data($data)
    ->pagination(1, 10, 100)
    ->addMeta('version', '1.0')
    ->build();
```

### Formateo de Respuestas
```php
// JSON (único formato soportado)
$formatter = new JsonResponseFormatter();
$json = $formatter->format($response);
$contentType = $formatter->getContentType(); // 'application/json'
```

## 🔄 Migración desde Estructura Anterior

Si tienes código que usa la estructura anterior, actualiza las importaciones:

```php
// Antes
use SlimSeed\Application\DTOs\ApiResponse;
use SlimSeed\Application\DTOs\UserDTO;

// Después
use SlimSeed\Application\DTOs\Response\ApiResponse;
use SlimSeed\Application\DTOs\User\UserDTO;
```

## 🚀 Beneficios de la Nueva Estructura

1. **Organización Clara**: DTOs agrupados por funcionalidad
2. **Escalabilidad**: Fácil agregar nuevos DTOs sin desorganizar
3. **Mantenibilidad**: Estructura predecible y consistente
4. **Reutilización**: DTOs específicos para diferentes contextos
5. **Documentación**: README específico para cada categoría

## 📋 Convenciones

- **Nombres de archivos**: PascalCase (ej: `ApiResponse.php`)
- **Namespaces**: Reflejan la estructura de directorios
- **Índices**: Cada directorio tiene un `index.php` para importaciones
- **Documentación**: Cada archivo tiene documentación completa
- **Tests**: DTOs deben tener tests unitarios correspondientes
