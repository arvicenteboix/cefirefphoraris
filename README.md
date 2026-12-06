# CEFIRE FP Horaris

Gestión de horarios y recursos del CEFIRE de Formación Profesional.
Aplicación web construida con Laravel 12 + PHP 8.4 sobre Laradock, con frontend en Vue 2 y UIkit.

## Requisitos previos

- Sistema operativo: **Linux** (Debian/Ubuntu con `apt`, RHEL/Fedora con `dnf`, o Arch Linux con `pacman`).
- Conexión a Internet.
- Usuario con privilegios `sudo` o `root`.
- Para ejecución en producción: servidor Linux dedicado e independiente del entorno de desarrollo.

## Instalación paso a paso

### 1. Otorgar permisos de ejecución

```bash
chmod +x install.sh inicia.sh
```

### 2. Ejecutar el script de instalación

```bash
sudo ./install.sh
```

El script:

1. Verifica que se ejecute en Linux, que haya conexión a Internet y que el usuario tenga privilegios.
2. Instala **Docker**, **Docker Compose** y **Git** usando el gestor de paquetes nativo (`apt`, `dnf` o `pacman`).
3. Añade el usuario actual al grupo `docker`.
4. Clona el repositorio oficial [laradock/laradock](https://github.com/laradock/laradock) **dentro del mismo directorio del proyecto** (`./laradock/`).
5. Copia los archivos `.env.example` a `.env` (Laradock y servicios relacionados).
6. Pide interactivamente la contraseña de root de MySQL/MariaDB (lectura oculta) y la valida.
7. Crea el `.env` del backend Laravel (`app/.env`) rellenando `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`.
8. Pregunta si se desea ejecutar `php artisan migrate` (por defecto **No**).
9. Imprime un resumen con rutas, credenciales (sin la contraseña) y próximos pasos.

> **Importante:** Este script se ejecuta desde el directorio donde se clonó el repositorio CEFIRE. Laradock se instala como subdirectorio `laradock/` junto al proyecto, no en `/var/www`.
>
> Tras añadir el usuario al grupo `docker`, cierre sesión y vuelva a entrar (o ejecute `newgrp docker`) para aplicar los cambios.

## Qué hace cada script

| Script | Descripción |
|--------|-------------|
| `install.sh` | Instala dependencias del sistema, clona Laradock, configura los entornos (`.env`) y opcionalmente ejecuta las migraciones. Es el script de **primera ejecución** en un servidor limpio. |
| `inicia.sh` | Entra en la carpeta `laradock/`, levanta todos los servicios con `docker compose up -d` y muestra el estado de los contenedores con `docker compose ps`. Úsalo para **arrancar el entorno** tras la instalación. |

## Variables de entorno configurables

Se definen al inicio de `install.sh` y pueden ajustarse antes de ejecutarlo:

| Variable | Descripción | Valor por defecto |
|----------|-------------|-------------------|
| `PROJECT_DIR` | Ruta donde se instalará el proyecto (por defecto, el directorio donde se ejecuta `install.sh`) | Directorio actual del script |
| `LARADOCK_REPO` | URL del repositorio de Laradock | `https://github.com/laradock/laradock.git` |
| `LARADOCK_DIR` | Ruta donde se clona Laradock | `${PROJECT_DIR}/laradock` |
| `DB_NAME` | Nombre de la base de datos | `cefirefphoraris` |
| `DB_USER` | Usuario de la base de datos | `cefire` |
| `DB_PASSWORD` | Contraseña del usuario de la base de datos | `CHANGE_ME` |
| `MYSQL_ROOT_PASSWORD` | Contraseña de root de MySQL (se pide por consola) | — |
| `APP_ENV` | Entorno de Laravel | `local` |
| `APP_DEBUG` | Modo depuración de Laravel | `true` |
| `APP_URL` | URL de la aplicación | `http://localhost` |
| `BACKEND_DIR` | Ruta del backend Laravel | `${PROJECT_DIR}/app` |

## Arranque del entorno

Desde la carpeta `laradock/`:

```bash
./inicia.sh
```

Esto levantará todos los contenedores definidos en `docker-compose.yml` y mostrará su estado con `docker compose ps`.

## Acceso a los servicios

| Servicio | URL / Puerto | Credenciales de ejemplo |
|----------|--------------|-------------------------|
| Aplicación Laravel | `http://localhost` | — |
| phpMyAdmin (si está habilitado) | `http://localhost:8081` | Usuario: `cefire` / Contraseña: la configurada en `install.sh` |
| MySQL/MariaDB | `localhost:3306` | Usuario: `cefire` / Contraseña: la configurada en `install.sh` |

> Las contraseñas reales no se muestran en este documento; se definen durante la ejecución de `install.sh`.

## Estructura del proyecto

```
cefirefphoraris/
├── app/                    # Backend Laravel 12
│   ├── .env.example        # Plantilla de entorno del backend
│   ├── .env                # Entorno del backend (generado por install.sh)
│   ├── resources/          # Vistas Blade, Sass, componentes Vue
│   ├── routes/             # Rutas de la aplicación
│   └── tests/              # Pruebas automatizadas
├── laradock/               # Entorno Docker (clonado de laradock/laradock)
│   ├── .env.example        # Plantilla de entorno de Laradock
│   ├── .env                # Entorno de Laradock (generado por install.sh)
│   ├── docker-compose.yml  # Orquestación de contenedores
│   ├── phpmyadmin/         # Servicio phpMyAdmin
│   ├── mysql/              # Servicio MySQL/MariaDB
│   ├── workspace/          # Contenedor de desarrollo (Composer, Artisan, etc.)
│   ├── php-fpm/            # Servicio PHP-FPM
│   └── nginx/              # Servidor web Nginx
├── install.sh              # Script de instalación en servidor limpio
├── inicia.sh               # Script de arranque del entorno Docker
└── README.md               # Este documento
```

## Solución de problemas

| Problema | Solución |
|----------|----------|
| `Docker no está corriendo` | Inicie Docker: `sudo systemctl start docker` y vuelva a ejecutar `inicia.sh`. |
| `Permiso denegado al ejecutar docker` | El usuario debe pertenecer al grupo `docker`. Cierre sesión y vuelva a entrar, o ejecute `newgrp docker`. |
| `Puerto 3306 o 8081 ocupado` | Verifique qué proceso usa el puerto con `sudo ss -tlnp` y libérelo o cambie el puerto en `.env`. |
| `.env ya existe, no se sobrescribe` | El script es idempotente: no sobreescribe archivos `.env` existentes. Elimine o renombre el archivo si desea regenerarlo. |
| `Error al ejecutar php artisan migrate` | Verifique que MySQL esté levantado (`docker compose ps`) y que las credenciales de `.env` sean correctas. |

## Licencia

Este proyecto está bajo la licencia **MIT**. Consulte el archivo `LICENSE` para más información.

