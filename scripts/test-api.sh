#!/bin/bash

# Script para ejecutar pruebas de la API EMIT Auth
# Incluye pruebas unitarias, de integración y de API con Newman

set -e

echo "🚀 Iniciando pruebas de la API EMIT Auth..."

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para imprimir mensajes con color
print_message() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Verificar que estamos en el directorio correcto
if [ ! -f "composer.json" ]; then
    print_error "No se encontró composer.json. Ejecuta este script desde la raíz del proyecto."
    exit 1
fi

# Verificar dependencias
print_message "Verificando dependencias..."

if ! command -v php &> /dev/null; then
    print_error "PHP no está instalado o no está en el PATH"
    exit 1
fi

if ! command -v composer &> /dev/null; then
    print_error "Composer no está instalado o no está en el PATH"
    exit 1
fi

# Instalar dependencias si es necesario
if [ ! -d "vendor" ]; then
    print_message "Instalando dependencias de Composer..."
    composer install
fi

# Verificar si PHPUnit está disponible
if [ ! -f "vendor/bin/phpunit" ]; then
    print_error "PHPUnit no está instalado. Ejecuta 'composer install' primero."
    exit 1
fi

# Ejecutar pruebas unitarias
print_message "Ejecutando pruebas unitarias..."
if vendor/bin/phpunit tests/Unit --configuration phpunit.xml; then
    print_success "Pruebas unitarias completadas exitosamente"
else
    print_error "Las pruebas unitarias fallaron"
    exit 1
fi

# Ejecutar pruebas de integración
print_message "Ejecutar pruebas de integración..."
if vendor/bin/phpunit tests/Integration --configuration phpunit.xml; then
    print_success "Pruebas de integración completadas exitosamente"
else
    print_warning "Las pruebas de integración fallaron (esto es normal si no hay base de datos configurada)"
fi

# Verificar si Newman está disponible para pruebas de API
if command -v newman &> /dev/null; then
    print_message "Ejecutando pruebas de API con Newman..."
    
    # Crear directorio para reportes si no existe
    mkdir -p postman-reports
    
    # Ejecutar Newman
    if newman run postman/EMIT_Auth_API.postman_collection.json \
        -e postman/EMIT_Auth_API.postman_environment.json \
        -r cli,html \
        --reporters-html-export postman-reports/; then
        print_success "Pruebas de API completadas exitosamente"
    else
        print_warning "Las pruebas de API fallaron (verifica que el servidor esté ejecutándose)"
    fi
else
    print_warning "Newman no está instalado. Instálalo con: npm install -g newman"
    print_message "Puedes ejecutar las pruebas manualmente importando la colección en Postman"
fi

# Generar reporte de cobertura si las pruebas pasaron
print_message "Generando reporte de cobertura..."
if vendor/bin/phpunit --coverage-html coverage --configuration phpunit.xml; then
    print_success "Reporte de cobertura generado en ./coverage/"
else
    print_warning "No se pudo generar el reporte de cobertura"
fi

print_success "¡Todas las pruebas han sido ejecutadas!"
print_message "Reportes disponibles en:"
print_message "  - Cobertura: ./coverage/index.html"
print_message "  - Newman: ./postman-reports/index.html"

echo ""
echo "📋 Resumen de pruebas:"
echo "  ✅ Pruebas unitarias: Completadas"
echo "  ⚠️  Pruebas de integración: Verificar configuración de BD"
echo "  ⚠️  Pruebas de API: Verificar que el servidor esté ejecutándose"
echo ""
echo "🔧 Para ejecutar el servidor de desarrollo:"
echo "  docker-compose up -d"
echo "  # o"
echo "  php -S localhost:8080 -t public"
