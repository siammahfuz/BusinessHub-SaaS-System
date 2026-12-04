# Installation Guide (Windows / WAMP)

This guide describes a complete local installation of BusinessHub SaaS on Windows using WAMP (Apache + MySQL + PHP), plus the portable `php artisan serve` alternative.

---

## 1. Prerequisites

| Requirement | Recommended |
| --- | --- |
| PHP | 8.2+ (tested with 8.2.26 ZTS) |
| Composer | 2.x |
| MySQL | 8.0+ (tested with 9.1) — **InnoDB engine** |
| Node.js / npm | 20+ (tested with 26.14) |
| Browser | Current Chrome / Edge / Firefox |

Required PHP extensions (WAMP enables most by default):

```
pdo_mysql  mbstring  openssl  tokenizer  xml  ctype  json  fileinfo  gd  curl
```

Verify:

```powershell
php -v
php -m | Select-String "pdo_mysql|mbstring|openssl|fileinfo|gd"
composer -V
node -v
npm -v
```

If `php` or `composer` are not on `PATH`, add e.g. `C:\wamp64\bin\php\php8.2.26` and `C:\ProgramData\ComposerSetup\bin` to your environment variables.

---

## 2. Get the code

Place the project at a path without spaces, for example:

```
C:\Users\<you>\BusinessHub-SaaS
```

Open PowerShell in that folder:

```powershell
composer install
npm install
```

---

## 3. Create the databases

Using the MySQL client shipped with WAMP:

```powershell
& "C:\wamp64\bin\mysql\mysql9.1.0\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS businesshub_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE DATABASE IF NOT EXISTS businesshub_saas_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

> Default local credentials are `root` with an empty password. Adjust `DB_USERNAME` / `DB_PASSWORD` in `.env` if yours differ.

### 3.1 Ensure InnoDB is the storage engine (critical)

Some WAMP MySQL installations default to **MyISAM**, which silently ignores transactions and foreign keys. BusinessHub requires InnoDB.

Check the default:

```sql
SHOW VARIABLES LIKE 'default_storage_engine';
```

If it returns `MyISAM`, either:

1. Edit `C:\wamp64\bin\mysql\mysql9.1.0\my.ini` (or the active `my.ini`), under `[mysqld]` add:

   ```ini
   default-storage-engine=INNODB
   ```

   then restart MySQL from the WAMP tray menu; **or**

2. Run once for the current server session (new connections pick it up):

   ```sql
   SET GLOBAL default_storage_engine = InnoDB;
   ```

The application also pins the engine explicitly in `config/database.php` via `DB_ENGINE` (default `InnoDB`), so newly migrated tables are correct even if the server default is wrong.

After changing the engine, rebuild the schema (see step 5).

---

## 4. Environment configuration

```powershell
copy .env.example .env
php artisan key:generate
```

Edit `.env`:

```dotenv
APP_NAME="BusinessHub SaaS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=businesshub_saas
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log
```

Notes:

- `MAIL_MAILER=log` writes verification/reset emails to `storage/logs/laravel.log`. Open the verification link from the log while developing.
- Payment gateways stay disabled until credentials are supplied (`STRIPE_*`, `PAYPAL_*`, `SSLCOMMERZ_*`, `BKASH_*`, `NAGAD_*`). The Manual (bank transfer) gateway works out of the box with admin approval.
- `DB_ENGINE=InnoDB` can be added explicitly; it is the default in `config/database.php`.
- Keep `.env` out of source control (already in `.gitignore`).

---

## 5. Migrate and seed

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
```

You should see the schema migrations and these seeders complete:

```
PermissionSeeder, PlatformSeeder, PlanSeeder, CmsSeeder, DemoTenantSeeder
```

`DemoTenantSeeder` creates two showcase workspaces (Acme Retail, Nova Traders) with customers, products, sales, purchases, and inventory so every screen has data.

> Running `migrate:fresh` deletes all existing data. Use `php artisan migrate` for incremental updates in non-demo environments.

---

## 6. Build front-end assets

Development (hot reload, run in a second terminal):

```powershell
npm run dev
```

Production build (required for non-Vite requests):

```powershell
npm run build
```

`npm run build` must produce `public/build/manifest.json`. If that file is missing, every page fails with `Vite manifest not found`.

---

## 7. Run the application

### Option A — Artisan development server (simplest)

```powershell
php artisan serve
```

Open <http://localhost:8000>.

### Option B — WAMP virtual host

1. Enable `mod_rewrite` and `mod_headers` in Apache (WAMP tray → Apache → Apache modules).
2. Add to `C:\Windows\System32\drivers\etc\hosts` (as Administrator):

   ```
   127.0.0.1   businesshub-saas.test
   ```

3. Create `C:\wamp64\bin\apache\apache2.4.x\conf\extra\httpd-vhosts.conf` entry:

   ```apache
   <VirtualHost *:80>
       ServerName businesshub-saas.test
       DocumentRoot "C:/Users/<you>/BusinessHub-SaaS/public"

       <Directory "C:/Users/<you>/BusinessHub-SaaS/public">
           AllowOverride All
           Require all granted
       </Directory>

       ErrorLog "logs/businesshub-saas-error.log"
       CustomLog "logs/businesshub-saas-access.log" common
   </VirtualHost>
   ```

4. Ensure `httpd.conf` includes `conf/extra/httpd-vhosts.conf`.
5. Restart Apache and set `APP_URL=http://businesshub-saas.test` in `.env` (then `php artisan config:clear`).
6. Open <http://businesshub-saas.test>.

> The public document root **must** be the `public` directory, never the project root, so `.env` and source files are not web-accessible.

---

## 8. Log in

| Role | Email | Password |
| --- | --- | --- |
| Super Admin | `admin@businesshub.test` | `password` |
| Support Staff | `support@businesshub.test` | `password` |
| Owner — Acme Retail | `owner@acme.test` | `password` |
| Owner — Nova Traders | `owner@nova.test` | `password` |

New registrations at `/register` create a separate tenant with a 14-day trial (plan dependent) and go through the onboarding wizard.

---

## 9. Run tests

```powershell
php artisan test
```

Expected result: **38 passed**.

The suite uses `businesshub_saas_test` (configured in `phpunit.xml`), recreates the schema automatically, and does not touch development data. Tests do not require compiled Vite assets.

Run a single file or test:

```powershell
php artisan test tests/Feature/TenantIsolationTest.php
php artisan test --filter=test_free_plan_employee_limit_is_enforced
```

---

## 10. Optional local services

The application works with `QUEUE_CONNECTION=sync`, `CACHE_STORE=database`, and `SESSION_DRIVER=database` for local development. No Redis required.

To exercise queues asynchronously:

```powershell
php artisan queue:work
```

To exercise the subscription scheduler:

```powershell
php artisan subscriptions:process-expirations
php artisan schedule:list
php artisan schedule:work
```

---

## 11. Troubleshooting

| Symptom | Fix |
| --- | --- |
| `Vite manifest not found` | Run `npm run build` (or `npm run dev`). |
| `could not find driver` | Enable `pdo_mysql` in `php.ini`, restart Apache/PHP. |
| Duplicate-key / key-length error during migration | `Schema::defaultStringLength(191)` is already set; ensure MySQL charset is `utf8mb4`. |
| Transactions not rolling back / weird test data bleeding | MySQL tables are MyISAM. Set `default-storage-engine=InnoDB`, add `DB_ENGINE=InnoDB`, then `php artisan migrate:fresh --seed`. |
| 404 on all routes under Apache | `mod_rewrite` disabled, or `AllowOverride All` missing for the vhost. |
| Page shows default Laravel error whoops for views | Run `php artisan view:clear` then `php artisan view:cache` to surface the real message. |
| Permission denied writing logs/cache | Grant the web server user write access to `storage/` and `bootstrap/cache/`. |
| Images uploaded but not visible | Run `php artisan storage:link`; check `APP_URL` scheme/host. |
| Emails not arriving | Local `.env` uses `MAIL_MAILER=log`; read the link from `storage/logs/laravel.log`. |
| Changes to `.env` ignored | `php artisan config:clear` (and `php artisan optimize:clear`). |
| Tests fail with `Duplicate entry` after switching engine | Run `php artisan migrate:fresh --seed --env=testing` or simply re-run the suite (it rebuilds the test DB). |

### Full reset

```powershell
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
```

---

## 12. Pre-delivery checklist

- [ ] `php artisan migrate:fresh --seed` succeeds
- [ ] `php artisan test` is green
- [ ] `npm run build` succeeds and `public/build/manifest.json` exists
- [ ] `php artisan storage:link` completed
- [ ] Demo credentials work for platform and both tenants
- [ ] `APP_DEBUG=false` and a real `APP_URL` set for any shared environment
- [ ] `.env` not reachable over HTTP (document root is `public/`)
