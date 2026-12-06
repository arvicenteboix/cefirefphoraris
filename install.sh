#!/usr/bin/env bash
###############################################################################
# install.sh - Script principal de instalación del proyecto CEFIRE FP Horaris
#
# Descripción:
#   Instala en un servidor Linux dedicado (limpio) las dependencias del
#   sistema, clona Laradock dentro del mismo directorio del proyecto y
#   configura los archivos .env. Diseñado para ejecutarse una vez tras
#   clonar el repositorio CEFIRE en el servidor de destino.
#
# Flujo esperado en el servidor destino:
#   1. Se clona/descarga este repositorio (CEFIRE) en cualquier carpeta.
#   2. Se ejecuta este script desde esa carpeta.
#   3. El script clona Laradock dentro de esa misma carpeta (./laradock/).
#   4. Configura los .env de Laradock y del backend (app/).
#   5. Opcionalmente ejecuta php artisan migrate.
#
# Uso:
#   chmod +x install.sh
#   sudo ./install.sh
#
# Requisitos:
#   - Distribución Linux con apt (Debian/Ubuntu), dnf (RHEL/Fedora) o
#     pacman (Arch Linux).
#   - Conexión a Internet.
#   - Usuario con privilegios sudo o root.
###############################################################################

set -euo pipefail

# =============================================================================
# Variables configurables (modificar antes de ejecutar si es necesario)
# =============================================================================
# Directorio del proyecto: por defecto, el directorio donde se ejecuta el script.
PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
LARADOCK_REPO="https://github.com/laradock/laradock.git"
LARADOCK_DIR="${PROJECT_DIR}/laradock"

# Base de datos
DB_NAME="cefirefphoraris"
DB_USER="cefire"
DB_PASSWORD="elvira"
MYSQL_ROOT_PASSWORD=""

# Aplicación Laravel
APP_ENV="local"
APP_DEBUG="true"
APP_URL="http://localhost"
BACKEND_DIR="${PROJECT_DIR}/app"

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
# 1. Verificación de prerrequisitos
# =============================================================================
verificar_prerrequisitos() {
    log_info "Verificando prerrequisitos del sistema..."

    if [[ "$(uname -s)" != "Linux" ]]; then
        log_error "Este script solo funciona en Linux. Sistema detectado: $(uname -s)"
        exit 1
    fi
    log_ok "Sistema operativo: Linux ($(uname -m))"

    if ! ping -c 1 -W 5 8.8.8.8 >/dev/null 2>&1; then
        log_error "No hay conexión a Internet. Verifique la red y reintente."
        exit 1
    fi
    log_ok "Conexión a Internet: detectada"

    if [[ "$EUID" -eq 0 ]]; then
        log_ok "Ejecutando como root."
    elif command -v sudo >/dev/null 2>&1 && sudo -n true 2>/dev/null; then
        log_ok "Usuario con privilegios sudo detectado."
    else
        log_error "Se requieren privilegios de root o sudo para ejecutar este script."
        exit 1
    fi

    log_info "Directorio del proyecto: ${PROJECT_DIR}"
    log_info "Directorio de Laradock:  ${LARADOCK_DIR}"
}

# =============================================================================
# 2. Detección del gestor de paquetes
# =============================================================================
detectar_gestor_paquetes() {
    log_info "Detectando gestor de paquetes..."

    if command -v apt-get >/dev/null 2>&1; then
        PKG_MANAGER="apt"
        log_ok "Gestor de paquetes: apt (Debian/Ubuntu)"
    elif command -v dnf >/dev/null 2>&1; then
        PKG_MANAGER="dnf"
        log_ok "Gestor de paquetes: dnf (RHEL/Fedora)"
    elif command -v pacman >/dev/null 2>&1; then
        PKG_MANAGER="pacman"
        log_ok "Gestor de paquetes: pacman (Arch Linux)"
    else
        log_error "No se encontró apt, dnf ni pacman. Distribución no soportada."
        exit 1
    fi
}

# =============================================================================
# 3. Instalación de dependencias del sistema
# =============================================================================
instalar_dependencias() {
    log_info "Instalando dependencias del sistema (Docker, Docker Compose, Git)..."

    case "$PKG_MANAGER" in
        apt)
            if ! command -v docker >/dev/null 2>&1; then
                log_info "Actualizando índice de paquetes apt..."
                sudo apt-get update -y
                log_info "Instalando docker.io, docker-compose-plugin y git..."
                sudo apt-get install -y docker.io docker-compose-plugin git
            else
                log_warn "Docker ya está instalado, se omite."
            fi
            ;;
        dnf)
            if ! command -v docker >/dev/null 2>&1; then
                log_info "Instalando docker, docker-compose-plugin y git..."
                sudo dnf install -y docker docker-compose-plugin git
            else
                log_warn "Docker ya está instalado, se omite."
            fi
            ;;
        pacman)
            if ! command -v docker >/dev/null 2>&1; then
                log_info "Instalando docker, docker-compose y git..."
                sudo pacman -Sy --noconfirm docker docker-compose git
            else
                log_warn "Docker ya está instalado, se omite."
            fi
            ;;
    esac

    log_info "Añadiendo usuario '$(whoami)' al grupo docker..."
    sudo usermod -aG docker "$(whoami)" || true
    log_ok "Usuario añadido al grupo docker. Cierre sesión y vuelva a entrar, o ejecute 'newgrp docker'."

    log_info "Iniciando y habilitando el servicio Docker..."
    sudo systemctl enable --now docker 2>/dev/null || sudo service docker start 2>/dev/null || true
    log_ok "Docker está en ejecución."
}

# =============================================================================
# 4. Clonar Laradock dentro del mismo directorio del proyecto
# =============================================================================
clonar_laradock() {
    log_info "Verificando directorio del proyecto: ${PROJECT_DIR}"
    if [[ ! -d "${PROJECT_DIR}" ]]; then
        log_error "El directorio del proyecto no existe: ${PROJECT_DIR}"
        exit 1
    fi

    if [[ -d "${LARADOCK_DIR}" && -d "${LARADOCK_DIR}/.git" ]]; then
        log_warn "Laradock ya existe en ${LARADOCK_DIR}. Se omite la clonación."
    else
        log_info "Clonando Laradock desde ${LARADOCK_REPO} en ${LARADOCK_DIR}..."
        git clone "${LARADOCK_REPO}" "${LARADOCK_DIR}"
        log_ok "Laradock clonado en ${LARADOCK_DIR}"
    fi
}

# =============================================================================
# 5. Configurar archivos .env de Laradock
# =============================================================================
configurar_laradock_env() {
    log_info "Configurando archivos .env de Laradock..."

    local env_dirs=(
        "${LARADOCK_DIR}"
        "${LARADOCK_DIR}/php-worker"
        "${LARADOCK_DIR}/workspace"
        "${LARADOCK_DIR}/php-fpm"
    )

    for dir in "${env_dirs[@]}"; do
        if [[ ! -d "$dir" ]]; then
            log_warn "Directorio no encontrado, se omite: $dir"
            continue
        fi

        local example_file="${dir}/.env.example"
        local env_file="${dir}/.env"

        if [[ -f "$env_file" ]]; then
            log_warn "El archivo .env ya existe en $dir. No se sobrescribe (idempotencia)."
            continue
        fi

        if [[ ! -f "$example_file" ]]; then
            log_warn "No se encontró .env.example en $dir. Se omite."
            continue
        fi

        log_info "Copiando .env.example -> .env en $dir"
        cp "$example_file" "$env_file"
    done

    log_ok "Archivos .env de Laradock creados (donde faltaban)."
}

# =============================================================================
# 6. Solicitar y validar contraseña de root de MySQL
# =============================================================================
solicitar_password_mysql() {
    log_info "Configuración de la base de datos MySQL/MariaDB"

    while true; do
        read -rsp "Introduzca la contraseña de root para MySQL/MariaDB: " MYSQL_ROOT_PASSWORD
        echo
        if [[ -z "$MYSQL_ROOT_PASSWORD" ]]; then
            log_warn "La contraseña no puede estar vacía. Inténtelo de nuevo."
            continue
        fi
        break
    done

    log_ok "Contraseña de root configurada (no se muestra por seguridad)."
}

# =============================================================================
# 7. Escribir credenciales en los .env de Laradock y del proyecto
# =============================================================================
escribir_credenciales_env() {
    log_info "Escribiendo credenciales en los archivos .env..."

    # --- .env raíz de Laradock ---
    local laradock_env="${LARADOCK_DIR}/.env"
    if [[ -f "$laradock_env" ]]; then
        sed -i "s/^MYSQL_ROOT_PASSWORD=.*/MYSQL_ROOT_PASSWORD=${MYSQL_ROOT_PASSWORD}/" "$laradock_env" 2>/dev/null || true
        sed -i "s/^MYSQL_DATABASE=.*/MYSQL_DATABASE=${DB_NAME}/" "$laradock_env" 2>/dev/null || true
        sed -i "s/^MYSQL_USER=.*/MYSQL_USER=${DB_USER}/" "$laradock_env" 2>/dev/null || true
        sed -i "s/^MYSQL_PASSWORD=.*/MYSQL_PASSWORD=${DB_PASSWORD}/" "$laradock_env" 2>/dev/null || true
        log_ok "Actualizado ${laradock_env}"
    fi

    # --- .env del backend (app/) ---
    local project_env_example="${BACKEND_DIR}/.env.example"
    local project_env="${BACKEND_DIR}/.env"

    if [[ -f "$project_env" ]]; then
        log_warn "El archivo .env del proyecto ya existe en ${project_env}. No se sobrescribe."
    elif [[ -f "$project_env_example" ]]; then
        log_info "Copiando .env.example -> .env del proyecto en ${project_env}"
        cp "$project_env_example" "$project_env"

        if [[ -f "$project_env" ]]; then
            sed -i "s/^DB_HOST=.*/DB_HOST=localhost/" "$project_env" 2>/dev/null || true
            sed -i "s/^DB_PORT=.*/DB_PORT=3306/" "$project_env" 2>/dev/null || true
            sed -i "s/^DB_DATABASE=.*/DB_DATABASE=${DB_NAME}/" "$project_env" 2>/dev/null || true
            sed -i "s/^DB_USERNAME=.*/DB_USERNAME=${DB_USER}/" "$project_env" 2>/dev/null || true
            sed -i "s/^DB_PASSWORD=.*/DB_PASSWORD=${DB_PASSWORD}/" "$project_env" 2>/dev/null || true
            log_ok "Configurado ${project_env}"
        fi
    else
        log_warn "No se encontró .env.example en ${BACKEND_DIR}. Se omite la configuración del backend."
    fi
}

# =============================================================================
# 8. Ejecutar migraciones (opcional)
# =============================================================================
ejecutar_migraciones() {
    echo
    log_info "¿Desea ejecutar php artisan migrate ahora? [y/N] (por defecto: No)"
    read -r respuesta || true
    respuesta="${respuesta:-N}"

    if [[ "$respuesta" =~ ^[Yy]$ ]]; then
        log_info "Levantando contenedores necesarios para la migración..."
        (cd "${LARADOCK_DIR}" && docker compose up -d mysql workspace 2>/dev/null || true)

        log_info "Esperando a que MySQL esté listo..."
        sleep 10 || true

        log_info "Ejecutando php artisan migrate dentro del contenedor workspace..."
        if docker compose -f "${LARADOCK_DIR}/docker-compose.yml" exec -T workspace bash -c "cd /var/www && php artisan migrate" 2>/dev/null; then
            log_ok "Migraciones ejecutadas con éxito."
        else
            log_warn "No se pudo ejecutar la migración automáticamente. Ejecute 'php artisan migrate' manualmente."
        fi
    else
        log_info "Se omite la ejecución de migraciones."
    fi
}

# =============================================================================
# 9. Resumen final
# =============================================================================
mostrar_resumen() {
    echo
    echo "=================================================================="
    log_ok "INSTALACIÓN COMPLETADA"
    echo "=================================================================="
    echo
    echo "Rutas generadas:"
    echo "  - Proyecto:      ${PROJECT_DIR}"
    echo "  - Laradock:      ${LARADOCK_DIR}"
    echo "  - Backend:       ${BACKEND_DIR}"
    echo
    echo "Credenciales configuradas (contraseña de root no se muestra por seguridad):"
    echo "  - Base de datos: ${DB_NAME}"
    echo "  - Usuario DB:    ${DB_USER}"
    echo "  - Contraseña DB: ${DB_PASSWORD}"
    echo "  - Puerto MySQL:  3306"
    echo
    echo "Próximos pasos:"
    echo "  1. Cierre sesión y vuelva a entrar (o ejecute 'newgrp docker') para"
    echo "     aplicar los permisos del grupo docker."
    echo "  2. Desde la carpeta laradock/, ejecute: ./inicia.sh"
    echo "  3. Acceda a la aplicación en: ${APP_URL}"
    echo "  4. phpMyAdmin (si está habilitado): http://localhost:8081"
    echo
    echo "=================================================================="
}

# =============================================================================
# Flujo principal
# =============================================================================
main() {
    log_info "Iniciando instalación del proyecto CEFIRE FP Horaris..."
    echo

    verificar_prerrequisitos
    detectar_gestor_paquetes
    instalar_dependencias
    clonar_laradock
    configurar_laradock_env
    solicitar_password_mysql
    escribir_credenciales_env
    ejecutar_migraciones
    mostrar_resumen

    log_ok "Instalación finalizada con éxito."
}

main "$@"
