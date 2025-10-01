# 🏗️ Arquitectura SlimSeed DDD Framework

## 📋 **Resumen Ejecutivo**

SlimSeed DDD Framework implementa una arquitectura híbrida que combina **Domain-Driven Design (DDD)** con **Arquitectura Hexagonal (Ports & Adapters)**. Esta arquitectura garantiza separación de responsabilidades, testabilidad y mantenibilidad del código.

---

## 🎯 **Principios Arquitectónicos**

### **1. Domain-Driven Design (DDD)**
- **Ubiquitous Language**: Lenguaje común entre desarrolladores y expertos del dominio
- **Bounded Contexts**: Contextos delimitados con modelos específicos
- **Aggregates**: Entidades raíz que mantienen consistencia
- **Value Objects**: Objetos inmutables que representan conceptos del dominio
- **Domain Services**: Lógica de negocio que no pertenece a entidades

### **2. Arquitectura Hexagonal (Ports & Adapters)**
- **Ports**: Interfaces que definen contratos
- **Adapters**: Implementaciones concretas de los puertos
- **Independencia**: El dominio no depende de infraestructura
- **Testabilidad**: Fácil testing con mocks y stubs
- **Flexibilidad**: Intercambio fácil de implementaciones

### **3. SOLID Principles**
- **S**: Single Responsibility Principle
- **O**: Open/Closed Principle
- **L**: Liskov Substitution Principle
- **I**: Interface Segregation Principle
- **D**: Dependency Inversion Principle

---

## 🏛️ **Estructura de Capas**

```
src/
├── Domain/                 # 🎯 Capa de Dominio
│   ├── Entities/          # Entidades de negocio
│   ├── ValueObjects/      # Objetos de valor
│   ├── Services/          # Servicios de dominio
│   ├── Repositories/      # Interfaces de repositorio
│   └── Events/            # Eventos de dominio
├── Application/           # 🔄 Capa de Aplicación
│   ├── UseCases/         # Casos de uso
│   ├── DTOs/             # Data Transfer Objects
│   ├── Services/         # Servicios de aplicación
│   └── Handlers/         # Manejadores de eventos
├── Infrastructure/        # 🔧 Capa de Infraestructura
│   ├── Persistence/      # Repositorios concretos
│   ├── Services/         # Servicios externos
│   ├── Config/           # Configuraciones
│   └── External/         # Servicios externos
├── Presentation/         # 🌐 Capa de Presentación
│   ├── Controllers/      # Controladores HTTP
│   ├── Middleware/       # Middleware
│   ├── Routes/           # Definición de rutas
│   └── Traits/           # Traits reutilizables
└── Shared/              # 🤝 Código Compartido
    ├── Container/       # Inyección de dependencias
    ├── Exceptions/      # Excepciones base
    └── Utils/           # Utilidades
```

---

## 🎯 **Capa de Dominio (Domain Layer)**

### **Responsabilidades**
- Contiene la lógica de negocio pura
- Define las reglas del negocio
- Es independiente de frameworks y tecnologías
- No tiene dependencias externas

### **Componentes**

#### **Entities**
```php
class User {
    private UserId $id;
    private Email $email;
    private Password $password;
    private bool $isVerified;
    
    public function verifyEmail(): void {
        $this->isVerified = true;
        $this->addDomainEvent(new UserEmailVerified($this->id));
    }
}
```

#### **Value Objects**
```php
class Email {
    private string $value;
    
    public function __construct(string $email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException($email);
        }
        $this->value = $email;
    }
}
```

#### **Domain Services**
```php
class AuthService {
    public function authenticate(User $user, Password $password): bool {
        return $user->getPassword()->verify($password);
    }
}
```

#### **Repository Interfaces**
```php
interface UserRepositoryInterface {
    public function save(User $user): void;
    public function findByEmail(Email $email): ?User;
    public function findById(UserId $id): ?User;
}
```

---

## 🔄 **Capa de Aplicación (Application Layer)**

### **Responsabilidades**
- Orquesta la lógica de negocio
- Coordina entre dominio e infraestructura
- Maneja casos de uso específicos
- No contiene lógica de negocio

### **Componentes**

#### **Use Cases**
```php
class AuthUseCase {
    public function login(string $email, string $password): array {
        $user = $this->userRepository->findByEmail(new Email($email));
        
        if (!$user || !$this->authService->authenticate($user, new Password($password))) {
            throw new AuthenticationException('Invalid credentials');
        }
        
        $token = $this->jwtService->generateToken(['user_id' => $user->getId()]);
        
        return ['token' => $token, 'user' => new UserDTO($user)];
    }
}
```

#### **DTOs**
```php
class UserDTO {
    public function __construct(
        public readonly int $id,
        public readonly string $email,
        public readonly string $name,
        public readonly bool $isActive
    ) {}
}
```

---

## 🔧 **Capa de Infraestructura (Infrastructure Layer)**

### **Responsabilidades**
- Implementa interfaces del dominio
- Maneja persistencia de datos
- Integra con servicios externos
- Contiene configuraciones técnicas

### **Componentes**

#### **Repository Implementations**
```php
class DoctrineUserRepository implements UserRepositoryInterface {
    public function save(User $user): void {
        $entity = UserMapper::toDoctrineEntity($user);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();
    }
}
```

#### **External Services**
```php
class JwtService implements JwtServiceInterface {
    public function generateToken(array $payload): string {
        return JWT::encode($payload, $this->secret, 'HS256');
    }
}
```

#### **Configuration**
```php
class DatabaseConfig {
    public function createConnection(): PDO {
        return new PDO($this->dsn, $this->username, $this->password);
    }
}
```

---

## 🌐 **Capa de Presentación (Presentation Layer)**

### **Responsabilidades**
- Maneja peticiones HTTP
- Valida datos de entrada
- Formatea respuestas
- Aplica middleware

### **Componentes**

#### **Controllers**
```php
class AuthController {
    public function login(Request $request, Response $response): Response {
        $data = json_decode($request->getBody()->getContents(), true);
        
        try {
            $result = $this->authUseCase->login($data['email'], $data['password']);
            return $this->successResponse($response, $result);
        } catch (AuthenticationException $e) {
            return $this->errorResponse($response, $e->getMessage(), 401);
        }
    }
}
```

#### **Middleware**
```php
class AuthMiddleware {
    public function __invoke(Request $request, RequestHandler $handler): Response {
        $token = $this->extractToken($request);
        
        if (!$this->jwtService->validateToken($token)) {
            return new Response('Unauthorized', 401);
        }
        
        return $handler->handle($request);
    }
}
```

---

## 🤝 **Código Compartido (Shared Layer)**

### **Responsabilidades**
- Contiene código reutilizable
- Define interfaces comunes
- Maneja inyección de dependencias
- Proporciona utilidades

### **Componentes**

#### **Container Builder**
```php
class ContainerBuilder {
    public static function build(): Container {
        $containerBuilder = new DIContainerBuilder();
        
        // Configurar definiciones
        $containerBuilder->addDefinitions([
            UserRepositoryInterface::class => \DI\create(DoctrineUserRepository::class),
            JwtServiceInterface::class => \DI\create(JwtService::class),
            // ...
        ]);
        
        return $containerBuilder->build();
    }
}
```

---

## 🔄 **Flujo de Datos**

### **1. Request Flow**
```
HTTP Request → Middleware → Controller → UseCase → Domain Service → Repository
```

### **2. Response Flow**
```
Repository → Domain Service → UseCase → Controller → Middleware → HTTP Response
```

### **3. Error Handling**
```
Exception → Error Handler → Logging → Formatted Response
```

---

## 🧪 **Testing Strategy**

### **Unit Tests**
- **Domain Layer**: Entidades, Value Objects, Domain Services
- **Application Layer**: Use Cases, DTOs
- **Infrastructure Layer**: Repository implementations, External services

### **Integration Tests**
- **Application Layer**: Use Cases con repositorios reales
- **Infrastructure Layer**: Servicios con dependencias reales
- **Presentation Layer**: Controllers con casos de uso reales

### **End-to-End Tests**
- **API Tests**: Endpoints completos
- **Database Tests**: Persistencia real
- **External Services**: Integraciones reales

---

## 📊 **Patrones de Diseño Implementados**

### **Creational Patterns**
- **Factory**: `ResponseFactory` para crear respuestas
- **Builder**: `ResponseBuilder` para construcción fluida
- **Singleton**: `ContainerBuilder` para DI container

### **Structural Patterns**
- **Adapter**: Mappers entre Domain y Infrastructure
- **Facade**: Controllers como fachada para Use Cases
- **Decorator**: Middleware para funcionalidad transversal

### **Behavioral Patterns**
- **Strategy**: Diferentes formatters de respuesta
- **Observer**: Domain Events para notificaciones
- **Command**: Use Cases como comandos

---

## 🔧 **Configuración y Deployment**

### **Development**
```yaml
# docker-compose.yml
services:
  app:
    build: .
    volumes:
      - .:/var/www/html
    environment:
      - APP_ENV=development
```

### **Production**
```yaml
# docker-compose.prod.yml
services:
  app:
    build: .
    environment:
      - APP_ENV=production
      - APP_DEBUG=false
```

---

## 📈 **Métricas y Monitoreo**

### **Performance Metrics**
- **Response Time**: Tiempo de respuesta promedio
- **Throughput**: Requests por segundo
- **Memory Usage**: Uso de memoria
- **CPU Usage**: Uso de CPU

### **Business Metrics**
- **User Registration**: Usuarios registrados
- **Authentication Success**: Tasa de éxito de autenticación
- **Error Rate**: Tasa de errores
- **Active Users**: Usuarios activos

---

## 🚀 **Escalabilidad**

### **Horizontal Scaling**
- **Load Balancer**: Distribución de carga
- **Multiple Instances**: Múltiples instancias de la aplicación
- **Database Sharding**: Particionado de base de datos
- **Cache Clustering**: Clúster de caché

### **Vertical Scaling**
- **Resource Optimization**: Optimización de recursos
- **Memory Management**: Gestión de memoria
- **CPU Optimization**: Optimización de CPU
- **I/O Optimization**: Optimización de I/O

---

## 🔒 **Seguridad**

### **Authentication**
- **JWT Tokens**: Tokens seguros
- **Password Hashing**: Hash de contraseñas
- **Rate Limiting**: Limitación de velocidad
- **Session Management**: Gestión de sesiones

### **Authorization**
- **Role-Based Access**: Control de acceso basado en roles
- **Permission System**: Sistema de permisos
- **Resource Protection**: Protección de recursos
- **API Security**: Seguridad de API

---

## 📚 **Documentación**

### **API Documentation**
- **OpenAPI/Swagger**: Documentación de API
- **Postman Collections**: Colecciones de Postman
- **Bruno Collections**: Colecciones de Bruno
- **Insomnia Collections**: Colecciones de Insomnia

### **Code Documentation**
- **PHPDoc**: Documentación de código
- **Architecture Docs**: Documentación de arquitectura
- **Deployment Guides**: Guías de despliegue
- **Troubleshooting**: Solución de problemas

---

## 🎯 **Conclusión**

La arquitectura SlimSeed DDD Framework proporciona:

1. **Separación clara** de responsabilidades
2. **Testabilidad** completa en todos los niveles
3. **Mantenibilidad** del código a largo plazo
4. **Escalabilidad** horizontal y vertical
5. **Flexibilidad** para cambios futuros
6. **Performance** optimizado
7. **Seguridad** integrada

Esta arquitectura garantiza que el framework sea una alternativa viable y superior a Laravel, manteniendo la simplicidad y el rendimiento como características principales.

---

*Documento creado: Enero 2025*
*Basado en: Sistema de autenticación emit-auth-api*
*Próxima revisión: Marzo 2025*
