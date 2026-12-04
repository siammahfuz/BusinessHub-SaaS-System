# BusinessHub SaaS

A commercial-grade, multi-tenant SaaS business management platform built with **Laravel 12**, **MySQL**, **Bootstrap 5**, **Alpine.js**, **Chart.js**, and **Vite**.

BusinessHub gives every registered business an isolated workspace with point of sale (POS), products and stock, customers, suppliers, sales, purchases, returns, expenses, finance and reporting — while platform staff manage tenants, plans, subscriptions, billing, support, CMS content, and activity from a separate administration area.

---

## Highlights

### Platform (Super Admin / Platform Admin / Support / Billing)
- Tenant management with suspend / activate and full detail views
- User management across the platform
- Plans and plan features (Free, Starter, Professional, Business, Enterprise)
- Subscriptions with trial, grace period, cancellation, and expiration lifecycle
- Invoices, payments, manual payment approval / rejection, coupons
- Support ticket inbox with replies and status management
- Announcements, CMS pages, blog posts, FAQs, testimonials
- Email templates, system settings, activity/audit log, platform reports
- Tenant impersonation-style workspace preview (session `admin_tenant_id`)

### Tenant workspace (Business Owner and team roles)
- Dashboard with revenue, sales, purchase, stock, and customer widgets
- Products, categories, brands, units, warehouses, stock alerts, CSV import/export
- Customers, customer groups, suppliers, opening balances, ledger views
- Sales, POS terminal, sale returns, customer payments, printable invoices
- Purchases, purchase returns, supplier payments
- Inventory adjustments, warehouse transfers, stock movement history
- Expenses and expense categories
- Finance: cash registers, transactions, profit & loss, cash flow
- Employees with role assignment and plan-limit enforcement
- Reports: sales, purchases, profit, inventory, dues (with CSV export)
- Tenant settings, branding/logo, invoice numbering, notifications
- Subscription billing with gateway checkout and invoice history

### Public site and auth
- Marketing pages: Home, Features, Solutions, About, Pricing, FAQ, Contact, Blog
- Legal pages: Terms, Privacy, Refund Policy, Cookie Policy
- CMS-driven blog/FAQ/legal content with SEO metadata
- Registration with business + owner details, tenant provisioning, trial start
- Email verification, password reset, onboarding wizard, login/logout
- Dark / light mode, responsive layouts, accessible forms and empty states

---

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.2, Laravel 12.75 |
| Database | MySQL 8+/9.x (InnoDB required) |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons, Alpine.js 3, Chart.js 4 |
| Build | Vite 6, Node.js 20+ (tested on Node 26) |
| Auth | Laravel session auth, email verification, custom RBAC |
| Tenancy | Single database, `tenant_id` scoping + global Eloquent scope |
| Payments | Manual, Stripe, PayPal, SSLCommerz, bKash, Nagad adapters |
| Tests | PHPUnit 11, 38 feature tests / 157 assertions |

---

## Requirements

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd` (or `imagick`)
- Composer 2
- MySQL 8+ / MariaDB 10.6+ with **InnoDB** as the table engine
- Node.js 20+ and npm

See [INSTALLATION_GUIDE.md](INSTALLATION_GUIDE.md) for a complete Windows/WAMP walkthrough.

---

## Quick start

```bash
# 1. Install dependencies
composer install
npm install

# 2. Configure environment
copy .env.example .env
php artisan key:generate

# 3. Create databases (MySQL CLI or phpMyAdmin)
#    businesshub_saas
#    businesshub_saas_test

# 4. Migrate and seed demo data
php artisan migrate:fresh --seed

# 5. Build front-end assets and link storage
npm run build
php artisan storage:link

# 6. Serve
php artisan serve
```

Open <http://localhost:8000>.

### Demo accounts (after seeding)

| Role | Email | Password |
| --- | --- | --- |
| Super Admin | `admin@businesshub.test` | `password` |
| Support Staff | `support@businesshub.test` | `password` |
| Business Owner (Acme Retail, Professional) | `owner@acme.test` | `password` |
| Business Owner (Nova Traders, Starter) | `owner@nova.test` | `password` |

> Change or remove demo accounts before any production deployment.

### Run the test suite

```bash
php artisan test
```

Tests use the separate `businesshub_saas_test` database (see `phpunit.xml`) and automatically start from a fresh schema.

---

## Project structure

```
app/
  Console/Commands/          Subscription expiration command
  Exceptions/                PlanLimitReachedException
  Http/Controllers/
    Admin/                   Platform administration
    Auth/                    Login, register, password, verification
    Tenant/                  Workspace modules
  Http/Middleware/           Tenant resolution, subscription, RBAC, headers
  Models/                    Central + tenant models and scoping trait
  Services/                  Registration, subscriptions, billing, stock, accounting
    Payments/                Gateway adapters
  Support/                   Tenancy manager, RBAC registry, helpers
database/
  migrations/                Consolidated schema (5 files)
  seeders/                   Permissions, platform, plans, CMS, demo data
resources/
  css/app.css                Design system / themes
  js/app.js                  Bootstrap, Alpine, Chart.js bootstrap
  views/
    layouts/                 public, auth, tenant, admin, billing shells
    components/              Reusable Blade components
    public/ auth/ tenant/ admin/ errors/
routes/
  web.php                    Public, auth, onboarding, webhooks
  tenant.php                 /app workspace routes
  admin.php                  /admin platform routes
  console.php                Scheduler
tests/
  Feature/                   Tenant isolation, billing, auth, CRUD, public site
  Concerns/InteractsWithPlatform.php
```

---

## Documentation

- [INSTALLATION_GUIDE.md](INSTALLATION_GUIDE.md) — local setup, WAMP, troubleshooting
- [SAAS_ARCHITECTURE.md](SAAS_ARCHITECTURE.md) — tenancy, RBAC, subscriptions, payments
- [DATABASE_DOCUMENTATION.md](DATABASE_DOCUMENTATION.md) — schema overview and key relationships
- [API_DOCUMENTATION.md](API_DOCUMENTATION.md) — webhooks and machine-facing endpoints
- [SECURITY_GUIDELINES.md](SECURITY_GUIDELINES.md) — controls and hardening checklist
- [DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md) — production deployment and operations
- [PROJECT_STATUS.md](PROJECT_STATUS.md) — what is complete, tested, and planned
- [CHANGELOG.md](CHANGELOG.md) — release history

---

## Payment safety model

A payment is **never** marked successful by the browser alone:

1. Checkout creates a `pending` payment + invoice.
2. The gateway redirect/webhook is verified server-side (signature, API lookup, or HMAC).
3. Only a verified result — or an explicit manual approval by an authorised platform admin — calls `PaymentService::complete()`.
4. Completion marks the invoice paid and activates the subscription inside a database transaction.

Gateways without credentials are reported as "not configured" instead of silently succeeding.

---

## License

Proprietary — delivered for the BusinessHub SaaS project. Replace this section with your commercial license terms before distribution.
