# 🚀 Sistema de Benchmarking: SlimSeed DDD vs Laravel

Este documento describe el sistema completo de benchmarking implementado para comparar el rendimiento entre SlimSeed DDD y Laravel.

## 📋 Tabla de Contenidos

- [Instalación](#instalación)
- [Configuración](#configuración)
- [Endpoints de Benchmark](#endpoints-de-benchmark)
- [Scripts Disponibles](#scripts-disponibles)
- [Ejecución de Tests](#ejecución-de-tests)
- [Interpretación de Resultados](#interpretación-de-resultados)
- [Comparación con Laravel](#comparación-con-laravel)

## 🛠 Instalación

### 1. Instalar Herramientas de Benchmarking

```bash
# Instalar herramientas necesarias
composer benchmark:install-tools

# O manualmente:
sudo apt-get install apache2-utils curl jq
```

### 2. Verificar Endpoints

```bash
# Verificar que SlimSeed esté funcionando
curl http://localhost:8080/api/benchmark/hello

# Respuesta esperada:
# {"message":"Hello World","timestamp":1234567890,"framework":"SlimSeed DDD"}
```

## ⚙️ Configuración

### Variables de Configuración

Los scripts de benchmark usan las siguientes URLs por defecto:

- **SlimSeed DDD**: `http://localhost:8080`
- **Laravel**: `http://localhost:8000`

Puedes modificar estas URLs editando los scripts o pasando parámetros.

### Configuración de Tests

- **Requests por defecto**: 10,000
- **Concurrencia por defecto**: 100
- **Duración (wrk)**: 30 segundos

## 🎯 Endpoints de Benchmark

### 1. Hello World (`/api/benchmark/hello`)
- **Propósito**: Medir overhead mínimo del framework
- **Operación**: Respuesta JSON simple
- **Métricas**: RPS, latencia, tiempo de respuesta

### 2. Database Query (`/api/benchmark/db-query`)
- **Propósito**: Medir rendimiento en consultas a BD
- **Operación**: `SELECT * FROM users`
- **Métricas**: RPS con acceso a datos

### 3. Calculation (`/api/benchmark/calculation`)
- **Propósito**: Medir rendimiento CPU-intensivo
- **Operación**: 1000 iteraciones de cálculo
- **Métricas**: RPS en operaciones CPU

### 4. Data Processing (`/api/benchmark/data-processing`)
- **Propósito**: Medir procesamiento de datos
- **Operación**: Validación y conteo de datos JSON
- **Métricas**: RPS en procesamiento

### 5. Complex Operation (`/api/benchmark/complex`)
- **Propósito**: Medir operaciones complejas reales
- **Operación**: BD + cálculos + lógica de negocio
- **Métricas**: RPS en escenarios reales

### 6. System Info (`/api/benchmark/system-info`)
- **Propósito**: Monitoreo de recursos
- **Operación**: Información de memoria y sistema
- **Métricas**: Uso de memoria, PHP version

## 📜 Scripts Disponibles

### 1. Benchmark Básico
```bash
composer benchmark
# o
./scripts/benchmark.sh
```

**Características:**
- Tests básicos con Apache Bench
- Comparación directa SlimSeed vs Laravel
- Reporte en Markdown

### 2. Benchmark Avanzado
```bash
composer benchmark:advanced
# o
./scripts/benchmark-advanced.sh
```

**Características:**
- Múltiples herramientas (ab, wrk)
- Tests de carga progresiva
- Tests de memoria
- Reporte HTML interactivo
- Métricas en CSV

### 3. Instalación de Herramientas
```bash
composer benchmark:install-tools
# o
./scripts/install-benchmark-tools.sh
```

**Instala:**
- Apache Bench (ab)
- curl
- jq (procesamiento JSON)
- wrk (opcional)
- Herramientas de monitoreo

### 4. Crear Benchmark Laravel
```bash
composer benchmark:create-laravel
# o
./scripts/create-laravel-benchmark.sh
```

**Genera:**
- Proyecto Laravel completo
- Endpoints equivalentes
- Configuración de BD
- Scripts de setup

## 🧪 Ejecución de Tests

### Test Rápido (Solo SlimSeed)
```bash
# Verificar que funcione
curl http://localhost:8080/api/benchmark/hello

# Ejecutar benchmark básico
composer benchmark
```

### Test Completo (SlimSeed + Laravel)
```bash
# 1. Crear proyecto Laravel
composer benchmark:create-laravel

# 2. Configurar Laravel
cd ../laravel-benchmark
composer install
./setup-benchmark.sh
php artisan serve --port=8000 &

# 3. Ejecutar benchmark avanzado
cd ../emit-auth-api-ddd
composer benchmark:advanced
```

### Test Personalizado
```bash
# Modificar parámetros en el script
./scripts/benchmark-advanced.sh

# O usar Apache Bench directamente
ab -n 10000 -c 100 http://localhost:8080/api/benchmark/hello
```

## 📊 Interpretación de Resultados

### Métricas Clave

1. **RPS (Requests Per Second)**
   - Mide throughput del sistema
   - Mayor = mejor rendimiento
   - Ideal: >1000 RPS para APIs simples

2. **Time per Request (ms)**
   - Latencia promedio por request
   - Menor = mejor rendimiento
   - Ideal: <10ms para APIs simples

3. **Failed Requests**
   - Requests que fallaron
   - Debe ser 0 o muy bajo
   - Indica estabilidad del sistema

4. **Memory Usage**
   - Uso de memoria durante tests
   - Menor = mejor eficiencia
   - Monitoreo de memory leaks

### Comparación de Frameworks

| Métrica | SlimSeed DDD | Laravel | Ventaja |
|---------|--------------|---------|---------|
| Hello World RPS | ~X,XXX | ~X,XXX | SlimSeed |
| DB Query RPS | ~X,XXX | ~X,XXX | Laravel |
| Memory Usage | ~X MB | ~X MB | SlimSeed |
| Startup Time | ~X ms | ~X ms | SlimSeed |

*Nota: Los valores reales dependen del hardware y configuración*

## 🔄 Comparación con Laravel

### Ventajas de SlimSeed DDD

1. **Menor Overhead**
   - Framework más ligero
   - Menos dependencias
   - Inicio más rápido

2. **Mejor Rendimiento en APIs Simples**
   - Menos abstracciones
   - Código más directo
   - Menor uso de memoria

3. **Arquitectura DDD**
   - Separación clara de responsabilidades
   - Código más mantenible
   - Testabilidad mejorada

### Ventajas de Laravel

1. **Ecosistema Maduro**
   - Más paquetes disponibles
   - Comunidad más grande
   - Documentación extensa

2. **Funcionalidades Avanzadas**
   - ORM más potente
   - Sistema de cache integrado
   - Queue system

3. **Desarrollo Rápido**
   - Artisan commands
   - Generadores automáticos
   - Convenciones establecidas

## 📈 Análisis de Resultados

### Escenarios de Uso

1. **APIs Simples (CRUD)**
   - SlimSeed DDD: Mejor rendimiento
   - Laravel: Más funcionalidades

2. **APIs Complejas (Enterprise)**
   - SlimSeed DDD: Mejor control
   - Laravel: Más herramientas

3. **Microservicios**
   - SlimSeed DDD: Menor footprint
   - Laravel: Más overhead

### Recomendaciones

- **Usar SlimSeed DDD cuando:**
  - Rendimiento es crítico
  - Aplicaciones simples a medianas
  - Control total sobre la arquitectura
  - Equipo con experiencia en DDD

- **Usar Laravel cuando:**
  - Desarrollo rápido es prioritario
  - Aplicaciones complejas
  - Necesitas ecosistema completo
  - Equipo con experiencia en Laravel

## 🐛 Troubleshooting

### Problemas Comunes

1. **"Connection refused"**
   ```bash
   # Verificar que los servicios estén corriendo
   curl http://localhost:8080/health
   curl http://localhost:8000/health
   ```

2. **"ab: command not found"**
   ```bash
   # Instalar Apache Bench
   composer benchmark:install-tools
   ```

3. **"Permission denied"**
   ```bash
   # Dar permisos de ejecución
   chmod +x scripts/*.sh
   ```

4. **Laravel no responde**
   ```bash
   # Verificar configuración
   cd ../laravel-benchmark
   php artisan config:clear
   php artisan serve --port=8000
   ```

## 📝 Personalización

### Agregar Nuevos Tests

1. **Crear endpoint en BenchmarkController**
2. **Agregar ruta en ApiRoutes**
3. **Actualizar scripts de benchmark**
4. **Documentar en este archivo**

### Modificar Configuración

Edita las variables en los scripts:
- `REQUESTS`: Número de requests
- `CONCURRENCY`: Nivel de concurrencia
- `DURATION`: Duración de tests (wrk)

## 🤝 Contribuir

Para mejorar el sistema de benchmarking:

1. Fork el proyecto
2. Crea una rama para tu feature
3. Implementa mejoras
4. Ejecuta tests
5. Envía Pull Request

## 📚 Referencias

- [Apache Bench Documentation](https://httpd.apache.org/docs/2.4/programs/ab.html)
- [wrk Documentation](https://github.com/wg/wrk)
- [Laravel Performance](https://laravel.com/docs/performance)
- [Slim Framework](https://www.slimframework.com/)
