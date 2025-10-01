# 🗂️ Estructura de Persistencia Reorganizada

## 📁 Nueva Estructura de Directorios

```
src/Infrastructure/Persistence/
├── Doctrine/                          # Entidades de Doctrine
│   ├── AccessLogEntity.php           # Entidad para logs de acceso
│   ├── HealthStatusEntity.php        # Entidad para estado de salud
│   ├── TokenEntity.php               # Entidad para tokens CLI
│   └── UserEntity.php                # Entidad para usuarios
├── Repositories/                      # Repositorios de datos
│   ├── AccessLogRepository.php       # Repositorio para logs de acceso
│   ├── DoctrineHealthStatusRepository.php # Repositorio Doctrine para estado de salud
│   ├── DoctrineUserRepository.php    # Repositorio Doctrine para usuarios
│   ├── HealthStatusRepository.php    # Repositorio PDO para estado de salud
│   └── TokenRepository.php           # Repositorio para tokens CLI
└── Mappers/                          # Mappers entre entidades y DTOs
    ├── HealthStatusMapper.php        # Mapper para estado de salud
    └── UserMapper.php                # Mapper para usuarios
```

## 🎯 **Separación de Responsabilidades**

### **📋 Entidades (Doctrine/)**
- **Propósito**: Representan la estructura de datos en la base de datos
- **Responsabilidad**: Mapeo objeto-relacional (ORM)
- **Tecnología**: Doctrine ORM con atributos PHP 8
- **Ejemplos**: `TokenEntity`, `AccessLogEntity`, `UserEntity`

### **🗄️ Repositorios (Repositories/)**
- **Propósito**: Implementan la lógica de acceso a datos
- **Responsabilidad**: Consultas, persistencia y operaciones CRUD
- **Tecnología**: Doctrine EntityManager
- **Ejemplos**: `TokenRepository`, `AccessLogRepository`

### **🔄 Mappers (Mappers/)**
- **Propósito**: Convierten entre entidades y DTOs de dominio
- **Responsabilidad**: Transformación de datos entre capas
- **Tecnología**: PHP puro
- **Ejemplos**: `UserMapper`, `HealthStatusMapper`

## ✅ **Beneficios de la Nueva Estructura**

### **1. Separación Clara de Responsabilidades**
- **Entidades**: Solo mapeo ORM
- **Repositorios**: Solo lógica de acceso a datos
- **Mappers**: Solo transformación de datos

### **2. Mejor Organización**
- Fácil localización de archivos
- Estructura intuitiva y escalable
- Separación por tipo de responsabilidad

### **3. Mantenibilidad**
- Cambios en entidades no afectan repositorios
- Repositorios independientes de la estructura ORM
- Mappers reutilizables

### **4. Testabilidad**
- Repositorios fáciles de mockear
- Entidades simples de testear
- Mappers aislados y unitarios

## 🔧 **Archivos Afectados por la Reorganización**

### **Movidos:**
- `TokenRepository.php` → `src/Infrastructure/Persistence/Repositories/`
- `AccessLogRepository.php` → `src/Infrastructure/Persistence/Repositories/`
- `DoctrineHealthStatusRepository.php` → `src/Infrastructure/Persistence/Repositories/`
- `DoctrineUserRepository.php` → `src/Infrastructure/Persistence/Repositories/`
- `HealthStatusRepository.php` → `src/Infrastructure/Persistence/Repositories/`

### **Actualizados:**
- `src/Shared/Container/ContainerBuilder.php` - Imports actualizados
- Namespaces de todos los repositorios actualizados

### **Sin Cambios:**
- Entidades permanecen en `Doctrine/`
- Mappers permanecen en `Mappers/`

## 📋 **Namespaces Actualizados**

### **Antes:**
```php
namespace SlimSeed\Infrastructure\Persistence\Doctrine;
```

### **Después:**
```php
namespace SlimSeed\Infrastructure\Persistence\Repositories;
```

## 🎯 **Próximos Pasos Recomendados**

1. **Migrar repositorios legacy** a la nueva estructura
2. **Crear interfaces** para todos los repositorios
3. **Implementar tests** para la nueva estructura
4. **Documentar patrones** de uso

## ✅ **Estado Actual**

- ✅ Estructura de directorios creada
- ✅ Archivos movidos correctamente
- ✅ Namespaces actualizados
- ✅ Imports corregidos
- ✅ Sin errores de linting
- ✅ Contenedor de dependencias actualizado

---

**La nueva estructura está lista y funcionando correctamente.**
