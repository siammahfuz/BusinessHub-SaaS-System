# Security Guidelines

This document describes the controls built into BusinessHub and the operational hardening required before production. It is intended for developers, reviewers, and system administrators.

---

## 1. Threat model summary

| Asset | Threat | Primary controls |
| --- | --- | --- |
| Tenant business data | Cross-tenant access / IDOR | Global scope, tenant middleware before route binding, scoped relations |
| Platform administration | Privilege escalation | RBAC, platform middleware, gate checks, audit log |
| Billing / subscriptions | Fake or replayed payment | Server-side gateway verification, row locking, manual approval only by admins |
| Accounts | Credential stuffing, brute force | Rate limits, hashed passwords, verified email, login status checks |
| Uploads | Malicious files / XSS | MIME + extension validation, size caps, public disk isolation, no execution |
| Public forms | Spam / injection | CSRF, validation, throttling, escaped output |
| Webhooks | Forged callbacks | Signature / API verification, fail-closed adapters |

---

## 2. Authentication

- Passwords are hashed with bcrypt (`BCRYPT_ROUNDS`, default 12).
- Passwords must be at least 8 characters and contain a letter (registration validator); confirmations are required.
- Email verification is required before a tenant workspace is accessible (`verified` middleware on `/app` and onboarding).
- Login is blocked for `suspended`/`inactive` users and for users whose tenant is suspended.
- Failed logins are rate-limited (`6/min` per IP+email) and do not reveal whether the email exists.
- Password reset uses signed, expiring tokens; reset invalidates the old token after use.
- Session cookies: `SESSION_ENCRYPT` can be enabled; set `SESSION_SECURE_COOKIE=true` and `SESSION_SAME_SITE=lax` (or `strict`) in production.
- Changing an email address clears `email_verified_at` and forces re-verification.

---

## 3. Authorization (RBAC)

- Every tenant module route is protected by `permission:` and/or `module:` middleware, in addition to `auth` + `tenant` + `subscription`.
- Every platform route is protected by `platform` (`EnsurePlatformAdmin`) plus `permission:platform.*` checks.
- Gates and Blade directives derive from the same `AccessControl` registry, so hidden UI and server checks cannot drift.
- `User::isSuperAdmin()` grants platform bypass; this should be limited to named administrators.
- Route-level checks are authoritative. Never rely on hiding a button for security.
- Ownership checks exist for documents and records accessed by ID (tenant scope + explicit `tenant_id` verification for non-scoped billing models).

### Review checklist for new endpoints

1. Is the route inside the correct middleware group?
2. Does it use the right permission slug (or `module:`)?
3. Are all model lookups scoped (globally or explicitly)?
4. Are `tenant_id` values taken from context, never from request input?
5. Is the action recorded in the audit log when sensitive?

---

## 4. Tenant isolation

- `ResolveTenant` runs before route-model binding (middleware priority in `bootstrap/app.php`).
- `BelongsToTenant` adds `where tenant_id = <active>` to every query and stamps `tenant_id` on create.
- Creating a tenant model without context throws; this fails closed.
- Platform reporting must use `TenantManager::withoutTenant()` and explicit `tenant_id` filters.
- `Invoice`, `Payment`, `Subscription`, `SupportTicket`, `CouponUsage` are intentionally unscoped for platform reporting. Tenant code must query them through `$tenant->relation()` or verify `tenant_id` before exposing them.
- Feature tests `TenantIsolationTest` cover cross-tenant reads, writes, and missing-context behavior. Add a test for every new tenant model.

---

## 5. Input handling and output encoding

- All input is validated with Form Requests or controller validation arrays; array/JSON inputs are validated field-by-field (sale items, POS payloads).
- Query builder / Eloquent parameter binding is used throughout; no raw user input is concatenated into SQL.
- Blade escapes output by default (`{{ }}`); `{!! !!}` is used only for CMS-authored HTML that administrators control.
- JSON responses encode with `json_encode` defaults (no raw HTML injection).
- File uploads validate `image` + `mimes` + `max` and are stored under `tenants/{tenant_id}/...` on the `public` disk with generated names.
- CSV imports validate extension/MIME/size and parse rows defensively.
- Mass assignment is restricted by explicit `$fillable`; `tenant_id` is guarded on tenant models.

---

## 6. CSRF, headers, and transport

- All state-changing web forms use `@csrf` and are protected by `VerifyCsrfToken`.
- Only the payment webhook route is CSRF-exempt, and it is authenticated by gateway signatures.
- `SecurityHeaders` sets:
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy` restrictions
- Add HSTS (`Strict-Transport-Security`) at the web server level when HTTPS is enabled.
- Serve only over HTTPS in production; redirect HTTP → HTTPS.
- The document root must be `public/`; never expose the project root, `.env`, `storage/`, or `vendor/`.

### Recommended production headers (web server or middleware)

```
Strict-Transport-Security: max-age=31536000; includeSubDomains
Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self'
```

If you add a strict CSP, allow the hosts used by enabled payment gateways and any CDN you introduce.

---

## 7. Rate limiting

Configured limits (per IP / per user):

| Action | Limit |
| --- | --- |
| Login | 6 per minute |
| Registration | 4 per minute |
| Contact form | 5 per minute |
| Password reset request | 5 per minute |

Use a shared cache/Redis store in production so limits are enforced across app servers.

---

## 8. Payment security

- A payment is never completed from browser redirect parameters alone.
- Stripe: HMAC signature verification with timestamp tolerance, then Checkout Session retrieval.
- PayPal: webhook signature verification via the PayPal API, or server-side capture verification on return.
- SSLCommerz: validation API call before completion.
- bKash: execute/payment status API verification.
- Nagad: fails closed until RSA keys are configured.
- `PaymentService::complete()` runs in a transaction with `lockForUpdate`, only accepts `pending`/`failed`, marks the invoice paid, and activates the subscription once.
- Manual payments require an authorized platform admin to approve; the approver is recorded.
- Keep gateway secrets in environment variables; never commit them.
- Rotate webhook secrets after any suspected exposure and configure the exact webhook URL per gateway.

---

## 9. Audit logging

`audit_logs` records:

- authentication events (login, logout, failed attempts where implemented)
- tenant lifecycle changes (suspend, activate, impersonate/leave)
- billing and payment actions (checkout, approval, rejection)
- administrative changes to users, plans, coupons, CMS
- sensitive tenant operations (as implemented by controllers through `ActivityLogger`)

Each entry includes tenant, user, action, description, subject, JSON properties, IP, and user agent. Protect the table from tenant access; only platform admins with `platform.audit.view` should read it.

Retention: define a policy (e.g. 12–24 months) and archive/export before pruning. Do not let tenants delete audit rows.

---

## 10. Secrets and configuration

- `.env` is git-ignored; never ship it.
- `APP_KEY` must be generated per environment and backed up securely (it encrypts sessions/cookies).
- Use distinct databases and credentials per environment.
- Grant the MySQL user only the privileges the app needs (SELECT/INSERT/UPDATE/DELETE + schema changes only during deploys).
- Disable `APP_DEBUG` in production; errors must be logged, not rendered.
- Keep `LOG_LEVEL=warning` or `error` in production to avoid logging sensitive payloads.
- /admin access should be additionally restricted by IP allowlist or VPN where feasible.

---

## 11. Infrastructure hardening

- Run PHP-FPM/Apache as a non-root user; `storage/` and `bootstrap/cache/` writable, everything else read-only.
- Keep PHP, Laravel, Node build tooling, and MySQL patched.
- Use HTTPS with a valid certificate; enable OCSP stapling.
- Put a WAF/CDN in front of the public site if exposed to the internet.
- Disable directory listing and PHP execution in upload directories.
- Database: enable binary logging if point-in-time recovery is required; restrict network access to app hosts.
- Set `max_execution_time`, upload limits, and `post_max_size` above the configured upload cap.
- Back up nightly (database + `.env` + storage) and test restores.

---

## 12. Dependency and code hygiene

- Run `composer audit` and `npm audit` before releases.
- Keep `composer.lock` and `package-lock.json` committed for reproducible builds.
- Review third-party packages before adding them; prefer framework features already present.
- Do not log passwords, tokens, full card data, or gateway secrets.
- Use database transactions for multi-row writes; never leave partial financial state.
- Run the test suite (`php artisan test`) on every change; tenant isolation tests are mandatory.

---

## 13. Incident response checklist

1. Rotate `APP_KEY` only with a plan (invalidates sessions and encrypted data).
2. Rotate gateway API keys and webhook secrets.
3. Force logout all users (`php artisan session:clear` or truncate `sessions`).
4. Review `audit_logs` and web server logs for the affected window.
5. Suspend compromised tenants/users from the admin panel.
6. Restore from a verified backup if data integrity is in doubt.
7. Document the incident, root cause, and corrective actions.
