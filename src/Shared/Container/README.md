# 🏗️ Container Builder - Framework DDD

Sistema de inyección de dependencias modular diseñado específicamente para arquitectura DDD (Domain-Driven Design).

## 🎯 **Características del Framework**

### **Arquitectura Modular por Capas**
- **ConfigDefinitions**: Configuraciones del sistema
- **DomainServiceDefinitions**: Servicios de dominio puros
- **InfrastructureServiceDefinitions**: Adaptadores de infraestructura
- **RepositoryDefinitions**: Repositorios de persistencia
- **UseCaseDefinitions**: Casos de uso de aplicación
- **ControllerDefinitions**: Controladores de presentación

### **Beneficios para DDD**

1. **Separación Clara de Capas**
   - Cada capa DDD tiene su propio archivo de definiciones
   - Dependencias fluyen correctamente (Domain ← Application ← Infrastructure/Presentation)

2. **Inversión de Dependencias**
   - Las capas superiores dependen de abstracciones
   - Las implementaciones concretas se inyectan desde la infraestructura

3. **Escalabilidad**
   - Fácil agregar nuevos servicios sin modificar archivos existentes
   - Nuevas capas pueden ser agregadas sin afectar las existentes

4. **Mantenibilidad**
   - Cambios en una capa no afectan otras
   - Código organizado y fácil de encontrar

## 📁 **Estructura del Sistema**

```
Container/
├── Definitions/
│   ├── ServiceDefinitions.php           # Orquestador principal
│   ├── ConfigDefinitions.php            # Configuraciones
│   ├── DomainServiceDefinitions.php     # Servicios de dominio
│   ├── InfrastructureServiceDefinitions.php # Servicios de infraestructura
│   ├── RepositoryDefinitions.php        # Repositorios
│   ├── UseCaseDefinitions.php          # Casos de uso
│   └── ControllerDefinitions.php        # Controladores
├── ContainerBuilder.php                 # Punto de entrada principal
└── README.md                           # Esta documentación
```

## 🚀 **Uso del Framework**

### **Construcción del Container**
```php
use SlimSeed\Shared\Container\ContainerBuilder;

$container = ContainerBuilder::build();
```

### **Obtención de Servicios**
```php
// Servicios de dominio
$authService = $container->get(AuthService::class);

// Casos de uso
$authUseCase = $container->get(AuthUseCase::class);

// Controladores
$authController = $container->get(AuthController::class);
```

## 🔧 **Agregar Nuevos Servicios**

### **1. Servicio de Dominio**
```php
// En DomainServiceDefinitions.php
'MiNuevoServicio' => \DI\create()
    ->constructor(\DI\get('DependenciaInterface')),
```

### **2. Servicio de Infraestructura**
```php
// En InfrastructureServiceDefinitions.php
'MiInterfaz' => \DI\create('MiImplementacion')
    ->constructor(\DI\get('Configuracion')),
```

### **3. Repositorio**
```php
// En RepositoryDefinitions.php
'MiRepositorioInterface' => \DI\create('MiRepositorio')
    ->constructor(\DI\get('EntityManager')),
```

### **4. Caso de Uso**
```php
// En UseCaseDefinitions.php
'MiUseCase' => \DI\create()
    ->constructor(\DI\get('MiRepositorioInterface')),
```

### **5. Controlador**
```php
// En ControllerDefinitions.php
'MiController' => \DI\create()
    ->constructor(\DI\get('MiUseCase')),
```

## 🧪 **Testing**

### **Container de Testing**
```php
class TestContainerBuilder
{
    public static function build(): \DI\Container
    {
        $containerBuilder = new DIContainerBuilder();
        
        // Solo agregar definiciones necesarias para tests
        $containerBuilder->addDefinitions([
            ...ConfigDefinitions::getDefinitions(),
            ...DomainServiceDefinitions::getDefinitions(),
            // Solo lo necesario para el test
        ]);
        
        return $containerBuilder->build();
    }
}
```

### **Mock de Servicios**
```php
$container->set('MiServicio', $mockService);
```

## 📊 **Métricas de Mejora**

- **Líneas de código**: 252 → 20 (92% reducción en archivo principal)
- **Modularidad**: 1 archivo → 6 archivos especializados
- **Mantenibilidad**: Alta (cambios aislados por capa)
- **Escalabilidad**: Excelente (fácil agregar nuevas capas)
- **Testabilidad**: Mejorada (cada módulo independiente)

## 🎯 **Patrones de Diseño Implementados**

1. **Builder Pattern**: Construcción paso a paso del container
2. **Strategy Pattern**: Diferentes estrategias de definición por capa
3. **Factory Pattern**: Creación de servicios complejos
4. **Dependency Injection**: Inyección automática de dependencias
5. **Separation of Concerns**: Cada archivo tiene una responsabilidad específica

## 🔄 **Migración desde Versión Anterior**

La nueva versión es **completamente compatible** con el código existente:

```php
// Código existente sigue funcionando
$container = ContainerBuilder::build();
$service = $container->get(MyService::class);
```

## 🚀 **Próximas Mejoras**

- [ ] Cache de definiciones para mejor rendimiento
- [ ] Validación de dependencias circulares
- [ ] Configuración por ambiente (dev, test, prod)
- [ ] Métricas de construcción del container
- [ ] Hot-reload en desarrollo

## 📚 **Referencias**

- [Domain-Driven Design](https://martinfowler.com/bliki/DomainDrivenDesign.html)
- [Dependency Injection](https://martinfowler.com/articles/injection.html)
- [PHP-DI Documentation](https://php-di.org/doc/)
