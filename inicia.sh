#!/usr/bin/env bash
###############################################################################
# inicia.sh - Script de arranque del entorno Docker (Laradock)
#
# Descripción:
#   Entra en la carpeta laradock/, levanta todos los servicios con
#   docker compose up -d y muestra el estado de los contenedores.
#
# Uso:
#   chmod +x inicia.sh
#   ./inicia.sh
#
# Requisitos:
#   - Docker instalado y en ejecución.
#   - Carpeta laradock/ presente en la ruta del proyecto.
###############################################################################

set -euo pipefail

# =============================================================================
# Colores para logs
# =============================================================================
readonly RED='\033[0;31m'
readonly GREEN='\033[0;32m'
readonly YELLOW='\033[1;33m'
readonly BLUE='\033[0;34m'
readonly NC='\033[0m' # No Color

log_info()  { echo -e "${BLUE}[INFO]${NC}  $*"; }
log_ok()    { echo -e "${GREEN}[OK]${NC}    $*"; }
log_warn()  { echo -e "${YELLOW}[WARN]${NC}  $*"; }
log_error() { echo -e "${RED}[ERROR]${NC} $*" >&2; }

# =============================================================================
# Verificar que Docker esté corriendo
# =============================================================================
verificar_docker() {
    if ! docker info >/dev/null 2>&1; then
        log_error "Docker no está corriendo o no se puede contactar con el daemon."
        log_info "Inicie Docker (por ejemplo: sudo systemctl start docker) y vuelva a ejecutar este script."
        exit 1
    fi
    log_ok "Docker daemon está en ejecución."
}

# =============================================================================
# Flujo principal
# =============================================================================
main() {
    log_info "Iniciando arranque del entorno CEFIRE FP Horaris..."
    echo

    verificar_docker

    # Determinar la carpeta laradock (relativa a la ubicación del script)
    SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
    LARADOCK_DIR="${SCRIPT_DIR}/laradock"

    if [[ ! -d "${LARADOCK_DIR}" ]]; then
        log_error "No se encontró la carpeta laradock/ en ${LARADOCK_DIR}"
        exit 1
    fi

    log_info "Entrando en ${LARADOCK_DIR}..."
    cd "${LARADOCK_DIR}"

    log_info "Levantando servicios con docker compose up -d..."
    docker compose up -d

    echo
    log_ok "Contenedores levantados. Estado actual:"
    echo "------------------------------------------------------------------"
    docker compose ps
    echo "------------------------------------------------------------------"

    log_ok "Entorno arrancado correctamente."
}

main "$@"
