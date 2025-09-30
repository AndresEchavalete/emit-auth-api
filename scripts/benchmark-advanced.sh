#!/bin/bash

# Script de Benchmarking Avanzado para SlimSeed DDD vs Laravel
# Incluye múltiples herramientas y análisis detallado

# Colores para output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
PURPLE='\033[0;35m'
NC='\033[0m' # No Color

# Configuración
SLIMSEED_URL="http://localhost:8080"
LARAVEL_URL="http://localhost:8000"
OUTPUT_DIR="benchmark_results"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# Crear directorio de resultados
mkdir -p "$OUTPUT_DIR"

echo -e "${PURPLE}╔══════════════════════════════════════════════════════════════╗${NC}"
echo -e "${PURPLE}║   BENCHMARK AVANZADO: SlimSeed DDD vs Laravel              ║${NC}"
echo -e "${PURPLE}╚══════════════════════════════════════════════════════════════╝${NC}"
echo ""

# Función para verificar herramientas
check_tools() {
    echo -e "${YELLOW}Verificando herramientas de benchmarking...${NC}"
    
    local tools_available=true
    
    if ! command -v ab &> /dev/null; then
        echo -e "${RED}✗ Apache Bench (ab) no está instalado${NC}"
        tools_available=false
    else
        echo -e "${GREEN}✓ Apache Bench disponible${NC}"
    fi
    
    if ! command -v wrk &> /dev/null; then
        echo -e "${YELLOW}⚠ wrk no está instalado (opcional)${NC}"
    else
        echo -e "${GREEN}✓ wrk disponible${NC}"
    fi
    
    if ! command -v curl &> /dev/null; then
        echo -e "${RED}✗ curl no está instalado${NC}"
        tools_available=false
    else
        echo -e "${GREEN}✓ curl disponible${NC}"
    fi
    
    if [ "$tools_available" = false ]; then
        echo -e "${RED}Instala las herramientas necesarias:${NC}"
        echo -e "  sudo apt-get install apache2-utils curl"
        echo -e "  # Para wrk (opcional):"
        echo -e "  # git clone https://github.com/wg/wrk.git && cd wrk && make"
        exit 1
    fi
    echo ""
}

# Función para benchmark con Apache Bench
run_ab_test() {
    local name=$1
    local url=$2
    local framework=$3
    local requests=${4:-10000}
    local concurrency=${5:-100}
    local method=${6:-GET}
    local data_file=${7:-}
    
    echo -e "${GREEN}→ AB Test: ${name} (${framework})${NC}"
    echo -e "  URL: ${url}"
    echo -e "  Requests: ${requests}, Concurrency: ${concurrency}"
    
    local output_file="$OUTPUT_DIR/${framework}_${name}_ab_${TIMESTAMP}.txt"
    
    if [ "$method" == "POST" ] && [ -n "$data_file" ]; then
        ab -n $requests -c $concurrency -p "$data_file" -T "application/json" \
           "$url" > "$output_file" 2>&1
    else
        ab -n $requests -c $concurrency "$url" > "$output_file" 2>&1
    fi
    
    # Extraer métricas
    local rps=$(grep "Requests per second" "$output_file" | awk '{print $4}')
    local time_per_req=$(grep "Time per request.*mean" "$output_file" | head -1 | awk '{print $4}')
    local failed=$(grep "Failed requests" "$output_file" | awk '{print $3}')
    local total_time=$(grep "Time taken for tests" "$output_file" | awk '{print $5}')
    
    echo -e "  ${BLUE}RPS:${NC} ${rps} req/s"
    echo -e "  ${BLUE}Time per request:${NC} ${time_per_req} ms"
    echo -e "  ${BLUE}Failed:${NC} ${failed}"
    echo -e "  ${BLUE}Total time:${NC} ${total_time} s"
    echo ""
    
    # Guardar métricas en CSV
    echo "${framework},${name},ab,${rps},${time_per_req},${failed},${total_time}" >> "$OUTPUT_DIR/metrics_${TIMESTAMP}.csv"
}

# Función para benchmark con wrk
run_wrk_test() {
    local name=$1
    local url=$2
    local framework=$3
    local duration=${4:-30s}
    local threads=${5:-4}
    local connections=${6:-100}
    
    if ! command -v wrk &> /dev/null; then
        echo -e "${YELLOW}⚠ wrk no disponible, saltando test${NC}"
        return
    fi
    
    echo -e "${GREEN}→ wrk Test: ${name} (${framework})${NC}"
    echo -e "  URL: ${url}"
    echo -e "  Duration: ${duration}, Threads: ${threads}, Connections: ${connections}"
    
    local output_file="$OUTPUT_DIR/${framework}_${name}_wrk_${TIMESTAMP}.txt"
    
    wrk -t$threads -c$connections -d$duration "$url" > "$output_file" 2>&1
    
    # Extraer métricas
    local rps=$(grep "Requests/sec" "$output_file" | awk '{print $2}')
    local latency=$(grep "Latency" "$output_file" | awk '{print $2}')
    local transfer=$(grep "Transfer/sec" "$output_file" | awk '{print $2}')
    
    echo -e "  ${BLUE}RPS:${NC} ${rps} req/s"
    echo -e "  ${BLUE}Latency:${NC} ${latency}"
    echo -e "  ${BLUE}Transfer:${NC} ${transfer}"
    echo ""
    
    # Guardar métricas en CSV
    echo "${framework},${name},wrk,${rps},${latency},0,${duration}" >> "$OUTPUT_DIR/metrics_${TIMESTAMP}.csv"
}

# Función para test de carga progresiva
run_load_test() {
    local name=$1
    local url=$2
    local framework=$3
    
    echo -e "${GREEN}→ Load Test: ${name} (${framework})${NC}"
    
    local concurrency_levels=(10 25 50 100 200 500)
    local results_file="$OUTPUT_DIR/${framework}_${name}_load_${TIMESTAMP}.csv"
    
    echo "concurrency,rps,time_per_req,failed" > "$results_file"
    
    for concurrency in "${concurrency_levels[@]}"; do
        echo -e "  ${BLUE}Testing concurrency: ${concurrency}${NC}"
        
        local output_file="$OUTPUT_DIR/${framework}_${name}_load_${concurrency}_${TIMESTAMP}.txt"
        ab -n 1000 -c $concurrency "$url" > "$output_file" 2>&1
        
        local rps=$(grep "Requests per second" "$output_file" | awk '{print $4}')
        local time_per_req=$(grep "Time per request.*mean" "$output_file" | head -1 | awk '{print $4}')
        local failed=$(grep "Failed requests" "$output_file" | awk '{print $3}')
        
        echo "$concurrency,$rps,$time_per_req,$failed" >> "$results_file"
        
        echo -e "    RPS: ${rps}, Time/req: ${time_per_req}ms, Failed: ${failed}"
    done
    echo ""
}

# Función para test de memoria
run_memory_test() {
    local name=$1
    local url=$2
    local framework=$3
    local duration=${4:-60}
    
    echo -e "${GREEN}→ Memory Test: ${name} (${framework})${NC}"
    
    local output_file="$OUTPUT_DIR/${framework}_${name}_memory_${TIMESTAMP}.txt"
    
    # Ejecutar requests continuos y monitorear memoria
    for i in $(seq 1 $duration); do
        local response=$(curl -s "$url")
        local memory_usage=$(echo "$response" | jq -r '.memory_usage // "N/A"' 2>/dev/null || echo "N/A")
        local peak_memory=$(echo "$response" | jq -r '.peak_memory // "N/A"' 2>/dev/null || echo "N/A")
        
        echo "$i,$memory_usage,$peak_memory" >> "$output_file"
        
        if [ $((i % 10)) -eq 0 ]; then
            echo -e "  ${BLUE}Minute $i: Memory: ${memory_usage}, Peak: ${peak_memory}${NC}"
        fi
        
        sleep 1
    done
    echo ""
}

# Función para generar reporte HTML
generate_html_report() {
    local report_file="$OUTPUT_DIR/report_${TIMESTAMP}.html"
    
    cat > "$report_file" << EOF
<!DOCTYPE html>
<html>
<head>
    <title>Benchmark Report: SlimSeed DDD vs Laravel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { background: #f0f0f0; padding: 20px; border-radius: 5px; }
        .metric { background: #f9f9f9; padding: 10px; margin: 10px 0; border-radius: 3px; }
        .slimseed { border-left: 4px solid #007bff; }
        .laravel { border-left: 4px solid #ff2d20; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .chart { margin: 20px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Benchmark Report: SlimSeed DDD vs Laravel</h1>
        <p><strong>Fecha:</strong> $(date)</p>
        <p><strong>Timestamp:</strong> ${TIMESTAMP}</p>
    </div>
    
    <h2>Resumen de Resultados</h2>
    <div class="metric">
        <h3>Test 1: Hello World (Framework Overhead)</h3>
        <p>Comparación del overhead mínimo del framework</p>
    </div>
    
    <div class="metric">
        <h3>Test 2: Database Query</h3>
        <p>Rendimiento en consultas a base de datos</p>
    </div>
    
    <div class="metric">
        <h3>Test 3: Calculations</h3>
        <p>Rendimiento en operaciones CPU-intensivas</p>
    </div>
    
    <div class="metric">
        <h3>Test 4: Complex Operation</h3>
        <p>Rendimiento en operaciones complejas</p>
    </div>
    
    <h2>Archivos de Resultados</h2>
    <ul>
        <li><a href="metrics_${TIMESTAMP}.csv">Métricas en CSV</a></li>
        <li><a href="slimseed_hello_ab_${TIMESTAMP}.txt">SlimSeed Hello (AB)</a></li>
        <li><a href="laravel_hello_ab_${TIMESTAMP}.txt">Laravel Hello (AB)</a></li>
    </ul>
    
    <h2>Configuración del Test</h2>
    <ul>
        <li><strong>SlimSeed URL:</strong> ${SLIMSEED_URL}</li>
        <li><strong>Laravel URL:</strong> ${LARAVEL_URL}</li>
        <li><strong>Requests:</strong> 10,000</li>
        <li><strong>Concurrency:</strong> 100</li>
    </ul>
</body>
</html>
EOF

    echo -e "${GREEN}✓ Reporte HTML generado: $report_file${NC}"
}

# Crear archivo de datos para POST
create_test_data() {
    local data_file="$OUTPUT_DIR/test_data.json"
    cat > "$data_file" << EOF
{
    "items": [
        {"id": 1, "name": "Item 1", "value": 100},
        {"id": 2, "name": "Item 2", "value": 200},
        {"id": 3, "name": "Item 3", "value": 300},
        {"id": 4, "name": "Item 4", "value": 400},
        {"id": 5, "name": "Item 5", "value": 500}
    ],
    "metadata": {
        "timestamp": "$(date +%s)",
        "test": true
    }
}
EOF
    echo "$data_file"
}

# Función principal
main() {
    check_tools
    
    # Verificar servicios
    echo -e "${YELLOW}Verificando servicios...${NC}"
    if ! curl -s "$SLIMSEED_URL/health" > /dev/null; then
        echo -e "${RED}✗ SlimSeed no está disponible en $SLIMSEED_URL${NC}"
        exit 1
    fi
    echo -e "${GREEN}✓ SlimSeed disponible${NC}"
    
    local laravel_available=true
    if ! curl -s "$LARAVEL_URL/health" > /dev/null 2>&1; then
        echo -e "${YELLOW}⚠ Laravel no está disponible en $LARAVEL_URL${NC}"
        laravel_available=false
    else
        echo -e "${GREEN}✓ Laravel disponible${NC}"
    fi
    echo ""
    
    # Crear archivo de datos de prueba
    local test_data_file=$(create_test_data)
    
    # Inicializar archivo CSV de métricas
    echo "framework,test,tool,rps,time_per_req,failed,extra" > "$OUTPUT_DIR/metrics_${TIMESTAMP}.csv"
    
    # ==== TESTS BÁSICOS ====
    echo -e "${BLUE}═══ TESTS BÁSICOS ═══${NC}"
    
    # Test 1: Hello World
    run_ab_test "hello" "$SLIMSEED_URL/api/benchmark/hello" "slimseed"
    if [ "$laravel_available" = true ]; then
        run_ab_test "hello" "$LARAVEL_URL/api/benchmark/hello" "laravel"
    fi
    
    # Test 2: Database Query
    run_ab_test "db_query" "$SLIMSEED_URL/api/benchmark/db-query" "slimseed"
    if [ "$laravel_available" = true ]; then
        run_ab_test "db_query" "$LARAVEL_URL/api/benchmark/db-query" "laravel"
    fi
    
    # Test 3: Calculations
    run_ab_test "calculation" "$SLIMSEED_URL/api/benchmark/calculation" "slimseed"
    if [ "$laravel_available" = true ]; then
        run_ab_test "calculation" "$LARAVEL_URL/api/benchmark/calculation" "laravel"
    fi
    
    # Test 4: Complex Operation
    run_ab_test "complex" "$SLIMSEED_URL/api/benchmark/complex" "slimseed"
    if [ "$laravel_available" = true ]; then
        run_ab_test "complex" "$LARAVEL_URL/api/benchmark/complex" "laravel"
    fi
    
    # ==== TESTS CON WRK ====
    echo -e "${BLUE}═══ TESTS CON WRK ═══${NC}"
    
    run_wrk_test "hello" "$SLIMSEED_URL/api/benchmark/hello" "slimseed"
    if [ "$laravel_available" = true ]; then
        run_wrk_test "hello" "$LARAVEL_URL/api/benchmark/hello" "laravel"
    fi
    
    # ==== TESTS DE CARGA PROGRESIVA ====
    echo -e "${BLUE}═══ TESTS DE CARGA PROGRESIVA ═══${NC}"
    
    run_load_test "hello" "$SLIMSEED_URL/api/benchmark/hello" "slimseed"
    if [ "$laravel_available" = true ]; then
        run_load_test "hello" "$LARAVEL_URL/api/benchmark/hello" "laravel"
    fi
    
    # ==== TESTS DE MEMORIA ====
    echo -e "${BLUE}═══ TESTS DE MEMORIA ═══${NC}"
    
    run_memory_test "system_info" "$SLIMSEED_URL/api/benchmark/system-info" "slimseed"
    if [ "$laravel_available" = true ]; then
        run_memory_test "system_info" "$LARAVEL_URL/api/benchmark/system-info" "laravel"
    fi
    
    # Generar reportes
    generate_html_report
    
    echo -e "${GREEN}╔══════════════════════════════════════════════════════════════╗${NC}"
    echo -e "${GREEN}║   BENCHMARK COMPLETADO                                    ║${NC}"
    echo -e "${GREEN}╚══════════════════════════════════════════════════════════════╝${NC}"
    echo ""
    echo -e "${YELLOW}Resultados disponibles en:${NC}"
    echo -e "  📊 Reporte HTML: $OUTPUT_DIR/report_${TIMESTAMP}.html"
    echo -e "  📈 Métricas CSV: $OUTPUT_DIR/metrics_${TIMESTAMP}.csv"
    echo -e "  📁 Directorio: $OUTPUT_DIR/"
    echo ""
    echo -e "${YELLOW}Para ver el reporte:${NC}"
    echo -e "  open $OUTPUT_DIR/report_${TIMESTAMP}.html"
    echo -e "  # o"
    echo -e "  cat $OUTPUT_DIR/metrics_${TIMESTAMP}.csv"
}

# Ejecutar función principal
main "$@"
