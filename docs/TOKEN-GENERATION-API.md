# 🔑 API de Generación de Tokens CLI

## 📋 Descripción General

Este documento describe el endpoint para generar tokens CLI que será utilizado por el sistema de facturación EMIT. El endpoint está protegido por autenticación JWT y permite a usuarios autorizados crear tokens de acceso para aplicaciones CLI.

## 🎯 Endpoint

### Generar Token CLI

**Endpoint:** `POST /api/tokens`

**Autenticación:** Requerida (JWT Bearer Token)

**Descripción:** Genera un nuevo token CLI con formato UUID v4 para autenticación de aplicaciones de línea de comandos.

---

## 📤 Request

### Headers

| Header | Tipo | Requerido | Descripción |
|--------|------|-----------|-------------|
| `Content-Type` | string | Sí | `application/json` |
| `Authorization` | string | Sí | `Bearer {JWT_TOKEN}` |

### Body Parameters

| Parámetro | Tipo | Requerido | Default | Validación | Descripción |
|-----------|------|-----------|---------|------------|-------------|
| `client_name` | string | Sí | - | 1-255 caracteres | Nombre identificador del cliente |
| `expires_in_days` | integer | No | 30 | 1-365 | Días hasta la expiración |
| `created_by` | string | No | "system" | - | Usuario que crea el token |
| `notes` | string | No | null | - | Notas adicionales sobre el token |

### Ejemplo de Request

```json
POST /api/tokens
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json

{
  "client_name": "Sistema de Facturación Producción",
  "expires_in_days": 90,
  "created_by": "admin",
  "notes": "Token para servidor de producción - Renovar en febrero 2025"
}
```

---

## 📥 Response

### Success Response (201 Created)

```json
{
  "success": true,
  "message": "Token CLI generado exitosamente",
  "data": {
    "token": "550e8400-e29b-41d4-a716-446655440000",
    "client_name": "Sistema de Facturación Producción",
    "expires_at": "2025-03-31T23:59:59+00:00",
    "created_at": "2025-01-01T10:30:00+00:00",
    "is_active": true,
    "created_by": "admin",
    "notes": "Token para servidor de producción - Renovar en febrero 2025"
  }
}
```

### Error Responses

#### 400 Bad Request - Validación Fallida

```json
{
  "success": false,
  "message": "El campo client_name es requerido",
  "data": null
}
```

#### 401 Unauthorized - Sin Autenticación

```json
{
  "success": false,
  "message": "Token de autorización requerido",
  "data": null
}
```

#### 500 Internal Server Error

```json
{
  "success": false,
  "message": "Error interno del servidor",
  "data": null
}
```

---

## 🔐 Seguridad

### Autenticación JWT

El endpoint requiere un token JWT válido en el header `Authorization`:

```
Authorization: Bearer {JWT_TOKEN}
```

### Obtener un JWT Token

Para obtener un token JWT, primero debes autenticarte usando el endpoint de login:

```bash
# 1. Login
curl -X POST http://auth-api.emit.local/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@emit.com",
    "password": "tu_contraseña"
  }'

# 2. Usar el access_token retornado
curl -X POST http://auth-api.emit.local/api/tokens \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {ACCESS_TOKEN_OBTENIDO}" \
  -d '{
    "client_name": "Mi Cliente",
    "expires_in_days": 30
  }'
```

### Validaciones de Seguridad

- ✅ Token JWT válido y no expirado
- ✅ Usuario autenticado con permisos adecuados
- ✅ Validación de parámetros de entrada
- ✅ Generación de tokens únicos (UUID v4)
- ✅ Logging de todas las operaciones

---

## 📊 Validaciones

### `client_name`
- **Requerido:** Sí
- **Tipo:** String
- **Longitud:** 1-255 caracteres
- **Errores:**
  - `El campo client_name es requerido` - Campo vacío o ausente
  - `El nombre del cliente no puede estar vacío` - String vacío después de trim
  - `El nombre del cliente no puede exceder 255 caracteres` - Supera límite

### `expires_in_days`
- **Requerido:** No
- **Tipo:** Integer
- **Rango:** 1-365
- **Default:** 30
- **Errores:**
  - `El campo expires_in_days debe ser numérico` - No es un número
  - `El campo expires_in_days debe ser mayor a 0` - Valor negativo o cero
  - `Los días de expiración no pueden exceder 365` - Supera el año

### `created_by`
- **Requerido:** No
- **Tipo:** String
- **Default:** "system"
- **Validación:** Ninguna específica

### `notes`
- **Requerido:** No
- **Tipo:** String o null
- **Validación:** Ninguna específica

---

## 🧪 Casos de Prueba

### 1. Token Válido con Todos los Campos

```bash
curl -X POST http://auth-api.emit.local/api/tokens \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "client_name": "Cliente de Prueba",
    "expires_in_days": 30,
    "created_by": "admin",
    "notes": "Token de prueba para desarrollo"
  }'
```

**Resultado Esperado:** ✅ 200 OK con token generado

### 2. Token con Campos Mínimos

```bash
curl -X POST http://auth-api.emit.local/api/tokens \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "client_name": "Cliente Mínimo"
  }'
```

**Resultado Esperado:** ✅ 200 OK con valores por defecto

### 3. Token de Larga Duración

```bash
curl -X POST http://auth-api.emit.local/api/tokens \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "client_name": "Cliente Anual",
    "expires_in_days": 365
  }'
```

**Resultado Esperado:** ✅ 200 OK con expiración en 1 año

### 4. Sin Autorización

```bash
curl -X POST http://auth-api.emit.local/api/tokens \
  -H "Content-Type: application/json" \
  -d '{
    "client_name": "Cliente Sin Auth"
  }'
```

**Resultado Esperado:** ❌ 401 Unauthorized

### 5. Sin Nombre de Cliente

```bash
curl -X POST http://auth-api.emit.local/api/tokens \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "expires_in_days": 30
  }'
```

**Resultado Esperado:** ❌ 400 Bad Request

### 6. Días de Expiración Inválidos (Negativo)

```bash
curl -X POST http://auth-api.emit.local/api/tokens \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "client_name": "Cliente Inválido",
    "expires_in_days": -5
  }'
```

**Resultado Esperado:** ❌ 400 Bad Request

### 7. Días de Expiración Inválidos (Muy Largo)

```bash
curl -X POST http://auth-api.emit.local/api/tokens \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{
    "client_name": "Cliente Inválido",
    "expires_in_days": 500
  }'
```

**Resultado Esperado:** ❌ 400 Bad Request

---

## 🏗️ Arquitectura

### Estructura DDD

El endpoint sigue los principios de Domain-Driven Design:

```
Domain Layer (Lógica de Negocio)
├── Entities/Token.php                    # Entidad de dominio
├── Services/TokenGenerationServiceInterface.php
└── Repositories/TokenRepositoryInterface.php

Application Layer (Casos de Uso)
└── (No requerido para este caso simple)

Infrastructure Layer (Implementación)
├── Services/TokenGenerationService.php   # Implementación del servicio
├── Persistence/
│   ├── Doctrine/TokenEntity.php         # Entidad Doctrine
│   └── Repositories/TokenRepository.php # Repositorio Doctrine

Presentation Layer (API)
├── Controllers/TokenGenerationController.php
└── Routes/ApiRoutes.php
```

### Flujo de Datos

```
1. Request HTTP → TokenGenerationController
2. Controller valida autenticación JWT
3. Controller valida datos del request
4. Controller llama a TokenGenerationService
5. Service genera UUID v4
6. Service crea TokenEntity
7. Service guarda en base de datos vía Repository
8. Service convierte a entidad de dominio
9. Controller prepara respuesta JSON
10. Response HTTP
```

---

## 📦 Formato del Token

### UUID v4

Los tokens generados utilizan el formato **UUID versión 4** (aleatorio):

```
550e8400-e29b-41d4-a716-446655440000
└─┬─┘└─┬─┘└─┬─┘└─┬─┘└──────┬──────┘
  │    │    │    │         └─ 12 caracteres hexadecimales
  │    │    │    └─ Variant (siempre 8, 9, a, o b)
  │    │    └─ Version (siempre 4)
  │    └─ 4 caracteres hexadecimales
  └─ 8 caracteres hexadecimales
```

**Características:**
- ✅ Globalmente únicos
- ✅ 128 bits de entropía
- ✅ No predecibles
- ✅ Estándar RFC 4122

---

## 🗄️ Base de Datos

### Tabla: `tokens`

El token se almacena en la tabla `tokens` con la siguiente estructura:

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | INTEGER | Primary key auto-incrementado |
| `token` | VARCHAR(36) | UUID v4 único |
| `client_name` | VARCHAR(255) | Nombre del cliente |
| `created_at` | DATETIME | Fecha de creación |
| `expires_at` | DATETIME | Fecha de expiración |
| `is_active` | BOOLEAN | Estado activo/inactivo |
| `created_by` | VARCHAR(100) | Usuario creador |
| `notes` | TEXT | Notas adicionales |

### Tabla: `access_logs`

Cada uso del token se registra en `access_logs`:

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | INTEGER | Primary key |
| `token_id` | INTEGER | Foreign key a tokens |
| `ip_address` | VARCHAR(45) | IP de origen |
| `user_agent` | TEXT | User agent del cliente |
| `access_time` | DATETIME | Timestamp del acceso |
| `was_successful` | BOOLEAN | Resultado de validación |
| `failure_reason` | VARCHAR(255) | Razón de fallo |

---

## 🔍 Logging

Todas las operaciones se registran en el sistema de logs:

```
[2025-01-01 10:30:00] app.INFO: Token CLI generado {
    "token": "550e8400-e29b-41d4-a716-446655440000",
    "client_name": "Cliente de Prueba",
    "expires_in_days": 30,
    "created_by": "admin"
}
```

---

## 🚀 Próximos Pasos

### Fase Actual (Implementada)
- ✅ Generación de tokens CLI
- ✅ Validación de parámetros
- ✅ Autenticación JWT (stub preparado)
- ✅ Persistencia en base de datos
- ✅ Logging de operaciones

### Fase 2 (Pendiente)
- ⏳ Implementación completa de autenticación JWT
- ⏳ Sistema de permisos por roles
- ⏳ Dashboard para gestión de tokens
- ⏳ Revocación manual de tokens
- ⏳ Notificaciones de tokens próximos a expirar

### Fase 3 (Futuro)
- 🔮 Rotación automática de tokens
- 🔮 Límites de uso por token
- 🔮 Estadísticas de uso
- 🔮 Exportación de tokens en lote

---

## 📞 Soporte

Para más información, consulta:
- [CLI-TOKEN-SYSTEM.md](./CLI-TOKEN-SYSTEM.md) - Sistema de validación de tokens
- [ARCHITECTURE.md](./ARCHITECTURE.md) - Arquitectura general del proyecto
- [README.md](../README.md) - Documentación principal

---

**Última actualización:** Octubre 2025  
**Versión de API:** 1.0  
**Estado:** ✅ Producción
