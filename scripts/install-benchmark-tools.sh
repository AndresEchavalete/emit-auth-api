#!/bin/bash

# Script para instalar herramientas de benchmarking
# Compatible con Ubuntu/Debian y CentOS/RHEL

# Colores para output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${BLUE}╔════════════════════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   INSTALADOR DE HERRAMIENTAS DE BENCHMARKING          ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════════════════════╝${NC}"
echo ""

# Detectar sistema operativo
if [ -f /etc/debian_version ]; then
    OS="debian"
    echo -e "${GREEN}✓ Detectado: Debian/Ubuntu${NC}"
elif [ -f /etc/redhat-release ]; then
    OS="redhat"
    echo -e "${GREEN}✓ Detectado: CentOS/RHEL${NC}"
else
    echo -e "${YELLOW}⚠ Sistema operativo no detectado, intentando con Ubuntu${NC}"
    OS="debian"
fi

# Función para instalar en Debian/Ubuntu
install_debian() {
    echo -e "${YELLOW}Actualizando lista de paquetes...${NC}"
    sudo apt-get update
    
    echo -e "${YELLOW}Instalando Apache Bench...${NC}"
    sudo apt-get install -y apache2-utils
    
    echo -e "${YELLOW}Instalando curl...${NC}"
    sudo apt-get install -y curl
    
    echo -e "${YELLOW}Instalando jq (para procesamiento JSON)...${NC}"
    sudo apt-get install -y jq
    
    echo -e "${YELLOW}Instalando herramientas de desarrollo...${NC}"
    sudo apt-get install -y build-essential git
    
    echo -e "${YELLOW}Instalando wrk (opcional)...${NC}"
    if ! command -v wrk &> /dev/null; then
        echo -e "${BLUE}Compilando wrk desde fuente...${NC}"
        cd /tmp
        git clone https://github.com/wg/wrk.git
        cd wrk
        make
        sudo cp wrk /usr/local/bin/
        cd -
        echo -e "${GREEN}✓ wrk instalado en /usr/local/bin/wrk${NC}"
    else
        echo -e "${GREEN}✓ wrk ya está instalado${NC}"
    fi
}

# Función para instalar en CentOS/RHEL
install_redhat() {
    echo -e "${YELLOW}Instalando Apache Bench...${NC}"
    sudo yum install -y httpd-tools
    
    echo -e "${YELLOW}Instalando curl...${NC}"
    sudo yum install -y curl
    
    echo -e "${YELLOW}Instalando jq...${NC}"
    sudo yum install -y jq
    
    echo -e "${YELLOW}Instalando herramientas de desarrollo...${NC}"
    sudo yum groupinstall -y "Development Tools"
    sudo yum install -y git
    
    echo -e "${YELLOW}Instalando wrk...${NC}"
    if ! command -v wrk &> /dev/null; then
        echo -e "${BLUE}Compilando wrk desde fuente...${NC}"
        cd /tmp
        git clone https://github.com/wg/wrk.git
        cd wrk
        make
        sudo cp wrk /usr/local/bin/
        cd -
        echo -e "${GREEN}✓ wrk instalado en /usr/local/bin/wrk${NC}"
    else
        echo -e "${GREEN}✓ wrk ya está instalado${NC}"
    fi
}

# Función para verificar instalación
verify_installation() {
    echo -e "${YELLOW}Verificando instalación...${NC}"
    
    local all_good=true
    
    if command -v ab &> /dev/null; then
        echo -e "${GREEN}✓ Apache Bench (ab) instalado${NC}"
        ab -V
    else
        echo -e "${RED}✗ Apache Bench no está disponible${NC}"
        all_good=false
    fi
    
    if command -v curl &> /dev/null; then
        echo -e "${GREEN}✓ curl instalado${NC}"
        curl --version | head -1
    else
        echo -e "${RED}✗ curl no está disponible${NC}"
        all_good=false
    fi
    
    if command -v jq &> /dev/null; then
        echo -e "${GREEN}✓ jq instalado${NC}"
        jq --version
    else
        echo -e "${RED}✗ jq no está disponible${NC}"
        all_good=false
    fi
    
    if command -v wrk &> /dev/null; then
        echo -e "${GREEN}✓ wrk instalado${NC}"
        wrk --version
    else
        echo -e "${YELLOW}⚠ wrk no está disponible (opcional)${NC}"
    fi
    
    if [ "$all_good" = true ]; then
        echo -e "${GREEN}╔════════════════════════════════════════════════════════╗${NC}"
        echo -e "${GREEN}║   INSTALACIÓN COMPLETADA EXITOSAMENTE                ║${NC}"
        echo -e "${GREEN}╚════════════════════════════════════════════════════════╝${NC}"
        echo ""
        echo -e "${YELLOW}Herramientas disponibles:${NC}"
        echo -e "  • Apache Bench (ab) - Para tests básicos"
        echo -e "  • curl - Para verificar servicios"
        echo -e "  • jq - Para procesamiento JSON"
        echo -e "  • wrk - Para tests avanzados (opcional)"
        echo ""
        echo -e "${YELLOW}Para ejecutar benchmarks:${NC}"
        echo -e "  ./scripts/benchmark.sh"
        echo -e "  ./scripts/benchmark-advanced.sh"
    else
        echo -e "${RED}╔════════════════════════════════════════════════════════╗${NC}"
        echo -e "${RED}║   ERROR EN LA INSTALACIÓN                            ║${NC}"
        echo -e "${RED}╚════════════════════════════════════════════════════════╝${NC}"
        echo ""
        echo -e "${YELLOW}Algunas herramientas no se instalaron correctamente.${NC}"
        echo -e "${YELLOW}Revisa los mensajes de error arriba.${NC}"
        exit 1
    fi
}

# Función para instalar herramientas adicionales
install_additional_tools() {
    echo -e "${YELLOW}¿Instalar herramientas adicionales? (y/n)${NC}"
    read -r response
    
    if [[ "$response" =~ ^[Yy]$ ]]; then
        echo -e "${YELLOW}Instalando herramientas adicionales...${NC}"
        
        if [ "$OS" = "debian" ]; then
            sudo apt-get install -y htop iotop nethogs
            echo -e "${GREEN}✓ Herramientas de monitoreo instaladas${NC}"
        elif [ "$OS" = "redhat" ]; then
            sudo yum install -y htop iotop nethogs
            echo -e "${GREEN}✓ Herramientas de monitoreo instaladas${NC}"
        fi
        
        # Instalar siege (alternativa a ab)
        if [ "$OS" = "debian" ]; then
            sudo apt-get install -y siege
        elif [ "$OS" = "redhat" ]; then
            sudo yum install -y siege
        fi
        
        echo -e "${GREEN}✓ siege instalado${NC}"
    fi
}

# Función principal
main() {
    echo -e "${YELLOW}Este script instalará las herramientas necesarias para benchmarking.${NC}"
    echo -e "${YELLOW}¿Continuar? (y/n)${NC}"
    read -r response
    
    if [[ ! "$response" =~ ^[Yy]$ ]]; then
        echo -e "${YELLOW}Instalación cancelada.${NC}"
        exit 0
    fi
    
    # Instalar herramientas según el OS
    if [ "$OS" = "debian" ]; then
        install_debian
    elif [ "$OS" = "redhat" ]; then
        install_redhat
    fi
    
    # Verificar instalación
    verify_installation
    
    # Instalar herramientas adicionales
    install_additional_tools
    
    echo -e "${GREEN}¡Instalación completada!${NC}"
    echo -e "${YELLOW}Ahora puedes ejecutar los scripts de benchmarking.${NC}"
}

# Ejecutar función principal
main "$@"
