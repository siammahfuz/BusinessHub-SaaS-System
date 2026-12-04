# Changelog

All notable changes to BusinessHub SaaS are recorded here.
Format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses calendar versioning.

## [1.0.0] — 2026-12-04

First complete delivery of the BusinessHub SaaS platform.

### Added

#### Foundation
- Laravel 12 application with Vite 6, Bootstrap 5.3, Bootstrap Icons, Alpine.js 3, Chart.js 4.
- MySQL schema (61 tables, InnoDB) created through five consolidated migrations.
- Environment configuration for MySQL, mail, queues, and all payment gateways.
- Design system (`resources/css/app.css`) with light/dark themes and responsive layouts.
- Five Blade layout shells: public, auth, tenant, admin, billing; reusable components (`alert`, `stat`, `empty`, `page-header`, `avatar`).

#### Multi-tenancy
- Single-database, shared-schema tenancy with `tenant_id` on tenant records.
- `TenantManager` singleton, `BelongsToTenant` global scope, automatic tenant stamping on create, and fail-closed behavior without context.
- `ResolveTenant` middleware running before route-model binding; blocks suspended/archived workspaces and prevents platform users from entering a tenant workspace without preview.
- Tenant preview support for platform administrators via session context.

#### Authentication & onboarding
- Registration with business + owner details, tenant provisioning, owner role, default settings/warehouse/categories/units, and trial subscription.
- Email verification (required before workspace access) and branded verification/reset notifications.
- Login/logout with status checks, password reset, onboarding wizard.
- Profile and password management.

#### RBAC
- Custom roles/permissions tables and pivot tables.
- Built-in tenant roles: Business Owner, Business Administrator, Manager, Accountant, Sales Manager, Sales Staff, Inventory Manager, Employee.
- Built-in platform roles: Super Admin, Platform Admin, Support Staff, Billing Admin.
- Route middleware (`permission:`, `module:`), gates, and Blade directives (`@permission`, `@role`).

#### Billing & plans
- Plans: Free, Starter, Professional, Business, Enterprise with limits, prices, and features.
- Plan limit enforcement for employees, products, customers, warehouses.
- Subscription lifecycle: trial, active, past due, cancelled, expired, pending; grace period and scheduled expiration command.
- Invoices, sequential numbering, coupons (percentage/fixed), coupon usage tracking.
- Payment gateway adapters: Manual (admin approval), Stripe, PayPal, SSLCommerz, bKash, Nagad.
- Verified webhooks and server-side return verification; payments only complete after verification or manual approval, inside a locked transaction.
- Tenant billing pages: plans, checkout, invoices, payment history, cancel/resume.

#### Platform administration
- Dashboard with KPIs and charts.
- Tenant management (list, detail, edit, suspend, activate, preview).
- User management and platform role assignment.
- Plans and plan features management.
- Subscriptions, invoices, payments (approve/reject manual), coupons.
- Support ticket inbox with replies/status.
- Announcements, CMS pages, blog posts, FAQs, testimonials, email templates.
- System settings, contact messages, activity/audit log, platform reports.

#### Tenant workspace
- Dashboard widgets and charts.
- Products (images, CSV import/export), categories, brands, units, warehouses.
- Customers, customer groups, customer payments/ledger; suppliers and payments.
- Sales, POS terminal, sale returns, printable invoices.
- Purchases, purchase returns, supplier payments.
- Inventory: stock levels, adjustments, transfers, movement ledger, low-stock alerts.
- Expenses and expense categories.
- Finance: cash registers/transactions, profit & loss, cash flow.
- Employees with role assignment and plan limits.
- Reports (sales, purchases, profit, inventory, dues) with CSV export.
- Tenant settings, branding, notifications, support tickets.

#### Public site & CMS
- Home, Features, Solutions, About, Pricing, FAQ, Contact, Blog, and legal pages.
- CMS-driven pages, blog, FAQs, testimonials with SEO metadata.
- Contact form with validation and throttling.
- Cookie policy route.

#### Security
- CSRF protection, escaped Blade output, Eloquent parameter binding.
- Bcrypt password hashing, email verification, RBAC, tenant isolation.
- Rate limiting on login, registration, contact, and password reset.
- Secure upload validation (image/MIME/size) stored per tenant.
- Security headers middleware; CSRF-exempt webhook verified by signature.
- Audit logging of authentication, tenancy, billing, and administrative actions.

#### Operations & docs
- Scheduler command `subscriptions:process-expirations` registered hourly.
- Scheduler and queue-ready configuration.
- Feature test suite (38 tests, 157 assertions) including tenant isolation and subscription enforcement.
- Documentation: README, Installation Guide, SaaS Architecture, Database Documentation, API Documentation, Security Guidelines, Deployment Guide, Project Status, Changelog.

### Fixed during delivery
- Forced InnoDB engine in `config/database.php` after WAMP defaulted to MyISAM (transactions/foreign keys were silently ignored).
- Registration now provisions tenant-scoped records inside `TenantManager::runFor()` so `tenant_id` is stamped correctly.
- Corrected billing route names in subscription middleware and all gateway adapters (`tenant.billing.*`).
- Fixed suspended-tenant error page support link (`contact` route).
- Fixed Blade placeholder escaping in admin email-template views.
- Fixed permission seeding when tenant and platform groups share a name (merged groups individually).
- Tests bypass Vite (`withoutVite`) so they do not require built assets.
- Added `verified` middleware to workspace and onboarding routes; test helpers mark owners verified.

### Security notes
- Payment gateways remain disabled until credentials are configured; Nagad fails closed without RSA keys.
- Demo accounts and demo tenants are for local/showcase use only; rotate or remove before production.

---

## Unreleased

### Planned
- Storage quota enforcement per tenant.
- Host-based tenant domain resolution.
- PDF invoice generation.
- Sanctum API for mobile/POS integrations.
- Browser end-to-end smoke tests.
- Refund workflow and reconciliation reports.
- Two-factor authentication for platform administrators.
