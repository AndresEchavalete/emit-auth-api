#!/bin/bash

# ===========================================
# Script simple para ver logs dentro del contenedor
# ===========================================

set -e

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Crear directorio de logs si no existe
mkdir -p /var/www/html/storage/logs

# Función para mostrar ayuda
show_help() {
    echo -e "${BLUE}📋 Script Simple de Logs${NC}"
    echo ""
    echo "Uso: $0 [OPCIÓN]"
    echo ""
    echo "Opciones:"
    echo "  -a, --all          Mostrar todos los logs"
    echo "  -e, --error        Mostrar solo logs de error"
    echo "  --auth             Mostrar solo logs de autenticación"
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

# Función para limpiar logs
clear_logs() {
    echo -e "${YELLOW}🧹 Limpiando logs...${NC}"
    
    echo '' > /var/www/html/storage/logs/app.log 2>/dev/null || true
    echo '' > /var/www/html/storage/logs/error.log 2>/dev/null || true
    echo '' > /var/www/html/storage/logs/auth.log 2>/dev/null || true
    
    echo -e "${GREEN}✅ Logs limpiados${NC}"
}

# Función para mostrar logs
show_logs() {
    local log_type=$1
    local follow=$2
    local tail_lines=$3
    local log_path="/var/www/html/storage/logs"
    
    case $log_type in
        "all")
            echo -e "${GREEN}📄 Todos los Logs${NC}"
            echo "=================="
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
}

# Función para mostrar estadísticas
show_stats() {
    echo -e "${BLUE}📊 Estadísticas de Logs${NC}"
    echo "========================"
    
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
}

# Ejecutar acción
if [ "$clear_logs_flag" = true ]; then
    clear_logs
elif [ "$log_type" = "all" ] && [ "$follow" = false ]; then
    show_stats
    echo ""
    show_logs "all" false "$tail_lines"
else
    show_logs "$log_type" "$follow" "$tail_lines"
fi

echo -e "${GREEN}✅ Comando completado${NC}"
