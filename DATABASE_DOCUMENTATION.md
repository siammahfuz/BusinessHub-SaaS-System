# Database Documentation

BusinessHub uses a **single MySQL schema** (`businesshub_saas`) with shared tables and a `tenant_id` discriminator. This document describes the main tables, relationships, and the conventions that keep tenant data isolated.

- Engine: **InnoDB** (transactions + foreign keys)
- Charset/collation: `utf8mb4` / `utf8mb4_unicode_ci`
- String key length: `191` (`Schema::defaultStringLength(191)`)
- Soft deletes: `deleted_at` on tenant operational models and users
- Money: `decimal(15,2)` (unit costs may use higher precision); never floats
- Timestamps: `created_at` / `updated_at` on every table

Migrations are consolidated into five files under `database/migrations/`:

| File | Domain |
| --- | --- |
| `0001_01_01_000000_create_users_table.php` | users, password resets, sessions |
| `0001_01_01_000001_create_cache_table.php` | cache, cache locks |
| `0001_01_01_000002_create_jobs_table.php` | jobs, batches, failed jobs |
| `2026_01_01_000001_create_tenancy_and_billing_tables.php` | tenants, auth/RBAC, plans, subscriptions, invoices, payments, coupons |
| `2026_01_01_000002_create_catalog_and_inventory_tables.php` | products, categories, stock, warehouses |
| `2026_01_01_000003_create_sales_and_purchase_tables.php` | sales, purchases, returns, payments |
| `2026_01_01_000004_create_finance_and_employee_tables.php` | expenses, cash, ledgers, employees |
| `2026_01_01_000005_create_support_cms_tables.php` | support, CMS, settings, audit, notifications |

---

## 1. Entity map (high level)

```
tenants
 ├─ users (tenant_id, owner_id)
 │   ├─ role_user → roles → permission_role → permissions
 │   ├─ employees
 │   └─ audit_logs
 ├─ subscriptions → plans → plan_features
 │   └─ invoices → payments
 ├─ customers → sales → sale_items
 │                 └─ sale_payments
 ├─ suppliers → purchases → purchase_items
 │                 └─ purchase_payments
 ├─ products → warehouse_stocks → warehouses
 │           ├─ stock_movements
 │           └─ product_images
 ├─ categories / brands / units / customer_groups
 ├─ returns → return_items
 ├─ expenses → expense_categories
 ├─ cash_registers → cash_transactions
 ├─ financial_transactions
 ├─ support_tickets → support_replies
 ├─ tenant_settings
 └─ tenant_domains

Platform-only: plans, coupons, coupon_usages, announcements, cms_pages,
blog_posts, faqs, testimonials, email_templates, system_settings,
contact_messages, usage_records
```

---

## 2. Tenancy and identity

### `tenants`
| Column | Notes |
| --- | --- |
| `id`, `uuid` | Primary key + public identifier |
| `name`, `slug` | Unique slug generated from the business name |
| `business_type`, `email`, `phone`, `country`, `address` | Registration data |
| `currency`, `currency_symbol`, `timezone` | Workspace defaults |
| `logo` | Public disk path |
| `owner_id` | FK → `users.id` (set after owner creation) |
| `status` | `trial`, `active`, `suspended`, `expired`, `archived` |
| `trial_ends_at`, `onboarding_completed_at` | Lifecycle dates |
| `suspended_at`, `suspension_reason` | Moderation audit |
| `settings` | JSON cache of misc tenant options |
| `deleted_at` | Soft delete / archive |

### `users`
| Column | Notes |
| --- | --- |
| `uuid` | Public identifier |
| `tenant_id` | Null for platform staff, FK → `tenants.id` |
| `name`, `email` (unique), `phone` | Profile |
| `email_verified_at`, `password`, `remember_token` | Auth |
| `avatar`, `designation`, `last_login_at` | Profile metadata |
| `status` | `active`, `inactive`, `suspended` |
| `is_platform_admin` | Platform flag (super admin also uses role) |
| `created_by`, `deleted_at` | Audit + soft delete |

### RBAC tables
- `roles`: `tenant_id` nullable (null = platform role), `slug`, `is_system`.
- `permissions`: global slugs such as `products.create`, `platform.tenants.manage`, grouped by `group`.
- `role_user`: user ↔ role pivot.
- `permission_role`: role ↔ permission pivot.

Built-in roles are documented in `SAAS_ARCHITECTURE.md`.

### `tenant_settings`
Key/value overrides scoped to a tenant (`invoice_prefix`, `invoice_footer`, `receipt_footer`, `invoice_tax_percent`, `date_format`, notification toggles, `enable_pos`, ...).

### `tenant_domains`
Optional custom domains (`domain`, `is_primary`) reserved for future host-based resolution. The current resolver uses the authenticated user's `tenant_id`.

---

## 3. Plans, subscriptions, billing

### `plans`
`name`, `slug` (unique), `description`, monthly/yearly prices, `trial_days`, limits (`max_employees`, `max_products`, `max_customers`, `max_warehouses`, `storage_limit_mb`), JSON `features`, `support_level`, `is_active`, `is_popular`, `sort_order`.

`plan_features` stores richer per-plan feature flags (`feature_key`, `feature_label`, `limit_value`, `is_included`) for display/extension.

### `subscriptions`
| Column | Notes |
| --- | --- |
| `tenant_id`, `plan_id` | Owner + plan |
| `status` | `trialing`, `active`, `past_due`, `cancelled`, `expired`, `pending` |
| `billing_cycle` | `monthly` / `yearly` |
| `starts_at`, `trial_ends_at`, `ends_at` | Period dates |
| `cancelled_at`, `grace_ends_at` | Cancellation / grace |
| `amount`, `currency`, `coupon_id`, `auto_renew`, `notes` | Commercial terms |
| `deleted_at` | Soft delete |

Only one subscription should be active/current per tenant; `Tenant::activeSubscription()` / `currentSubscription()` resolve it.

### `invoices`
`number` (sequential, unique), `status` (`unpaid`, `partial`, `paid`, `void`), `subtotal`, `discount`, `tax`, `total`, `currency`, `issued_at`, `due_at`, `paid_at`, `notes`.

### `payments`
`gateway` (`manual`, `stripe`, `paypal`, `sslcommerz`, `bkash`, `nagad`), `gateway_reference`, `transaction_id`, `amount`, `currency`, `status` (`pending`, `completed`, `failed`, `rejected`, `refunded`), `paid_at`, JSON `payload`, `failure_reason`, `approved_by` (admin user).

### `coupons` / `coupon_usages`
Coupons support percentage or fixed discounts, `max_uses`, `used_count`, validity window, active flag. `coupon_usages` records tenant/subscription/discount/time.

> `Invoice`, `Payment`, `Subscription`, `SupportTicket`, and `CouponUsage` are **tenant-owned but intentionally not globally scoped** because platform staff must read them across tenants. Tenant-facing code must always query them through the tenant relation (`$tenant->invoices()`, `$tenant->payments()`) or verify `tenant_id` before rendering (see `BillingController`).

---

## 4. Catalog and inventory

### `products`
Tenant-scoped, soft-deleted. Key columns: `category_id`, `brand_id`, `unit_id`, `name`, `slug`, `sku`, `barcode`, `image`, `purchase_price`, `selling_price`, `wholesale_price`, `tax_rate`, `stock_alert_level`, `track_stock`, `expiry_date`, `status`.

Unique SKU is enforced **per tenant** via a composite rule (`Rule::unique('products','sku')->where('tenant_id', ...)`), so two tenants may use the same SKU.

### Related catalog tables
- `categories` — self-referencing `parent_id`
- `brands`, `units`, `customer_groups`
- `product_images` — extra gallery images
- `warehouses` — `is_default`, address/contact

### Stock
- `warehouse_stocks`: unique (`tenant_id`, `warehouse_id`, `product_id`) with `quantity`, `avg_cost`.
- `stock_movements`: append-only ledger (`type`, `quantity` signed, `unit_cost`, `reference_type/id`, `occurred_at`).

All stock changes go through `StockService`; no controller edits quantities directly. Sales decrement, purchases/returns increment, adjustments/transfers write paired movements.

---

## 5. Sales and purchases

### `sales`
`customer_id`, `warehouse_id`, `user_id`, `invoice_no` (unique per tenant), `sale_date`, `subtotal`, `discount`, `tax`, `total`, `paid`, `due`, `status` (`draft`, `completed`, `cancelled`, `returned`, `partial`), `payment_method`, `note`.

### `sale_items`
Snapshot fields (`product_name`, `unit_price`, `unit_cost`) preserve history even if the product changes/deletes. `quantity`, `discount`, `tax_rate`, `tax_amount`, `total`.

### `sale_payments`
`amount`, `method`, `reference`, `paid_at`, `user_id`.

### `purchases`
`supplier_id`, `warehouse_id`, `user_id`, `reference_no`, `purchase_date`, totals, `paid`, `due`, `status`, `note`.

### `purchase_items` / `purchase_payments`
Mirror sales with `unit_cost` instead of `unit_price`.

### `returns` / `return_items`
`type` (`sale` / `purchase`), `parent_id` (original sale/purchase), `party_id` (customer/supplier), `warehouse_id`, `reference_no`, totals, `reason`. Return processing uses `StockService` and `AccountingService` to reverse stock and balances.

`onDelete` behavior: line items cascade with their parent; catalog references are `nullOnDelete` where historical integrity requires it.

---

## 6. Finance

### `expenses` / `expense_categories`
Expense: `expense_category_id`, `warehouse_id`, `user_id`, `reference_no`, `expense_date`, `amount`, `payment_method`, `note`.

### `cash_registers` / `cash_transactions`
Registers hold `opening_balance` and `current_balance`. Transactions record `type` (`in`/`out`), `amount`, reference, description, `transaction_date`.

### `financial_transactions`
General ledger: `type` (`income`/`expense`/`transfer`), `category`, `amount`, `payment_method`, polymorphic-ish `reference_type` / `reference_id`, `transaction_date`.

Balances are derived from ledger rows; `AccountingService` keeps them consistent inside the same DB transaction as the source document.

---

## 7. Employees

`employees` links a tenant `user_id` to HR fields (`employee_no`, `designation`, `department`, `joining_date`, `salary`, `phone`, `address`, `status`). Registration creates the owner's employee record, which counts against the plan's user limit.

---

## 8. Support and CMS

- `support_tickets`: `ticket_no`, `category`, `subject`, `priority`, `status`, `last_reply_at`, `closed_at`.
- `support_replies`: `ticket_id`, `user_id`, `message`, `attachment`, `is_staff`.
- `cms_pages`: slug-addressed legal/marketing content with SEO fields and footer visibility.
- `blog_posts`: author, category, excerpt/body (HTML), cover image, `status`, `published_at`, SEO fields. `published()` scope filters published + past-dated rows.
- `faqs`, `testimonials`, `announcements` (audience, publish flag).
- `email_templates`: `key` (unique), name, subject, body, active flag.
- `system_settings`: key/value platform settings grouped for the admin UI.
- `contact_messages`: public contact submissions with `is_read`.
- `audit_logs`: `tenant_id`, `user_id`, `action`, `description`, subject morph, JSON `properties`, IP, user agent.
- `usage_records`: periodic metric snapshots (`metric`, `value`, `recorded_at`) for plan analytics.

---

## 9. Isolation, integrity, and deletion rules

1. **Every operational tenant table has `tenant_id` with an FK to `tenants.id`** and an index.
2. Eloquent applies the `tenant` global scope via `BelongsToTenant`; raw SQL/report queries must include `tenant_id` explicitly.
3. Foreign keys use `cascadeOnDelete` for child rows owned by a parent document and `nullOnDelete` for optional catalog references.
4. `TenantModel` uses `SoftDeletes` (products, customers, suppliers, sales, purchases, expenses, employees, warehouses, categories, brands, units, expense categories). `TenantRecord` does not (line items, movements, ledger rows, settings) to preserve append-only history.
5. Master entities (`tenants`, `users`, `subscriptions`) are soft-deleted; audit logs remain.
6. InnoDB transactions wrap registration, sale/purchase creation, returns, payments, and subscription changes.

### Composite uniqueness examples
- `products`: app-level unique (`tenant_id`,`sku`), plus index on `sku`.
- `warehouse_stocks`: unique (`tenant_id`,`warehouse_id`,`product_id`).
- `subscriptions`/`invoices`: tenant-scoped numbering generated in services.

---

## 10. Seed data

`php artisan migrate:fresh --seed` runs:

| Seeder | Data |
| --- | --- |
| `PermissionSeeder` | All tenant + platform permission slugs |
| `PlatformSeeder` | Platform roles, `admin@businesshub.test`, `support@businesshub.test` |
| `PlanSeeder` | Five plans with limits/features |
| `CmsSeeder` | Legal pages, FAQ, testimonials, blog posts, email templates, system settings |
| `DemoTenantSeeder` | Acme Retail (Professional) and Nova Traders (Starter) with operational demo data |

---

## 11. Useful queries

```sql
-- Row counts per tenant for a module
SELECT tenant_id, COUNT(*) FROM products WHERE deleted_at IS NULL GROUP BY tenant_id;

-- Active subscriptions with plan names
SELECT t.name, p.name AS plan, s.status, s.ends_at
FROM subscriptions s
JOIN tenants t ON t.id = s.tenant_id
JOIN plans p ON p.id = s.plan_id
WHERE s.status IN ('active','trialing');

-- Stock on hand per warehouse
SELECT w.name, pr.name, ws.quantity
FROM warehouse_stocks ws
JOIN warehouses w ON w.id = ws.warehouse_id
JOIN products pr ON pr.id = ws.product_id
WHERE ws.tenant_id = 1;

-- Pending manual payments awaiting approval
SELECT id, tenant_id, gateway_reference, amount, currency, created_at
FROM payments WHERE gateway = 'manual' AND status = 'pending';
```

---

## 12. Maintenance

- Back up before `migrate:fresh`; it drops all tables.
- Use `php artisan migrate` for incremental production changes.
- Verify engine with `SHOW TABLE STATUS` — everything must report `InnoDB`.
- Re-run `PermissionSeeder` after adding permission slugs; it is idempotent (`updateOrCreate`).
- Soft-deleted records can be restored by clearing `deleted_at`; tenant scoping still applies.
- When adding a tenant table, include `tenant_id`, an index, an FK, and the `BelongsToTenant` trait on the model.
