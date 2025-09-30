#!/bin/bash

# Script de Benchmarking para SlimSeed DDD vs Laravel
# Compara rendimiento en diferentes escenarios

# Colores para output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Configuración
SLIMSEED_URL="http://localhost:8080"
LARAVEL_URL="http://localhost:8000"  # Ajusta según tu configuración
REQUESTS=10000
CONCURRENCY=100
OUTPUT_DIR="benchmark_results"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# Crear directorio de resultados
mkdir -p "$OUTPUT_DIR"

echo -e "${BLUE}╔════════════════════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   BENCHMARK: SlimSeed DDD vs Laravel                   ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "${YELLOW}Configuración:${NC}"
echo -e "  Requests: ${REQUESTS}"
echo -e "  Concurrency: ${CONCURRENCY}"
echo -e "  SlimSeed URL: ${SLIMSEED_URL}"
echo -e "  Laravel URL: ${LARAVEL_URL}"
echo ""

# Función para ejecutar benchmark con Apache Bench
run_ab_benchmark() {
    local name=$1
    local url=$2
    local framework=$3
    local method=${4:-GET}
    local data=${5:-}
    
    echo -e "${GREEN}→ Ejecutando: ${name} (${framework})${NC}"
    
    if [ "$method" == "POST" ]; then
        ab -n $REQUESTS -c $CONCURRENCY -p $data -T "application/json" \
           "$url" > "$OUTPUT_DIR/${framework}_${name}_${TIMESTAMP}.txt" 2>&1
    else
        ab -n $REQUESTS -c $CONCURRENCY "$url" > "$OUTPUT_DIR/${framework}_${name}_${TIMESTAMP}.txt" 2>&1
    fi
    
    # Extraer métricas clave
    local rps=$(grep "Requests per second" "$OUTPUT_DIR/${framework}_${name}_${TIMESTAMP}.txt" | awk '{print $4}')
    local time_per_req=$(grep "Time per request.*mean" "$OUTPUT_DIR/${framework}_${name}_${TIMESTAMP}.txt" | head -1 | awk '{print $4}')
    local failed=$(grep "Failed requests" "$OUTPUT_DIR/${framework}_${name}_${TIMESTAMP}.txt" | awk '{print $3}')
    
    echo -e "  ${BLUE}RPS:${NC} ${rps} req/s"
    echo -e "  ${BLUE}Time per request:${NC} ${time_per_req} ms"
    echo -e "  ${BLUE}Failed:${NC} ${failed}"
    echo ""
}

# Función para ejecutar benchmark con wrk (alternativa más moderna)
run_wrk_benchmark() {
    local name=$1
    local url=$2
    local framework=$3
    local duration=${4:-30s}
    
    if command -v wrk &> /dev/null; then
        echo -e "${GREEN}→ Ejecutando wrk: ${name} (${framework})${NC}"
        wrk -t4 -c$CONCURRENCY -d$duration "$url" > "$OUTPUT_DIR/${framework}_${name}_wrk_${TIMESTAMP}.txt" 2>&1
        
        # Extraer métricas
        local rps=$(grep "Requests/sec" "$OUTPUT_DIR/${framework}_${name}_wrk_${TIMESTAMP}.txt" | awk '{print $2}')
        local latency=$(grep "Latency" "$OUTPUT_DIR/${framework}_${name}_wrk_${TIMESTAMP}.txt" | awk '{print $2}')
        
        echo -e "  ${BLUE}RPS:${NC} ${rps} req/s"
        echo -e "  ${BLUE}Latency:${NC} ${latency}"
        echo ""
    fi
}

# Verificar que los servicios estén disponibles
echo -e "${YELLOW}Verificando servicios...${NC}"
if ! curl -s "$SLIMSEED_URL/health" > /dev/null; then
    echo -e "${RED}✗ SlimSeed no está disponible en $SLIMSEED_URL${NC}"
    exit 1
fi
echo -e "${GREEN}✓ SlimSeed disponible${NC}"

if ! curl -s "$LARAVEL_URL/health" > /dev/null 2>&1; then
    echo -e "${YELLOW}⚠ Laravel no está disponible en $LARAVEL_URL (continuando solo con SlimSeed)${NC}"
    LARAVEL_AVAILABLE=false
else
    echo -e "${GREEN}✓ Laravel disponible${NC}"
    LARAVEL_AVAILABLE=true
fi
echo ""

# ==== BENCHMARK 1: Hello World (overhead mínimo) ====
echo -e "${BLUE}═══ Test 1: Hello World (Framework Overhead) ═══${NC}"
run_ab_benchmark "hello" "$SLIMSEED_URL/api/benchmark/hello" "slimseed"
if [ "$LARAVEL_AVAILABLE" = true ]; then
    run_ab_benchmark "hello" "$LARAVEL_URL/api/benchmark/hello" "laravel"
fi

# ==== BENCHMARK 2: Consulta a Base de Datos ====
echo -e "${BLUE}═══ Test 2: Database Query ═══${NC}"
run_ab_benchmark "db_query" "$SLIMSEED_URL/api/benchmark/db-query" "slimseed"
if [ "$LARAVEL_AVAILABLE" = true ]; then
    run_ab_benchmark "db_query" "$LARAVEL_URL/api/benchmark/db-query" "laravel"
fi

# ==== BENCHMARK 3: Cálculos (CPU intensivo) ====
echo -e "${BLUE}═══ Test 3: Calculations (CPU Intensive) ═══${NC}"
run_ab_benchmark "calculation" "$SLIMSEED_URL/api/benchmark/calculation" "slimseed"
if [ "$LARAVEL_AVAILABLE" = true ]; then
    run_ab_benchmark "calculation" "$LARAVEL_URL/api/benchmark/calculation" "laravel"
fi

# ==== BENCHMARK 4: Operación Compleja ====
echo -e "${BLUE}═══ Test 4: Complex Operation ═══${NC}"
run_ab_benchmark "complex" "$SLIMSEED_URL/api/benchmark/complex" "slimseed"
if [ "$LARAVEL_AVAILABLE" = true ]; then
    run_ab_benchmark "complex" "$LARAVEL_URL/api/benchmark/complex" "laravel"
fi

# Generar reporte comparativo
echo -e "${BLUE}╔════════════════════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   Generando reporte comparativo...                    ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════════════════════╝${NC}"

cat > "$OUTPUT_DIR/report_${TIMESTAMP}.md" << EOF
# Benchmark Report: SlimSeed DDD vs Laravel

**Fecha:** $(date)
**Requests:** ${REQUESTS}
**Concurrency:** ${CONCURRENCY}

## Resultados

### Test 1: Hello World (Framework Overhead)

| Métrica | SlimSeed | Laravel | Diferencia |
|---------|----------|---------|------------|
| RPS | $(grep "Requests per second" "$OUTPUT_DIR/slimseed_hello_${TIMESTAMP}.txt" | awk '{print $4}') | $([ "$LARAVEL_AVAILABLE" = true ] && grep "Requests per second" "$OUTPUT_DIR/laravel_hello_${TIMESTAMP}.txt" | awk '{print $4}' || echo "N/A") | - |
| Time/req (ms) | $(grep "Time per request.*mean" "$OUTPUT_DIR/slimseed_hello_${TIMESTAMP}.txt" | head -1 | awk '{print $4}') | $([ "$LARAVEL_AVAILABLE" = true ] && grep "Time per request.*mean" "$OUTPUT_DIR/laravel_hello_${TIMESTAMP}.txt" | head -1 | awk '{print $4}' || echo "N/A") | - |

### Test 2: Database Query

| Métrica | SlimSeed | Laravel | Diferencia |
|---------|----------|---------|------------|
| RPS | $(grep "Requests per second" "$OUTPUT_DIR/slimseed_db_query_${TIMESTAMP}.txt" | awk '{print $4}') | $([ "$LARAVEL_AVAILABLE" = true ] && grep "Requests per second" "$OUTPUT_DIR/laravel_db_query_${TIMESTAMP}.txt" | awk '{print $4}' || echo "N/A") | - |
| Time/req (ms) | $(grep "Time per request.*mean" "$OUTPUT_DIR/slimseed_db_query_${TIMESTAMP}.txt" | head -1 | awk '{print $4}') | $([ "$LARAVEL_AVAILABLE" = true ] && grep "Time per request.*mean" "$OUTPUT_DIR/laravel_db_query_${TIMESTAMP}.txt" | head -1 | awk '{print $4}' || echo "N/A") | - |

### Test 3: Calculations

| Métrica | SlimSeed | Laravel | Diferencia |
|---------|----------|---------|------------|
| RPS | $(grep "Requests per second" "$OUTPUT_DIR/slimseed_calculation_${TIMESTAMP}.txt" | awk '{print $4}') | $([ "$LARAVEL_AVAILABLE" = true ] && grep "Requests per second" "$OUTPUT_DIR/laravel_calculation_${TIMESTAMP}.txt" | awk '{print $4}' || echo "N/A") | - |
| Time/req (ms) | $(grep "Time per request.*mean" "$OUTPUT_DIR/slimseed_calculation_${TIMESTAMP}.txt" | head -1 | awk '{print $4}') | $([ "$LARAVEL_AVAILABLE" = true ] && grep "Time per request.*mean" "$OUTPUT_DIR/laravel_calculation_${TIMESTAMP}.txt" | head -1 | awk '{print $4}' || echo "N/A") | - |

### Test 4: Complex Operation

| Métrica | SlimSeed | Laravel | Diferencia |
|---------|----------|---------|------------|
| RPS | $(grep "Requests per second" "$OUTPUT_DIR/slimseed_complex_${TIMESTAMP}.txt" | awk '{print $4}') | $([ "$LARAVEL_AVAILABLE" = true ] && grep "Requests per second" "$OUTPUT_DIR/laravel_complex_${TIMESTAMP}.txt" | awk '{print $4}' || echo "N/A") | - |
| Time/req (ms) | $(grep "Time per request.*mean" "$OUTPUT_DIR/slimseed_complex_${TIMESTAMP}.txt" | head -1 | awk '{print $4}') | $([ "$LARAVEL_AVAILABLE" = true ] && grep "Time per request.*mean" "$OUTPUT_DIR/laravel_complex_${TIMESTAMP}.txt" | head -1 | awk '{print $4}' || echo "N/A") | - |

## Archivos Detallados

Los resultados completos están en el directorio \`$OUTPUT_DIR\`.

EOF

echo -e "${GREEN}✓ Benchmark completado${NC}"
echo -e "${GREEN}✓ Reporte generado: $OUTPUT_DIR/report_${TIMESTAMP}.md${NC}"
echo ""
echo -e "${YELLOW}Para ver los resultados:${NC}"
echo -e "  cat $OUTPUT_DIR/report_${TIMESTAMP}.md"
