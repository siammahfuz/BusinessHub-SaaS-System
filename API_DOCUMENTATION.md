# API Documentation

BusinessHub is primarily a **server-rendered application** (Blade + session authentication). It does not expose a public JSON CRUD API; all business operations happen through authenticated web routes with CSRF protection.

The machine-facing surface is the **payment webhook endpoint**, plus the gateway return URL used during checkout. This document describes those endpoints, their verification rules, and the route map used by the UI so integrations can be built safely.

- Base URL (local): `http://localhost:8000`
- Content type: `application/json` for webhooks
- CSRF: webhooks are exempt; all other POST routes require a valid token

---

## 1. Payment webhook

```
POST /webhooks/payments/{gateway}
```

| Parameter | In | Values |
| --- | --- | --- |
| `gateway` | path | `stripe`, `paypal`, `sslcommerz`, `bkash`, `nagad` |
| gateway-specific signature / payload | body & headers | See below |

### Success response

```json
{ "received": true, "status": "completed" }
```

`status` reflects the payment row after processing (`completed`, `failed`, `pending`, ...).

### Error response

```json
{ "error": "Unverified or unknown webhook." }
```

HTTP `400` is returned when:

- the gateway is unknown or not configured,
- the signature/reference cannot be verified,
- no matching payment is found,
- processing throws (details are logged, never returned).

### Security rules

- A webhook **never** marks a payment complete unless the adapter verifies it (`verifyWebhook()`).
- Completion re-checks payment state under a row lock, marks the invoice paid, and activates the subscription in one transaction.
- Replayed webhooks for an already-completed payment are rejected by `PaymentService::complete()` and do not double-activate.
- The route is CSRF-exempt by design (`bootstrap/app.php`) because gateways cannot send a CSRF token; authenticity comes from the gateway signature.

### Stripe

Adapter: `app/Services/Payments/StripeGateway.php`

- Config: `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`.
- Signature header: `Stripe-Signature` (`t=<timestamp>,v1=<hmac>`).
- HMAC-SHA256 over `"{timestamp}.{raw body}"`; rejects timestamps older than 5 minutes.
- Handled events: `checkout.session.completed`, `payment_intent.succeeded`.
- Payment matched by `metadata.payment_reference` (stored in `payments.gateway_reference`).

```bash
curl -X POST https://your-app.test/webhooks/payments/stripe \
  -H "Stripe-Signature: t=...,v1=..." \
  -H "Content-Type: application/json" \
  --data @stripe-event.json
```

### PayPal

Adapter: `app/Services/Payments/PayPalGateway.php`

- Config: `PAYPAL_CLIENT_ID`, `PAYPAL_SECRET`, `PAYPAL_MODE`, `PAYPAL_WEBHOOK_ID`.
- Verifies via PayPal's `POST /v1/notifications/verify-webhook-signature` using the `PAYPAL-*` headers.
- Handled events: `PAYMENT.CAPTURE.COMPLETED`, `CHECKOUT.ORDER.COMPLETED`.
- Payment matched by `custom_id` (stored as `gateway_reference`), falling back to resource id.

### SSLCommerz

Adapter: `app/Services/Payments/SslCommerzGateway.php`

- Config: `SSLCOMMERZ_STORE_ID`, `SSLCOMMERZ_STORE_PASSWORD`, `SSLCOMMERZ_SANDBOX`.
- Hosted checkout posts back to the return route; the adapter validates the transaction with the SSLCommerz validation API before completing the payment.
- Configure the gateway's IPN URL to `/webhooks/payments/sslcommerz`.

### bKash

Adapter: `app/Services/Payments/BkashGateway.php`

- Config: `BKASH_APP_KEY`, `BKASH_APP_SECRET`, `BKASH_USERNAME`, `BKASH_PASSWORD`, sandbox flag.
- Tokenized checkout with callback URL `/app/billing/payment/{payment}/return?gateway=bkash`; execution is verified through the bKash API before completion.

### Nagad

Adapter: `app/Services/Payments/NagadGateway.php`

- Requires merchant id + RSA keys. Until they are configured, the adapter **fails closed** (throws) and never reports a successful payment.

---

## 2. Gateway return URL (browser)

```
GET /app/billing/payment/{payment}/return?gateway={gateway}
```

- Requires an authenticated tenant user with `subscription.manage`.
- The payment must belong to the current tenant (otherwise `404`).
- Delegates to `PaymentService::handleReturn()`, which performs a server-side API check:
  - Stripe: retrieves the Checkout Session with the secret key and compares `metadata.payment_reference`.
  - PayPal: captures the order and checks `status = COMPLETED`.
  - SSLCommerz/bKash: validates the transaction with the provider.
- On success: invoice paid, subscription active, redirect to billing with a success flash.
- On failure: payment marked failed (when appropriate), redirect with an error flash. No plan change occurs.

> Return URLs are convenience redirects, not proof of payment. Verification always happens server-side.

---

## 3. Web UI route map

All UI routes are named and use `auth`; tenant routes add `tenant` (workspace resolution), `subscription` (active-plan gate), and either `permission:` or `module:` middleware.

### Public (no auth)

| Method | Path | Name |
| --- | --- | --- |
| GET | `/` | `home` |
| GET | `/features`, `/solutions`, `/about`, `/pricing`, `/faq` | `features`, `solutions`, `about`, `pricing`, `faq` |
| GET/POST | `/contact` | `contact`, `contact.store` (throttled 5/min) |
| GET | `/blog`, `/blog/{slug}` | `blog.index`, `blog.show` |
| GET | `/terms`, `/privacy`, `/refund-policy`, `/cookie-policy` | `terms`, `privacy`, `refund.policy`, `cookie.policy` |

### Authentication

| Method | Path | Name |
| --- | --- | --- |
| GET/POST | `/login` | `login`, `login.store` (6/min) |
| GET/POST | `/register` | `register`, `register.store` (4/min) |
| GET/POST | `/forgot-password` | `password.request`, `password.email` |
| GET/POST | `/reset-password/{token}` | `password.reset`, `password.store` |
| POST | `/logout` | `logout` |
| GET | `/verify-email`, `/verify-email/{id}/{hash}` | `verification.notice`, `verification.verify` |
| POST | `/email/verification-notification` | `verification.send` |
| GET | `/dashboard` | `dashboard` (redirects by user type) |
| GET/POST | `/onboarding`, `/onboarding/step`, `/onboarding/complete` | `onboarding.*` |

### Tenant workspace (`/app`, prefix `tenant.`)

| Area | Example routes |
| --- | --- |
| Dashboard / POS | `tenant.dashboard`, `tenant.pos` |
| Billing | `tenant.billing.index`, `billing.plans`, `billing.subscribe`, `billing.checkout`, `billing.payment.start`, `billing.payment.return`, `billing.cancel`, `billing.resume`, `billing.invoices`, `billing.invoice`, `billing.payments` |
| Products | `tenant.products.index/create/store/edit/update/destroy`, `products.export`, `products.import` |
| Catalog | `tenant.catalog.index` with `{type}` = categories, brands, units, warehouses, customer-groups, expense-categories, cash-registers |
| Customers / suppliers | `tenant.customers.*`, `tenant.suppliers.*`, including `customers.payment`, `suppliers.show` |
| Sales | `tenant.sales.*`, `sales.payment`, `sales.invoice`, `sales.return.form`, `sales.return.store` |
| Purchases | `tenant.purchases.*`, `purchases.payment`, `purchases.return.form`, `purchases.return.store` |
| Inventory | `tenant.inventory.index`, `inventory.movements`, `inventory.adjust`, `inventory.transfer` |
| Expenses | `tenant.expenses.*` |
| Finance | `tenant.finance.index`, `finance.transactions`, `finance.profit-loss`, `finance.cash-flow` |
| Employees | `tenant.employees.*` |
| Reports | `tenant.reports.index`, `reports.show`, `reports.export` |
| Settings/profile | `tenant.settings.*`, `tenant.profile.*` |
| Support / notifications | `tenant.support.*`, `tenant.notifications.*` |

### Platform administration (`/admin`, prefix `admin.`)

| Area | Routes |
| --- | --- |
| Dashboard | `admin.dashboard` |
| Tenants | `admin.tenants.index/show/edit/update`, `tenants.suspend`, `tenants.activate`, `tenants.impersonate`, `tenants.leave` |
| Users | `admin.users.*` |
| Plans | `admin.plans.*` |
| Subscriptions | `admin.subscriptions.index/show` |
| Billing | `admin.payments.*` (approve/reject), `admin.invoices.*`, `admin.coupons.*` |
| Support | `admin.support.*` (reply/status) |
| Content | `admin.content.index/create/store/edit/update/destroy` with `{type}` |
| Announcements / email templates | `admin.announcements.*`, `admin.email-templates.*` |
| Settings / messages / activity / reports | `admin.settings.*`, `admin.messages.*`, `admin.activity.index`, `admin.reports.index` |

Platform routes are protected by `platform` (`EnsurePlatformAdmin`) plus per-route `permission:platform.*` checks.

---

## 4. Internal data contracts

Although there is no public JSON API, these structures are stable and useful for integrations/automation:

### Plan object (billing)

```json
{
  "id": 3,
  "name": "Professional",
  "slug": "professional",
  "monthly_price": "49.00",
  "yearly_price": "490.00",
  "trial_days": 14,
  "limits": {
    "employees": 10,
    "products": 5000,
    "customers": 10000,
    "warehouses": 5,
    "storage_mb": 5120
  },
  "is_popular": true
}
```

### Payment states

`pending → completed | failed | rejected`; `refunded` is reserved for future refund workflows. Only `completed` activates a subscription.

### Subscription states

`trialing → active → past_due → expired`, with `cancelled` and `pending` branches. See `SAAS_ARCHITECTURE.md` for transitions.

---

## 5. Adding a JSON API

If a REST API is required later:

1. Create `routes/api.php` and register it in `bootstrap/app.php` (`withRouting(api: ...)`). Use `auth:sanctum` or signed tokens.
2. Resolve the tenant from the token/user, not from a client-supplied `tenant_id`.
3. Reuse the same services (`StockService`, `AccountingService`, `PaymentService`) so invariants hold.
4. Apply the tenant global scope by setting `TenantManager` context before queries, or scope every query explicitly.
5. Return Laravel API Resources and version the routes (`/api/v1/...`).
6. Add rate limiting (`throttle:api`) and feature tests for cross-tenant access.

Do not expose raw Eloquent models: financial documents and customer PII need explicit field selection.
