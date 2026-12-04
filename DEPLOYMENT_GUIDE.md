# Deployment Guide

Production deployment for BusinessHub SaaS (Laravel 12 + MySQL + Vite). The examples use Linux/Nginx, but the same steps apply to any PHP host. Windows/WAMP is covered in `INSTALLATION_GUIDE.md`.

---

## 1. Server requirements

| Component | Minimum | Notes |
| --- | --- | --- |
| PHP | 8.2 | extensions: pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, json, fileinfo, gd/imagick, curl, bcmath |
| MySQL | 8.0 (or MariaDB 10.6) | **InnoDB**, utf8mb4 |
| Web server | Nginx 1.20+ / Apache 2.4 | document root **must** be `public/` |
| Node.js | 20+ | build-time only |
| Composer | 2.x | deploy-time |
| Queue/cache | Redis (recommended) or database | |

Set PHP limits at least:

```ini
memory_limit = 256M
upload_max_filesize = 8M
post_max_size = 16M
max_execution_time = 60
```

---

## 2. Provision the host

```bash
# Example: Ubuntu 24.04
sudo apt update
sudo apt install -y nginx mysql-server php8.2-fpm php8.2-mysql php8.2-mbstring \
  php8.2-xml php8.2-curl php8.2-gd php8.2-bcmath php8.2-zip unzip git redis-server
```

Create a deploy user and application directory:

```bash
sudo adduser deploy
sudo mkdir -p /var/www/businesshub
sudo chown -R deploy:www-data /var/www/businesshub
```

---

## 3. Database

```sql
CREATE DATABASE businesshub_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'businesshub'@'127.0.0.1' IDENTIFIED BY 'a-long-random-password';
GRANT ALL PRIVILEGES ON businesshub_saas.* TO 'businesshub'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Ensure InnoDB is the default:

```sql
SET GLOBAL default_storage_engine = InnoDB; -- persist in my.cnf: default-storage-engine=INNODB
```

The app also pins `DB_ENGINE=InnoDB` in `config/database.php`.

---

## 4. Deploy the code

```bash
cd /var/www/businesshub
git clone <repository-url> .
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```dotenv
APP_NAME="BusinessHub SaaS"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://app.example.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=businesshub_saas
DB_USERNAME=businesshub
DB_PASSWORD=<secret>
DB_ENGINE=InnoDB

SESSION_DRIVER=redis
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_STORE=redis
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="billing@example.com"

# Configure only the gateways you actually use
STRIPE_KEY=
STRIPE_SECRET=
STRIPE_WEBHOOK_SECRET=
PAYPAL_CLIENT_ID=
PAYPAL_SECRET=
PAYPAL_MODE=live
PAYPAL_WEBHOOK_ID=
SSLCOMMERZ_STORE_ID=
SSLCOMMERZ_STORE_PASSWORD=
SSLCOMMERZ_SANDBOX=false
BKASH_APP_KEY=
BKASH_APP_SECRET=
BKASH_USERNAME=
BKASH_PASSWORD=
NAGAD_MERCHANT_ID=
NAGAD_MERCHANT_PRIVATE_KEY=
NAGAD_PG_PUBLIC_KEY=
```

Build assets and link storage:

```bash
npm ci
npm run build
php artisan storage:link
```

Migrate:

```bash
php artisan migrate --force
```

First deployment only (if you want the demo/seed data — **never** in production with real customers):

```bash
php artisan db:seed --force
```

> `migrate:fresh` must never be run in production; it drops all tables.

---

## 5. Permissions

```bash
sudo chown -R deploy:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

Everything else should be read-only to the web user. `.env` should be `640` owned by `deploy`.

---

## 6. Nginx configuration

```nginx
server {
    listen 80;
    server_name app.example.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name app.example.com;

    root /var/www/businesshub/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/app.example.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/app.example.com/privkey.pem;

    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    add_header X-Content-Type-Options nosniff always;
    add_header X-Frame-Options SAMEORIGIN always;
    add_header Referrer-Policy strict-origin-when-cross-origin always;

    client_max_body_size 16M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable and reload:

```bash
sudo ln -s /etc/nginx/sites-available/businesshub /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

### Apache (alternative)

```apache
<VirtualHost *:443>
    ServerName app.example.com
    DocumentRoot /var/www/businesshub/public
    <Directory /var/www/businesshub/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Enable `mod_rewrite`, `mod_headers`, and SSL.

---

## 7. Caching and optimization

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

After every deploy that changes config or routes, re-run these. To clear:

```bash
php artisan optimize:clear
```

Use OPcache in production:

```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
```

(When `validate_timestamps=0`, restart PHP-FPM after each deploy.)

---

## 8. Queues and scheduler

Create a systemd service for the queue worker:

```ini
# /etc/systemd/system/businesshub-worker.service
[Unit]
Description=BusinessHub queue worker
After=network.target

[Service]
User=deploy
Group=www-data
Restart=always
RestartSec=5
WorkingDirectory=/var/www/businesshub
ExecStart=/usr/bin/php /var/www/businesshub/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl enable --now businesshub-worker
```

Scheduler cron:

```cron
* * * * * cd /var/www/businesshub && php artisan schedule:run >> /dev/null 2>&1
```

Verify:

```bash
php artisan schedule:list
```

The subscription expiration command runs hourly and moves expired subscriptions into grace, then expires tenants.

---

## 9. Webhooks

Register the production URL with each enabled gateway:

```
https://app.example.com/webhooks/payments/{gateway}
```

- Stripe: endpoint with `checkout.session.completed`, `payment_intent.succeeded`; copy the signing secret to `STRIPE_WEBHOOK_SECRET`.
- PayPal: webhook id → `PAYPAL_WEBHOOK_ID`.
- SSLCommerz: IPN URL → `/webhooks/payments/sslcommerz`.
- bKash: callback URL → `/app/billing/payment/{payment}/return?gateway=bkash`.
- Nagad: configure merchant keys; the adapter stays disabled until they are present.

Test in sandbox first. Keep the webhook route reachable without authentication but protected by signature verification.

---

## 10. Email

- Configure SMTP (or a transactional provider) and verify SPF/DKIM/DMARC.
- Set `MAIL_FROM_ADDRESS` to a monitored mailbox.
- Email verification and password reset links depend on `APP_URL`; confirm they use the https host.
- Send a test registration and password reset after deployment.

---

## 11. Backups

- Nightly `mysqldump --single-transaction` (or managed snapshots).
- Back up `.env`, `storage/app/public` (uploads), and the built assets if not rebuilt on deploy.
- Store backups off-host with encryption; test a restore quarterly.
- Before upgrades: take a manual backup and record the migration version.

---

## 12. Release procedure

```bash
cd /var/www/businesshub
php artisan down --retry=30
git pull --ff-only
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan queue:restart
sudo systemctl reload php8.2-fpm
php artisan up
```

Post-deploy smoke test:

1. `/` and `/pricing` load.
2. Login as platform admin → `/admin` dashboard.
3. Login as a tenant owner → `/app` dashboard, POS, reports.
4. Create a product and a sale in a staging tenant.
5. Trigger a gateway sandbox payment (or a manual payment + approval).
6. Verify `/webhooks/payments/{gateway}` returns 400 for an unsigned request.
7. Confirm `storage/logs/laravel.log` has no errors.

---

## 13. Monitoring and operations

- Uptime checks on `/` and `/login`.
- Error monitoring (Sentry/Bugsnag or log shipping).
- Queue depth and failed jobs (`php artisan queue:failed`).
- Disk usage for uploads and logs; rotate logs.
- Database slow-query log; watch the `payments`, `sales`, `stock_movements` tables.
- Alert on `subscriptions:process-expirations` failures.
- Track failed login spikes and webhook 400 rates.

---

## 14. Rolling back

```bash
php artisan down
git checkout <previous-tag>
composer install --no-dev --optimize-autoloader
php artisan migrate:rollback --step=1   # only if the release had reversible migrations
php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
sudo systemctl reload php8.2-fpm
php artisan up
```

Keep migrations backward-compatible for one release (add columns before removing them) so rollbacks are safe.

---

## 15. Production checklist

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, real `APP_URL`
- [ ] HTTPS + HSTS, document root is `public/`
- [ ] Strong DB password, least-privilege DB user, InnoDB everywhere
- [ ] Redis (or database) sessions/cache/queues configured
- [ ] SMTP verified; SPF/DKIM/DMARC set
- [ ] Gateway keys + webhook secrets set for enabled providers only
- [ ] `npm run build`, `storage:link`, `config:cache`, `route:cache`, `view:cache`
- [ ] Queue worker + scheduler running
- [ ] Nightly backups tested
- [ ] Demo accounts removed / passwords rotated
- [ ] `/admin` restricted (IP allowlist/VPN where possible)
- [ ] Error monitoring and uptime alerts active
- [ ] `php artisan test` green on the release commit
