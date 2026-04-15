# RBAC Roles & Permissions Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the 3-tier role system (superadmin/admin/agente) with a full RBAC system featuring per-tenant configurable roles, per-user permission overrides, scope assignments to businesses/branches, and per-branch WhatsApp configuration.

**Architecture:** New tables (`permissions`, `roles`, `user_permission_overrides`, `user_scope_assignments`) back a `hasPermission()` method on `User`. System roles (`admin`, `recepcionista`) with fixed defaults replace the old `admin`/`agent` enum values. All existing authorization flows are updated to use `hasPermission()` or the updated `isAdmin()`.

**Tech Stack:** Laravel 11, Livewire 3, MySQL, PHPUnit (feature tests), Tailwind CSS

---

## File Map

**New files:**
| File | Purpose |
|------|---------|
| `database/migrations/2026_04_14_000001_create_permissions_table.php` | permissions catalog |
| `database/migrations/2026_04_14_000002_create_roles_table.php` | roles per tenant |
| `database/migrations/2026_04_14_000003_add_role_id_to_users_table.php` | FK + data migration |
| `database/migrations/2026_04_14_000004_create_user_permission_overrides_table.php` | per-user overrides |
| `database/migrations/2026_04_14_000005_create_user_scope_assignments_table.php` | replaces client_user pivot |
| `database/migrations/2026_04_14_000006_add_whatsapp_fields_to_branches_table.php` | WA per branch |
| `database/seeders/PermissionSeeder.php` | 14-permission catalog |
| `database/seeders/RoleSeeder.php` | system roles admin + recepcionista |
| `app/Models/Permission.php` | Permission model |
| `app/Models/Role.php` | Role model |
| `app/Models/UserPermissionOverride.php` | Override model |
| `app/Models/UserScopeAssignment.php` | Scope assignment model |
| `app/Http/Middleware/PermissionMiddleware.php` | `permission:key` middleware |
| `app/Livewire/Roles/RoleList.php` | Livewire component for /roles |
| `resources/views/livewire/roles/role-list.blade.php` | Roles page view |
| `tests/Feature/RbacTest.php` | New RBAC tests |

**Modified files:**
| File | Change |
|------|--------|
| `app/Models/User.php` | New relationships + `hasPermission()`, `getScopedClientIds()`, `getScopedBranchIds()`, updated `isAdmin()` |
| `app/Models/Branch.php` | Add WA fields to `$fillable` + `$casts` |
| `app/Providers/AppServiceProvider.php` | Gates use `hasPermission()` |
| `bootstrap/app.php` | Register `PermissionMiddleware` alias |
| `routes/web.php` | Swap admin-only for permission middleware; add /roles route |
| `app/Http/Middleware/AdminOnly.php` | Check `manage_businesses` permission |
| `app/Livewire/Users/UserList.php` | Role dropdown from DB, scope assignments, permission overrides |
| `app/Livewire/Clients/BranchList.php` | WA fields in form |
| `app/Livewire/Inbox/InboxPanel.php` | Scoping via `getScopedClientIds()` |
| `resources/views/livewire/users/user-list.blade.php` | New role/scope/permissions UI |
| `resources/views/livewire/clients/branch-list.blade.php` | WA fields in branch form |
| `resources/views/components/layouts/app.blade.php` | Permission-based nav visibility |
| `tests/Feature/AuthorizationTest.php` | Update for RBAC |
| `tests/Feature/UserManagementTest.php` | Update for RBAC |
| `database/seeders/DatabaseSeeder.php` | Call new seeders |

---

## Task 1: Database migrations (tables only, no data)

**Files:**
- Create: `database/migrations/2026_04_14_000001_create_permissions_table.php`
- Create: `database/migrations/2026_04_14_000002_create_roles_table.php`
- Create: `database/migrations/2026_04_14_000004_create_user_permission_overrides_table.php`
- Create: `database/migrations/2026_04_14_000005_create_user_scope_assignments_table.php`
- Create: `database/migrations/2026_04_14_000006_add_whatsapp_fields_to_branches_table.php`

- [ ] **Step 1: Create permissions table migration**

```php
<?php
// database/migrations/2026_04_14_000001_create_permissions_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('description');
            $table->string('group'); // agenda | whatsapp | config | management
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
```

- [ ] **Step 2: Create roles table migration**

```php
<?php
// database/migrations/2026_04_14_000002_create_roles_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->boolean('is_system')->default(false);
            $table->json('default_permissions'); // array of permission keys
            $table->timestamps();

            $table->unique(['tenant_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
```

- [ ] **Step 3: Create add_role_id_to_users migration (column only — data migration is in RoleSeeder)**

```php
<?php
// database/migrations/2026_04_14_000003_add_role_id_to_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('role')->constrained('roles')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};
```

> **Important:** Data migration (assigning `role_id` to existing users and renaming `agent` to `recepcionista`) is handled inside `RoleSeeder::run()` — NOT in this migration. This is because `php artisan migrate` runs before `php artisan db:seed`, so roles don't exist yet at migration time. The RoleSeeder will be updated in Task 2 to handle the data migration after roles are created.

- [ ] **Step 4: Create user_permission_overrides migration**

```php
<?php
// database/migrations/2026_04_14_000004_create_user_permission_overrides_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_permission_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('permission_key');
            $table->boolean('granted');
            $table->timestamps();

            $table->unique(['user_id', 'permission_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_permission_overrides');
    }
};
```

- [ ] **Step 5: Create user_scope_assignments migration (includes data migration from client_user)**

```php
<?php
// database/migrations/2026_04_14_000005_create_user_scope_assignments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_scope_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // Migrate existing client_user pivot data
        $rows = DB::table('client_user')->get();
        foreach ($rows as $row) {
            DB::table('user_scope_assignments')->insert([
                'user_id'    => $row->user_id,
                'client_id'  => $row->client_id,
                'branch_id'  => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_scope_assignments');
    }
};
```

- [ ] **Step 6: Create WhatsApp fields migration for branches**

```php
<?php
// database/migrations/2026_04_14_000006_add_whatsapp_fields_to_branches_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->string('phone_number_id')->nullable()->after('phone');
            $table->text('wa_access_token')->nullable()->after('phone_number_id');
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn(['phone_number_id', 'wa_access_token']);
        });
    }
};
```

- [ ] **Step 7: Run migrations**

```bash
php artisan migrate
```

Expected: all 6 new migrations run successfully with no errors.

- [ ] **Step 8: Commit**

```bash
git add database/migrations/2026_04_14_*
git commit -m "feat: add RBAC database migrations"
```

---

## Task 2: Seeders (permissions + system roles)

**Files:**
- Create: `database/seeders/PermissionSeeder.php`
- Create: `database/seeders/RoleSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`

- [ ] **Step 1: Create PermissionSeeder**

```php
<?php
// database/seeders/PermissionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // agenda
            ['key' => 'view_agenda',               'description' => 'Ver agenda',                         'group' => 'agenda'],
            ['key' => 'create_appointment',         'description' => 'Crear citas',                        'group' => 'agenda'],
            ['key' => 'edit_appointment',           'description' => 'Editar citas',                       'group' => 'agenda'],
            ['key' => 'cancel_appointment',         'description' => 'Cancelar citas',                     'group' => 'agenda'],
            ['key' => 'confirm_appointment',        'description' => 'Confirmar citas',                    'group' => 'agenda'],
            ['key' => 'change_appointment_status',  'description' => 'Cambiar estado de citas',            'group' => 'agenda'],
            ['key' => 'notify_client',              'description' => 'Enviar aviso al cliente',            'group' => 'agenda'],
            ['key' => 'block_schedule',             'description' => 'Bloquear horarios de empleados',     'group' => 'agenda'],
            // whatsapp
            ['key' => 'view_whatsapp',              'description' => 'Acceder a la bandeja de WhatsApp',   'group' => 'whatsapp'],
            // config
            ['key' => 'manage_employees',           'description' => 'Crear y editar empleados',           'group' => 'config'],
            ['key' => 'manage_services',            'description' => 'Crear y editar servicios',           'group' => 'config'],
            ['key' => 'assign_services',            'description' => 'Asignar servicios a empleados',      'group' => 'config'],
            // management
            ['key' => 'manage_users',               'description' => 'Gestionar usuarios del tenant',      'group' => 'management'],
            ['key' => 'manage_businesses',          'description' => 'Gestionar negocios y sucursales',    'group' => 'management'],
            ['key' => 'view_reports',               'description' => 'Ver reportes',                       'group' => 'management'],
        ];

        foreach ($permissions as $perm) {
            DB::table('permissions')->updateOrInsert(
                ['key' => $perm['key']],
                array_merge($perm, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
```

- [ ] **Step 2: Create RoleSeeder**

```php
<?php
// database/seeders/RoleSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $allPermissions = [
            'view_agenda', 'create_appointment', 'edit_appointment',
            'cancel_appointment', 'confirm_appointment', 'change_appointment_status',
            'notify_client', 'block_schedule', 'view_whatsapp',
            'manage_employees', 'manage_services', 'assign_services',
            'manage_users', 'manage_businesses', 'view_reports',
        ];

        $recepcionistaPermissions = [
            'view_agenda', 'create_appointment', 'edit_appointment',
            'cancel_appointment', 'confirm_appointment', 'change_appointment_status',
            'notify_client', 'block_schedule',
            'manage_employees', 'manage_services', 'assign_services',
        ];

        $roles = [
            [
                'tenant_id'           => null,
                'name'                => 'Admin',
                'slug'                => 'admin',
                'is_system'           => true,
                'default_permissions' => json_encode($allPermissions),
            ],
            [
                'tenant_id'           => null,
                'name'                => 'Recepcionista',
                'slug'                => 'recepcionista',
                'is_system'           => true,
                'default_permissions' => json_encode($recepcionistaPermissions),
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['tenant_id' => $role['tenant_id'], 'slug' => $role['slug']],
                array_merge($role, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // Migrate existing users: assign role_id based on current role column value
        $adminRoleId = DB::table('roles')->where('slug', 'admin')->whereNull('tenant_id')->value('id');
        $recepRoleId = DB::table('roles')->where('slug', 'recepcionista')->whereNull('tenant_id')->value('id');

        if ($adminRoleId) {
            DB::table('users')->where('role', 'admin')->update(['role_id' => $adminRoleId]);
        }
        if ($recepRoleId) {
            DB::table('users')->whereIn('role', ['agent', 'recepcionista'])->update([
                'role_id' => $recepRoleId,
                'role'    => 'recepcionista',
            ]);
        }
    }
}
```

- [ ] **Step 3: Update DatabaseSeeder to call new seeders**

Open `database/seeders/DatabaseSeeder.php` and add the two new seeders to the `run()` method. They must be called before any other seeders that create users:

```php
public function run(): void
{
    $this->call([
        PermissionSeeder::class,
        RoleSeeder::class,
        // ... rest of existing seeders
    ]);
}
```

- [ ] **Step 4: Run seeders**

```bash
php artisan db:seed --class=PermissionSeeder
php artisan db:seed --class=RoleSeeder
```

Expected output: no errors, DB now has 15 rows in `permissions` and 2 rows in `roles`.

- [ ] **Step 5: Verify seeder data**

```bash
php artisan tinker --execute="echo \DB::table('permissions')->count() . ' permissions, ' . \DB::table('roles')->count() . ' roles';"
```

Expected: `15 permissions, 2 roles`

- [ ] **Step 6: Commit**

```bash
git add database/seeders/PermissionSeeder.php database/seeders/RoleSeeder.php database/seeders/DatabaseSeeder.php
git commit -m "feat: add permission and role seeders"
```

---

## Task 3: New models (Permission, Role, UserPermissionOverride, UserScopeAssignment)

**Files:**
- Create: `app/Models/Permission.php`
- Create: `app/Models/Role.php`
- Create: `app/Models/UserPermissionOverride.php`
- Create: `app/Models/UserScopeAssignment.php`

- [ ] **Step 1: Create Permission model**

```php
<?php
// app/Models/Permission.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['key', 'description', 'group'];

    public static function allGrouped(): array
    {
        return static::all()
            ->groupBy('group')
            ->map(fn($items) => $items->pluck('description', 'key'))
            ->toArray();
    }
}
```

- [ ] **Step 2: Create Role model**

```php
<?php
// app/Models/Role.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['tenant_id', 'name', 'slug', 'is_system', 'default_permissions'];

    protected $casts = [
        'is_system'           => 'boolean',
        'default_permissions' => 'array',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Returns system roles plus the tenant's own custom roles.
     */
    public static function forTenant(int $tenantId): \Illuminate\Database\Eloquent\Collection
    {
        return static::where(function ($q) use ($tenantId) {
            $q->whereNull('tenant_id')->orWhere('tenant_id', $tenantId);
        })->orderByDesc('is_system')->orderBy('name')->get();
    }
}
```

- [ ] **Step 3: Create UserPermissionOverride model**

```php
<?php
// app/Models/UserPermissionOverride.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPermissionOverride extends Model
{
    protected $fillable = ['user_id', 'permission_key', 'granted'];

    protected $casts = [
        'granted' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

- [ ] **Step 4: Create UserScopeAssignment model**

```php
<?php
// app/Models/UserScopeAssignment.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserScopeAssignment extends Model
{
    protected $fillable = ['user_id', 'client_id', 'branch_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
```

- [ ] **Step 5: Commit**

```bash
git add app/Models/Permission.php app/Models/Role.php app/Models/UserPermissionOverride.php app/Models/UserScopeAssignment.php
git commit -m "feat: add Permission, Role, UserPermissionOverride, UserScopeAssignment models"
```

---

## Task 4: Update User model with RBAC methods

**Files:**
- Modify: `app/Models/User.php`
- Create: `tests/Feature/RbacTest.php`

- [ ] **Step 1: Write failing tests**

```php
<?php
// tests/Feature/RbacTest.php
namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\Models\UserScopeAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    private function adminRole(): Role
    {
        return Role::where('slug', 'admin')->whereNull('tenant_id')->firstOrFail();
    }

    private function recepcionistaRole(): Role
    {
        return Role::where('slug', 'recepcionista')->whereNull('tenant_id')->firstOrFail();
    }

    public function test_superadmin_has_all_permissions(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);
        $this->assertTrue($user->hasPermission('view_whatsapp'));
        $this->assertTrue($user->hasPermission('manage_users'));
        $this->assertTrue($user->hasPermission('anything'));
    }

    public function test_admin_role_has_all_permissions(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id]);
        $this->assertTrue($user->hasPermission('view_whatsapp'));
        $this->assertTrue($user->hasPermission('manage_users'));
        $this->assertTrue($user->hasPermission('view_agenda'));
    }

    public function test_recepcionista_cannot_view_whatsapp(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $this->assertFalse($user->hasPermission('view_whatsapp'));
        $this->assertFalse($user->hasPermission('manage_users'));
        $this->assertTrue($user->hasPermission('view_agenda'));
    }

    public function test_override_can_grant_permission_to_recepcionista(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        UserPermissionOverride::create(['user_id' => $user->id, 'permission_key' => 'view_reports', 'granted' => true]);

        $this->assertTrue($user->fresh()->hasPermission('view_reports'));
    }

    public function test_override_can_revoke_permission_from_admin(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id]);
        UserPermissionOverride::create(['user_id' => $user->id, 'permission_key' => 'view_whatsapp', 'granted' => false]);

        $this->assertFalse($user->fresh()->hasPermission('view_whatsapp'));
    }

    public function test_get_scoped_client_ids_via_direct_assignment(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $client = Client::factory()->create();
        UserScopeAssignment::create(['user_id' => $user->id, 'client_id' => $client->id]);

        $ids = $user->fresh()->getScopedClientIds();
        $this->assertTrue($ids->contains($client->id));
    }

    public function test_get_scoped_client_ids_via_branch_assignment(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $client = Client::factory()->create();
        $branch = Branch::factory()->create(['client_id' => $client->id]);
        UserScopeAssignment::create(['user_id' => $user->id, 'branch_id' => $branch->id]);

        $ids = $user->fresh()->getScopedClientIds();
        $this->assertTrue($ids->contains($client->id));
    }

    public function test_is_admin_true_for_admin_role(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id]);
        $this->assertTrue($user->isAdmin());
    }

    public function test_is_admin_false_for_recepcionista(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $this->assertFalse($user->isAdmin());
    }
}
```

- [ ] **Step 2: Run tests to verify they fail**

```bash
php artisan test tests/Feature/RbacTest.php
```

Expected: multiple failures (`hasPermission`, `getScopedClientIds` methods don't exist yet).

- [ ] **Step 3: Update User model with new relationships and methods**

Replace the full content of `app/Models/User.php`:

```php
<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'role_id', 'active',
        'tenant_id', 'avatar_path', 'email_verified_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'active'            => 'boolean',
        ];
    }

    // ── Relationships ──────────────────────────────────────────────────────────

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** The assigned Role model (null for superadmin). */
    public function assignedRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /** Per-user permission overrides. */
    public function permissionOverrides(): HasMany
    {
        return $this->hasMany(UserPermissionOverride::class);
    }

    /** Business/branch scope assignments. */
    public function scopeAssignments(): HasMany
    {
        return $this->hasMany(UserScopeAssignment::class);
    }

    /**
     * Legacy relationship kept for backward compatibility.
     * New code should use scopeAssignments() instead.
     */
    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class);
    }

    // ── Role checks ────────────────────────────────────────────────────────────

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        if ($this->isSuperAdmin()) return true;
        return $this->assignedRole?->slug === 'admin';
    }

    /** @deprecated Use hasPermission() instead */
    public function isAgent(): bool
    {
        return $this->assignedRole?->slug === 'recepcionista';
    }

    // ── Permission check ───────────────────────────────────────────────────────

    /**
     * Check if the user has a permission.
     * Priority: superadmin (always true) > per-user override > role default.
     */
    public function hasPermission(string $key): bool
    {
        if ($this->isSuperAdmin()) return true;

        // Load overrides collection once
        $overrides = $this->relationLoaded('permissionOverrides')
            ? $this->permissionOverrides
            : $this->permissionOverrides()->get();

        $override = $overrides->firstWhere('permission_key', $key);
        if ($override !== null) return $override->granted;

        return in_array($key, $this->assignedRole?->default_permissions ?? []);
    }

    // ── Scope helpers ──────────────────────────────────────────────────────────

    /**
     * Returns the IDs of Client models this user can access.
     * Superadmin → all active clients.
     * Admin with no assignments → all tenant clients (backward compat).
     * Otherwise → clients from scope assignments (direct + via branches).
     */
    public function getScopedClientIds(): Collection
    {
        if ($this->isSuperAdmin()) {
            return Client::where('active', true)->pluck('id');
        }

        $assignments = $this->relationLoaded('scopeAssignments')
            ? $this->scopeAssignments
            : $this->scopeAssignments()->get();

        // Admin with no explicit assignments → tenant-wide access (migration compat)
        if ($this->isAdmin() && $assignments->isEmpty()) {
            return Client::where('tenant_id', $this->tenant_id)
                ->where('active', true)
                ->pluck('id');
        }

        $clientIds = collect();

        // Direct client assignments
        $directClientIds = $assignments->whereNotNull('client_id')->pluck('client_id');
        $clientIds = $clientIds->merge($directClientIds);

        // Branch assignments → resolve to their client_id
        $branchIds = $assignments->whereNotNull('branch_id')->pluck('branch_id');
        if ($branchIds->isNotEmpty()) {
            $branchClientIds = Branch::whereIn('id', $branchIds)->pluck('client_id');
            $clientIds = $clientIds->merge($branchClientIds);
        }

        return $clientIds->unique()->values();
    }

    /**
     * Returns the IDs of Branch models this user can access.
     * Superadmin → all branches.
     * Direct client assignment → all branches of that client.
     * Direct branch assignment → only that branch.
     */
    public function getScopedBranchIds(): Collection
    {
        if ($this->isSuperAdmin()) {
            return Branch::pluck('id');
        }

        $assignments = $this->relationLoaded('scopeAssignments')
            ? $this->scopeAssignments
            : $this->scopeAssignments()->get();

        if ($this->isAdmin() && $assignments->isEmpty()) {
            $clientIds = Client::where('tenant_id', $this->tenant_id)
                ->where('active', true)->pluck('id');
            return Branch::whereIn('client_id', $clientIds)->pluck('id');
        }

        $directBranchIds = $assignments->whereNotNull('branch_id')->pluck('branch_id');

        $directClientIds = $assignments->whereNotNull('client_id')->pluck('client_id');
        $clientBranchIds = $directClientIds->isNotEmpty()
            ? Branch::whereIn('client_id', $directClientIds)->pluck('id')
            : collect();

        return $directBranchIds->merge($clientBranchIds)->unique()->values();
    }

    /**
     * Superadmin is always considered verified — no email confirmation needed.
     */
    public function hasVerifiedEmail(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->email_verified_at !== null;
    }
}
```

- [ ] **Step 4: Run tests again**

```bash
php artisan test tests/Feature/RbacTest.php
```

Expected: all tests pass (green).

- [ ] **Step 5: Commit**

```bash
git add app/Models/User.php tests/Feature/RbacTest.php
git commit -m "feat: add RBAC methods to User model (hasPermission, getScopedClientIds)"
```

---

## Task 5: PermissionMiddleware + update AdminOnly + register alias

**Files:**
- Create: `app/Http/Middleware/PermissionMiddleware.php`
- Modify: `app/Http/Middleware/AdminOnly.php`
- Modify: `bootstrap/app.php`

- [ ] **Step 1: Create PermissionMiddleware**

```php
<?php
// app/Http/Middleware/PermissionMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission): mixed
    {
        $user = $request->user();

        if (!$user || !$user->hasPermission($permission)) {
            abort(403);
        }

        return $next($request);
    }
}
```

- [ ] **Step 2: Update AdminOnly middleware to use manage_businesses permission**

Replace `app/Http/Middleware/AdminOnly.php`:

```php
<?php
// app/Http/Middleware/AdminOnly.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (!$user || !($user->isAdmin() || $user->isSuperAdmin())) {
            abort(403);
        }

        return $next($request);
    }
}
```

> Note: `isAdmin()` now checks `role->slug === 'admin'` so this middleware correctly allows admins and superadmins.

- [ ] **Step 3: Register PermissionMiddleware alias in bootstrap/app.php**

In `bootstrap/app.php`, inside the `withMiddleware` callback, add:

```php
$middleware->alias([
    'tenant'      => \App\Http\Middleware\TenantMiddleware::class,
    'superadmin'  => \App\Http\Middleware\SuperAdminOnly::class,
    'admin-only'  => \App\Http\Middleware\AdminOnly::class,
    'permission'  => \App\Http\Middleware\PermissionMiddleware::class,
]);
```

- [ ] **Step 4: Verify middleware is registered**

```bash
php artisan route:list | grep "permission" | head -5
```

(No routes use it yet — just verify artisan doesn't throw errors.)

- [ ] **Step 5: Commit**

```bash
git add app/Http/Middleware/PermissionMiddleware.php app/Http/Middleware/AdminOnly.php bootstrap/app.php
git commit -m "feat: add PermissionMiddleware, register alias"
```

---

## Task 6: Update Gates in AppServiceProvider

**Files:**
- Modify: `app/Providers/AppServiceProvider.php`
- Modify: `tests/Feature/AuthorizationTest.php`

- [ ] **Step 1: Write failing tests for updated gates**

Replace `tests/Feature/AuthorizationTest.php`:

```php
<?php
// tests/Feature/AuthorizationTest.php
namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use App\Models\UserScopeAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $role = Role::where('slug', 'admin')->whereNull('tenant_id')->firstOrFail();
        return User::factory()->create(['role' => 'admin', 'role_id' => $role->id]);
    }

    private function createRecepcionista(): User
    {
        $role = Role::where('slug', 'recepcionista')->whereNull('tenant_id')->firstOrFail();
        return User::factory()->create(['role' => 'recepcionista', 'role_id' => $role->id]);
    }

    public function test_admin_can_manage_clients(): void
    {
        $admin = $this->createAdmin();
        $this->assertTrue($admin->can('manage-clients'));
    }

    public function test_recepcionista_cannot_manage_clients(): void
    {
        $user = $this->createRecepcionista();
        $this->assertFalse($user->can('manage-clients'));
    }

    public function test_admin_can_manage_users(): void
    {
        $admin = $this->createAdmin();
        $this->assertTrue($admin->can('manage-users'));
    }

    public function test_recepcionista_cannot_manage_users(): void
    {
        $user = $this->createRecepcionista();
        $this->assertFalse($user->can('manage-users'));
    }

    public function test_admin_with_no_scope_assignments_can_access_tenant_client(): void
    {
        $admin = $this->createAdmin();
        $client = Client::factory()->create(['tenant_id' => $admin->tenant_id]);
        $this->assertTrue($admin->can('access-client', $client));
    }

    public function test_admin_with_scope_can_only_access_assigned_client(): void
    {
        $admin = $this->createAdmin();
        $assignedClient = Client::factory()->create(['tenant_id' => $admin->tenant_id]);
        $otherClient    = Client::factory()->create(['tenant_id' => $admin->tenant_id]);
        UserScopeAssignment::create(['user_id' => $admin->id, 'client_id' => $assignedClient->id]);

        $this->assertTrue($admin->fresh()->can('access-client', $assignedClient));
        $this->assertFalse($admin->fresh()->can('access-client', $otherClient));
    }

    public function test_recepcionista_can_access_assigned_client(): void
    {
        $user   = $this->createRecepcionista();
        $client = Client::factory()->create();
        UserScopeAssignment::create(['user_id' => $user->id, 'client_id' => $client->id]);

        $this->assertTrue($user->fresh()->can('access-client', $client));
    }

    public function test_recepcionista_cannot_access_unassigned_client(): void
    {
        $user   = $this->createRecepcionista();
        $client = Client::factory()->create();

        $this->assertFalse($user->can('access-client', $client));
    }

    public function test_recepcionista_assigned_to_branch_can_access_its_client(): void
    {
        $user   = $this->createRecepcionista();
        $client = Client::factory()->create();
        $branch = Branch::factory()->create(['client_id' => $client->id]);
        UserScopeAssignment::create(['user_id' => $user->id, 'branch_id' => $branch->id]);

        $this->assertTrue($user->fresh()->can('access-client', $client));
    }
}
```

- [ ] **Step 2: Run tests to verify they fail**

```bash
php artisan test tests/Feature/AuthorizationTest.php
```

Expected: failures due to outdated gate logic.

- [ ] **Step 3: Update AppServiceProvider**

Replace `app/Providers/AppServiceProvider.php`:

```php
<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Carbon::setLocale('es');

        Gate::define('manage-clients', fn(User $user) => $user->hasPermission('manage_businesses'));
        Gate::define('manage-users',   fn(User $user) => $user->hasPermission('manage_users'));
        Gate::define('view-whatsapp',  fn(User $user) => $user->hasPermission('view_whatsapp'));

        Gate::define('access-client', function (User $user, Client $client) {
            if ($user->isSuperAdmin()) return true;

            // Admin with no scope assignments keeps tenant-wide access (migration compat)
            if ($user->isAdmin() && !$user->scopeAssignments()->exists()) {
                return $client->tenant_id === $user->tenant_id;
            }

            return $user->getScopedClientIds()->contains($client->id);
        });
    }
}
```

- [ ] **Step 4: Run tests to verify they pass**

```bash
php artisan test tests/Feature/AuthorizationTest.php
```

Expected: all tests green.

- [ ] **Step 5: Run full test suite to check for regressions**

```bash
php artisan test
```

Expected: all existing tests pass (some may need factory updates — see Task 7).

- [ ] **Step 6: Commit**

```bash
git add app/Providers/AppServiceProvider.php tests/Feature/AuthorizationTest.php
git commit -m "feat: update gates to use hasPermission()"
```

---

## Task 7: Update UserFactory and existing tests

**Files:**
- Modify: `database/factories/UserFactory.php`
- Modify: `tests/Feature/UserManagementTest.php`

- [ ] **Step 1: Update UserFactory to support role_id auto-lookup**

Open `database/factories/UserFactory.php`. Add a `configure()` method that sets `role_id` automatically based on the `role` field:

```php
<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'remember_token'    => Str::random(10),
            'role'              => 'recepcionista',
            'active'            => true,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function ($user) {
            if (!$user->role_id && $user->role !== 'superadmin') {
                $slug = match ($user->role) {
                    'admin'  => 'admin',
                    'agent'  => 'recepcionista', // legacy
                    default  => $user->role,
                };
                $role = Role::where('slug', $slug)->whereNull('tenant_id')->first();
                $user->role_id = $role?->id;
            }
        });
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
```

- [ ] **Step 2: Update UserManagementTest to use new role system**

Replace `tests/Feature/UserManagementTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Livewire\Users\UserList;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use App\Models\UserScopeAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminRole(): Role
    {
        return Role::where('slug', 'admin')->whereNull('tenant_id')->firstOrFail();
    }

    private function recepcionistaRole(): Role
    {
        return Role::where('slug', 'recepcionista')->whereNull('tenant_id')->firstOrFail();
    }

    public function test_admin_can_create_recepcionista_with_scope_assignment(): void
    {
        $admin  = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id]);
        $client = Client::factory()->create(['tenant_id' => $admin->tenant_id]);

        Livewire::actingAs($admin)
            ->test(UserList::class)
            ->set('name', 'Juan Pérez')
            ->set('email', 'juan@test.com')
            ->set('password', 'password123')
            ->set('roleId', $this->recepcionistaRole()->id)
            ->set('scopeClientIds', [$client->id])
            ->call('save');

        $user = User::where('email', 'juan@test.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals($this->recepcionistaRole()->id, $user->role_id);
        $this->assertTrue(
            UserScopeAssignment::where('user_id', $user->id)->where('client_id', $client->id)->exists()
        );
    }

    public function test_admin_can_update_scope_assignment(): void
    {
        $admin    = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id]);
        $recep    = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id, 'tenant_id' => $admin->tenant_id]);
        $client1  = Client::factory()->create(['tenant_id' => $admin->tenant_id]);
        $client2  = Client::factory()->create(['tenant_id' => $admin->tenant_id]);
        UserScopeAssignment::create(['user_id' => $recep->id, 'client_id' => $client1->id]);

        Livewire::actingAs($admin)
            ->test(UserList::class)
            ->call('openEdit', $recep->id)
            ->set('scopeClientIds', [$client2->id])
            ->set('scopeBranchIds', [])
            ->call('save');

        $this->assertFalse(
            UserScopeAssignment::where('user_id', $recep->id)->where('client_id', $client1->id)->exists()
        );
        $this->assertTrue(
            UserScopeAssignment::where('user_id', $recep->id)->where('client_id', $client2->id)->exists()
        );
    }
}
```

- [ ] **Step 3: Run updated tests (they will fail — UserList not updated yet)**

```bash
php artisan test tests/Feature/UserManagementTest.php
```

Expected: failures because `UserList` doesn't have `roleId`, `scopeClientIds`, `scopeBranchIds` properties yet. This is the TDD failing state — we fix in the next task.

- [ ] **Step 4: Commit factory + test update**

```bash
git add database/factories/UserFactory.php tests/Feature/UserManagementTest.php
git commit -m "test: update UserFactory and UserManagementTest for RBAC"
```

---

## Task 8: Update UserList Livewire component (backend)

**Files:**
- Modify: `app/Livewire/Users/UserList.php`

- [ ] **Step 1: Replace UserList.php with RBAC-aware version**

```php
<?php
// app/Livewire/Users/UserList.php
namespace App\Livewire\Users;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\Models\UserScopeAssignment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserList extends Component
{
    use WithFileUploads;

    public bool $showForm    = false;
    public ?int $editingId   = null;
    public bool $showConfirm = false;
    public ?int $confirmId   = null;

    // User fields
    public string $name     = '';
    public string $email    = '';
    public string $password = '';
    public ?int   $roleId   = null;
    public $avatar          = null;
    public ?string $existingAvatar = null;

    // Scope assignments
    public array $scopeClientIds = [];  // direct client assignments
    public array $scopeBranchIds = [];  // direct branch assignments

    // Permission overrides: ['permission_key' => bool]
    public array $permissionOverrides = [];

    protected function rules(): array
    {
        $tenantId    = auth()->user()->tenant_id;
        $roleIds     = Role::forTenant($tenantId)->pluck('id')->implode(',');
        return [
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email' . ($this->editingId ? ",{$this->editingId}" : ''),
            'password'          => $this->editingId ? 'nullable|min:8' : 'required|min:8',
            'roleId'            => "required|in:{$roleIds}",
            'scopeClientIds'    => 'array',
            'scopeClientIds.*'  => 'exists:clients,id',
            'scopeBranchIds'    => 'array',
            'scopeBranchIds.*'  => 'exists:branches,id',
            'permissionOverrides'   => 'array',
            'avatar'            => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ];
    }

    public function openCreate(): void
    {
        $this->authorize('manage-users');
        $this->reset(['name', 'email', 'password', 'roleId', 'scopeClientIds', 'scopeBranchIds',
                       'permissionOverrides', 'editingId', 'avatar', 'existingAvatar']);
        $this->roleId = Role::where('slug', 'recepcionista')->whereNull('tenant_id')->value('id');
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-users');
        $user = User::with(['assignedRole', 'scopeAssignments', 'permissionOverrides'])->findOrFail($id);

        $this->editingId      = $id;
        $this->name           = $user->name;
        $this->email          = $user->email;
        $this->roleId         = $user->role_id;
        $this->existingAvatar = $user->avatar_path;
        $this->avatar         = null;

        $this->scopeClientIds = $user->scopeAssignments->whereNotNull('client_id')->pluck('client_id')->toArray();
        $this->scopeBranchIds = $user->scopeAssignments->whereNotNull('branch_id')->pluck('branch_id')->toArray();

        $this->permissionOverrides = $user->permissionOverrides
            ->pluck('granted', 'permission_key')
            ->map(fn($v) => (bool) $v)
            ->toArray();

        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('manage-users');
        $validated = $this->validate();

        $role = Role::findOrFail($this->roleId);

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $data = [
                'name'    => $validated['name'],
                'email'   => $validated['email'],
                'role'    => $role->slug,
                'role_id' => $role->id,
            ];
            if (!empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }
            if ($this->avatar) {
                if ($user->avatar_path) Storage::disk('uploads')->delete($user->avatar_path);
                $data['avatar_path'] = $this->avatar->store('avatars', 'uploads');
            }
            $user->update($data);
        } else {
            $user = User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'password'          => Hash::make($validated['password']),
                'role'              => $role->slug,
                'role_id'           => $role->id,
                'tenant_id'         => auth()->user()->tenant_id,
                'email_verified_at' => now(),
            ]);
            if ($this->avatar) {
                $user->update(['avatar_path' => $this->avatar->store('avatars', 'uploads')]);
            }
        }

        // Sync scope assignments
        $user->scopeAssignments()->delete();
        foreach ($this->scopeClientIds as $clientId) {
            $user->scopeAssignments()->create(['client_id' => $clientId]);
        }
        foreach ($this->scopeBranchIds as $branchId) {
            $user->scopeAssignments()->create(['branch_id' => $branchId]);
        }

        // Sync permission overrides
        $user->permissionOverrides()->delete();
        foreach ($this->permissionOverrides as $key => $granted) {
            // Only save overrides that differ from the role default
            $roleDefault = in_array($key, $role->default_permissions ?? []);
            if ((bool) $granted !== $roleDefault) {
                $user->permissionOverrides()->create([
                    'permission_key' => $key,
                    'granted'        => $granted,
                ]);
            }
        }

        $this->reset(['name', 'email', 'password', 'roleId', 'scopeClientIds', 'scopeBranchIds',
                       'permissionOverrides', 'editingId', 'showForm', 'avatar', 'existingAvatar']);
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-users');
        User::findOrFail($id)->update(['active' => !User::findOrFail($id)->active]);
    }

    public function askDelete(int $id): void
    {
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-users');
        if ($this->confirmId) {
            User::findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId   = null;
        }
    }

    public function render()
    {
        $authUser = auth()->user();

        $usersQuery = User::with(['assignedRole', 'scopeAssignments.client', 'scopeAssignments.branch'])->orderBy('name');
        if (!$authUser->isSuperAdmin()) {
            $usersQuery->where('tenant_id', $authUser->tenant_id)
                       ->whereNotNull('role_id'); // exclude superadmins
        }

        $clientsQuery = Client::where('active', true)->orderBy('name');
        if (!$authUser->isSuperAdmin()) {
            $clientsQuery->where('tenant_id', $authUser->tenant_id);
        }
        $clients = $clientsQuery->with('branches')->get();

        $roles = $authUser->isSuperAdmin()
            ? Role::orderBy('name')->get()
            : Role::forTenant($authUser->tenant_id);

        $allPermissions = \App\Models\Permission::all()->groupBy('group');

        $currentRole = $this->roleId ? Role::find($this->roleId) : null;

        return view('livewire.users.user-list', [
            'users'          => $usersQuery->get(),
            'clients'        => $clients,
            'roles'          => $roles,
            'allPermissions' => $allPermissions,
            'currentRole'    => $currentRole,
            'isSuperAdmin'   => $authUser->isSuperAdmin(),
        ]);
    }
}
```

- [ ] **Step 2: Run UserManagementTest**

```bash
php artisan test tests/Feature/UserManagementTest.php
```

Expected: tests pass now.

- [ ] **Step 3: Run full test suite**

```bash
php artisan test
```

Expected: all tests pass.

- [ ] **Step 4: Commit**

```bash
git add app/Livewire/Users/UserList.php
git commit -m "feat: update UserList component for RBAC (roles, scope, permission overrides)"
```

---

## Task 9: Update UserList view

**Files:**
- Modify: `resources/views/livewire/users/user-list.blade.php`

- [ ] **Step 1: Replace the view with RBAC-aware version**

```blade
{{-- resources/views/livewire/users/user-list.blade.php --}}
<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Usuarios</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona administradores y recepcionistas</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar
        </button>
    </div>

    {{-- Lista --}}
    <div class="space-y-3">
        @foreach($users as $user)
            <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-sm transition">
                <div class="flex items-start gap-3">
                    {{-- Avatar --}}
                    <div class="w-10 h-10 rounded-full shrink-0 overflow-hidden flex items-center justify-center font-semibold text-sm text-white
                        {{ $user->avatar_path ? '' : ($user->isSuperAdmin() ? 'bg-red-500' : ($user->isAdmin() ? 'bg-purple-500' : 'bg-blue-500')) }}">
                        @if($user->avatar_path)
                            <img src="{{ asset('uploads/' . $user->avatar_path) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-gray-900 text-sm">{{ $user->name }}</span>
                            @if($user->isSuperAdmin())
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-red-100 text-red-700">Super Admin</span>
                            @elseif($user->isAdmin())
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-purple-100 text-purple-700">Admin</span>
                            @else
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">
                                    {{ $user->assignedRole?->name ?? 'Sin rol' }}
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-500 mt-0.5 truncate">{{ $user->email }}</div>

                        {{-- Scope display --}}
                        @if(!$user->isSuperAdmin())
                            @php
                                $scopeItems = collect();
                                foreach($user->scopeAssignments as $a) {
                                    if($a->client) $scopeItems->push($a->client->name);
                                    elseif($a->branch) $scopeItems->push($a->branch->name . ' (suc.)');
                                }
                            @endphp
                            <div class="text-xs text-gray-400 mt-0.5 truncate">
                                {{ $scopeItems->join(', ') ?: 'Acceso completo al tenant' }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Botones --}}
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full
                            {{ $user->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $user->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ $user->active ? 'Activo' : 'Inactivo' }}
                        </span>
                        <button wire:click="openEdit({{ $user->id }})"
                            class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                            Editar
                        </button>
                        <button wire:click="toggleActive({{ $user->id }})"
                            class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                            {{ $user->active ? 'Desactivar' : 'Activar' }}
                        </button>
                        <button wire:click="askDelete({{ $user->id }})"
                            class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium ml-auto">
                            Eliminar
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Modal formulario --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>

            <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ $editingId ? 'Editar usuario' : 'Nuevo usuario' }}
                        </h2>
                        <p class="text-sm text-gray-500 mt-0.5">
                            {{ $editingId ? 'Modifica los datos del usuario' : 'Crea un nuevo usuario' }}
                        </p>
                    </div>
                    <button wire:click="$set('showForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="overflow-y-auto px-6 py-6">
                    <form wire:submit="save" class="space-y-5">

                        {{-- Avatar --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto de perfil</label>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-full overflow-hidden shrink-0 bg-indigo-100 flex items-center justify-center">
                                    @if($avatar)
                                        <img src="{{ $avatar->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif($existingAvatar)
                                        <img src="{{ asset('uploads/' . $existingAvatar) }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-indigo-600 text-xl font-bold">{{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}</span>
                                    @endif
                                </div>
                                <label class="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg px-3 py-2 hover:bg-gray-50 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    {{ $existingAvatar ? 'Cambiar foto' : 'Subir foto' }}
                                    <input wire:model="avatar" type="file" accept="image/*" class="hidden">
                                </label>
                            </div>
                        </div>

                        {{-- Nombre + Rol --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Nombre <span class="text-red-500">*</span>
                                </label>
                                <input wire:model="name" type="text" placeholder="Nombre completo"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Rol <span class="text-red-500">*</span>
                                </label>
                                <select wire:model.live="roleId"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                    <option value="">Selecciona un rol</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                    @if($isSuperAdmin)
                                        <option value="superadmin">Super Admin</option>
                                    @endif
                                </select>
                                @error('roleId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="email" type="email" placeholder="correo@ejemplo.com"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Contraseña --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Contraseña
                                @if($editingId)
                                    <span class="text-gray-400 font-normal">(dejar vacío para no cambiar)</span>
                                @else
                                    <span class="text-red-500">*</span>
                                @endif
                            </label>
                            <input wire:model="password" type="password" placeholder="Mínimo 8 caracteres"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Alcance (scope) --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Alcance — Negocios y sucursales
                                <span class="text-gray-400 font-normal text-xs">(dejar vacío = acceso completo al tenant)</span>
                            </label>
                            <div class="space-y-3 border border-gray-200 rounded-lg p-3 bg-gray-50 max-h-52 overflow-y-auto">
                                @foreach($clients as $client)
                                    @if($client->branches->count() <= 1)
                                        {{-- Business with no extra branches: assign to client directly --}}
                                        <label class="flex items-center gap-3 text-sm cursor-pointer">
                                            <input type="checkbox" wire:model="scopeClientIds" value="{{ $client->id }}"
                                                class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            <span class="font-medium text-gray-700">{{ $client->name }}</span>
                                        </label>
                                    @else
                                        {{-- Business with multiple branches: show per branch --}}
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">{{ $client->name }}</p>
                                            <div class="pl-3 space-y-1">
                                                @foreach($client->branches as $branch)
                                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                                        <input type="checkbox" wire:model="scopeBranchIds" value="{{ $branch->id }}"
                                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                        <span class="text-gray-700">{{ $branch->name }}{{ $branch->is_main ? ' (principal)' : '' }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                                @if($clients->isEmpty())
                                    <p class="text-xs text-gray-400">No hay negocios activos</p>
                                @endif
                            </div>
                        </div>

                        {{-- Permisos personalizados --}}
                        @if($currentRole && !$currentRole->is_system)
                            {{-- Custom roles: show all permissions as checkboxes --}}
                        @elseif($currentRole)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Permisos personalizados
                                    <span class="text-gray-400 font-normal text-xs">(ajustes sobre los permisos base del rol)</span>
                                </label>
                                <div class="space-y-3 border border-gray-200 rounded-lg p-3 bg-gray-50">
                                    @foreach($allPermissions as $group => $perms)
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">{{ $group }}</p>
                                            <div class="pl-2 space-y-1">
                                                @foreach($perms as $perm)
                                                    @php
                                                        $key          = $perm->key;
                                                        $roleDefault  = in_array($key, $currentRole->default_permissions ?? []);
                                                        $overrideVal  = $permissionOverrides[$key] ?? null;
                                                        $effective    = $overrideVal !== null ? $overrideVal : $roleDefault;
                                                        $isOverridden = $overrideVal !== null && (bool)$overrideVal !== $roleDefault;
                                                    @endphp
                                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                                        <input type="checkbox"
                                                            wire:model="permissionOverrides.{{ $key }}"
                                                            value="1"
                                                            @checked($effective)
                                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                        <span class="{{ $isOverridden ? 'font-semibold text-indigo-700' : 'text-gray-700' }}">
                                                            {{ $perm->description }}
                                                            @if(!$roleDefault)
                                                                <span class="text-xs text-gray-400">(no incluido en el rol)</span>
                                                            @endif
                                                            @if($isOverridden)
                                                                <span class="text-xs text-indigo-500">(ajustado)</span>
                                                            @endif
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingId ? 'Guardar cambios' : 'Crear usuario' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm font-medium text-gray-700">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar usuario"
        message="¿Estás seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer."
        action="delete"
        label="Sí, eliminar"
    />
</div>
```

- [ ] **Step 2: Verify in browser**

Open `/usuarios` as an admin user. Verify:
- Role dropdown lists system roles (Admin, Recepcionista) 
- Scope section shows businesses and their branches
- Permission overrides section appears after selecting a role

- [ ] **Step 3: Commit**

```bash
git add resources/views/livewire/users/user-list.blade.php
git commit -m "feat: update user-list view for RBAC (role selector, scope, permission overrides)"
```

---

## Task 10: Create RoleList Livewire component (page /roles)

**Files:**
- Create: `app/Livewire/Roles/RoleList.php`
- Create: `resources/views/livewire/roles/role-list.blade.php`
- Modify: `routes/web.php`

- [ ] **Step 1: Create RoleList component**

```php
<?php
// app/Livewire/Roles/RoleList.php
namespace App\Livewire\Roles;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Str;
use Livewire\Component;

class RoleList extends Component
{
    public bool $showForm  = false;
    public ?int $editingId = null;

    public string $name              = '';
    public array  $selectedPerms     = [];

    public bool $showConfirm = false;
    public ?int $confirmId   = null;

    protected function rules(): array
    {
        return [
            'name'              => 'required|string|max:80',
            'selectedPerms'     => 'array',
            'selectedPerms.*'   => 'string|exists:permissions,key',
        ];
    }

    public function openCreate(): void
    {
        $this->authorize('manage-users');
        $this->reset(['name', 'selectedPerms', 'editingId']);
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-users');
        $role = Role::findOrFail($id);

        // System roles: allow editing default_permissions
        $this->editingId      = $id;
        $this->name           = $role->name;
        $this->selectedPerms  = $role->default_permissions ?? [];
        $this->showForm       = true;
    }

    public function save(): void
    {
        $this->authorize('manage-users');
        $this->validate();

        $tenantId = auth()->user()->tenant_id;

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);
            $data = ['default_permissions' => $this->selectedPerms];
            if (!$role->is_system) {
                $data['name'] = $this->name;
                $data['slug'] = Str::slug($this->name);
            }
            $role->update($data);
        } else {
            Role::create([
                'tenant_id'           => $tenantId,
                'name'                => $this->name,
                'slug'                => Str::slug($this->name),
                'is_system'           => false,
                'default_permissions' => $this->selectedPerms,
            ]);
        }

        $this->reset(['name', 'selectedPerms', 'editingId', 'showForm']);
    }

    public function askDelete(int $id): void
    {
        $this->authorize('manage-users');
        $role = Role::findOrFail($id);
        if ($role->is_system) return; // Can't delete system roles
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-users');
        if ($this->confirmId) {
            $role = Role::findOrFail($this->confirmId);
            if (!$role->is_system) {
                $role->delete();
            }
        }
        $this->showConfirm = false;
        $this->confirmId   = null;
    }

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;
        $roles    = Role::forTenant($tenantId);
        $allPerms = Permission::all()->groupBy('group');

        return view('livewire.roles.role-list', [
            'roles'    => $roles,
            'allPerms' => $allPerms,
        ]);
    }
}
```

- [ ] **Step 2: Create role-list view**

```blade
{{-- resources/views/livewire/roles/role-list.blade.php --}}
<div class="p-6 overflow-auto h-full">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Roles</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona los roles y permisos de tu organización</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuevo rol
        </button>
    </div>

    <div class="space-y-3">
        @foreach($roles as $role)
            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm">
                            {{ strtoupper(substr($role->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900 text-sm">{{ $role->name }}</span>
                                @if($role->is_system)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Sistema</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ count($role->default_permissions ?? []) }} permisos activos
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="openEdit({{ $role->id }})"
                            class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                            {{ $role->is_system ? 'Ver permisos' : 'Editar' }}
                        </button>
                        @if(!$role->is_system)
                            <button wire:click="askDelete({{ $role->id }})"
                                class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                                Eliminar
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Modal --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>
            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]">
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $editingId ? 'Editar rol' : 'Nuevo rol' }}</h2>
                    <button wire:click="$set('showForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="overflow-y-auto px-6 py-6">
                    <form wire:submit="save" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre del rol <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="name" type="text" placeholder="Ej: Coordinador"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Permisos</label>
                            <div class="space-y-3 border border-gray-200 rounded-lg p-3 bg-gray-50 max-h-64 overflow-y-auto">
                                @foreach($allPerms as $group => $perms)
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">{{ $group }}</p>
                                        <div class="pl-2 space-y-1">
                                            @foreach($perms as $perm)
                                                <label class="flex items-center gap-3 text-sm cursor-pointer">
                                                    <input type="checkbox"
                                                        wire:model="selectedPerms"
                                                        value="{{ $perm->key }}"
                                                        class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                    <span class="text-gray-700">{{ $perm->description }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingId ? 'Guardar' : 'Crear rol' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar rol"
        message="¿Estás seguro de que deseas eliminar este rol? Los usuarios con este rol quedarán sin rol asignado."
        action="delete"
        label="Sí, eliminar"
    />
</div>
```

- [ ] **Step 3: Add /roles route in web.php**

In `routes/web.php`, inside the `admin-only` middleware group, add:

```php
Route::get('/roles', \App\Livewire\Roles\RoleList::class)->name('roles.index');
```

- [ ] **Step 4: Verify route is registered**

```bash
php artisan route:list | grep roles
```

Expected: shows `GET /roles` → `App\Livewire\Roles\RoleList`.

- [ ] **Step 5: Commit**

```bash
git add app/Livewire/Roles/RoleList.php resources/views/livewire/roles/role-list.blade.php routes/web.php
git commit -m "feat: add RoleList component and /roles route"
```

---

## Task 11: Update routes with permission-based middleware

**Files:**
- Modify: `routes/web.php`

- [ ] **Step 1: Update route middleware**

The goal:
- `/bandeja` → requires `permission:view_whatsapp`
- `/reportes/*` → requires `permission:view_reports`
- `/negocios` → stays `admin-only`
- `/negocios/{client}/servicios` → change to `permission:manage_employees` or `manage_services` (use `admin-only` for now since recepcionistas get here via settings)
- `/usuarios` → stays `admin-only`
- `/configuracion` → move to auth+verified+tenant group (accessible to recepcionistas)

Find and replace relevant groups in `routes/web.php`:

```php
// Move /configuracion from admin-only group to general auth group:
// In the auth+verified+tenant group, add:
Route::view('/configuracion', 'settings')->name('settings');

// Remove /configuracion from the admin-only group

// In the auth+verified+tenant group, update /bandeja:
Route::get('/bandeja', InboxPanel::class)
    ->middleware('permission:view_whatsapp')
    ->name('inbox');

// Wrap /reportes routes with permission:view_reports
Route::middleware('permission:view_reports')->group(function () {
    Route::get('/reportes', ReportsDashboard::class)->name('reports.dashboard');
    Route::get('/reportes/negocios', ReportsNegocios::class)->name('reports.negocios');
    Route::get('/reportes/servicios', ReportsServicios::class)->name('reports.servicios');
    Route::get('/reportes/empleados', ReportsEmpleados::class)->name('reports.empleados');
    Route::get('/reportes/cobros', PaymentReport::class)->name('reports.cobros');
    Route::redirect('/cobros', '/reportes/cobros');
});
```

The full updated auth+verified+tenant group should look like:

```php
Route::middleware(['auth', 'verified', 'tenant'])->group(function () {
    Route::view('/configuracion', 'settings')->name('settings');
    Route::get('/agenda', CalendarView::class)->name('calendar');

    Route::get('/bandeja', InboxPanel::class)
        ->middleware('permission:view_whatsapp')
        ->name('inbox');

    Route::middleware('permission:view_reports')->group(function () {
        Route::get('/reportes', ReportsDashboard::class)->name('reports.dashboard');
        Route::get('/reportes/negocios', ReportsNegocios::class)->name('reports.negocios');
        Route::get('/reportes/servicios', ReportsServicios::class)->name('reports.servicios');
        Route::get('/reportes/empleados', ReportsEmpleados::class)->name('reports.empleados');
        Route::get('/reportes/cobros', PaymentReport::class)->name('reports.cobros');
        Route::redirect('/cobros', '/reportes/cobros');
    });
});

Route::middleware(['auth', 'verified', 'tenant', 'admin-only'])->group(function () {
    Route::get('/negocios', ClientList::class)->name('clients.index');
    Route::get('/negocios/{client}/servicios', function (App\Models\Client $client) {
        return view('clients.show', ['client' => $client]);
    })->name('clients.services');
    Route::get('/usuarios', UserList::class)->name('users.index');
    Route::get('/roles', \App\Livewire\Roles\RoleList::class)->name('roles.index');
    Route::get('/clientes', CustomerList::class)->name('customers.index');
});
```

- [ ] **Step 2: Run test suite**

```bash
php artisan test
```

Expected: all tests pass.

- [ ] **Step 3: Commit**

```bash
git add routes/web.php
git commit -m "feat: update routes with permission-based middleware"
```

---

## Task 12: Update InboxPanel scoping

**Files:**
- Modify: `app/Livewire/Inbox/InboxPanel.php`
- Modify: `tests/Feature/InboxTest.php`

- [ ] **Step 1: Write failing test**

Open `tests/Feature/InboxTest.php` and add:

```php
public function test_recepcionista_cannot_access_inbox_route(): void
{
    $role = \App\Models\Role::where('slug', 'recepcionista')->whereNull('tenant_id')->firstOrFail();
    $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $role->id]);

    $this->actingAs($user)->get(route('inbox'))->assertStatus(403);
}

public function test_admin_can_access_inbox(): void
{
    $role = \App\Models\Role::where('slug', 'admin')->whereNull('tenant_id')->firstOrFail();
    $user = User::factory()->create(['role' => 'admin', 'role_id' => $role->id]);

    $this->actingAs($user)->get(route('inbox'))->assertStatus(200);
}
```

- [ ] **Step 2: Run tests to verify they fail**

```bash
php artisan test tests/Feature/InboxTest.php --filter=test_recepcionista_cannot_access_inbox_route
```

Expected: this passes already since route has `permission:view_whatsapp` and recepcionista doesn't have it. If it doesn't, check the middleware registration.

- [ ] **Step 3: Update InboxPanel render() to use getScopedClientIds()**

In `app/Livewire/Inbox/InboxPanel.php`, replace the `render()` method:

```php
public function render()
{
    $user = auth()->user();

    $clientIds = $user->getScopedClientIds();

    $clients = Client::whereIn('id', $clientIds)
        ->with(['conversations' => function ($q) {
            $q->with(['contact']);

            match ($this->filter) {
                'unread'   => $q->where('unread_count', '>', 0),
                'resolved' => $q->where('status', 'resolved'),
                default    => $q->where('status', 'open'),
            };

            $q->orderByDesc('last_message_at');
        }])
        ->orderBy('name')
        ->get()
        ->filter(fn($client) => $client->conversations->isNotEmpty());

    return view('livewire.inbox.inbox-panel', [
        'clients' => $clients,
    ]);
}
```

- [ ] **Step 4: Run inbox tests**

```bash
php artisan test tests/Feature/InboxTest.php
```

Expected: all pass.

- [ ] **Step 5: Commit**

```bash
git add app/Livewire/Inbox/InboxPanel.php tests/Feature/InboxTest.php
git commit -m "feat: update InboxPanel to use getScopedClientIds()"
```

---

## Task 13: Add WhatsApp fields to BranchList component and view

**Files:**
- Modify: `app/Models/Branch.php`
- Modify: `app/Livewire/Clients/BranchList.php`
- Modify: `resources/views/livewire/clients/branch-list.blade.php`

- [ ] **Step 1: Update Branch model fillable**

In `app/Models/Branch.php`, update `$fillable`:

```php
protected $fillable = [
    'client_id', 'name', 'address', 'phone', 'active', 'is_main',
    'portal_token', 'booking_advance_minutes',
    'phone_number_id', 'wa_access_token',
];
```

- [ ] **Step 2: Add WA properties to BranchList component**

In `app/Livewire/Clients/BranchList.php`, add new public properties after `$phoneNumber`:

```php
public string $waPhoneNumberId = '';
public string $waAccessToken   = '';
```

Update `$rules` array to include:

```php
'waPhoneNumberId' => 'nullable|string|max:50',
'waAccessToken'   => 'nullable|string|max:500',
```

Update `openCreate()` to reset new fields:

```php
public function openCreate(): void
{
    $this->reset(['name', 'address', 'phoneNumber', 'editingId', 'waPhoneNumberId', 'waAccessToken']);
    $this->phoneCode = '+57';
    $this->showForm  = true;
}
```

Update `openEdit()` to load WA fields:

```php
public function openEdit(int $id): void
{
    $branch = $this->client->branches()->findOrFail($id);
    $this->editingId = $id;
    $this->name      = $branch->name;
    $this->address   = $branch->address ?? '';
    $this->waPhoneNumberId = $branch->phone_number_id ?? '';
    $this->waAccessToken   = $branch->wa_access_token ?? '';

    $phone = $branch->phone ?? '';
    $this->phoneCode   = '+57';
    $this->phoneNumber = $phone;
    foreach (self::PHONE_CODES as $code) {
        if (str_starts_with($phone, $code)) {
            $this->phoneCode   = $code;
            $this->phoneNumber = substr($phone, strlen($code));
            break;
        }
    }

    $this->showForm = true;
}
```

Update `save()` to include WA fields in `$data`:

```php
$data = [
    'name'             => $this->name,
    'address'          => $this->address ?: null,
    'phone'            => $fullPhone,
    'phone_number_id'  => $this->waPhoneNumberId ?: null,
    'wa_access_token'  => $this->waAccessToken ?: null,
];
```

Update `reset()` calls in `save()` to include WA fields:

```php
$this->reset(['name', 'address', 'phoneNumber', 'editingId', 'showForm', 'waPhoneNumberId', 'waAccessToken']);
```

- [ ] **Step 3: Add WA fields to branch-list view**

In `resources/views/livewire/clients/branch-list.blade.php`, find the branch form and add after the phone section:

```blade
{{-- WhatsApp --}}
<div class="pt-3 border-t border-gray-100">
    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">WhatsApp (opcional)</p>
    <div class="grid grid-cols-1 gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Phone Number ID</label>
            <input wire:model="waPhoneNumberId" type="text" placeholder="123456789012345"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
            @error('waPhoneNumberId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Access Token</label>
            <input wire:model="waAccessToken" type="password" placeholder="EAAxxxxx..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
            @error('waAccessToken') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
```

Also add a WhatsApp status indicator in the branch list card, next to the phone number display. Find where `$branch->phone` is shown and add after it:

```blade
@if($branch->phone_number_id)
    <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">
        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        WhatsApp configurado
    </span>
@endif
```

- [ ] **Step 4: Commit**

```bash
git add app/Models/Branch.php app/Livewire/Clients/BranchList.php resources/views/livewire/clients/branch-list.blade.php
git commit -m "feat: add WhatsApp fields to Branch model and BranchList component"
```

---

## Task 14: Update navigation (permission-based visibility)

**Files:**
- Modify: `resources/views/components/layouts/app.blade.php`

- [ ] **Step 1: Update app.blade.php navigation**

In the regular user (non-superadmin) section of the bottom mobile nav, replace the hardcoded `isAdmin()` checks with `hasPermission()` checks:

Find and replace the mobile nav for non-superadmin users (inside `@else` block after `@if(auth()->user()->isSuperAdmin())`):

```blade
@else
    @php $active = 'text-indigo-400'; $inactive = 'text-gray-500'; @endphp
    <a href="{{ route('dashboard') }}" wire:navigate class="flex-1 flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('dashboard') ? $active : $inactive }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span>Inicio</span>
    </a>

    @if(auth()->user()->hasPermission('view_whatsapp'))
    <a href="{{ route('inbox') }}" wire:navigate class="flex-1 flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('inbox') ? $active : $inactive }}">
        <div class="relative">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            <livewire:inbox.inbox-badge />
        </div>
        <span>Bandeja</span>
    </a>
    @endif

    @if(auth()->user()->hasPermission('view_agenda'))
    <a href="{{ route('calendar') }}" wire:navigate class="flex-1 flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('calendar') ? $active : $inactive }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span>Agenda</span>
    </a>
    @endif

    @if(auth()->user()->hasPermission('view_reports'))
    <a href="{{ route('reports.dashboard') }}" wire:navigate class="flex-1 flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('reports.*') ? $active : $inactive }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span>Reportes</span>
    </a>
    @endif

    <a href="{{ route('settings') }}" wire:navigate class="flex-1 flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('settings') || request()->routeIs('clients.*') || request()->routeIs('users.index') || request()->routeIs('roles.index') || request()->routeIs('profile') ? $active : $inactive }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span>Config</span>
    </a>
@endif
```

- [ ] **Step 2: Run full test suite**

```bash
php artisan test
```

Expected: all tests pass.

- [ ] **Step 3: Commit**

```bash
git add resources/views/components/layouts/app.blade.php
git commit -m "feat: update navigation visibility based on hasPermission()"
```

---

## Task 15: Final validation — run migrations fresh + seed + full test suite

- [ ] **Step 1: Run fresh migration with seeders**

```bash
php artisan migrate:fresh --seed
```

Expected: no errors. All 6 new tables created, permissions seeded, system roles seeded.

- [ ] **Step 2: Verify database state**

```bash
php artisan tinker --execute="
echo 'Permissions: ' . \DB::table('permissions')->count() . PHP_EOL;
echo 'Roles: ' . \DB::table('roles')->count() . PHP_EOL;
echo 'Admin perms: ' . count(\App\Models\Role::where('slug', 'admin')->first()->default_permissions) . PHP_EOL;
echo 'Recep perms: ' . count(\App\Models\Role::where('slug', 'recepcionista')->first()->default_permissions) . PHP_EOL;
"
```

Expected:
```
Permissions: 15
Roles: 2
Admin perms: 15
Recep perms: 11
```

- [ ] **Step 3: Run full test suite**

```bash
php artisan test
```

Expected: all tests pass, no regressions.

- [ ] **Step 4: Final commit**

```bash
git add .
git commit -m "feat: complete RBAC system — roles, permissions, scope assignments, branch WhatsApp"
```

---

## Post-implementation checklist

- [ ] Verify existing admin users have `role_id` set after migration
- [ ] Verify existing agent users migrated to `recepcionista` role
- [ ] Verify `user_scope_assignments` populated from `client_user`
- [ ] Log in as admin: can see Bandeja, Reportes, all Config sections
- [ ] Log in as recepcionista: cannot see Bandeja, Reportes; can see Agenda + Config (limited)
- [ ] Create a new recepcionista: assign to a branch, verify they can only access that branch's data
- [ ] Add a permission override (revoke `view_agenda` from an admin): verify they lose the menu item
- [ ] Configure WhatsApp on a branch: verify fields save correctly
- [ ] Visit `/roles`: create a custom role with selected permissions, assign to a user
