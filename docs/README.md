# 📚 Documentación del Proyecto

Bienvenido a la documentación completa del **SlimSeed DDD Framework - EMIT Auth API**.

## 📑 Índice de Documentación

### 🏗️ **Arquitectura y Diseño**

#### [📐 ARCHITECTURE.md](./ARCHITECTURE.md)
Documentación completa de la arquitectura del sistema:
- Principios DDD (Domain-Driven Design)
- Arquitectura Hexagonal (Ports & Adapters)
- Capas y responsabilidades
- Patrones de diseño implementados
- Diagramas y flujos

#### [🗄️ PERSISTENCE-STRUCTURE.md](./PERSISTENCE-STRUCTURE.md)
Estructura y organización de la capa de persistencia:
- Separación de entidades y repositorios
- Convenciones de nomenclatura
- Estructura de directorios
- Mejores prácticas

---

### 🔧 **Instalación y Configuración**

#### [⚙️ INSTALL-RECIPE.md](./INSTALL-RECIPE.md)
Guía detallada paso a paso para instalar el proyecto:
- Requisitos previos
- Configuración del entorno
- Instalación de dependencias
- Configuración de Docker
- Migraciones de base de datos
- Troubleshooting

#### [⚡ FRAMEWORK-CHANGES.md](./FRAMEWORK-CHANGES.md)
Historial de cambios y evolución del framework:
- Mejoras implementadas
- Refactorizaciones importantes
- Nuevas características
- Cambios de arquitectura
- Lecciones aprendidas

---

### 🔐 **Sistema de Tokens CLI**

#### [🔑 CLI-TOKEN-SYSTEM.md](./CLI-TOKEN-SYSTEM.md)
Sistema completo de validación de tokens para CLI:
- Endpoint `/validate`
- Estructura de requests y responses
- Validaciones y seguridad
- Logging y auditoría
- Base de datos (tokens, access_logs)
- Ejemplos de uso

#### [🎯 TOKEN-GENERATION-API.md](./TOKEN-GENERATION-API.md)
API para generación de tokens CLI:
- Endpoint `POST /api/tokens`
- Autenticación JWT requerida
- Parámetros y validaciones
- Generación de UUID v4
- Casos de prueba completos
- Arquitectura DDD
- Ejemplos con curl

---

### 📊 **Análisis y Rendimiento**

#### [⚡ BENCHMARK.md](./BENCHMARK.md)
Resultados y análisis de pruebas de rendimiento:
- Métricas de rendimiento
- Comparación con Laravel
- Herramientas utilizadas (Apache Bench, wrk)
- Resultados detallados
- Interpretación de métricas
- Recomendaciones de optimización

---

### 📈 **Planificación y Roadmap**

#### [🎓 LESSONS-LEARNED.md](./LESSONS-LEARNED.md)
Aprendizajes y mejores prácticas del desarrollo:
- Decisiones de arquitectura
- Problemas encontrados y soluciones
- Patrones que funcionaron bien
- Errores a evitar
- Consejos para futuros desarrollos

#### [🗺️ ROADMAP.md](./ROADMAP.md)
Plan de desarrollo futuro del proyecto:
- Funcionalidades pendientes
- Mejoras planificadas
- Prioridades de desarrollo
- Versiones futuras
- Características experimentales

---

## 🚀 Inicio Rápido

### Para Desarrolladores Nuevos
1. Lee primero [INSTALL-RECIPE.md](./INSTALL-RECIPE.md)
2. Revisa [ARCHITECTURE.md](./ARCHITECTURE.md) para entender la estructura
3. Consulta [CLI-TOKEN-SYSTEM.md](./CLI-TOKEN-SYSTEM.md) para entender el sistema de autenticación

### Para Usuarios de la API
1. Comienza con [TOKEN-GENERATION-API.md](./TOKEN-GENERATION-API.md)
2. Revisa [CLI-TOKEN-SYSTEM.md](./CLI-TOKEN-SYSTEM.md) para validación
3. Consulta ejemplos en las colecciones de Postman/Insomnia

### Para Analistas de Rendimiento
1. Revisa [BENCHMARK.md](./BENCHMARK.md) para métricas actuales
2. Consulta [FRAMEWORK-CHANGES.md](./FRAMEWORK-CHANGES.md) para optimizaciones

---

## 📖 Convenciones de Documentación

### Formato
- Todos los documentos usan **Markdown**
- Los títulos principales usan emojis para facilitar identificación
- Los ejemplos de código incluyen sintaxis highlighting
- Las rutas son relativas al directorio del proyecto

### Estructura
Cada documento incluye:
- **Tabla de contenidos** (para documentos largos)
- **Descripción general** al inicio
- **Ejemplos prácticos** cuando aplica
- **Referencias cruzadas** a otros documentos
- **Fecha de última actualización**

### Actualización
- Los documentos se actualizan con cada cambio importante
- Las versiones antiguas se mantienen en el historial de Git
- Los cambios significativos se reflejan en [FRAMEWORK-CHANGES.md](./FRAMEWORK-CHANGES.md)

---

## 🔗 Enlaces Útiles

### Documentación Externa
- [Slim Framework](https://www.slimframework.com/docs/v4/)
- [Doctrine ORM](https://www.doctrine-project.org/projects/doctrine-orm/en/current/index.html)
- [PHP-DI](https://php-di.org/doc/)
- [PSR-7 (HTTP Messages)](https://www.php-fig.org/psr/psr-7/)
- [PSR-15 (HTTP Handlers)](https://www.php-fig.org/psr/psr-15/)

### Herramientas
- [Postman Collections](../postman/)
- [Docker Compose](../docker-compose.yml)
- [PHPUnit Tests](../tests/)

---

## 💡 Consejos

### Para Lectura Eficiente
- Usa el buscador de tu editor (Ctrl+F / Cmd+F)
- Los archivos están organizados por tema
- Los enlaces internos te llevan a secciones relacionadas

### Para Contribuir
- Mantén el mismo formato y estilo
- Agrega ejemplos cuando sea posible
- Actualiza el índice si creas nuevos documentos
- Usa lenguaje claro y conciso

---

## 📞 Soporte

Si tienes preguntas sobre la documentación:
1. Revisa primero el documento correspondiente
2. Busca en [LESSONS-LEARNED.md](./LESSONS-LEARNED.md)
3. Consulta el [README principal](../README.md)
4. Abre un issue en GitHub

---

**Mantenido por:** Andrés Echavalete  
**Última actualización:** Octubre 2025  
**Versión:** 1.0

---

⭐ **Esta documentación está en constante mejora. Tus sugerencias son bienvenidas!** ⭐
