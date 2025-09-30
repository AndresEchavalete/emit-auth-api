#!/bin/bash

# Script simple para logs dentro del contenedor
# Sin colores para evitar problemas de TTY

# Crear directorio de logs si no existe
mkdir -p /var/www/html/storage/logs

# Función para mostrar logs
show_logs() {
    local log_type=$1
    local follow=$2
    local tail_lines=$3
    local log_path="/var/www/html/storage/logs"
    
    case $log_type in
        "all")
            echo "=== TODOS LOS LOGS ==="
            if [ "$follow" = true ]; then
                tail -f "$log_path"/*.log 2>/dev/null || echo "No hay archivos de log disponibles"
            else
                tail -n "$tail_lines" "$log_path"/*.log 2>/dev/null || echo "No hay archivos de log disponibles"
            fi
            ;;
        "error")
            echo "=== LOGS DE ERROR ==="
            if [ "$follow" = true ]; then
                tail -f "$log_path/error.log" 2>/dev/null || echo "No hay archivo de error.log"
            else
                tail -n "$tail_lines" "$log_path/error.log" 2>/dev/null || echo "No hay archivo de error.log"
            fi
            ;;
        "auth")
            echo "=== LOGS DE AUTENTICACION ==="
            if [ "$follow" = true ]; then
                tail -f "$log_path/auth.log" 2>/dev/null || echo "No hay archivo de auth.log"
            else
                tail -n "$tail_lines" "$log_path/auth.log" 2>/dev/null || echo "No hay archivo de auth.log"
            fi
            ;;
    esac
}

# Función para limpiar logs
clear_logs() {
    echo "Limpiando logs..."
    echo '' > /var/www/html/storage/logs/app.log 2>/dev/null || true
    echo '' > /var/www/html/storage/logs/error.log 2>/dev/null || true
    echo '' > /var/www/html/storage/logs/auth.log 2>/dev/null || true
    echo "Logs limpiados"
}

# Función para mostrar estadísticas
show_stats() {
    echo "=== ESTADISTICAS DE LOGS ==="
    local log_path="/var/www/html/storage/logs"
    
    echo "Tamaño de archivos de log:"
    ls -lh "$log_path"/*.log 2>/dev/null || echo "No hay archivos de log"
    
    echo ""
    echo "Ultimas 5 lineas de cada log:"
    echo "----------------------------"
    
    for log_file in app.log error.log auth.log; do
        echo "--- $log_file ---"
        tail -n 5 "$log_path/$log_file" 2>/dev/null || echo "Archivo no encontrado"
        echo ""
    done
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
        *)
            echo "Opcion desconocida: $1"
            echo "Uso: $0 [--all|--error|--auth] [--follow] [--tail N] [--clear]"
            exit 1
            ;;
    esac
done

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

echo "Comando completado"
