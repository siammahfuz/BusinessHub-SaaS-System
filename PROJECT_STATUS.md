# Project Status

**Project:** BusinessHub SaaS — multi-tenant business management platform
**Stack:** Laravel 12.75 · PHP 8.2 · MySQL (InnoDB) · Bootstrap 5 · Alpine.js 3 · Chart.js 4 · Vite 6
**Last updated:** 2026-12-04

---

## Overall status

| Area | Status |
| --- | --- |
| Application scaffolding, environment, database | ✅ Complete |
| Tenancy (single DB, `tenant_id` scoping) | ✅ Complete & tested |
| Authentication, registration, verification, onboarding | ✅ Complete |
| RBAC (tenant + platform roles/permissions) | ✅ Complete |
| Plans, subscriptions, invoices, payments, coupons | ✅ Complete |
| Payment gateways (Stripe, PayPal, SSLCommerz, bKash, Nagad, Manual) | ✅ Implemented (fail-closed until configured) |
| Platform admin modules | ✅ Complete |
| Tenant workspace modules | ✅ Complete |
| Public marketing site + CMS | ✅ Complete |
| UI (responsive, dark/light, components) | ✅ Complete |
| Automated tests | ✅ 38 passing |
| Documentation | ✅ Complete |
| Production deployment | ⏳ Ready for deployment; not yet deployed |

---

## What is implemented

### Platform / Super Admin (`/admin`)
- Dashboard with platform KPIs and charts
- Tenants: list, filter, detail, edit, suspend, activate, workspace preview
- Users: list, create, edit, status, platform roles
- Plans + plan features (Free → Enterprise)
- Subscriptions: list, detail, status
- Payments: list, approve/reject manual payments
- Invoices and coupons
- Support ticket inbox with replies and status changes
- Announcements, content manager (CMS pages, blog posts, FAQs, testimonials), email templates
- System settings, contact messages, activity/audit log
- Platform reports

### Tenant workspace (`/app`)
- Dashboard with revenue/sales/purchase/stock widgets and charts
- Products (+ images, CSV import/export), categories, brands, units, warehouses
- Customers, customer groups, payments, ledger; suppliers and payments
- Sales, POS terminal, sale returns, printable invoices
- Purchases, purchase returns, supplier payments
- Inventory: stock list, adjustments, transfers, movement history, low-stock alerts
- Expenses and expense categories
- Finance: cash registers/transactions, profit & loss, cash flow
- Employees with role assignment and plan limits
- Reports: sales, purchases, profit, inventory, dues + CSV export
- Settings (business profile, branding/logo, invoice numbering, POS toggle), profile
- Notifications and support tickets
- Subscription billing: plans, checkout, invoices, payment history, cancel/resume

### Public site & auth
- Home, Features, Solutions, About, Pricing, FAQ, Contact, Blog
- Terms, Privacy, Refund Policy, Cookie Policy (CMS-driven)
- Registration (business + owner), tenant provisioning, trial subscription
- Email verification (required before workspace access), password reset
- Onboarding wizard, login/logout, dark/light mode, SEO metadata

---

## Verification performed

| Check | Result |
| --- | --- |
| `php artisan migrate:fresh --seed --force` | ✅ 61 InnoDB tables, all seeders complete |
| `php artisan route:list` | ✅ 201 routes resolve |
| `php artisan test` | ✅ 38 passed, 0 failures, 0 risky |
| `php artisan view:cache` | ✅ All Blade templates compile |
| `npm run build` | ✅ `public/build/manifest.json` produced |
| `php artisan storage:link` | ✅ Linked |
| Feature suites | Tenant isolation, plan limits/subscriptions, auth/registration, admin, public site, CRUD |

Test coverage focus:
- **Tenant isolation:** global scope, cross-tenant 404 on edit/view, HTTP create stamping, platform user blocked from tenant workspace.
- **Subscriptions:** free plan employee limit, limit enforcement, expired subscription redirect, grace → expiry command.
- **Auth:** registration provisioning, duplicate email, login/logout, suspended tenant, owner permissions.
- **Other:** admin pages render, tenant dashboard/reports, product CRUD, limited-role authorization, public pages and contact form.

---

## Known limitations / follow-ups

1. **Email delivery is log-based by default** (`MAIL_MAILER=log`). Configure SMTP for real verification/reset emails.
2. **Payment gateways are disabled without credentials.** Manual (bank transfer) + admin approval works out of the box. Nagad fails closed until merchant RSA keys are set.
3. **No public JSON API** beyond payment webhooks; the app is server-rendered by design. An API can be added using the documented extension path.
4. **Storage usage limit** is defined on plans but not enforced per upload; product/customer/employee/warehouse limits are enforced.
5. **Tenant custom domains** are modelled (`tenant_domains`) but host-based resolution is not enabled; tenant context comes from the authenticated user (plus platform preview).
6. **PDF invoices** are printable HTML views, not generated PDF files (no PDF dependency installed).
7. **Demo data** (Acme Retail, Nova Traders) is seeded for showcase; remove before production.
8. **MyISAM risk:** if the MySQL server default engine is MyISAM, transactions/FKs are silently ignored. The app pins InnoDB in config, but the server should also be set to InnoDB (documented).
9. **Browser-level end-to-end tests** (Dusk/Playwright) are not included; coverage is PHP feature tests.

---

## Environment snapshot

| Item | Value |
| --- | --- |
| Laravel | 12.75.0 |
| PHP | 8.2.26 (ZTS, Windows) |
| Node | 26.14.0 |
| MySQL | 9.1 (WAMP) |
| Dev DB | `businesshub_saas` |
| Test DB | `businesshub_saas_test` |
| Dev URL | `http://localhost:8000` (or `http://businesshub-saas.test` via WAMP vhost) |

### Demo credentials

| Role | Email | Password |
| --- | --- | --- |
| Super Admin | `admin@businesshub.test` | `password` |
| Support Staff | `support@businesshub.test` | `password` |
| Owner — Acme Retail (Professional) | `owner@acme.test` | `password` |
| Owner — Nova Traders (Starter) | `owner@nova.test` | `password` |

---

## Roadmap (optional next phase)

- [ ] Enforce storage quota per tenant on uploads
- [ ] Host-based tenant domain resolution
- [ ] Real PDF invoice generation
- [ ] Tenant-facing API (Sanctum) for mobile/POS clients
- [ ] Dusk/Playwright end-to-end smoke tests
- [ ] Refund workflow and payment reconciliation reports
- [ ] Two-factor authentication for platform admins
- [ ] Localization / multi-currency display helpers

---

## How to resume work

1. Read this file and `README.md`.
2. `php artisan migrate:fresh --seed` if the schema or seeders changed.
3. `php artisan test` — must stay green.
4. `npm run build` after front-end changes.
5. Update this status file with what changed and what remains.
