# Multi-Tenancy Design

## Goal

Convert the WhatsApp admin app into a SaaS platform where multiple independent organizations (tenants) can register and use the system in complete isolation from each other. Each tenant has its own admin users, agents, and negocios (clients). The platform is managed by a superadmin.

## Architecture

Shared single database with `tenant_id` scoping on `users` and `clients`. Tenant isolation is enforced via Eloquent global scopes, applied automatically on every authenticated request via `TenantMiddleware`. No subdomain routing — all tenants share the same domain.

**Tech Stack:** Laravel 13, Livewire 3, Eloquent Global Scopes, existing MySQL database.

---

## Data Model

### New table: `tenants`

```
id          bigint PK
name        string
slug        string unique  (url-safe, derived from name)
active      boolean default true
created_at  timestamp
updated_at  timestamp
```

### Modified table: `users`

Add column: `tenant_id` — foreign key to `tenants`, nullable (superadmin has null).

### Modified table: `clients`

Add column: `tenant_id` — foreign key to `tenants`, not nullable after data migration.

### Unchanged tables

Everything that belongs to `Client` (`services`, `contacts`, `conversations`, `messages`, `appointments`, `appointment_payments`, `agenda_blocks`) is already isolated by `client_id` and requires no changes.

### Tenant hierarchy

```
Tenant (organization)
  ├── User (role: admin | agent)  — tenant_id FK
  └── Client (negocio)            — tenant_id FK
        ├── Service
        ├── Contact
        ├── Conversation → Message
        ├── Appointment → AppointmentPayment
        └── AgendaBlock
```

---

## Tenant Detection & Middleware

Tenant is resolved from the authenticated user's `tenant_id` on every request. No URL-based detection.

**`TenantMiddleware`** (applied to all authenticated routes except `/superadmin/*`):

1. Read `auth()->user()->tenant_id`
2. Load `Tenant` from DB
3. Store in `app('currentTenant')`
4. If tenant is inactive → abort with 403 "Cuenta suspendida"
5. If `tenant_id` is null (superadmin) → skip, no scope applied

**`TenantScope`** — Eloquent global scope added to `User` and `Client`:

- Automatically appends `WHERE tenant_id = app('currentTenant')->id` to all queries
- Bypassed when `app('currentTenant')` is null (superadmin context)

No changes needed to existing Livewire components (`CalendarView`, `InboxPanel`, etc.) — the global scope does the filtering transparently.

---

## Roles & Authorization

Three roles in the `role` column of `users`:

| Role | Scope | Capabilities |
|---|---|---|
| `superadmin` | Platform-wide | Manage all tenants, view any data |
| `admin` | Their tenant | Manage their clients, users, calendar, settings |
| `agent` | Assigned clients | View inbox and calendar for assigned clients |

**Updated gates (`AppServiceProvider`):**

- `manage-clients` → `admin` of the current tenant **or** `superadmin`
- `manage-users` → `admin` of the current tenant **or** `superadmin`
- `access-client` → tenant `admin`, assigned `agent`, **or** `superadmin`

**New middleware `SuperAdminOnly`:** protects all `/superadmin/*` routes. Redirects to dashboard if role != `superadmin`.

**Updated `User::isAdmin()`:** returns true for both `admin` and `superadmin` roles (preserves existing behavior in gates that check `isAdmin()`). Add `User::isSuperAdmin()` for platform-level checks.

---

## Registration & Onboarding

### Public registration (`/register`)

Form fields:
- Organization name
- Your name
- Email
- Password + confirmation

On submit, inside a DB transaction:
1. Create `Tenant` (name = organization name, slug = url-safe version of name)
2. Generate unique slug from organization name (append `-2`, `-3` etc. if slug already exists)
3. Create `User` with `role = 'admin'`, `tenant_id = tenant->id`

User is logged in automatically and redirected to dashboard (empty, ready to add clients and agents).

Validation: email must be unique globally across all tenants.

### Superadmin panel (`/superadmin/tenants`)

Livewire component `SuperAdmin\TenantList` at route `/superadmin/tenants`.

Features:
- Table: tenant name, creation date, user count, client count, active status toggle
- Create tenant form: organization name + admin email + admin name (generates temporary password, shown once)
- Deactivate tenant: sets `active = false`, affected users get 403 on next request

---

## Migration of Existing Data

Two migrations run in sequence:

**Migration 1** — creates `tenants` table, adds nullable `tenant_id` to `users` and `clients`, then immediately seeds a default tenant and assigns all existing rows to it:

```sql
-- 1. Insert default tenant
INSERT INTO tenants (name, slug, active, created_at, updated_at)
VALUES (env('DEFAULT_TENANT_NAME', 'Default'), 'default', 1, NOW(), NOW());

-- 2. Assign all existing users
UPDATE users SET tenant_id = (SELECT id FROM tenants WHERE slug = 'default');

-- 3. Assign all existing clients  
UPDATE clients SET tenant_id = (SELECT id FROM tenants WHERE slug = 'default');
```

**Migration 2** — makes `tenant_id` NOT NULL on both tables (after data is populated).

`DEFAULT_TENANT_NAME` must be set in `.env` before running migrations. Defaults to `'Default'` if not set.

---

## Routes

```
/register              — public, creates tenant + admin (replaces default Laravel register)
/superadmin/tenants    — SuperAdminOnly middleware, TenantList component
```

All existing routes remain unchanged. `TenantMiddleware` is added to the existing `auth` middleware group.

---

## Out of Scope

- Billing / subscription plans
- Per-tenant custom domains or subdomains
- Email verification on registration
- Tenant data export / deletion
- Impersonation of tenant users by superadmin
