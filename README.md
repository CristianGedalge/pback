<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## CI/CD con GitHub Actions y SSH

El workflow `.github/workflows/deploy.yml` está preparado para este repositorio independiente: sus archivos deben estar en la raíz del repo, sin otra carpeta `frontend/` o `backend/` envolviéndolos.

- Pull request hacia `main`: verifica el proyecto, sin acceder al servidor.
- Push a `main`: verifica, empaqueta y despliega por SSH si todo pasa.
- También se puede iniciar desde Actions > Run workflow en `main`.
- Los despliegues usan el entorno GitHub `production` y versiones separadas. `current` apunta a la versión activa; no se borran las versiones anteriores.
- No se necesitan Git, Node, npm ni Composer en el servidor. Sí se necesitan Bash, tar, OpenSSH/SFTP y, para Laravel, PHP compatible y sus extensiones.

### Configurar acceso SSH una vez

En Git Bash de tu equipo, genera una clave exclusiva para Actions (sin contraseña interactiva):

```bash
mkdir -p ~/.ssh
ssh-keygen -t ed25519 -C github-actions-sistema-web -f ~/.ssh/sistema-web-actions -N ""
cat ~/.ssh/sistema-web-actions.pub
```

En Termius, agrega **la clave pública** como una línea a `~/.ssh/authorized_keys` del usuario `grupo18sa`:

```bash
mkdir -p ~/.ssh
chmod 700 ~/.ssh
touch ~/.ssh/authorized_keys
chmod 600 ~/.ssh/authorized_keys
```

Edita `authorized_keys` para agregarla conservando las claves existentes. La clave privada se configura solo como secret de GitHub; no se sube al repositorio ni al chat.

Obtén las claves públicas del servidor desde Git Bash:

```bash
ssh-keyscan -p 22 www.tecnoweb.org.bo
```

Comprueba su huella con el ingeniero o la conexión SSH ya verificada antes de guardarlas. Si usa otro puerto, cambia el 22. La verificación SSH está activada en el workflow.

### Secrets en cada repositorio

En GitHub > Settings > Secrets and variables > Actions > Secrets, agrega los mismos secretos a ambos repositorios:

| Secret | Valor |
| --- | --- |
| `SSH_HOST` | `www.tecnoweb.org.bo` |
| `SSH_PORT` | `22` o el puerto asignado |
| `SSH_USER` | `grupo18sa` |
| `SSH_PRIVATE_KEY` | Contenido completo de la clave privada `sistema-web-actions` |
| `SSH_KNOWN_HOSTS` | Líneas verificadas de las claves públicas del servidor, en formato known_hosts |

El acceso a Termius por contraseña no configura automáticamente estas claves. No se usa la contraseña FTP como secret del workflow.

Crea también el entorno `production` en Settings > Environments. Puedes usar secrets de repositorio o del entorno `production`. El trabajo de despliegue necesita acceso a ellos.

### Variables del backend

En Settings > Secrets and variables > Actions > Variables:

| Variable | Valor |
| --- | --- |
| `DEPLOY_PATH` | `/home/grupo18sa/proyecto2/backend` (valor por defecto) |
| `PUBLIC_BASE_URL` | `https://www.tecnoweb.org.bo/inf513/grupo18sa/proyecto2` por defecto; se usa para verificar la protección HTTP antes de subir archivos |
| `PHP_WEB_USER` | `apache` por defecto; usuario que ejecuta PHP-FPM en el servidor institucional |
| `PHP_BIN` | `php` por defecto; permite indicar la ruta del PHP CLI del servidor |
| `RUN_MIGRATIONS` | `false` por defecto. `true` ejecuta únicamente las dos migraciones del catálogo incluidas en el script |

El workflow usa PHP `8.4.28`, igual que el PHP CLI del servidor institucional. La versión se define directamente en `deploy.yml`; no utiliza una variable `PHP_VERSION` de GitHub.

Comprueba en Termius `php -v` y `php -m` antes del primer despliegue. La versión de PHP que atiende HTTP también debe ser compatible. El servidor requiere las extensiones de Laravel y `pdo_pgsql`; el script verifica plataforma y extensiones antes de activar la versión.

### Preparar el .env del servidor una vez

Crea `/home/grupo18sa/proyecto2/backend/shared/.env` mediante Termius/SFTP. Si falta, el primer despliegue dejará allí `.env.example` y fallará con un mensaje sin activar la versión. La misma clave APP_KEY y el mismo almacenamiento se conservan en todos los despliegues.

Configura al menos:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:CLAVE_REAL_GENERADA_POR_LARAVEL
APP_URL=https://www.tecnoweb.org.bo/inf513/grupo18sa/proyecto2
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_grupo18sa
DB_USERNAME=USUARIO_REAL
DB_PASSWORD="CONTRASENA_REAL"
DB_SEARCH_PATH=public,catalogo
FRONTEND_URL=https://www.tecnoweb.org.bo
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Puedes partir del `.env` local y ajustar esos valores sin subirlo a Git. Conserva la APP_KEY de tu instalación si ya hay datos cifrados. Para una instalación nueva, `php artisan key:generate --show` genera una clave que puedes guardar una vez en ese `.env`.

El workflow conserva `.env` y `storage` en `shared`; las versiones solo tienen enlaces simbólicos a esos archivos. El PHP que sirve la aplicación necesita permisos de acceso con el usuario/grupo configurados por el administrador; no uses permisos 777.

### Migraciones

Por defecto el despliegue no cambia la base de datos. Ya encontramos una migración de usuarios pendiente que choca con `password_reset_tokens` de esta base compartida. Por eso, al poner `RUN_MIGRATIONS=true`, se ejecutan solo:

- `2026_11_26_000001_create_catalog_tables.php`.
- `2026_11_26_123934_create_catalogo_schema_and_move_catalog_tables.php`.

Revisa el estado antes de activarlo. No se usa `migrate:fresh`, no se borran esquemas y no se ejecuta el seeder en producción. Si agregas nuevas migraciones, incorpóralas a la lista del script después de revisarlas. Cambiar `current` a una versión anterior no revierte migraciones ni cambios en la base.

### Publicación en el servidor institucional

La aplicación web abre en `https://www.tecnoweb.org.bo/inf513/grupo18sa/proyecto2/`. El backend usa estas rutas:

- `https://www.tecnoweb.org.bo/inf513/grupo18sa/proyecto2/api/categories`
- `https://www.tecnoweb.org.bo/inf513/grupo18sa/proyecto2/api/products`

El script instala primero `backend/.htaccess` con acceso HTTP denegado. Antes de transferir Laravel crea un archivo de prueba inocuo y comprueba que su URL devuelva HTTP 403. Si Apache no aplica esa protección o la URL no corresponde al directorio esperado, detiene el despliegue. No subas credenciales al servidor antes de que esta protección esté instalada y verificada.

Al terminar la preparación de la versión, el script instala dos archivos públicos en `proyecto2`:

- `.htaccess`: mantiene `index.html` como entrada de React y dirige las solicitudes `/api` al controlador público.
- `api.php`: carga Laravel desde `backend/current` sin hacer accesibles sus archivos privados por HTTP.

El servidor necesita Apache 2.4 con mod_rewrite, PHP y permiso para aplicar `.htaccess` (AllowOverride adecuado). No se modifican archivos ajenos: si ya existe una entrada que no tiene el marcador de este despliegue, el script falla para revisarla. El script no modifica la configuración global de Apache ni usa sudo.

La APP_KEY, las credenciales y el almacenamiento permanecen en `backend/shared`. El PHP que atiende HTTP debe poder leer ese `.env` y escribir en `storage` y `bootstrap/cache`; coordina los permisos de usuario o ACL con el administrador si PHP corre con otra cuenta. El CLI y el proceso web pueden usar usuarios diferentes.

El ejemplo `DB_SEARCH_PATH=public,catalogo` corresponde al esquema preparado en este proyecto. Si el ingeniero asignó otro esquema al grupo, confirma ese nombre antes de ejecutar migraciones.

GitHub instala dependencias de pruebas, ejecuta PHPUnit usando SQLite en memoria y después empaqueta Laravel con `vendor` sin dependencias de desarrollo. El despliegue descubre paquetes y genera las cachés de Laravel con el `.env` del servidor. Estos tests no verifican la migración PostgreSQL ni la configuración Apache en el servidor real.

En este servidor PostgreSQL se alcanza desde Laravel mediante `127.0.0.1`. Para el desarrollo desde otra computadora usa el host remoto configurado en tu `.env` local. El script requiere `setfacl`: concede lectura del `.env` al usuario PHP y escritura de `storage` y `bootstrap/cache` al usuario PHP y al usuario de despliegue. Las ACL por defecto conservan el acceso en los archivos nuevos y evitan abrir estos directorios a otros usuarios.