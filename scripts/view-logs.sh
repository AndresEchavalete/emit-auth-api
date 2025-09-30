#!/bin/bash

# ===========================================
# Script para visualizar logs del sistema
# ===========================================

set -e

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para mostrar ayuda
show_help() {
    echo -e "${BLUE}📋 Script de Visualización de Logs${NC}"
    echo ""
    echo "Uso: $0 [OPCIÓN]"
    echo ""
    echo "Opciones:"
    echo "  -a, --all          Mostrar todos los logs"
    echo "  -e, --error        Mostrar solo logs de error"
    echo "  -a, --auth         Mostrar solo logs de autenticación"
    echo "  -f, --follow       Seguir logs en tiempo real"
    echo "  -t, --tail N       Mostrar últimas N líneas (default: 50)"
    echo "  -c, --clear        Limpiar logs"
    echo "  -h, --help         Mostrar esta ayuda"
    echo ""
    echo "Ejemplos:"
    echo "  $0 --all                    # Mostrar todos los logs"
    echo "  $0 --error --tail 100      # Mostrar últimos 100 errores"
    echo "  $0 --auth --follow         # Seguir logs de auth en tiempo real"
    echo "  $0 --clear                 # Limpiar todos los logs"
}

# Función para verificar si estamos en un contenedor Docker
check_environment() {
    if [ -f /.dockerenv ]; then
        # Estamos dentro del contenedor
        return 0
    elif command -v docker-compose >/dev/null 2>&1; then
        # Estamos en el host y docker-compose está disponible
        if ! docker-compose ps | grep -q "Up"; then
            echo -e "${RED}❌ Error: Los servicios de Docker no están ejecutándose${NC}"
            echo "Ejecuta: docker-compose up -d"
            exit 1
        fi
    else
        echo -e "${RED}❌ Error: docker-compose no está disponible${NC}"
        echo "Ejecuta desde el directorio del proyecto o usa: docker-compose exec app bash"
        exit 1
    fi
}

# Función para crear directorio de logs si no existe
ensure_log_directory() {
    if [ -f /.dockerenv ]; then
        # Estamos dentro del contenedor
        mkdir -p /var/www/html/storage/logs
    else
        # Estamos en el host
        docker-compose exec -T app bash -c "mkdir -p /var/www/html/storage/logs"
    fi
}

# Función para mostrar logs de la aplicación
show_app_logs() {
    local follow=$1
    local tail_lines=$2
    
    echo -e "${GREEN}📱 Logs de la Aplicación${NC}"
    echo "=================================="
    
    if [ -f /.dockerenv ]; then
        # Estamos dentro del contenedor - mostrar logs del sistema
        if [ "$follow" = true ]; then
            tail -f /var/log/apache2/error.log 2>/dev/null || echo "No hay logs de Apache disponibles"
        else
            tail -n "$tail_lines" /var/log/apache2/error.log 2>/dev/null || echo "No hay logs de Apache disponibles"
        fi
    else
        # Estamos en el host
        if [ "$follow" = true ]; then
            docker-compose logs -f app
        else
            docker-compose logs --tail="$tail_lines" app
        fi
    fi
}

# Función para mostrar logs de archivos
show_file_logs() {
    local log_type=$1
    local follow=$2
    local tail_lines=$3
    
    ensure_log_directory
    
    if [ -f /.dockerenv ]; then
        # Estamos dentro del contenedor
        local log_path="/var/www/html/storage/logs"
        
        case $log_type in
            "all")
                echo -e "${GREEN}📄 Todos los Logs de Archivos${NC}"
                echo "=================================="
                if [ "$follow" = true ]; then
                    tail -f "$log_path"/*.log 2>/dev/null || echo "No hay archivos de log disponibles"
                else
                    tail -n "$tail_lines" "$log_path"/*.log 2>/dev/null || echo "No hay archivos de log disponibles"
                fi
                ;;
            "error")
                echo -e "${RED}❌ Logs de Error${NC}"
                echo "=================="
                if [ "$follow" = true ]; then
                    tail -f "$log_path/error.log" 2>/dev/null || echo "No hay archivo de error.log"
                else
                    tail -n "$tail_lines" "$log_path/error.log" 2>/dev/null || echo "No hay archivo de error.log"
                fi
                ;;
            "auth")
                echo -e "${BLUE}🔐 Logs de Autenticación${NC}"
                echo "=========================="
                if [ "$follow" = true ]; then
                    tail -f "$log_path/auth.log" 2>/dev/null || echo "No hay archivo de auth.log"
                else
                    tail -n "$tail_lines" "$log_path/auth.log" 2>/dev/null || echo "No hay archivo de auth.log"
                fi
                ;;
        esac
    else
        # Estamos en el host
        case $log_type in
            "all")
                echo -e "${GREEN}📄 Todos los Logs de Archivos${NC}"
                echo "=================================="
                if [ "$follow" = true ]; then
                    docker-compose exec -T app bash -c "tail -f /var/www/html/storage/logs/*.log"
                else
                    docker-compose exec -T app bash -c "tail -n $tail_lines /var/www/html/storage/logs/*.log"
                fi
                ;;
            "error")
                echo -e "${RED}❌ Logs de Error${NC}"
                echo "=================="
                if [ "$follow" = true ]; then
                    docker-compose exec -T app bash -c "tail -f /var/www/html/storage/logs/error.log"
                else
                    docker-compose exec -T app bash -c "tail -n $tail_lines /var/www/html/storage/logs/error.log"
                fi
                ;;
            "auth")
                echo -e "${BLUE}🔐 Logs de Autenticación${NC}"
                echo "=========================="
                if [ "$follow" = true ]; then
                    docker-compose exec -T app bash -c "tail -f /var/www/html/storage/logs/auth.log"
                else
                    docker-compose exec -T app bash -c "tail -n $tail_lines /var/www/html/storage/logs/auth.log"
                fi
                ;;
        esac
    fi
}

# Función para limpiar logs
clear_logs() {
    echo -e "${YELLOW}🧹 Limpiando logs...${NC}"
    
    if [ -f /.dockerenv ]; then
        # Estamos dentro del contenedor
        echo '' > /var/www/html/storage/logs/app.log 2>/dev/null || true
        echo '' > /var/www/html/storage/logs/error.log 2>/dev/null || true
        echo '' > /var/www/html/storage/logs/auth.log 2>/dev/null || true
    else
        # Estamos en el host
        docker-compose exec -T app bash -c "echo '' > /var/www/html/storage/logs/app.log 2>/dev/null || true"
        docker-compose exec -T app bash -c "echo '' > /var/www/html/storage/logs/error.log 2>/dev/null || true"
        docker-compose exec -T app bash -c "echo '' > /var/www/html/storage/logs/auth.log 2>/dev/null || true"
    fi
    
    echo -e "${GREEN}✅ Logs limpiados${NC}"
}

# Función para mostrar estadísticas de logs
show_log_stats() {
    echo -e "${BLUE}📊 Estadísticas de Logs${NC}"
    echo "========================"
    
    ensure_log_directory
    
    if [ -f /.dockerenv ]; then
        # Estamos dentro del contenedor
        local log_path="/var/www/html/storage/logs"
        
        echo "Tamaño de archivos de log:"
        ls -lh "$log_path"/*.log 2>/dev/null || echo "No hay archivos de log"
        
        echo ""
        echo "Últimas 5 líneas de cada log:"
        echo "----------------------------"
        
        for log_file in app.log error.log auth.log; do
            echo -e "${YELLOW}--- $log_file ---${NC}"
            tail -n 5 "$log_path/$log_file" 2>/dev/null || echo "Archivo no encontrado"
            echo ""
        done
    else
        # Estamos en el host
        echo "Tamaño de archivos de log:"
        docker-compose exec -T app bash -c "ls -lh /var/www/html/storage/logs/*.log 2>/dev/null || echo 'No hay archivos de log'"
        
        echo ""
        echo "Últimas 5 líneas de cada log:"
        echo "----------------------------"
        
        for log_file in app.log error.log auth.log; do
            echo -e "${YELLOW}--- $log_file ---${NC}"
            docker-compose exec -T app bash -c "tail -n 5 /var/www/html/storage/logs/$log_file 2>/dev/null || echo 'Archivo no encontrado'"
            echo ""
        done
    fi
}

# Variables por defecto
log_type="all"
follow=false
tail_lines=50
clear_logs_flag=false

# Procesar argumentos
while [[ $# -gt 0 ]]; do
    case $1 in
        -a|--all)
            log_type="all"
            shift
            ;;
        -e|--error)
            log_type="error"
            shift
            ;;
        --auth)
            log_type="auth"
            shift
            ;;
        -f|--follow)
            follow=true
            shift
            ;;
        -t|--tail)
            tail_lines="$2"
            shift 2
            ;;
        -c|--clear)
            clear_logs_flag=true
            shift
            ;;
        -h|--help)
            show_help
            exit 0
            ;;
        *)
            echo -e "${RED}❌ Opción desconocida: $1${NC}"
            show_help
            exit 1
            ;;
    esac
done

# Verificar entorno
check_environment

# Ejecutar acción
if [ "$clear_logs_flag" = true ]; then
    clear_logs
elif [ "$log_type" = "all" ] && [ "$follow" = false ]; then
    show_log_stats
    echo ""
    show_file_logs "all" false "$tail_lines"
else
    show_file_logs "$log_type" "$follow" "$tail_lines"
fi

echo -e "${GREEN}✅ Comando completado${NC}"
