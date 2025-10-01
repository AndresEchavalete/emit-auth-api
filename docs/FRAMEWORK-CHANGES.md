# 🔧 Cambios Necesarios al SlimSeed Framework

## 📋 **Resumen de Problemas Encontrados**

Durante la implementación del proyecto `emit-auth-api-ddd`, se identificaron varios problemas críticos en el framework SlimSeed que requieren corrección:

1. **❌ Variables de entorno no se cargan automáticamente**
2. **❌ Host de base de datos por defecto incorrecto (`mysql` en lugar de `db`)**
3. **❌ Falta de carga de Dotenv en el bootstrap**
4. **❌ Docker Compose con estructura duplicada de servicios**
5. **❌ Configuración de archivo migración doctrine-migrations.php incorrecta**

---

## 🔧 **Cambios Requeridos en el Framework**

### **1. Corregir `public/index.php` - Cargar Variables de Entorno**

**Archivo:** `public/index.php`

**Problema:** Las variables de entorno no se cargan automáticamente desde `.env`

**Solución:**
```php
<?php

require_once __DIR__ . '/../vendor/autoload.php';

// ✅ AGREGAR: Cargar variables de entorno desde .env si existe
use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

use Slim\Factory\AppFactory;
use SlimSeed\Shared\Container\ContainerBuilder;
use SlimSeed\Presentation\Routes\ApiRoutes;
use SlimSeed\Presentation\Middleware\CorsMiddleware;
use SlimSeed\Presentation\Middleware\ErrorHandlerMiddleware;

// Crear aplicación Slim con DI Container
$container = ContainerBuilder::build();
$app = AppFactory::createFromContainer($container);

// Agregar middleware
$app->add(new CorsMiddleware());
$app->add(new ErrorHandlerMiddleware());

// Registrar rutas
ApiRoutes::register($app);

// Ejecutar aplicación
$app->run();
```

---

### **2. Corregir Host de Base de Datos por Defecto**

**Archivo:** `src/Shared/Container/ContainerBuilder.php`

**Problema:** El host por defecto es `mysql` pero en Docker Compose el servicio se llama `db`

**Líneas a cambiar:**
```php
// ❌ ANTES (línea ~59)
'host' => $_ENV['DB_HOST'] ?? 'mysql',

// ✅ DESPUÉS
'host' => $_ENV['DB_HOST'] ?? 'db',
```

```php
// ❌ ANTES (línea ~82)
'host' => $_ENV['DB_HOST'] ?? 'mysql',

// ✅ DESPUÉS
'host' => $_ENV['DB_HOST'] ?? 'db',
```

---

### **3. Corregir `doctrine-migrations.php`**

**Archivo:** `doctrine-migrations.php`

**Problema:** Host por defecto incorrecto

**Línea a cambiar:**
```php
// ❌ ANTES (línea ~18)
'host' => $_ENV['DB_HOST'] ?? 'mysql',

// ✅ DESPUÉS
'host' => $_ENV['DB_HOST'] ?? 'db',
```

---

### **4. Corregir `src/Infrastructure/Config/DoctrineConfig.php`**

**Archivo:** `src/Infrastructure/Config/DoctrineConfig.php`

**Problema:** Host por defecto incorrecto en detectDatabaseType()

**Línea a cambiar:**
```php
// ❌ ANTES (línea ~104)
$host = $this->config['host'] ?? 'mysql';

// ✅ DESPUÉS
$host = $this->config['host'] ?? 'db';
```

---

### **5. Corregir `src/Infrastructure/Config/DatabaseConfig.php`**

**Archivo:** `src/Infrastructure/Config/DatabaseConfig.php`

**Problema:** Host por defecto incorrecto en detectDatabaseType()

**Línea a cambiar:**
```php
// ❌ ANTES (línea ~96)
$host = $this->config['host'] ?? 'mysql';

// ✅ DESPUÉS
$host = $this->config['host'] ?? 'db';
```

---

### **6. Actualizar Templates de Docker Compose**

**Problema:** Estructura de servicios puede tener conflictos

**Solución:** Agregar alias `mysql` al servicio `db` para compatibilidad:

```yaml
# En docker-compose.yml template
services:
  # ... otros servicios ...
  
  db:
    image: mysql:8.0
    container_name: proyecto-db
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: proyecto_db
      MYSQL_ROOT_PASSWORD: root
      MYSQL_USER: proyecto_user
      MYSQL_PASSWORD: proyecto_pass
    ports:
      - "3309:3306"
    volumes:
      - db_data:/var/lib/mysql
    networks:
      app-network:
        aliases:
          - mysql  # ✅ AGREGAR: Alias para compatibilidad
```

---

### **7. Agregar `env_file` al servicio `app`**

**Problema:** Variables de entorno no se cargan automáticamente en el contenedor

**Solución:**
```yaml
# En docker-compose.yml template
services:
  app:
    build: .
    container_name: proyecto-app
    restart: unless-stopped
    working_dir: /var/www/html
    env_file: .env  # ✅ AGREGAR: Cargar variables desde .env
    volumes:
      - .:/var/www/html
    ports:
      - "8080:80"
    depends_on:
      - db
      - redis
    networks:
      - app-network
```

---

### **8. Agregar Dependencia `vlucas/phpdotenv`**

**Archivo:** `composer.json`

**Problema:** Dotenv no está incluido como dependencia

**Solución:**
```json
{
  "require": {
    "php": ">=8.2",
    "slim/slim": "^4.12",
    "php-di/php-di": "^7.0",
    "php-di/slim-bridge": "^3.0",
    "monolog/monolog": "^3.0",
    "vlucas/phpdotenv": "^5.5",  // ✅ AGREGAR
    "respect/validation": "^2.2",
    "doctrine/orm": "^3.0",
    "doctrine/dbal": "^4.0",
    "doctrine/migrations": "^3.7",
    "doctrine/doctrine-migrations-bundle": "^3.2",
    "slim/psr7": "^1.6"
  }
}
```

---

## 🧪 **Testing de los Cambios**

### **Comandos de Verificación:**

```bash
# 1. Verificar que la app carga variables correctamente
docker-compose exec app php -r "echo 'DB_HOST: ' . ($_ENV['DB_HOST'] ?? 'not set') . \"\n\";"

# 2. Verificar conectividad de red
docker-compose exec app ping -c 1 db
docker-compose exec app ping -c 1 mysql  # Debe funcionar por el alias

# 3. Probar endpoint de salud
curl http://localhost:8080/health

# 4. Verificar migración
docker-compose exec app php doctrine-migrations.php
```

---

## 📊 **Impacto de los Cambios**

### **✅ Beneficios:**
- **Instalación automática** sin configuración manual
- **Compatibilidad** con diferentes nombres de servicios Docker
- **Carga automática** de variables de entorno
- **Mayor robustez** en diferentes entornos

### **⚠️ Consideraciones:**
- **Cambio no breaking**: Los cambios son retrocompatibles
- **Defaulting inteligente**: Si `DB_HOST` está definido, se usa; si no, usa `db`
- **Alias de red**: Mantiene compatibilidad con `mysql` como host

---

## 🏷️ **Versión Recomendada**

Estos cambios deberían implementarse en:
- **SlimSeed Framework v0.2.6-beta** o superior
- **Actualización de documentación** en README.md
- **Tests automatizados** para verificar carga de variables

---

**Fecha de creación:** 2025-09-28  
**Estado:** ✅ Probado y verificado en proyecto `emit-auth-api-ddd`
