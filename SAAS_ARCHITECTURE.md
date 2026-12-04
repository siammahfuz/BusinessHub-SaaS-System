# SaaS Architecture

BusinessHub uses a **single-database, shared-schema multi-tenant architecture** with strict backend isolation. Every tenant-owned row carries a `tenant_id`, and a global Eloquent scope prevents a request in one workspace from reading or mutating another workspace's data.

---

## 1. Application layers

```
HTTP request
  │
  ├─ Global middleware (security headers, sessions, CSRF, throttling)
  ├─ Route middleware
  │     auth → tenant (ResolveTenant) → subscription → permission/module → platform
  ├─ Controller (thin: validation, orchestration, views/redirects)
  ├─ Services (registration, subscriptions, payments, invoice, stock, accounting)
  ├─ Models (central models + TenantModel with global scope)
  └─ MySQL (InnoDB, foreign keys, transactions)
```

Key directories:

| Concern | Location |
| --- | --- |
| Tenant context | `app/Support/Tenancy/TenantManager.php` |
| Global scope + stamping | `app/Models/Concerns/BelongsToTenant.php` |
| Base tenant model | `app/Models/TenantModel.php` (soft deletes) |
| Non-deletable tenant master data | `app/Models/TenantRecord.php` |
| Subscription rules | `app/Services/SubscriptionService.php` |
| Plan limits | `app/Services/PlanLimitService.php` |
| Billing completion | `app/Services/PaymentService.php` |
| Gateways | `app/Services/Payments/*` |
| RBAC registry | `app/Support/AccessControl.php` |
| Gate/Blade directives | `app/Providers/AppServiceProvider.php` |

---

## 2. Tenant isolation model

### Resolution

`ResolveTenant` runs **before route-model binding** (see `bootstrap/app.php` priority list) and:

1. Rejects unauthenticated requests.
2. Resolves the workspace from the authenticated user's `tenant_id`.
3. Allows a super admin to preview a tenant via the session key `admin_tenant_id`.
4. Loads the `Tenant`, stores it in the `TenantManager` singleton, and shares it with views via `current_tenant()`.
5. Blocks archived / suspended workspaces with the appropriate screen.

If a user has no workspace and is a platform user, they are redirected to `/admin`. A tenant user with a missing workspace receives `403`.

### Scoping

`TenantModel` composes `BelongsToTenant`:

```php
static::addGlobalScope('tenant', function (Builder $builder) {
    $manager = app(TenantManager::class);

    if ($manager->hasTenant() && ! $manager->isBypassed()) {
        $builder->where($builder->getModel()->getTable().'.tenant_id', $manager->tenantId());
    }
});

static::creating(function ($model) {
    // Stamp tenant_id from the active context and refuse unscoped creates.
});
```

Consequences:

- Queries automatically add `where tenant_id = <active>`.
- Route-model binding of another tenant's record resolves to `404` (not `403`), preventing resource enumeration.
- Creating a tenant row without either an explicit `tenant_id` or an active context throws `RuntimeException`.
- Platform-level reporting can opt out with `TenantManager::withoutTenant(fn () => ...)`.

### Verification

`tests/Feature/TenantIsolationTest.php` proves:

- The global scope returns only the active tenant's rows.
- Cross-tenant product `edit`/`update` routes return 404 and do not mutate data.
- Cross-tenant customer views return 404.
- HTTP-created records are stamped with the active tenant.
- Platform users cannot enter a tenant workspace without impersonation.

When writing new tenant code, always rely on the scope; never accept a `tenant_id` from request input.

---

## 3. RBAC (roles & permissions)

Permissions and roles are stored in `permissions`, `roles`, `role_user`, `permission_role` (custom implementation, no external package).

### Permission registry

`App\Support\AccessControl` defines:

- `TENANT_PERMISSIONS` — grouped tenant slugs (`products.view`, `sales.create`, ...)
- `PLATFORM_PERMISSIONS` — `platform.*` slugs
- `tenantRoles()` — built-in tenant roles and their permission sets
- `platformRoles()` — `super_admin`, `platform_admin`, `support_staff`, `billing_admin`

### Built-in tenant roles

| Role | Access summary |
| --- | --- |
| Business Owner | All tenant permissions including billing |
| Business Administrator | All tenant permissions except `subscription.manage` |
| Manager | Operations, stock, employees view, reports |
| Accountant | Finance, expenses, reports, read-only sales/purchases |
| Sales Manager | Products view, customers, sales, reports |
| Sales Staff | Products view, customers, create sales, POS |
| Inventory Manager | Products, stock, suppliers, inventory, reports |
| Employee | Dashboard, products/customers/sales view, support |

### Built-in platform roles

| Role | Scope |
| --- | --- |
| Super Admin | Full bypass (all gates) |
| Platform Admin | Tenants, users, plans, subscriptions, billing, CMS, reports, settings |
| Support Staff | Support tickets and read-only tenant/user visibility |
| Billing Admin | Billing, payments, invoices, coupons, subscriptions |

### Enforcement

- Controllers/pages use `permission:<slug>` route middleware (`EnsurePermission`).
- The tenant route file also uses `module:<module>` (`EnsureModulePermission`) which derives `view/create/update/delete/payment` from the route action.
- Gates are registered from the same registry, so `@can`/`Gate::authorize` stay consistent.
- Blade helpers: `@permission('sales.create') ... @endpermission` and `@role('manager') ... @endrole`.
- UI hiding is cosmetic only; every sensitive action is checked server-side.

`User` exposes `hasPermission()`, `hasAnyPermission()`, `hasRole()`, `isSuperAdmin()`, and `isPlatformUser()`.

---

## 4. Registration and provisioning

`TenantRegistrationService::register()` runs in a transaction and creates:

1. `tenants` row (status `trial`, currency, timezone, slug).
2. Owner `users` row (hashed password, `tenant_id`, active).
3. `business_owner` role + permission sync + role assignment.
4. Owner `employees` record.
5. Default warehouse, cash register, product category, customer group.
6. Default expense categories and units.
7. Default tenant settings (invoice prefix, footer, date format, POS toggle...).
8. Trial subscription via `SubscriptionService::startTrial()`.

The tenant context is entered with `TenantManager::runFor()` while provisioning so tenant rows are stamped correctly. Afterwards a verification email is sent and the owner is redirected to the onboarding wizard.

Tenant notifications (`VerifyEmailNotification`, `ResetPasswordNotification`) point at the correct branded routes.

---

## 5. Plans and limits

Plans live in `plans` with limits:

| Plan | Users | Products | Customers | Warehouses | Storage | Monthly / Yearly |
| --- | --- | --- | --- | --- | --- | --- |
| Free | 1 | 50 | 100 | 1 | 100 MB | $0 |
| Starter | 3 | 500 | 1,000 | 2 | 1 GB | $19 / $190 |
| Professional | 10 | 5,000 | 10,000 | 5 | 5 GB | $49 / $490 |
| Business | 50 | unlimited | unlimited | 20 | 20 GB | $99 / $990 |
| Enterprise | unlimited | unlimited | unlimited | unlimited | 100 GB | $299 / $2,990 |

`PlanLimitService`:

- `plan()` — active subscription plan, falling back to Free.
- `used()` — counts tenant rows with `withoutGlobalScope('tenant')` + explicit `tenant_id`.
- `limit()` / `remaining()` / `canAdd()` / `ensureCanAdd()`.
- Controllers call `ensureCanAdd()` before creating products, customers, employees, or warehouses and surface `PlanLimitReachedException` as an upgrade prompt.

Downgrades do not delete data; limits apply to new records.

---

## 6. Subscription lifecycle

```
trial ──payment/trial start──► active
  │                              │
  │ expires                      ├─ cancel() ─► cancelled (access until ends_at)
  ▼                              │
past_due ◄── ends_at passed ─────┘
  │
  ├─ payment completed ─► active (renewed period)
  └─ grace_ends_at passed ─► expired (tenant status = expired)
```

- `subscriptions.status`: `trialing`, `active`, `past_due`, `cancelled`, `expired`, `pending`.
- `SubscriptionService` handles `startTrial`, `activate`, `createCheckout`, `cancel`, `resume`, `processExpirations`.
- `EnsureSubscriptionActive` locks the workspace when the tenant is not active and redirects to billing. Billing, support, notifications, and profile remain accessible.
- `subscriptions:process-expirations` (scheduled hourly in `routes/console.php`) moves overdue subscriptions into a grace period (`config('businesshub.grace_period_days')`, default 7) and then expires them and the tenant.

Billing checkout:

1. Tenant selects plan + cycle + gateway + optional coupon.
2. `SubscriptionService::createCheckout()` computes price, discount, creates subscription (pending when payment is required), invoice, and pending payment in a transaction.
3. Free plans or 100% coupons activate immediately.
4. Paid plans redirect to the gateway checkout page.

---

## 7. Payment architecture

```
PaymentGatewayInterface
  ├─ ManualGateway      (bank transfer, admin approval)
  ├─ StripeGateway      (Checkout Session + webhook signature + API verification)
  ├─ PayPalGateway      (Orders API + capture + webhook/return verification)
  ├─ SslCommerzGateway  (hosted checkout + validation API)
  ├─ BkashGateway       (tokenized checkout + execute API)
  └─ NagadGateway       (requires RSA keys; fails closed until configured)
```

`PaymentGatewayManager` resolves adapters and filters `available()` by configuration. Each adapter implements:

- `key()`, `label()`, `isConfigured()`
- `start(Payment): array` — returns `redirect_url` or an instructional message
- `verifyReturn(Request, Payment): ?array`
- `verifyWebhook(Request): ?array` — must validate signatures/references before returning a payment

`PaymentService`:

- `start()` — refuses unconfigured gateways.
- `complete()` — transaction + `lockForUpdate`; only `pending`/`failed` payments can complete; marks invoice paid; activates subscription; logs activity.
- `fail()`, `approveManual()`, `rejectManual()`.
- `handleReturn()` / `handleWebhook()` — delegate verification, never trust raw query parameters.

Webhook endpoint: `POST /webhooks/payments/{gateway}` (CSRF-exempt), returns JSON `{received: true, status: ...}` or `400`.

Manual payments are approved from **Admin → Payments → Approve**, which records the approving admin and activates the subscription only after funds are confirmed.

---

## 8. Domain services

| Service | Responsibility |
| --- | --- |
| `TenantRegistrationService` | Provision tenant, owner, roles, defaults, trial |
| `SubscriptionService` | Trial, activation, checkout, cancel/resume, expirations |
| `InvoiceService` | Sequential invoice numbering, totals, payment status |
| `PaymentService` | Gateway start/completion/failure/manual approval |
| `PlanLimitService` | Usage counting and limit enforcement |
| `StockService` | All stock mutations (sales, purchases, returns, adjustments, transfers) |
| `AccountingService` | Financial/cash transactions for sales, purchases, expenses, payments |
| `ReportService` | Platform and tenant aggregates for dashboards/reports |
| `ActivityLogger` | Audit log entries with tenant/user/subject context |

All multi-row write paths use `DB::transaction()`; stock and finance operations create movement/ledger rows rather than editing balances in place.

---

## 9. Events, notifications, queues, scheduler

- Email verification and password reset use custom notifications.
- Notifications table + tenant notification center (`/app/notifications`).
- Activity log records authentication, tenant lifecycle, billing, payments, and administrative actions.
- `QUEUE_CONNECTION=database` supports async mail/jobs; local default can stay `sync`.
- Scheduler: `php artisan schedule:run` (cron) or `schedule:work` (local).
- `subscriptions:process-expirations` is registered hourly.

---

## 10. Request lifecycle example (create sale)

1. `auth` + `tenant` middleware populate the workspace.
2. `subscription` verifies the workspace is active.
3. `permission:sales.create` checks RBAC.
4. Controller validates items, stock availability, customer, warehouse.
5. `DB::transaction`:
   - `Sale::create` (tenant-stamped),
   - `SaleItem` rows,
   - `StockService` decrements `warehouse_stocks` and writes `stock_movements`,
   - `SalePayment` + `AccountingService` ledger/cash entries,
   - activity log.
6. Sale number generated from tenant settings; invoice/PDF view rendered.
7. Redirect with flash message.

Cross-tenant IDs in the payload resolve against the scoped models and fail with 404/validation, not by leaking data.

---

## 11. Front-end architecture

- Five layout shells: `layouts.public`, `layouts.auth`, `layouts.tenant`, `layouts.admin`, `layouts.billing`.
- Shared components: `x-alert`, `x-stat`, `x-empty`, `x-page-header`, `x-avatar`.
- Bootstrap 5 grid/cards/tables, Bootstrap Icons, custom CSS variables for light/dark themes.
- Alpine.js powers dynamic forms (POS, sale line items, dependent selects, theme toggle).
- Chart.js renders dashboard/report charts from JSON passed by controllers.
- Vite builds `resources/css/app.css` + `resources/js/app.js`; Blade uses `@vite`.
- Assets are cache-busted by manifest; tests call `withoutVite()` so they don't depend on a build.

---

## 12. Extension guides

### Add a tenant module

1. Create a model extending `TenantModel` (or `TenantRecord` if it must not be soft-deleted).
2. Add a migration with `tenant_id` + foreign key to `tenants`.
3. Add routes in `routes/tenant.php` with `permission:`/`module:` middleware.
4. Add permissions to `AccessControl::TENANT_PERMISSIONS`, then re-run `PermissionSeeder` (or seed in a new migration).
5. Use the tenant layout + components; add tests for cross-tenant access.

### Add a payment gateway

1. Implement `PaymentGatewayInterface`.
2. Register it in `PaymentGatewayManager` and `config/businesshub.php`.
3. Add config keys to `config/services.php` and `.env.example`.
4. Implement signature verification in `verifyWebhook()` / `verifyReturn()`; never mark success on unverified input.
5. Add a feature test that an unverified callback does not complete a payment.

### Platform reporting

Use `TenantManager::withoutTenant()` sparingly and scope explicitly by `tenant_id`. Prefer aggregate SQL over loading all rows.

---

## 13. Design decisions & trade-offs

- **Shared schema** keeps migrations and cross-tenant platform reporting simple; isolation depends on the global scope and disciplined use of `TenantManager`.
- **Custom RBAC** avoids a dependency and keeps permission slugs aligned with route middleware.
- **Server-rendered UI** reduces attack surface and keeps the SPA surface small; Alpine handles only local interactivity.
- **Manual approval path** guarantees the system can operate in regions without a supported online gateway and prevents fake payment states.
- **Soft deletes** preserve financial history; archived tenant rows remain available for platform auditing.
