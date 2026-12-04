# Guía de Lanzamiento a Producción — RE/MAX Zona Inmobiliaria (DirectAdmin)

Esta guía detalla paso a paso cómo desplegar el portal **RE/MAX Zona Inmobiliaria** (Laravel 13 + Livewire 4) en un servidor con **DirectAdmin** de forma segura y verificable.

---

## 1. Requisitos del servidor en DirectAdmin

Antes de subir archivos, verifica en tu panel de DirectAdmin:

- **PHP:** versión **8.3** o **8.4** (*Domain Setup → PHP Version Selector*).
- **Extensiones PHP activas:** `pdo_mysql`, `gd` (con soporte WebP), `zip`, `mbstring`, `openssl`, `fileinfo`, `xml`, `ctype`, `bcmath`, `intl`.
- **Base de datos:** MySQL **8.0+** o MariaDB **10.6+**.
- **SSL:** Certificado **Let's Encrypt** disponible para el dominio.
- **Acceso SSH** (recomendado) o administrador de archivos + terminal de DirectAdmin.

---

## 2. Preparar el paquete desde tu PC

Comprime el proyecto en un archivo `.zip` **excluyendo** archivos locales o temporales:

- **NO incluir:**
  - `.env` (se creará uno nuevo en el servidor con credenciales reales)
  - `.git/`
  - `.phpunit.result.cache`
  - `storage/logs/*.log`
  - `storage/framework/cache/data/*`, `storage/framework/sessions/*`, `storage/framework/views/*`
  - `storage/app/private/respaldos/*`
- **Nota sobre `vendor/`:**
  - Si tienes **SSH con Composer** en DirectAdmin: excluye `vendor/` del ZIP e instálalo en el servidor con `composer install --no-dev --optimize-autoloader`.
  - Si tu hosting **NO tiene SSH ni Composer**: ejecuta localmente `composer install --no-dev --optimize-autoloader` antes de comprimir e incluye `vendor/` en el ZIP.

---

## 3. Crear la base de datos en DirectAdmin

1. Entra a **Account Manager → MySQL Management → Create new Database**.
2. Crea la base de datos y su usuario con una **contraseña fuerte** (DirectAdmin suele agregar tu prefijo de cuenta, por ejemplo `miusuario_remax`).
3. Anota:
   - `DB_DATABASE`
   - `DB_USERNAME`
   - `DB_PASSWORD`
   - `DB_HOST` (normalmente `127.0.0.1` o `localhost`)

---

## 4. Subir archivos con estructura segura (fuera de `public_html`)

Para que archivos sensibles (`.env`, `storage/`, `vendor/`, `app/`) **nunca** sean accesibles desde internet, usa esta estructura:

```text
/home/TU_USUARIO/domains/tudominio.com/
├── remax_app/          ← Aquí descomprimes TODO el proyecto Laravel
└── public_html/        ← Aquí va ÚNICAMENTE el contenido de remax_app/public/
```

### Pasos:
1. Crea la carpeta `remax_app` dentro de `/home/TU_USUARIO/domains/tudominio.com/` y descomprime ahí el proyecto.
2. Vacía `public_html/` (si trae un `index.html` por defecto del hosting).
3. Copia todo el contenido de `remax_app/public/` dentro de `public_html/` (incluyendo `.htaccess`, `index.php`, `favicon.svg`, `favicon.ico`, `apple-touch-icon.png`, `css/`, `images/`).
4. Edita `public_html/index.php` para que apunte a `../remax_app/`:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../remax_app/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../remax_app/vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../remax_app/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

5. Crea el enlace simbólico para que las fotos subidas desde el panel sean visibles en la web:

```bash
ln -s /home/TU_USUARIO/domains/tudominio.com/remax_app/storage/app/public /home/TU_USUARIO/domains/tudominio.com/public_html/storage
```

---

## 5. Configurar el archivo `.env` de producción

Copia el archivo `.env.production.example` como `.env` dentro de `remax_app/` y completa los datos reales:

```env
APP_NAME="RE/MAX Zona Inmobiliaria"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=America/Lima
APP_URL=https://tudominio.com

APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_FAKER_LOCALE=es_PE

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tuusuario_remax
DB_USERNAME=tuusuario_remaxuser
DB_PASSWORD=CLAVE_MUY_SEGURA

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
CACHE_STORE=file
```

> **Importante:** Nunca dejes `APP_DEBUG=true` ni `APP_ENV=local` en producción.

---

## 6. Permisos, migraciones y optimización

Desde SSH dentro de `/home/TU_USUARIO/domains/tudominio.com/remax_app`:

```bash
# 1. Instalar dependencias de producción (si no subiste vendor/)
composer install --no-dev --optimize-autoloader

# 2. Generar la clave de cifrado (solo la primera vez)
php artisan key:generate --force

# 3. Permisos de escritura para logs, caché y subidas
chmod -R 775 storage bootstrap/cache

# 4. Crear las tablas en MySQL
php artisan migrate --force

# 5. Cargar configuración inicial y usuarios base (solo en instalación limpia)
php artisan db:seed --force

# 6. Optimizar configuración, rutas y vistas para máxima velocidad
php artisan optimize
```

---

## 7. SSL (HTTPS) y Tareas Programadas (Cron) en DirectAdmin

### Activar HTTPS obligatorio
1. Ve a **Account Manager → SSL Certificates**.
2. Selecciona **Get automatic certificate from ACME Provider (Let's Encrypt)** para `tudominio.com` y `www.tudominio.com`.
3. En **Domain Setup → tudominio.com**, marca **Force SSL with https redirect**.

### Configurar Cron Job (monitoreo y respaldos automáticos)
En **Advanced Features → Cron Jobs**, agrega una tarea con frecuencia cada minuto (`* * * * *`):

```bash
/usr/local/bin/php /home/TU_USUARIO/domains/tudominio.com/remax_app/artisan schedule:run >/dev/null 2>&1
```

*(Si tu proveedor usa una ruta específica para PHP 8.3/8.4, por ejemplo `/usr/local/php83/bin/php` o `/usr/local/php84/bin/php`, usa esa ruta).*

Esto ejecutará automáticamente:
- `sistema:verificar-salud` cada 5 minutos.
- `sistema:respaldar` todos los días a las **02:30 a. m.** (hora Lima).

> **Recomendación de respaldo externo:** Configura también los respaldos automáticos de DirectAdmin o descarga periódicamente `remax_app/storage/app/private/respaldos/` a almacenamiento externo (Google Drive / S3) para no depender de un solo disco.

---

## 8. Configuración inicial dentro del Panel Administrativo

1. Ingresa a `https://tudominio.com/admin/login`.
2. **Cambia de inmediato** las contraseñas por defecto (`admin@remaxzona.com` y `marketing@remaxzona.com`) desde **Configuración / Seguridad** o **Gestión de Usuarios**.
3. **Activa 2FA (autenticación de dos factores)** en la cuenta de Administrador y guarda los códigos de recuperación en un lugar seguro.
4. Verifica y actualiza:
   - **Configuración de Contacto:** teléfono, WhatsApp general, WhatsApp de postulación, correo, dirección y horarios.
   - **Oficinas:** datos de las 4 sedes (Arequipa, Lima, Moquegua, Puno).
   - **Portada:** imagen principal y textos.
   - **Propiedades:** registra las propiedades reales con su enlace oficial de RE/MAX Perú y marca **3 a 6 con la estrella (`★`)** para que aparezcan en la sección **Propiedades destacadas** del inicio.

---

## 9. Checklist de verificación final (Post-Lanzamiento)

Abre cada una de estas URLs en tu navegador en modo incógnito y confirma:

- [ ] `https://tudominio.com/` carga con candado HTTPS, sin errores en consola y mostrando el favicon de RE/MAX Zona.
- [ ] Las **Propiedades destacadas** muestran foto, ubicación, precio y su enlace **«Más información →»** abre correctamente la ficha en RE/MAX Perú.
- [ ] `https://tudominio.com/propiedades` filtra correctamente y pagina de 12 en 12.
- [ ] `https://tudominio.com/politica-de-privacidad` y `https://tudominio.com/terminos-y-condiciones` cargan desde el footer.
- [ ] `https://tudominio.com/robots.txt` muestra `Sitemap: https://tudominio.com/sitemap.xml` (con HTTPS y tu dominio real).
- [ ] `https://tudominio.com/sitemap.xml` devuelve XML válido con todas las rutas.
- [ ] `https://tudominio.com/salud` devuelve JSON con estado saludable (`HTTP 200`).
- [ ] `https://tudominio.com/pagina-inexistente` muestra tu página **Error 404** con diseño de RE/MAX Zona.
- [ ] `https://tudominio.com/.env` devuelve **404** (nunca debe ser accesible).
- [ ] Registrar el sitio en **Google Search Console** y enviar `https://tudominio.com/sitemap.xml`.
- [ ] Configurar un monitor gratuito (ej. **UptimeRobot**) apuntando a `https://tudominio.com/salud`.

---

## 10. Solución rápida de problemas comunes en DirectAdmin

| Síntoma | Causa probable | Solución |
| :--- | :--- | :--- |
| **Error 500** al abrir la web recién subida | Apache restringe `Options -MultiViews` en `.htaccess` | Comenta la línea `Options -MultiViews -Indexes` en `public_html/.htaccess`. |
| **No se ven las fotos subidas** | Enlace simbólico `storage` ausente o roto | Ejecuta nuevamente el comando `ln -s` del paso 4. |
| **Error de permisos en `storage/`** | Usuario web no puede escribir logs o sesiones | Ejecuta `chmod -R 775 storage bootstrap/cache`. |
| **No refleja cambios tras editar `.env`** | Configuración en caché | Ejecuta `php artisan optimize:clear && php artisan optimize`. |
| **Advertencia de `mysqldump` en respaldos** | Hosting compartido tiene `proc_open` deshabilitado | El respaldo multimedia seguirá funcionando; respalda la BD desde el panel de DirectAdmin. |
