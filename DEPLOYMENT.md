# DEPLOYMENT.md — CIG Finanzas

**Documento:** Guía de despliegue y configuración de producción  
**Proyecto:** CIG Finanzas  
**Versión:** 1.0  
**Framework:** Laravel 13  
**Base de datos:** MySQL 8.0+ / MariaDB 10.6+  
**Entornos soportados:** Hosting compartido y VPS  
**Idioma:** Español

---

## 1. Objetivo

Establecer el procedimiento oficial para desplegar CIG Finanzas en entornos de producción, garantizando:

- Integridad de los archivos y dependencias.
- Protección de información sensible.
- Configuración segura del entorno.
- Conectividad con la base de datos.
- Funcionamiento de tareas programadas y colas.
- Disponibilidad de archivos públicos.
- Comunicación mediante HTTPS.
- Capacidad de recuperación mediante respaldos.

Se contemplan dos estrategias de despliegue:

| Estrategia | Infraestructura | Acceso |
|---|---|---|
| A | Hosting compartido | FTP / cPanel |
| B | VPS | SSH / Git / Nginx |

## 2. Requisitos del servidor

Los siguientes requisitos son comunes a ambos entornos.

### 2.1 Software

| Componente | Requisito |
|---|---|
| PHP | 8.3 o superior |
| Laravel | 13 |
| MySQL | 8.0 o superior |
| MariaDB | 10.6 o superior |
| Composer | 2.x |
| Node.js | Versión compatible con las dependencias del proyecto |
| npm | Versión compatible con Node.js |
| HTTPS | Obligatorio |

### 2.2 Extensiones PHP

Verificar que estén habilitadas las siguientes extensiones:

- ctype
- curl
- dom
- fileinfo
- filter
- hash
- mbstring
- openssl
- pcre
- pdo
- pdo_mysql
- session
- tokenizer
- xml

La disponibilidad de extensiones adicionales deberá verificarse mediante `composer check-platform-reqs`.

---

# 3. Estrategia A: Hosting compartido

## 3.1 Consideraciones

Esta estrategia está diseñada para proveedores de hosting que no permiten acceso SSH.

El despliegue se prepara localmente y posteriormente se transfiere al servidor mediante FTP o cPanel File Manager.

La compilación de dependencias y recursos debe realizarse antes de subir los archivos.

**Principio de seguridad:** el código fuente, las dependencias y los archivos de configuración de Laravel deben permanecer fuera de `public_html`. Únicamente los archivos públicos deben ser accesibles desde Internet.

## 3.2 Preparar el paquete localmente

Desde PowerShell:

```powershell
cd "D:\CIG - CABALLERO INDUSTRIAL GROUP\CIG FINANZAS"
```

### Paso 1. Instalar dependencias PHP

```powershell
composer install --no-dev --optimize-autoloader
```

Verificar las dependencias:

```powershell
composer check-platform-reqs
```

### Paso 2. Instalar dependencias frontend

```powershell
npm ci
```

### Paso 3. Compilar recursos

```powershell
npm run build
```

Verificar que exista:

```text
public/build/
├── assets/
└── manifest.json
```

### Paso 4. Preparar archivos comprimidos

```powershell
Compress-Archive `
    -Path vendor `
    -DestinationPath vendor.zip `
    -Force

Compress-Archive `
    -Path public/build `
    -DestinationPath build.zip `
    -Force
```

No incluir los siguientes archivos en el paquete público:

- `.env`
- `.git/`
- `node_modules/`
- Archivos de desarrollo.
- Credenciales.
- Claves privadas.
- Respaldos de bases de datos.

El archivo `.env` de producción se configura por separado en el servidor.

## 3.3 Estructura de directorios

Se recomienda la siguiente organización:

```text
/home/usuario/
│
├── laravel/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── lang/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   └── .env
│
└── public_html/
    ├── index.php
    ├── .htaccess
    ├── build/
    │   ├── assets/
    │   └── manifest.json
    ├── favicon.ico
    └── robots.txt
```

**Importante:** `laravel/` no debe estar dentro de `public_html/`.

## 3.4 Subir los archivos mediante cPanel

1. Acceder a cPanel.
2. Abrir File Manager.
3. Subir el proyecto a `/home/usuario/laravel/`.
4. Excluir temporalmente `vendor/` y `public/build/`.
5. Subir `vendor.zip` a `laravel/`.
6. Extraer el contenido.
7. Eliminar `vendor.zip`.
8. Subir `build.zip` a `public_html/`.
9. Extraer el contenido.
10. Eliminar `build.zip`.

Copiar los archivos públicos restantes de `laravel/public/` a `public_html/`, excluyendo el `index.php` y los recursos que ya se hayan trasladado.

## 3.5 Configurar el punto de entrada

Copiar `laravel/public/index.php` a `public_html/index.php`.

Modificar las rutas de carga para apuntar al proyecto ubicado fuera del directorio público:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../laravel/vendor/autoload.php';

$app = require_once __DIR__.'/../laravel/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

Verificar que las rutas correspondan exactamente a la estructura real del hosting.

Copiar también:

```text
laravel/public/.htaccess
```

a:

```text
public_html/.htaccess
```

No publicar archivos de configuración, dependencias ni código fuente fuera de la ubicación protegida.

## 3.6 Configurar variables de entorno

Crear el archivo:

```text
/home/usuario/laravel/.env
```

Utilizar los valores correspondientes al entorno real de producción.

Configuración mínima:

```env
APP_NAME="CIG Finanzas"
APP_ENV=production
APP_KEY=base64:CLAVE_GENERADA
APP_DEBUG=false
APP_URL=https://tudominio.com

APP_LOCALE=es
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=usuario_cig_finanzas
DB_USERNAME=usuario_cig
DB_PASSWORD=CONTRASEÑA_SEGURA

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true

CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.tu-proveedor.com
MAIL_PORT=587
MAIL_USERNAME=noreply@tudominio.com
MAIL_PASSWORD=CONTRASEÑA_SMTP
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="no-reply@tudominio.com"
MAIL_FROM_NAME="${APP_NAME}"

VITE_APP_NAME="${APP_NAME}"
```

### Reglas de seguridad

- `APP_ENV` debe ser `production`.
- `APP_DEBUG` debe ser `false`.
- `APP_KEY` debe estar generada.
- Las credenciales deben ser exclusivas de producción.
- No utilizar credenciales de desarrollo.
- No compartir el archivo `.env`.
- No subir `.env` a Git.
- Proteger el archivo mediante permisos adecuados.

La clave `APP_KEY` debe generarse una sola vez para la instalación y conservarse en respaldos seguros. No debe regenerarse durante actualizaciones normales.

## 3.7 Configurar la base de datos

Desde cPanel:

1. Abrir MySQL Databases.
2. Crear una base de datos exclusiva para CIG Finanzas.
3. Crear un usuario dedicado.
4. Asignar el usuario a la base de datos.
5. Configurar los permisos necesarios.

Se recomienda separar los privilegios:

| Usuario | Permisos |
|---|---|
| Usuario de aplicación | SELECT, INSERT, UPDATE, DELETE |
| Usuario de migraciones | Privilegios DDL necesarios para CREATE, ALTER, INDEX y DROP, según las migraciones |

No utilizar un usuario administrativo global de MySQL para la aplicación.

### Migraciones sin SSH

Si el hosting no dispone de terminal:

1. Preparar una base de datos de despliegue con la misma versión de MySQL o MariaDB.
2. Ejecutar las migraciones de Laravel en ese entorno.
3. Generar un respaldo del esquema resultante.
4. Revisar el SQL generado.
5. Importar el esquema mediante phpMyAdmin.
6. Verificar la tabla `migrations`.
7. Comprobar que todas las migraciones esperadas estén registradas.

**Advertencia:** `php artisan schema:dump` genera una representación del esquema y no sustituye automáticamente la ejecución de las migraciones pendientes. Tampoco debe confundirse con un generador de SQL para cada migración.

Cuando existan cambios posteriores al despliegue inicial, generar y revisar el SQL correspondiente en un entorno equivalente antes de aplicarlo en producción.

Si cPanel dispone de terminal, utilizar:

```bash
cd ~/laravel

php artisan migrate --force
```

## 3.8 Configurar tareas programadas (Cron Jobs)

Laravel necesita ejecutar el scheduler para procesar tareas programadas.

En cPanel:

1. Abrir Cron Jobs.
2. Crear una tarea con frecuencia de un minuto.

```cron
* * * * * cd /home/usuario/laravel && php artisan schedule:run >> /dev/null 2>&1
```

### Procesamiento de colas

Si se utiliza `QUEUE_CONNECTION=database`, configurar también:

```cron
* * * * * cd /home/usuario/laravel && php artisan queue:work --stop-when-empty --max-jobs=10 --tries=3 >> /dev/null 2>&1
```

Este procedimiento permite procesar trabajos pendientes sin mantener un worker permanente.

**Consideraciones:**

- Verificar que el hosting permita ejecutar PHP desde Cron.
- Evitar ejecuciones simultáneas innecesarias.
- Supervisar los trabajos fallidos.
- Configurar una política de reintentos.
- Confirmar que la cuenta tenga recursos suficientes.

## 3.9 Configurar almacenamiento público

Laravel utiliza `storage/app/public` para los archivos que necesitan exposición pública.

La opción recomendada es crear un enlace simbólico:

```text
public_html/storage
    → /home/usuario/laravel/storage/app/public
```

Si se dispone de SSH:

```bash
ln -s /home/usuario/laravel/storage/app/public \
/home/usuario/public_html/storage
```

Si se utiliza cPanel File Manager, crear el enlace simbólico únicamente si el proveedor soporta esta operación.

Si no se permiten enlaces simbólicos, utilizar un almacenamiento externo como Amazon S3 o implementar una sincronización controlada de los archivos públicos.

Ejemplo de configuración S3:

```env
FILESYSTEM_DISK=s3

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_BUCKET=cig-finanzas
AWS_DEFAULT_REGION=us-east-1
```

No utilizar reglas de reescritura para exponer indiscriminadamente directorios privados de `storage`.

---

# 4. Estrategia B: VPS con SSH

## 4.1 Consideraciones

Esta estrategia está diseñada para servidores virtuales privados con acceso administrativo.

Se recomienda:

- Ubuntu Server LTS.
- Nginx.
- PHP-FPM.
- MySQL o MariaDB.
- Composer.
- Node.js y npm.
- Supervisor.
- Certbot.

El código de Laravel se mantendrá fuera del directorio público del servidor web.

## 4.2 Clonar el repositorio

```bash
sudo mkdir -p /var/www/cig-finanzas

sudo chown "$USER":www-data /var/www/cig-finanzas

git clone <URL_DEL_REPOSITORIO> /var/www/cig-finanzas

cd /var/www/cig-finanzas
```

## 4.3 Configurar el entorno

Crear el archivo de producción:

```bash
cp .env.example .env

nano .env
```

Configurar todas las variables necesarias para producción.

Generar la clave:

```bash
php artisan key:generate
```

No volver a ejecutar este comando en instalaciones existentes que ya tengan información cifrada.

## 4.4 Instalar dependencias

Dependencias PHP:

```bash
composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction
```

Dependencias frontend:

```bash
npm ci

npm run build
```

Verificar los requisitos:

```bash
composer check-platform-reqs
```

## 4.5 Ejecutar migraciones

```bash
php artisan migrate --force
```

Comprobar el estado:

```bash
php artisan migrate:status
```

No ejecutar migraciones destructivas sin revisar previamente su impacto y contar con un respaldo recuperable.

## 4.6 Optimizar Laravel

```bash
php artisan optimize
```

Este comando prepara las optimizaciones de configuración, rutas, eventos y vistas.

Cuando sea necesario limpiar las cachés:

```bash
php artisan optimize:clear
```

Después de limpiar, volver a ejecutar:

```bash
php artisan optimize
```

---

# 5. Configuración de Nginx

Se recomienda Nginx con PHP-FPM.

Crear el archivo:

```text
/etc/nginx/sites-available/cig-finanzas
```

Configuración base:

```nginx
server {
    listen 80;
    server_name tudominio.com www.tudominio.com;

    root /var/www/cig-finanzas/public;

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico {
        access_log off;
        log_not_found off;
    }

    location = /robots.txt {
        access_log off;
        log_not_found off;
    }

    location ~ \.php$ {
        include fastcgi_params;

        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;

        fastcgi_index index.php;

        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;

        fastcgi_param DOCUMENT_ROOT $realpath_root;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Habilitar el sitio:

```bash
sudo ln -s \
/etc/nginx/sites-available/cig-finanzas \
/etc/nginx/sites-enabled/cig-finanzas
```

Comprobar la configuración:

```bash
sudo nginx -t
```

Si la validación es satisfactoria:

```bash
sudo systemctl reload nginx
```

**Importante:** esta configuración constituye la base HTTP. Antes de habilitar el servicio públicamente se debe configurar HTTPS y la redirección de HTTP a HTTPS mediante Certbot.

## 5.1 Certificado HTTPS

Instalar Certbot según el método recomendado para la distribución.

Ejecutar:

```bash
sudo certbot --nginx -d tudominio.com -d www.tudominio.com
```

Verificar la renovación:

```bash
sudo certbot renew --dry-run
```

---

# 6. Configuración de Supervisor

Supervisor permite mantener workers de Laravel ejecutándose permanentemente.

Crear:

```text
/etc/supervisor/conf.d/cig-finanzas.conf
```

Contenido:

```ini
[program:cig-finanzas-queue]

process_name=%(program_name)s_%(process_num)02d

command=php /var/www/cig-finanzas/artisan queue:work --sleep=3 --tries=3 --max-time=3600

autostart=true
autorestart=true

user=www-data

numprocs=2

redirect_stderr=true

stdout_logfile=/var/www/cig-finanzas/storage/logs/queue.log

stopwaitsecs=3600
```

Actualizar Supervisor:

```bash
sudo supervisorctl reread

sudo supervisorctl update

sudo supervisorctl start cig-finanzas-queue:*
```

Comprobar:

```bash
sudo supervisorctl status
```

Los workers deben reiniciarse después de los despliegues para cargar el código actualizado:

```bash
sudo supervisorctl restart cig-finanzas-queue:*
```

---

# 7. Permisos de archivos

El servidor web necesita permisos de escritura únicamente en los directorios requeridos por Laravel.

Ejecutar:

```bash
cd /var/www/cig-finanzas

sudo chown -R "$USER":www-data .

sudo find . -type f -exec chmod 644 {} \;

sudo find . -type d -exec chmod 755 {} \;

sudo chgrp -R www-data storage bootstrap/cache

sudo chmod -R ug+rwx storage bootstrap/cache
```

Comprobar:

```bash
ls -ld storage bootstrap/cache
```

No otorgar permisos `777` al proyecto.

El archivo `.env` debe permanecer protegido y accesible únicamente para los usuarios y procesos autorizados.

---

# 8. Procedimiento de actualización

Toda actualización de producción debe seguir un orden controlado.

## 8.1 Preparación

1. Identificar la versión que se va a desplegar.
2. Revisar los cambios del repositorio.
3. Verificar compatibilidad de dependencias.
4. Realizar respaldo de la base de datos.
5. Respaldar los archivos importantes.
6. Confirmar que existe un procedimiento de recuperación.

## 8.2 Despliegue en VPS

```bash
cd /var/www/cig-finanzas

git pull origin main

composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction

npm ci

npm run build

php artisan migrate --force

php artisan optimize

php artisan queue:restart

sudo supervisorctl restart cig-finanzas-queue:*
```

La rama `main` es un ejemplo: sustituirla por la rama oficial de producción.

Para despliegues con cambios incompatibles de esquema, utilizar una estrategia de migraciones expand/contract y coordinar el orden de actualización de aplicación y base de datos.

## 8.3 Despliegue en hosting compartido

1. Preparar los archivos localmente.
2. Instalar dependencias de producción.
3. Compilar los recursos frontend.
4. Generar los paquetes comprimidos.
5. Respaldar la versión anterior.
6. Subir los archivos.
7. Actualizar `vendor/`.
8. Actualizar los recursos públicos.
9. Aplicar las migraciones mediante el procedimiento autorizado.
10. Verificar el funcionamiento de la aplicación.

No sobrescribir el `.env` de producción durante una actualización normal.

---

# 9. Respaldo y recuperación

Se deben mantener respaldos periódicos de:

- Base de datos.
- Archivos públicos y documentos.
- Archivos privados almacenados por la aplicación.
- Configuración de producción.
- Clave de aplicación `APP_KEY`, protegida y almacenada por separado.

La frecuencia de los respaldos debe definirse según el volumen de operaciones y los objetivos de recuperación.

Se recomienda:

- Copias diarias de la base de datos.
- Copias periódicas de archivos.
- Almacenamiento externo.
- Retención de varias versiones.
- Pruebas periódicas de restauración.

Un respaldo no se considera válido hasta comprobar que puede restaurarse.

---

# 10. Monitoreo y mantenimiento

Se recomienda supervisar:

| Elemento | Verificación |
|---|---|
| Aplicación | Disponibilidad HTTP/HTTPS |
| PHP-FPM | Estado del servicio |
| Nginx | Estado y registros |
| Base de datos | Conectividad y disponibilidad |
| Scheduler | Ejecución de tareas |
| Queue | Trabajos pendientes y fallidos |
| Storage | Espacio y permisos |
| Logs | Errores de aplicación |
| SSL | Vigencia del certificado |
| Backups | Última copia y restauración |

Herramientas sugeridas:

- Sentry: monitoreo de errores.
- UptimeRobot: disponibilidad.
- Supervisor: procesos de cola.
- Certbot: certificados SSL.

---

# 11. Checklist de lanzamiento

## 11.1 Configuración de aplicación

- [ ] `APP_ENV=production`.
- [ ] `APP_DEBUG=false`.
- [ ] `APP_KEY` generada y respaldada.
- [ ] `APP_URL` configurada correctamente.
- [ ] Configuración de idioma verificada.
- [ ] Archivo `.env` protegido.
- [ ] Dependencias instaladas sin paquetes de desarrollo.
- [ ] Recursos frontend compilados.

## 11.2 Base de datos

- [ ] Base de datos de producción creada.
- [ ] Usuario exclusivo de aplicación creado.
- [ ] Permisos mínimos asignados.
- [ ] Conexión verificada.
- [ ] Migraciones aplicadas.
- [ ] Integridad del esquema comprobada.
- [ ] Respaldo inicial generado.

## 11.3 Seguridad

- [ ] HTTPS activo.
- [ ] Redirección HTTP a HTTPS.
- [ ] Archivos internos fuera del directorio público.
- [ ] `.env` inaccesible desde Internet.
- [ ] Permisos de archivos verificados.
- [ ] Credenciales exclusivas de producción.
- [ ] Mecanismo de recuperación disponible.

## 11.4 Servicios

- [ ] SMTP configurado.
- [ ] Correo de prueba enviado y recibido.
- [ ] Scheduler configurado.
- [ ] Queue Worker funcionando.
- [ ] Storage configurado.
- [ ] Certificado SSL renovable.
- [ ] Monitoreo de errores activo.

## 11.5 Validación funcional

- [ ] Inicio de sesión.
- [ ] Cierre de sesión.
- [ ] Recuperación de contraseña.
- [ ] Gestión de usuarios.
- [ ] Control de roles y permisos.
- [ ] Operaciones financieras.
- [ ] Registro de auditoría.
- [ ] Carga y descarga de documentos.
- [ ] Verificación de persistencia de información.

---

# 12. Diferencias entre entornos

| Característica | Hosting compartido | VPS |
|---|---|---|
| Acceso | FTP / cPanel | SSH |
| Despliegue | Paquete local | Git |
| Composer | Local | Servidor |
| Frontend | Compilación local | Compilación en servidor o CI |
| Servidor web | Apache | Nginx recomendado |
| PHP | Configuración del proveedor | PHP-FPM |
| Sesiones | Database | Database o Redis |
| Caché | Database | Database o Redis |
| Colas | Cron | Supervisor |
| Scheduler | Cron | Cron |
| Storage | Local o S3 | Local o S3 |
| Migraciones | SQL revisado o terminal | Artisan |
| Monitoreo | Limitado por proveedor | Configurable |
| Escalabilidad | Limitada | Mayor control |

---

# 13. Criterios de aceptación del despliegue

El despliegue de CIG Finanzas únicamente se considerará completado cuando se cumplan todas las condiciones siguientes:

1. La aplicación responde correctamente mediante HTTPS.
2. Laravel reconoce el entorno como `production`.
3. El modo de depuración permanece deshabilitado.
4. La conexión con MySQL funciona correctamente.
5. Las migraciones están aplicadas y verificadas.
6. La autenticación y autorización funcionan.
7. Los recursos frontend se cargan correctamente.
8. Los correos de prueba se reciben.
9. Las tareas programadas se ejecutan.
10. Las colas procesan trabajos correctamente.
11. El almacenamiento permite las operaciones autorizadas.
12. Los registros de auditoría funcionan.
13. Los respaldos están configurados.
14. Se ha comprobado el procedimiento de restauración.

**No declarar producción como operativa si existe algún criterio de aceptación pendiente.**

---

# 14. Archivos relacionados

| Archivo | Propósito |
|---|---|
| `DEPLOYMENT.md` | Procedimiento de despliegue |
| `.env.example` | Plantilla de configuración general |
| `.env.production.example` | Referencia de variables de producción |
| `composer.json` | Dependencias PHP |
| `composer.lock` | Versiones bloqueadas de dependencias |
| `package.json` | Dependencias frontend |
| `package-lock.json` | Versiones bloqueadas frontend |

---

**Fin del documento — DEPLOYMENT.md**

**CIG Finanzas | Documentación técnica de infraestructura y producción**