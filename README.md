# BusinessHub - Unified Multi-Tenant SaaS System

A complete, production-oriented, multi-tenant Software-as-a-Service (SaaS) platform built with **Laravel 12**, **MySQL**, **Blade**, **Bootstrap 5**, **Alpine.js**, **Chart.js**, and **Vite**.

**BusinessHub** unifies core enterprise operations—including CRM, project & task management, subscription billing, automated invoicing, multi-workspace tenant isolation, role-based access control (RBAC), activity auditing, and executive analytics—into a single intuitive platform.

---

## Table of Contents

1. [Feature Overview](#feature-overview)
2. [Tech Stack](#tech-stack)
3. [Requirements](#requirements)
4. [Installation (Windows / WAMP)](#installation-windows--wamp)
5. [Alternative Installation (Laravel Artisan Server)](#alternative-installation-laravel-artisan-server)
6. [Default Accounts](#default-accounts)
7. [Roles & Permissions](#roles--permissions)
8. [Application URLs](#application-urls)
9. [Key Business & SaaS Rules](#key-business--saas-rules)
10. [Project Structure](#project-structure)
11. [Testing](#testing)
12. [Database Backup & Restore](#database-backup--restore)
13. [Configuration Reference](#configuration-reference)
14. [Security Notes](#security-notes)
15. [Troubleshooting](#troubleshooting)
16. [Developer & Author](#developer--author)
17. [License](#license)
18. [Support Checklist Before Handover](#support-checklist-before-handover)

---

## Feature Overview

### Executive Dashboard
- Live tenant-scoped KPIs: Monthly Recurring Revenue (MRR), active subscriptions, open tasks, active leads, overdue invoices, and team utilization.
- Revenue growth trend charts, pipeline funnel breakdown, recent activities, and upcoming deadlines.
- Workspace switcher and real-time notification alerts in the top bar.

### Multi-Tenant & Workspace Management
- Strict tenant data isolation across organizations/workspaces.
- Custom subdomain or path-based tenant resolution (`tenant_id` scoped queries).
- Organization onboarding flow with automated default workspace provisioning.
- Workspace member invitations, seat limits enforcement, and ownership transfer.

### Subscription & Automated Billing
- Flexible SaaS pricing plans (Monthly / Yearly billing cycles, Free Trial, Feature Gating, and Usage Quotas).
- Automated recurring invoice generation and payment reminders.
- Multi-gateway payment integration (Stripe, SSLCommerz, Bank Transfer, Manual Verification).
- Prorated plan upgrades, downgrades, cancellations, and billing history PDF exports.

### Integrated CRM (Customer Relationship Management)
- Lead capture, pipeline stages (New, Contacted, Qualified, Proposal, Won/Lost), and deal value tracking.
- Client profiles with contact persons, communication logs, notes, and attached documents.
- One-click conversion from won deals to active projects or invoices.
- CSV import and export for leads and contacts.

### Project & Task Management
- Interactive Kanban boards and list views powered by Alpine.js.
- Project milestones, task assignments, priority levels, due dates, and time tracking.
- Sub-tasks, file attachments, comment threads, and status timelines.
- Keyboard shortcuts: `F2` global search, `N` quick-create task, `Esc` close modals.

### Invoicing, Expenses & Accounting
- Client invoicing with line items, taxes, fixed/percentage discounts, and partial/full payment tracking.
- Printable A4 PDF invoices with custom company branding and QR payment links.
- Expense tracking by category, vendor records, and non-subscription income logs.
- Client and vendor ledger statements with running balances.

### Reports & Analytics
Seven report types with date/workspace filters, CSV/PDF export, and print views:
- SaaS Revenue Summary (MRR, ARR, Churn Rate, ARPU)
- Subscription & Plan Performance
- CRM Pipeline & Conversion Analytics
- Project Profitability & Time Logs
- Client Invoice & Receivable Aging Report
- Expense & Cash Flow Summary
- Tax Summary Report

### Administration & Super Admin Panel
- **Platform Super Admin:** Manage all registered tenants, suspend/activate workspaces, customize SaaS plans, and monitor global revenue.
- **Tenant Admin:** Manage workspace users, custom roles, fine-grained permissions (Spatie Laravel Permission), and workspace settings.
- Comprehensive audit trail (`activity_logs`) tracking create/update/delete/login/billing events.
- Global search across workspaces, clients, projects, tasks, and invoices.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12.x |
| Language | PHP 8.2+ |
| Database | MySQL 8/9 (SQLite supported for automated tests) |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons, Alpine.js 3 |
| Build | Vite 7 |
| Charts | Chart.js 4 |
| Selects | Tom Select |
| PDF | barryvdh/laravel-dompdf 3 |
| QR Code | endroid/qr-code 6 |
| RBAC | spatie/laravel-permission 6 |
| Queues / Scheduler | Laravel Database/Redis Queue & Task Scheduler |
| Tests | PHPUnit 11 |

---

## Requirements

- PHP **8.2+** with extensions: `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`, `curl`.
- Composer 2.
- Node.js 18+ and npm.
- MySQL 8+ (or MariaDB 10.4+).
- On Windows: WAMP/XAMPP with Apache + MySQL running.

---

## Installation (Windows / WAMP)

The project can be configured for local WAMP development as follows:

- Project folder: `C:\Users\engin\Downloads\BusinessHub-SaaS-System`
- Web alias: `C:\wamp64\www\businesshub` → project folder (directory junction)
- URL: `http://localhost/businesshub/public`
- Database: `businesshub_saas` (MySQL, user `root`, empty password by default)

### 1. Clone the repository

```powershell
git clone [https://github.com/siammahfuz/BusinessHub-SaaS-System.git](https://github.com/siammahfuz/BusinessHub-SaaS-System.git)
cd BusinessHub-SaaS-System
2. Create the databaseUsing phpMyAdmin or the MySQL CLI:SQLCREATE DATABASE businesshub_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
3. Configure .envCopy .env.example to .env, then configure your environment:Code snippetAPP_NAME="BusinessHub SaaS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/businesshub/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=businesshub_saas
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
QUEUE_CONNECTION=database
Important: APP_URL must include the /businesshub/public sub-path when served through WAMP.4. Install dependenciesPowerShellcomposer install
npm install
npm run build
5. Generate key and migratePowerShellphp artisan key:generate
php artisan migrate:fresh --seed --force
This creates all tables and seeds:SaaS Subscription Plans (Starter, Growth, Enterprise)Roles and fine-grained permissionsDefault platform and tenant settingsDefault Super Admin and Demo Tenant accountsSample CRM leads, clients, projects, tasks, and invoices for immediate testing6. Link storagePowerShellphp artisan storage:link
7. Expose the app through WAMPRun once in an Administrator command prompt:DOSmklink /J "C:\wamp64\www\businesshub" "C:\Users\engin\Downloads\BusinessHub-SaaS-System"
Then open http://localhost/businesshub/public.8. Start Apache/MySQL & Queue WorkerEnsure the WAMP tray icon is green (Apache and MySQL services running), and optionally run the queue worker for background emails/invoices:PowerShellphp artisan queue:work
Alternative Installation (Laravel Artisan Server)If you prefer using Laravel's built-in development server instead of WAMP Apache:PowerShellphp artisan serve --host=127.0.0.1 --port=8000
Then set APP_URL=http://127.0.0.1:8000 in .env and open that URL.Default AccountsAll seeded accounts use the password Admin@12345 unless you set SEED_ADMIN_PASSWORD before seeding.ScopeRoleNameEmailUsernamePlatformSuper AdminPlatform Super Adminsuperadmin@businesshub.testsuperadminTenantWorkspace OwnerTenant Adminadmin@businesshub.testadminTenantProject ManagerProject Managermanager@businesshub.testmanagerTenantSales / CRM ExecutiveSales Executivesales@businesshub.testsalesTenantTeam MemberStaff Membermember@businesshub.testmemberTenantAccountantBilling & Financeaccountant@businesshub.testaccountant🔐 Change these default passwords immediately in any production environment.To seed with a custom password:PowerShell$env:SEED_ADMIN_PASSWORD="YourStrongPassword"
php artisan migrate:fresh --seed --force
Roles & PermissionsRoleTypical AccessSuper AdminFull platform access, manages all tenants, plans, global settings, bypasses tenant restrictionsWorkspace Owner / AdminFull access within their own tenant workspace, manages billing, users, and rolesProject ManagerProjects, tasks, milestones, team assignments, time logs, project reportsSales / CRM ExecutiveLeads, deals, client profiles, proposals, CRM analyticsAccountantSubscriptions, client invoices, expenses, ledgers, financial reportsTeam MemberAssigned projects/tasks, time logging, basic workspace dashboardPermissions are fine-grained (e.g., tenants.manage, subscriptions.update, crm.view, crm.convert, projects.create, tasks.assign, invoices.create, reports.export, users.manage, roles.manage, activity-logs.view). Every route is protected by permission middleware, and Blade UI actions dynamically hide when the user lacks permission.Application URLsAreaURLLanding / Pricing Page/Login/loginTenant Registration/registerDashboard/dashboardSuper Admin Tenants/admin/tenantsSuper Admin Plans/admin/plansCRM Leads & Deals/crm/leadsClients/clientsProjects/projectsTasks Board/tasksInvoices/invoicesExpenses/expensesSubscription & Billing/billingReports/reportsSettings/settingsUsers/usersRoles/rolesActivity Logs/activity-logsWith WAMP, prefix each path with http://localhost/businesshub/public.Key Business & SaaS RulesStrict Multi-Tenant Isolation: All tenant business models (Client, Lead, Project, Task, Invoice, Expense) are strictly scoped to the active tenant_id via global scopes and middleware, preventing cross-tenant data leakage.Plan Feature & Quota Enforcement: Middleware and service checks enforce plan limits (e.g., max users, max active projects, storage limits) before creating new resources.Unique Document Numbers: Invoice and subscription receipt numbers are generated race-safely per tenant (e.g., INV-261205-0001), backed by a number_sequences table with row-level locking.Atomic Financial Transactions: All subscription upgrades, invoice generations, and payment recordings run inside DB::transaction blocks so partial failures roll back cleanly.Idempotency Protection: Duplicate form submissions on billing, invoices, and expenses are rejected via a unique one-time client_token.Audit Trail Preservation: Cancelled invoices or suspended tenants are never hard-deleted; historical records remain intact with status transitions (cancelled, suspended, refunded) and full activity_logs entries.Overpayment & Credit Handling: Overpayments on client invoices are credited to the client's ledger balance, while paid_amount is capped at the invoice grand total.Project StructurePlaintextapp/
├── Http/
│   ├── Controllers/        # Thin controllers (Platform Admin, Tenant, CRM, Projects, Billing)
│   ├── Middleware/         # Tenant resolution, subscription check, active user, security headers
│   └── Requests/           # Form Requests for validation (Auth, Tenant, Project, Invoice)
├── Models/                 # Eloquent models with tenant scopes, relations, and casts
├── Providers/              # AppServiceProvider (RBAC gates, tenant macros, view composers)
├── Services/               # Core logic (Subscription, Billing, Invoice, CRM, Project, Reports)
└── Support/                # DocumentNumber generator, TenantContext, helpers
database/
├── migrations/             # Multi-tenant schema migrations
└── seeders/                # Plans, roles/permissions, settings, super admin, demo tenant data
resources/
├── css/app.css             # Bootstrap theme, Kanban board, invoice print styles
├── js/app.js               # Bootstrap, Alpine.js, Chart.js, Tom Select initialization
└── views/                  # Blade views grouped by module + layouts/components
routes/web.php              # Web routes protected by auth, tenant, and permission middleware
tests/Feature/              # Multi-tenancy, billing, CRM, and CRUD feature tests
Key ServicesServiceResponsibilityTenantServiceWorkspace provisioning, onboarding, member invitations, quota checksSubscriptionServicePlan upgrades/downgrades, trial expiration, recurring renewalsInvoiceServiceCreate/cancel client invoices, taxes, discounts, ledger updatesPaymentServiceGateway webhooks, manual payments, overpayment creditsCrmServiceLead pipeline transitions, deal conversion to projects/invoicesProjectServiceProject lifecycle, task assignment, milestone progress calculationDocumentNumberRace-safe daily sequence generator per tenantDashboardServiceTenant and Super Admin KPIs and chart datasetsReportServiceFinancial, SaaS metrics (MRR/Churn), and productivity reportsTestingThe automated test suite runs on SQLite in-memory (phpunit.xml) so it never modifies your MySQL database.PowerShellphp artisan test
Coverage includes:Authentication, tenant registration, and guest redirectionCross-tenant data isolation verification (ensuring Tenant A cannot access Tenant B records)Subscription plan limits, upgrades, and trial expiration checksInvoice calculations (subtotal, tax, discount, partial payments, credit ledger)Duplicate client_token submission rejectionCRM lead conversion and project task workflowAdmin CRUD: plans, tenants, users, roles, clients, projects, expensesRun a specific test suite:PowerShellphp artisan test --filter=TenantIsolationTest
php artisan test --filter=SubscriptionFlowTest
php artisan test --filter=InvoiceFlowTest
php artisan test --filter=CrmProjectFlowTest
php artisan test --filter=AdminCrudTest
Database Backup & RestoreBackup (MySQL / WAMP)Using the WAMP MySQL binary:PowerShell& "C:\wamp64\bin\mysql\mysql9.1.0\bin\mysqldump.exe" `
  -u root `
  --routines --triggers --single-transaction `
  businesshub_saas > "C:\backups\businesshub_saas_$(Get-Date -Format yyyyMMdd_HHmmss).sql"
If mysqldump is in your system PATH:PowerShellmysqldump -u root --routines --triggers --single-transaction businesshub_saas > businesshub_saas.sql
RestorePowerShell& "C:\wamp64\bin\mysql\mysql9.1.0\bin\mysql.exe" -u root businesshub_saas < "C:\backups\businesshub_saas_20261205_020000.sql"
Application Backup ChecklistBack up these components together for a complete disaster recovery:MySQL database (businesshub_saas).env (contains APP_KEY, DB credentials, and payment gateway secrets)storage/app/public (tenant logos, user avatars, project attachments)public/build (compiled Vite assets — can also be rebuilt via npm run build)Configuration ReferencePlatform and workspace settings are managed under Administration → Settings and stored in the settings table.GroupKeysGeneralapp_name, company_name, company_email, company_phone, company_address, company_logo, currency, currency_symbol, timezone, date_formatBilling & SaaStrial_days, grace_period_days, default_plan_id, auto_suspend_overdueInvoiceinvoice_prefix, invoice_footer, default_payment_termsTaxtax_enabled, default_tax_rate, tax_registration_numberNotificationemail_notifications, invoice_reminder_days, task_due_notifySecuritysession_timeout, enforce_2fa, password_expiry_daysSupported currencies: USD ($), BDT (৳), EUR (€), GBP (£), INR (₹).Security NotesTenant Scoping: Every tenant-owned query enforces tenant_id isolation to prevent IDOR (Insecure Direct Object Reference) vulnerabilities.CSRF protection is active on all state-changing forms and AJAX endpoints.Form Requests validate and sanitize all incoming data.Eloquent parameter binding prevents SQL injection; Blade auto-escaping prevents XSS.Passwords are hashed using bcrypt; login attempts are rate-limited.Inactive users and suspended tenants are blocked via dedicated middleware (EnsureUserIsActive, EnsureTenantIsActive).Security headers (X-Frame-Options, X-Content-Type-Options, Referrer-Policy) are injected via SecurityHeaders middleware.File uploads strictly validate MIME types, extensions, and maximum file sizes.Never commit .env or .sql database dumps to Git.Before deploying to production:Set APP_ENV=production and APP_DEBUG=false.Change all default seeded passwords.Generate a fresh APP_KEY (php artisan key:generate).Configure HTTPS, real SMTP mail credentials, and live payment gateway keys.Set up Supervisor (Linux) or Windows Task Scheduler for php artisan queue:work and php artisan schedule:run.TroubleshootingSymptomFix404 on every route under WAMPEnsure the directory junction points to the project root and APP_URL includes /businesshub/public.Vite manifest not foundRun npm run build (or npm run dev during active development).Logos or attachments not loadingRun php artisan storage:link and verify FILESYSTEM_DISK=public in .env.Specified key was too longSchema::defaultStringLength(191) is configured; re-run migrations on a clean database.Subscription emails or jobs not sendingEnsure php artisan queue:work is running in the background.PDF invoice export failsVerify barryvdh/laravel-dompdf is installed and storage/ has write permissions.Tests fail with 404Keep APP_URL=http://localhost in phpunit.xml.Permission denied on a pageVerify role permissions under Roles, or sign in as Super Admin.Developer & AuthorMd Mahfuzur Rahman SiamSoftware DeveloperGitHub: @siammahfuzRepository: BusinessHub-SaaS-SystemLicenseThis project is provided for internal and commercial SaaS deployment. Third-party open-source packages retain their respective licenses (Laravel MIT, Bootstrap MIT, Spatie MIT, DomPDF LGPL, etc.).



