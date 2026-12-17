# CIG Finanzas

> **Plataforma de gestión de finanzas personales** — bilingüe (ES/EN), modular, agnóstica a la base de datos y construida bajo estándares de seguridad OWASP y NIST.

[![PHP](https://img.shields.io/badge/PHP-8.5.13-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13.48.0-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tests](https://img.shields.io/badge/tests-63%20passing-brightgreen)]()
[![Commits](https://img.shields.io/badge/commits-GPG%20verified-blueviolet)]()
[![License](https://img.shields.io/badge/license-Proprietary-lightgrey)]()

---

## 📖 Descripción

**CIG Finanzas** es una aplicación web de gestión de finanzas personales pensada para usuarios que quieren tener **control total** sobre sus ingresos, gastos, presupuestos, ahorros y deudas.

El proyecto se construye bajo cinco principios rectores:

| Principio | Implementación |
| :--- | :--- |
| 🧩 **Modularidad** | Cada dominio funcional (Auth, Billing, Finance, Admin, Notification) es un módulo autocontenido bajo `app/Modules/`. |
| 🔄 **Agnosticidad de BD** | Cero `DB::raw()`, cero funciones SQL específicas, tipos portables, UUIDs. Cambiar de MySQL a PostgreSQL es un cambio de `.env`. |
| 🌐 **Bilingüe** | Toda la interfaz soporta español (`es`) e inglés (`en`), con traducciones externalizadas en `lang/`. |
| 🔒 **Seguridad por diseño** | SOLID, OWASP Top 10 (2025), NIST SP 800-53, UUIDs como PK, bcrypt 12 rounds, rate limiting, sesiones encriptadas. |
| ✅ **Calidad verificada** | 63 tests automatizados (Feature + Unit) cubriendo flujos críticos. Commits firmados con GPG y verificados en GitHub. |

---

## 🛠️ Stack Tecnológico

| Capa | Tecnología |
| :--- | :--- |
| **Lenguaje** | PHP 8.5.13 |
| **Framework** | Laravel 13.48.0 |
| **Base de datos** | MySQL 8.x (motor activo) · PostgreSQL · SQLite (testing en memoria) |
| **Frontend** | Blade + Vite + Tailwind CSS |
| **Tests** | PHPUnit 12.5 |
| **Control de versiones** | Git + GitHub |
| **Firma de commits** | GPG (Key ID: `4618839BC1932BB9`) |
| **Gestor de dependencias** | Composer 2.x + npm 10+ |

---

## ✨ Características por Módulo

### 🔐 Auth — ✅ Completado

- Registro con validación (nombre, email único, contraseña confirmada ≥ 8 chars).
- Login con "recordarme" y **rate limiting** (6 intentos/minuto).
- Logout con invalidación de sesión y regeneración de token CSRF.
- Recuperación de contraseña por email (SMTP real o `log` en desarrollo).
- Roles: `user` y `admin`.
- Cuentas inactivas (`is_active`).
- Soft deletes.
- UUIDs como clave primaria.

### 💳 Billing — ✅ Completado

- Catálogo de planes (`free`, `pro`, `premium`) con precios mensual/anual, trial y features.
- Suscripciones por usuario con estados `active`, `trialing`, `cancelled`.
- **Feature flags por plan**: `transactions`, `budgets`, `goals`, `bank_sync`, `api_access`, ...
- Middleware `plan.feature:<feature>` para proteger rutas premium.
- Panel admin de planes (CRUD completo).
- Vista pública de planes (`/plans`) y gestión de suscripción (`/subscription`).
- Límites por plan: `max_accounts`, `max_transactions_month`.
- Preparado para integración con Stripe/PayPal (campos `payment_gateway` y `gateway_subscription_id`).

### 💰 Finance — 🚧 En desarrollo

- Cuentas financieras (efectivo, banco, tarjeta, otras divisas).
- Transacciones (ingresos, gastos) con categorías, etiquetas y contrapartes.
- Presupuestos por sobres o seguimiento mensual.
- Objetivos de ahorro con progreso visual.
- Gestión de deudas y amortización.
- Reportes: patrimonio, flujo de efectivo, proyecciones.
- Multi-divisa.

### 🛡️ Admin — 🚧 Pendiente

- Gestión de usuarios (crear, editar, suspender).
- Gestión de suscripciones.
- Logs de auditoría de acciones administrativas.
- Feature flags globales.

### 🔔 Notification — 🚧 Pendiente

- Alertas de presupuesto excedido.
- Recordatorios de facturas próximas a vencer.
- Notificaciones por email y (futuro) push.

---

## 📋 Requisitos del Sistema

- **PHP** 8.3+ (recomendado 8.5).
- **Extensiones PHP**: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `intl`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_mysql`, `session`, `tokenizer`, `xml`.
- **Composer** 2.x.
- **Node.js** 20+ y **npm** 10+.
- **MySQL** 8.0+ (o MariaDB 10.6+).
- **Git** 2.40+.

---

## 🚀 Inicio Rápido

### 1. Clonar el repositorio

```bash
git clone https://github.com/emmanuelmx966/CIG-FINANZAS-V2.git
cd CIG-FINANZAS-V2
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

### 3. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

Edita `.env` con tus credenciales locales:

```dotenv
APP_NAME="CIG Finanzas"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=es
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cig_finanzas
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_ENCRYPT=true

CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=log
```

### 4. Crear la base de datos

```sql
CREATE DATABASE cig_finanzas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate
php artisan db:seed --class=PlanSeeder
```

### 6. Compilar assets

```bash
npm run build
```

### 7. Levantar el servidor

```bash
php artisan serve
```

Abre [http://localhost:8000](http://localhost:8000) y regístrate en `/register`.

---

## 🧪 Tests

```bash
# Suite completa (63 tests: 29 Auth + 34 Billing)
php artisan test

# Solo Auth
php artisan test --filter=Auth

# Solo Billing
php artisan test --filter=Billing

# Un archivo específico
php artisan test tests/Feature/Auth/RegisterTest.php
```

Los tests corren contra SQLite en memoria (`:memory:`), configurado en `phpunit.xml`. No tocan tu base de datos MySQL de desarrollo.

### Verificación de agnosticidad (obligatoria antes de commit)

```powershell
# Debe devolver VACÍO
Select-String -Path app\*.php,app\**\*.php `
  -Pattern "DB::raw|DB::select|DB::statement|DB::unprepared|DATE_FORMAT|NOW\(\)|IFNULL" `
  -Recurse
```

---

## 🏗️ Estructura del Proyecto

```text
app/
├── Http/
│   └── Middleware/
│       ├── EnsurePlanFeature.php    # Protege features premium
│       ├── EnsureRole.php           # Protege rutas por rol
│       └── SetLocale.php            # Detecta y aplica idioma
├── Models/
│   └── User.php                     # Modelo base (UUID, SoftDeletes)
├── Modules/
│   ├── Auth/                        # ✅ Autenticación completa
│   │   ├── Controllers/
│   │   ├── Mail/
│   │   ├── Repositories/
│   │   ├── Requests/
│   │   └── Services/
│   ├── Billing/                     # ✅ Planes y suscripciones
│   │   ├── Controllers/
│   │   ├── Models/
│   │   ├── Repositories/
│   │   ├── Requests/
│   │   └── Services/
│   ├── Finance/                     # 🚧 En desarrollo
│   ├── Admin/                       # 🚧 Pendiente
│   ├── Notification/                # 🚧 Pendiente
│   └── Shared/                      # Utilidades comunes
└── Providers/
    └── AppServiceProvider.php       # Bindings de repositorios

database/
├── factories/                       # UserFactory, PlanFactory, SubscriptionFactory
├── migrations/                      # users, plans, subscriptions, invoices, sessions, cache, jobs
└── seeders/
    └── PlanSeeder.php               # Planes base: free, pro, premium

lang/
├── es/                              # 🇪🇸 Traducciones en español
└── en/                              # 🇬🇧 Traducciones en inglés

tests/
├── Feature/
│   ├── Auth/                        # 20 tests (login, register, passwords)
│   └── Billing/                     # 18 tests (planes, suscripciones, middleware)
└── Unit/
    └── Models/                      # 17 tests (User, Plan)
```

---

## 📐 Decisiones Arquitectónicas

### Repository Pattern

Los servicios nunca tocan modelos directamente. Dependen de interfaces (`UserRepositoryInterface`, `PlanRepositoryInterface`, `SubscriptionRepositoryInterface`), y las implementaciones concretas se bindean en `AppServiceProvider`:

```php
$this->app->bind(
    \App\Modules\Billing\Repositories\Contracts\PlanRepositoryInterface::class,
    \App\Modules\Billing\Repositories\EloquentPlanRepository::class,
);
```

**Beneficios:** cambiar la implementación sin tocar servicios, testear servicios con mocks y migrar la capa de persistencia de forma aislada.

### Base de Datos Agnóstica

Todas las operaciones usan Eloquent o Query Builder. Está prohibido:

- `DB::raw()` sin justificación documentada con `// WHY`.
- Funciones SQL específicas (`NOW()`, `DATE_FORMAT()`, `IFNULL()`, `CONCAT()`).
- Tipos de columna no portables (`jsonb`, `fullText`, `spatialIndex`).

Ver `ARCHITECTURE.md` para el detalle completo.

### UUIDs como Clave Primaria

Todas las tablas usan `$table->uuid('id')->primary()`. Ventajas:

- Portables entre MySQL (`char(36)`), PostgreSQL (`uuid`) y SQLite (`text`).
- No exponen IDs secuenciales (OWASP A01: Broken Access Control).
- Facilitan migraciones futuras sin reescribir claves foráneas.

### Bilingüe desde el Inicio

Toda cadena visible está en `lang/{locale}/`. El middleware `SetLocale` detecta el idioma del usuario (de `users.locale` o de la sesión) y lo aplica en cada request. Cero strings hardcodeados en vistas.

### Seguridad

| Estándar | Aplicación |
| :--- | :--- |
| **OWASP Top 10 (2025)** | A01 (UUIDs, middleware de autorización), A02 (`APP_DEBUG=false` en prod, `SESSION_ENCRYPT=true`), A07 (rate limiting 6/min). |
| **NIST SP 800-53** | TLS 1.2+ en prod, bcrypt 12 rounds, sesiones encriptadas. |
| **GPG signing** | Todos los commits firmados (Key ID: `4618839BC1932BB9`). |
| **Gobernanza** | `.env` en `.gitignore`, secretos nunca versionados, variables de entorno para credenciales. |

---

## 🚢 Despliegue

Ver `DEPLOYMENT.md` para instrucciones completas:

- **Hosting compartido (sin SSH):** paquete local + subida por FTP/cPanel.
- **VPS (con SSH):** `git clone` + `composer install` + Supervisor.

---

## 🗺️ Roadmap

| Módulo | Estado | Tests | Notas |
| :--- | :---: | :---: | :--- |
| Auth | ✅ | 29 | Registro, login, logout, recuperación de contraseña, roles. |
| Billing | ✅ | 34 | Planes, suscripciones, feature flags, middleware. |
| Finance | 🚧 | — | Cuentas, transacciones, presupuestos, objetivos, deudas. |
| Admin | 🚧 | — | Panel de administración, logs de auditoría. |
| Notification | 🚧 | — | Alertas por email, recordatorios. |
| API REST | 🚧 | — | Endpoints JSON para clientes móviles. |
| Stripe/PayPal | 🚧 | — | Integración real de pagos. |
| Reportes avanzados | 🚧 | — | Patrimonio, proyecciones, gráficos. |

**Leyenda:** ✅ completado · 🚧 en desarrollo/pendiente.

---

## 🤝 Contribuir

Proyecto privado. Para cambios:

1. Crea una rama desde `main`: `git checkout -b feat/nombre-feature`.
2. Sigue los principios SOLID y las reglas de agnosticidad (`ARCHITECTURE.md`).
3. Escribe tests para tu feature (mínimo: happy path + 2 error cases).
4. Firma tus commits con GPG.
5. Verifica que la suite completa pase: `php artisan test`.
6. Abre un Pull Request con descripción clara y screenshots si aplica.

### Convención de commits

```text
feat(modulo): descripción corta
fix(modulo): descripción corta
test(modulo): descripción corta
chore: descripción corta
docs: descripción corta
```

Ejemplos: `feat(auth): add password reset via SMTP`, `test(billing): add subscription service tests`.

---

## 📚 Documentación adicional

- `ARCHITECTURE.md` — Reglas de agnosticidad, decisiones de diseño y modelo de datos.
- `DEPLOYMENT.md` — Guía de despliegue para hosting compartido y VPS.
- `.env.example` — Template de variables de entorno para desarrollo.
- `.env.production.example` — Template para producción.

---

## 📄 Licencia

Proprietary © 2026 Emmanuel Caballero De La Rosa / CIG - Caballero Industrial Group. Todos los derechos reservados.

---

## 👤 Autor

**Emmanuel Caballero De La Rosa**

- **GitHub:** [@emmanuelmx966](https://github.com/emmanuelmx966)
- **Email:** [caballeroemanuel966@gmail.com](mailto:caballeroemanuel966@gmail.com)
- **GPG:** `3DC6 D26D CB60 27A9 3040 A1B3 F3FB 54AF 337A 30B4`
- **Organización:** CIG - Caballero Industrial Group

<p align="center">
  <sub>Construido con ❤️ y disciplina de ingeniería.</sub>
</p>
