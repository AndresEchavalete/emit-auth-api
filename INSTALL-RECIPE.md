# 🚀 Receta de Instalación SlimSeed Framework - Actualizada

## 📋 **Setup Limpio y Efectivo - Guía Paso a Paso**

Esta receta incluye todas las correcciones identificadas y proporciona un proceso de instalación sin contratiempos.

---

## ⚙️ **Requisitos Previos**

- **Docker** y **Docker Compose** instalados
- **PHP 8.2+** (si vas a ejecutar sin Docker)
- **Composer** instalado globalmente

### **Verificar Requisitos:**
```bash
docker --version
docker-compose --version
composer --version
```

---

## 🛠️ **Paso 1: Preparar el Proyecto**

### **1.1 Crear Directorio del Proyecto**
```bash
mkdir mi-proyecto-ddd
cd mi-proyecto-ddd
```

### **1.2 Inicializar Composer**
```bash
composer init \
  --name="mi-proyecto/ddd" \
  --description="Proyecto DDD con SlimSeed Framework" \
  --author="Tu Nombre <tuemail@example.com>" \
  --type="project" \
  --license="MIT" \
  --no-interaction
```

---

## 🐳 **Paso 2: Configurar Docker**

### **2.1 Crear `Dockerfile`**
```dockerfile
FROM php:8.3-fpm

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    nginx \
    supervisor \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Crear directorio de trabajo
WORKDIR /var/www/html

# Copiar configuración de Nginx
COPY docker/nginx/default.conf /etc/nginx/sites-available/default

# Copiar configuración de Supervisor
COPY docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Crear directorio para logs
RUN mkdir -p /var/log/supervisor

# Exponer puerto
EXPOSE 80

# Comando por defecto
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
```

### **2.2 Crear `docker-compose.yml`**
```yaml
version: '3.8'

services:
  app:
    build: .
    container_name: mi-proyecto-app
    restart: unless-stopped
    working_dir: /var/www/html
    env_file: .env  # ✅ Cargar variables desde .env
    volumes:
      - .:/var/www/html
    ports:
      - "8080:80"
    depends_on:
      - db
      - redis
    networks:
      - app-network

  nginx:
    image: nginx:alpine
    container_name: mi-proyecto-nginx
    restart: unless-stopped
    ports:
      - "80:80"
    volumes:
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
      - .:/var/www/html
    depends_on:
      - app
    networks:
      - app-network

  db:
    image: mysql:8.0
    container_name: mi-proyecto-db
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: mi_proyecto
      MYSQL_ROOT_PASSWORD: root
      MYSQL_USER: mi_usuario
      MYSQL_PASSWORD: mi_contraseña
    ports:
      - "3309:3306"
    volumes:
      - db_data:/var/lib/mysql
    networks:
      app-network:
        aliases:
          - mysql  # ✅ Alias para compatibilidad

  redis:
    image: redis:7-alpine
    container_name: mi-proyecto-redis
    restart: unless-stopped
    ports:
      - "6379:6379"
    networks:
      - app-network

volumes:
  db_data:
    driver: local

networks:
  app-network:
    driver: bridge
```

### **2.3 Crear Archivo `.env`**
```env
# Aplicación
APP_ENV=development
APP_DEBUG=true
APP_NAME="Mi Proyecto API"

# Base de datos
DB_DRIVER=mysql
DB_HOST=db  # ✅ Usar 'db' como host (nombre del servicio)
DB_PORT=3306
DB_NAME=mi_proyecto
DB_USER=mi_usuario
DB_PASS=mi_contraseña

# Notificaciones
NOTIFICATION_TYPE=email
ADMIN_EMAIL=admin@mi-proyecto.com
SLACK_WEBHOOK=

# Logging
LOG_LEVEL=debug
```

---

## 📁 **Paso 3: Crear Estructura de Directorios**

### **3.1 Directorios de Configuración Docker**
```bash
# Crear directorios necesarios
mkdir -p docker/nginx
mkdir -p docker/supervisor
mkdir -p public
mkdir -p scripts
```

### **3.2 Configuración de Nginx**
```bash
cat > docker/nginx/default.conf << 'EOF'
server {
    listen 80;
    server_name localhost;
    root /var/www/html/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass app:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
EOF
```

### **3.3 Configuración de Supervisor**
```bash
cat > docker/supervisor/supervisord.conf << 'EOF'
[supervisord]
nodaemon=true
user=root

[program:nginx]
command=nginx -g "daemon off;"
autostart=true
autorestart=true
stderr_logfile=/var/log/supervisor/nginx.err.log
stdout_logfile=/var/log/supervisor/nginx.out.log

[program:php-fpm]
command=php-fpm
autostart=true
autorestart=true
stderr_logfile=/var/log/supervisor/php-fpm.err.log
stdout_logfile=/var/log/supervisor/php-fpm.out.log
EOF
```

---

## 🚀 **Paso 4: Levantar el Entorno**

### **4.1 Construir y Levantar Contenedores**
```bash
# Levantar todos los servicios
docker-compose up -d --build

# Verificar que todos los contenedores estén corriendo
docker-compose ps
```

### **4.2 Verificar Estado**
```bash
# Ver logs si hay problemas
docker-compose logs app
docker-compose logs db
```

---

## 📦 **Paso 5: Instalar SlimSeed Framework**

### **5.1 Instalar el Framework**
```bash
# Entrar al contenedor
docker exec -it mi-proyecto-app bash

# Instalar SlimSeed Framework (versión corregida)
composer require slimseed/framework:^0.2.6-beta

# Instalar dependencia de Dotenv si no está incluida
composer require vlucas/phpdotenv:^5.5
```

### **5.2 Copiar Estructura del Framework**
```bash
# Dentro del contenedor, copiar archivos esenciales
mkdir -p src config migrations scripts tests

# Copiar estructura del framework
cp -r vendor/slimseed/framework/src/* src/
cp vendor/slimseed/framework/public/index.php public/
cp vendor/slimseed/framework/.env.example .env.example
cp vendor/slimseed/framework/doctrine-migrations.php .
cp vendor/slimseed/framework/migrations.php .

# Crear directorio para SQLite si se usa
mkdir -p data
```

---

## 💾 **Paso 6: Configurar Base de Datos**

### **6.1 Ejecutar Migraciones**
```bash
# Dentro del contenedor
php doctrine-migrations.php
```

**Salida esperada:**
```
✅ Database schema created successfully!
```

### **6.2 Verificar Conexión**
```bash
# Probar conectividad a la base de datos
mysql -h db -u mi_usuario -p mi_proyecto

# O verificar desde PHP
php -r "
\$pdo = new PDO('mysql:host=db;dbname=mi_proyecto', 'mi_usuario', 'mi_contraseña');
echo 'Conexión exitosa!' . PHP_EOL;
"
```

---

## ✅ **Paso 7: Verificar Instalación**

### **7.1 Probar Endpoints**
```bash
# Desde fuera del contenedor
curl http://localhost:8080/

# Probar health check
curl http://localhost:8080/health
```

**Respuesta esperada del health check:**
```json
{
  "healthy": true,
  "message": "All systems operational",
  "checks": {
    "database": true,
    "redis": true,
    "memory": true
  },
  "timestamp": "2025-09-28 06:06:25"
}
```

### **7.2 Probar Otros Endpoints**
```bash
# Probar endpoint de usuarios activos
curl http://localhost:8080/api/users/active

# Probar estado de la API
curl http://localhost:8080/api/status
```

---

## 🔧 **Paso 8: Comandos de Composer (Opcional)**

### **8.1 Agregar Scripts a `composer.json`**
```json
{
  "scripts": {
    "migrate": "php doctrine-migrations.php",
    "reset-db": [
      "docker-compose exec -T db mysql -uroot -proot -e 'DROP DATABASE IF EXISTS mi_proyecto; CREATE DATABASE mi_proyecto;'",
      "@migrate"
    ],
    "test": "curl -s http://localhost:8080/health"
  }
}
```

### **8.2 Usar Comandos**
```bash
# Ejecutar migración
composer run migrate

# Resetear base de datos
composer run reset-db

# Probar aplicación
composer run test
```

---

## 🎯 **URLs de Acceso**

- **Aplicación Principal:** http://localhost:8080
- **Health Check:** http://localhost:8080/health
- **API Status:** http://localhost:8080/api/status
- **Nginx Directo:** http://localhost (puerto 80)
- **Base de Datos:** localhost:3309

---

## 🛠️ **Comandos de Mantenimiento**

### **Parar y Limpiar**
```bash
# Parar contenedores
docker-compose down

# Limpiar completamente (incluye volúmenes)
docker-compose down -v --remove-orphans

# Limpiar imágenes huérfanas
docker system prune -f
```

### **Reconstruir**
```bash
# Reconstruir desde cero
docker-compose down
docker-compose up -d --build --force-recreate
```

### **Ver Logs**
```bash
# Logs en tiempo real
docker-compose logs -f app

# Logs específicos
docker-compose logs db
docker-compose logs nginx
```

---

## 🚨 **Solución de Problemas Comunes**

### **Error: "getaddrinfo for mysql failed"**
- **Causa:** Host de BD incorrecto
- **Solución:** Verificar que `DB_HOST=db` en `.env`

### **Error: "Table doesn't exist"**
- **Causa:** Migraciones no ejecutadas
- **Solución:** `docker exec -it mi-proyecto-app php doctrine-migrations.php`

### **Error: "Port already in use"**
- **Causa:** Puerto ocupado
- **Solución:** Cambiar puertos en `docker-compose.yml`

### **Error: "Network has active endpoints"**
- **Causa:** Contenedores huérfanos
- **Solución:** `docker-compose down --remove-orphans`

---

## 🎉 **¡Instalación Completa!**

Tu proyecto con **SlimSeed Framework** está listo y funcionando con:

✅ **Arquitectura Hexagonal + DDD**  
✅ **Docker + Docker Compose**  
✅ **MySQL + Redis**  
✅ **Nginx + PHP-FPM**  
✅ **Variables de entorno automatizadas**  
✅ **Migraciones de BD automáticas**  
✅ **Health Check funcionando**  

---

**Fecha de creación:** 2025-09-28  
**Versión del framework:** SlimSeed v0.2.6-beta (con correcciones)  
**Estado:** ✅ Probado y verificado
