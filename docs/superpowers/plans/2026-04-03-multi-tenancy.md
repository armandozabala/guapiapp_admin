# Multi-Tenancy Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Convert the app into a SaaS platform where independent organizations (tenants) are isolated from each other via Eloquent global scopes and a TenantMiddleware, with a superadmin panel for platform management.

**Architecture:** Shared database with `tenant_id` on `users` and `clients`. A `TenantScope` global scope filters all queries automatically. `TenantMiddleware` resolves the current tenant from the authenticated user and stores it in the app container. The superadmin role bypasses all tenant scoping.

**Tech Stack:** Laravel 13, Livewire 3, Eloquent Global Scopes, MySQL.

---

## File Map

**Create:**
- `database/migrations/2026_04_03_210000_create_tenants_and_add_tenant_id.php`
- `database/migrations/2026_04_03_210001_add_superadmin_role_to_users.php`
- `database/migrations/2026_04_03_210002_make_clients_tenant_id_required.php`
- `app/Models/Tenant.php`
- `app/Models/Scopes/TenantScope.php`
- `database/factories/TenantFactory.php`
- `app/Http/Middleware/TenantMiddleware.php`
- `app/Http/Middleware/SuperAdminOnly.php`
- `app/Livewire/SuperAdmin/TenantList.php`
- `resources/views/livewire/super-admin/tenant-list.blade.php`
- `tests/Feature/MultiTenancyTest.php`

**Modify:**
- `app/Models/User.php` — add TenantScope, tenant_id fillable, isSuperAdmin(), update isAdmin()
- `app/Models/Client.php` — add TenantScope, tenant_id fillable, tenant() relation
- `app/Providers/AppServiceProvider.php` — update gates for superadmin
- `app/Http/Middleware/AdminOnly.php` — allow superadmin through
- `bootstrap/app.php` — register middleware aliases, add tenant to auth middleware
- `routes/web.php` — add tenant middleware to auth groups, add superadmin route
- `database/factories/UserFactory.php` — add tenant_id
- `database/factories/ClientFactory.php` — add tenant_id
- `database/seeders/DatabaseSeeder.php` — create default tenant, assign to users/clients
- `app/Livewire/Users/UserList.php` — pass tenant_id when creating users
- `app/Livewire/Clients/ClientList.php` — pass tenant_id when creating clients (read current code first)
- `resources/views/livewire/pages/auth/register.blade.php` — add org name, create tenant in transaction

---

### Task 1: Tenants migration — create table + add nullable tenant_id + backfill

**Files:**
- Create: `database/migrations/2026_04_03_210000_create_tenants_and_add_tenant_id.php`
- Test: `tests/Feature/MultiTenancyTest.php`

- [ ] **Step 1: Write the failing test**

```php
<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenants_table_exists(): void
    {
        $tenant = Tenant::create(['name' => 'Acme Corp', 'slug' => 'acme-corp']);
        $this->assertDatabaseHas('tenants', ['slug' => 'acme-corp']);
    }

    public function test_user_can_belong_to_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $this->assertEquals($tenant->id, $user->fresh()->tenant_id);
    }

    public function test_client_can_belong_to_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $client = Client::factory()->create(['tenant_id' => $tenant->id]);
        $this->assertEquals($tenant->id, $client->fresh()->tenant_id);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_tenants_table_exists
```

Expected: FAIL — class `App\Models\Tenant` not found.

- [ ] **Step 3: Create the migration**

```php
<?php
// database/migrations/2026_04_03_210000_create_tenants_and_add_tenant_id.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete()->after('id');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete()->after('id');
        });

        // Backfill existing data
        $tenantName = env('DEFAULT_TENANT_NAME', 'Default');
        $slug = \Illuminate\Support\Str::slug($tenantName) ?: 'default';

        DB::table('tenants')->insert([
            'name'       => $tenantName,
            'slug'       => $slug,
            'active'     => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tenantId = DB::table('tenants')->where('slug', $slug)->value('id');

        DB::table('users')->whereNull('tenant_id')->update(['tenant_id' => $tenantId]);
        DB::table('clients')->whereNull('tenant_id')->update(['tenant_id' => $tenantId]);
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropColumn('tenant_id');
        });

        Schema::dropIfExists('tenants');
    }
};
```

- [ ] **Step 4: Run migration**

```bash
php artisan migrate
```

Expected: migrated successfully.

- [ ] **Step 5: Run test — still fails (Tenant model missing)**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_tenants_table_exists
```

Expected: FAIL — `App\Models\Tenant` not found (migration ran, model missing).

- [ ] **Step 6: Commit**

```bash
git add database/migrations/2026_04_03_210000_create_tenants_and_add_tenant_id.php tests/Feature/MultiTenancyTest.php
git commit -m "feat: add tenants table migration and backfill tenant_id on users and clients"
```

---

### Task 2: Add superadmin to role enum

**Files:**
- Create: `database/migrations/2026_04_03_210001_add_superadmin_role_to_users.php`

- [ ] **Step 1: Write the failing test** (add to `MultiTenancyTest.php`)

```php
public function test_superadmin_role_exists(): void
{
    $user = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);
    $this->assertEquals('superadmin', $user->fresh()->role);
}
```

- [ ] **Step 2: Run test to verify it fails**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_superadmin_role_exists
```

Expected: FAIL — SQLSTATE: Data truncated for column 'role'.

- [ ] **Step 3: Create the migration**

```php
<?php
// database/migrations/2026_04_03_210001_add_superadmin_role_to_users.php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        \Illuminate\Support\Facades\DB::statement(
            "ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'agent', 'superadmin') DEFAULT 'agent'"
        );
    }

    public function down(): void
    {
        \Illuminate\Support\Facades\DB::statement(
            "ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'agent') DEFAULT 'agent'"
        );
    }
};
```

- [ ] **Step 4: Run migration**

```bash
php artisan migrate
```

Expected: migrated successfully.

- [ ] **Step 5: Run test to verify it passes**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_superadmin_role_exists
```

Expected: FAIL — `App\Models\Tenant` still missing. That's fine, we'll fix it in Task 3.

- [ ] **Step 6: Commit**

```bash
git add database/migrations/2026_04_03_210001_add_superadmin_role_to_users.php
git commit -m "feat: add superadmin value to users.role enum"
```

---

### Task 3: Tenant model, TenantScope, and TenantFactory

**Files:**
- Create: `app/Models/Tenant.php`
- Create: `app/Models/Scopes/TenantScope.php`
- Create: `database/factories/TenantFactory.php`

- [ ] **Step 1: Create `app/Models/Scopes/TenantScope.php`**

```php
<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->bound('currentTenant')) {
            $builder->where($model->getTable() . '.tenant_id', app('currentTenant')->id);
        }
    }
}
```

- [ ] **Step 2: Create `app/Models/Tenant.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'active'];

    protected $casts = ['active' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (Tenant $tenant) {
            if (empty($tenant->slug)) {
                $base = Str::slug($tenant->name) ?: 'tenant';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $tenant->slug = $slug;
            }
        });
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }
}
```

- [ ] **Step 3: Create `database/factories/TenantFactory.php`**

```php
<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        $name = fake()->company();
        return [
            'name'   => $name,
            'slug'   => Str::slug($name) . '-' . fake()->unique()->randomNumber(4),
            'active' => true,
        ];
    }
}
```

- [ ] **Step 4: Run the first three tests**

```bash
php artisan test tests/Feature/MultiTenancyTest.php
```

Expected: `test_tenants_table_exists`, `test_user_can_belong_to_tenant`, `test_client_can_belong_to_tenant` PASS. `test_superadmin_role_exists` still FAIL (User model doesn't have `tenant_id` fillable yet).

- [ ] **Step 5: Commit**

```bash
git add app/Models/Tenant.php app/Models/Scopes/TenantScope.php database/factories/TenantFactory.php
git commit -m "feat: add Tenant model, TenantScope, and TenantFactory"
```

---

### Task 4: Update User and Client models

**Files:**
- Modify: `app/Models/User.php`
- Modify: `app/Models/Client.php`
- Modify: `database/factories/UserFactory.php`
- Modify: `database/factories/ClientFactory.php`

- [ ] **Step 1: Update `app/Models/User.php`**

Replace the entire file content:

```php
<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'active', 'tenant_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin']);
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }
}
```

- [ ] **Step 2: Update `app/Models/Client.php`**

Replace the entire file:

```php
<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone_number_id', 'wa_access_token',
        'google_calendar_id', 'portal_token', 'active', 'tenant_id',
    ];

    protected $casts = [
        'active'       => 'boolean',
        'portal_token' => 'string',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function (Client $client) {
            $client->portal_token ??= (string) Str::uuid();
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function activeServices(): HasMany
    {
        return $this->hasMany(Service::class)->where('active', true);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }
}
```

- [ ] **Step 3: Update `database/factories/UserFactory.php`**

```php
<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\User;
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
            'role'              => 'agent',
            'active'            => true,
            'tenant_id'         => null,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
```

- [ ] **Step 4: Update `database/factories/ClientFactory.php`**

```php
<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'            => fake()->company(),
            'phone_number_id' => fake()->unique()->numerify('##########'),
            'wa_access_token' => fake()->sha256(),
            'google_calendar_id' => null,
            'active'          => true,
            'tenant_id'       => null,
        ];
    }
}
```

- [ ] **Step 5: Run all tests**

```bash
php artisan test tests/Feature/MultiTenancyTest.php
```

Expected: All 4 tests PASS.

- [ ] **Step 6: Run the full test suite to ensure nothing broke**

```bash
php artisan test
```

Expected: All existing tests still pass (TenantScope doesn't apply because `currentTenant` is not bound in test context).

- [ ] **Step 7: Commit**

```bash
git add app/Models/User.php app/Models/Client.php database/factories/UserFactory.php database/factories/ClientFactory.php
git commit -m "feat: add TenantScope to User and Client models, add isSuperAdmin(), update isAdmin()"
```

---

### Task 5: TenantMiddleware and SuperAdminOnly middleware

**Files:**
- Create: `app/Http/Middleware/TenantMiddleware.php`
- Create: `app/Http/Middleware/SuperAdminOnly.php`
- Modify: `app/Http/Middleware/AdminOnly.php`
- Modify: `bootstrap/app.php`

- [ ] **Step 1: Write tests for middleware behavior** (add to `MultiTenancyTest.php`)

```php
public function test_inactive_tenant_user_gets_403(): void
{
    $tenant = Tenant::factory()->create(['active' => false]);
    $user = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);

    $response = $this->actingAs($user)->get('/agenda');
    $response->assertStatus(403);
}

public function test_superadmin_can_access_without_tenant(): void
{
    $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

    $response = $this->actingAs($superadmin)->get('/agenda');
    $response->assertStatus(200);
}

public function test_non_superadmin_cannot_access_superadmin_panel(): void
{
    $tenant = Tenant::factory()->create();
    $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);

    $response = $this->actingAs($admin)->get('/superadmin/tenants');
    $response->assertStatus(403);
}

public function test_superadmin_can_access_superadmin_panel(): void
{
    $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

    $response = $this->actingAs($superadmin)->get('/superadmin/tenants');
    $response->assertStatus(200);
}
```

- [ ] **Step 2: Create `app/Http/Middleware/TenantMiddleware.php`**

```php
<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (!$user || $user->isSuperAdmin()) {
            return $next($request);
        }

        if (!$user->tenant_id) {
            abort(403, 'Sin organización asignada.');
        }

        $tenant = Tenant::withoutGlobalScopes()->find($user->tenant_id);

        if (!$tenant) {
            abort(403, 'Organización no encontrada.');
        }

        if (!$tenant->active) {
            abort(403, 'Cuenta suspendida.');
        }

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
```

- [ ] **Step 3: Create `app/Http/Middleware/SuperAdminOnly.php`**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminOnly
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!$request->user()?->isSuperAdmin()) {
            abort(403);
        }

        return $next($request);
    }
}
```

- [ ] **Step 4: Update `app/Http/Middleware/AdminOnly.php`**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!$request->user()?->isAdmin()) {
            abort(403);
        }
        return $next($request);
    }
}
```

(No functional change — `isAdmin()` already returns true for superadmin after Task 4.)

- [ ] **Step 5: Update `bootstrap/app.php`**

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'webhook/whatsapp/*',
        ]);
        $middleware->alias([
            'tenant'     => \App\Http\Middleware\TenantMiddleware::class,
            'superadmin' => \App\Http\Middleware\SuperAdminOnly::class,
            'admin-only' => \App\Http\Middleware\AdminOnly::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
```

- [ ] **Step 6: Run tests (will fail — routes not updated yet)**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_inactive_tenant_user_gets_403
```

Expected: FAIL — route `/agenda` exists but doesn't use `tenant` middleware yet.

- [ ] **Step 7: Commit**

```bash
git add app/Http/Middleware/TenantMiddleware.php app/Http/Middleware/SuperAdminOnly.php app/Http/Middleware/AdminOnly.php bootstrap/app.php
git commit -m "feat: add TenantMiddleware and SuperAdminOnly middleware, register aliases"
```

---

### Task 6: Update routes to apply tenant middleware and add superadmin route

**Files:**
- Modify: `routes/web.php`
- Create: `app/Livewire/SuperAdmin/TenantList.php` (stub — real implementation in Task 11)

- [ ] **Step 1: Update `routes/web.php`**

```php
<?php

use App\Livewire\Calendar\CalendarView;
use App\Livewire\Clients\ClientList;
use App\Livewire\Inbox\InboxPanel;
use App\Livewire\Users\UserList;
use Illuminate\Support\Facades\Route;

Route::prefix('webhook/whatsapp/{client}')
    ->name('webhook.whatsapp.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\WhatsAppWebhookController::class, 'verify'])
            ->name('verify');
        Route::post('/', [\App\Http\Controllers\WhatsAppWebhookController::class, 'receive'])
            ->name('receive');
    });

Route::get('/portal/{token}', [App\Http\Controllers\ClientPortalController::class, 'show'])
    ->name('portal.agenda');

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'tenant'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth', 'tenant'])
    ->name('profile');

Route::middleware(['auth', 'tenant'])->group(function () {
    Route::get('/bandeja', InboxPanel::class)->name('inbox');
    Route::get('/agenda', CalendarView::class)->name('calendar');
});

Route::middleware(['auth', 'tenant', 'admin-only'])->group(function () {
    Route::view('/configuracion', 'settings')->name('settings');
    Route::get('/negocios', ClientList::class)->name('clients.index');
    Route::get('/negocios/{client}/servicios', function (App\Models\Client $client) {
        return view('clients.show', ['client' => $client]);
    })->name('clients.services');
    Route::get('/usuarios', UserList::class)->name('users.index');
});

Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/tenants', \App\Livewire\SuperAdmin\TenantList::class)->name('tenants');
});

require __DIR__.'/auth.php';
```

- [ ] **Step 2: Create stub `app/Livewire/SuperAdmin/TenantList.php`** (so routes can resolve)

```php
<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;

class TenantList extends Component
{
    public function render()
    {
        return view('livewire.super-admin.tenant-list');
    }
}
```

- [ ] **Step 3: Create stub view `resources/views/livewire/super-admin/tenant-list.blade.php`**

```html
<div>
    <h1 class="text-xl font-bold">Tenants</h1>
    <p class="text-gray-500 mt-2">Panel de superadmin — próximamente</p>
</div>
```

- [ ] **Step 4: Run the middleware tests**

```bash
php artisan test tests/Feature/MultiTenancyTest.php
```

Expected: All 8 tests PASS.

- [ ] **Step 5: Run full test suite**

```bash
php artisan test
```

Expected: All tests pass. If any existing test fails because it uses `actingAs` on a user without a tenant and hits a tenanted route, update that test to add a tenant or use a superadmin user.

- [ ] **Step 6: Commit**

```bash
git add routes/web.php app/Livewire/SuperAdmin/TenantList.php resources/views/livewire/super-admin/tenant-list.blade.php
git commit -m "feat: apply tenant middleware to all auth routes, add superadmin route group"
```

---

### Task 7: Update AppServiceProvider gates

**Files:**
- Modify: `app/Providers/AppServiceProvider.php`

- [ ] **Step 1: Write test** (add to `MultiTenancyTest.php`)

```php
public function test_superadmin_passes_manage_clients_gate(): void
{
    $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);
    $client = \App\Models\Client::factory()->create();

    $this->assertTrue($superadmin->can('manage-clients'));
    $this->assertTrue($superadmin->can('access-client', $client));
}
```

- [ ] **Step 2: Run test to verify it fails**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_superadmin_passes_manage_clients_gate
```

Expected: FAIL — superadmin doesn't pass `manage-clients` gate yet.

- [ ] **Step 3: Update `app/Providers/AppServiceProvider.php`**

```php
<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::define('manage-clients', fn(User $user) => $user->isAdmin());

        Gate::define('manage-users', fn(User $user) => $user->isAdmin());

        Gate::define('access-client', function (User $user, Client $client) {
            if ($user->isAdmin()) return true;
            return $user->clients()->where('clients.id', $client->id)->exists();
        });
    }
}
```

Note: `isAdmin()` already returns true for both `admin` and `superadmin` roles (updated in Task 4), so no further changes are needed here.

- [ ] **Step 4: Run test to verify it passes**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_superadmin_passes_manage_clients_gate
```

Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Providers/AppServiceProvider.php
git commit -m "feat: gates already support superadmin via isAdmin() update"
```

---

### Task 8: Update DatabaseSeeder with tenant

**Files:**
- Modify: `database/seeders/DatabaseSeeder.php`

- [ ] **Step 1: Update `database/seeders/DatabaseSeeder.php`**

Add tenant creation at the top of `run()`, before creating users and clients. Replace the entire file:

```php
<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Service;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Tenant demo
        $tenant = Tenant::create([
            'name'   => 'Demo Organización',
            'slug'   => 'demo',
            'active' => true,
        ]);

        // Superadmin (no tenant)
        User::factory()->create([
            'name'      => 'Super Admin',
            'email'     => 'superadmin@admin.com',
            'password'  => bcrypt('admin123'),
            'role'      => 'superadmin',
            'active'    => true,
            'tenant_id' => null,
        ]);

        // Admin del tenant
        $admin = User::factory()->create([
            'name'      => 'Admin',
            'email'     => 'admin@admin.com',
            'password'  => bcrypt('admin123'),
            'role'      => 'admin',
            'active'    => true,
            'tenant_id' => $tenant->id,
        ]);

        // Agente
        $agent = User::factory()->create([
            'name'      => 'Carlos Agente',
            'email'     => 'agente@admin.com',
            'password'  => bcrypt('admin123'),
            'role'      => 'agent',
            'active'    => true,
            'tenant_id' => $tenant->id,
        ]);

        // Negocio 1: Barbería
        $barberia = Client::factory()->create([
            'name'            => 'Barbería Don Luis',
            'phone_number_id' => '123456789012345',
            'wa_access_token' => 'EAADemo1TokenBarberia',
            'portal_token'    => \Illuminate\Support\Str::uuid(),
            'active'          => true,
            'tenant_id'       => $tenant->id,
        ]);

        Service::factory()->createMany([
            ['client_id' => $barberia->id, 'name' => 'Corte de cabello',  'duration_minutes' => 30, 'active' => true],
            ['client_id' => $barberia->id, 'name' => 'Corte + barba',     'duration_minutes' => 45, 'active' => true],
            ['client_id' => $barberia->id, 'name' => 'Afeitado clásico',  'duration_minutes' => 30, 'active' => true],
            ['client_id' => $barberia->id, 'name' => 'Coloración',        'duration_minutes' => 90, 'active' => true],
        ]);

        // Negocio 2: Salón
        $salon = Client::factory()->create([
            'name'            => 'Salón Belleza Total',
            'phone_number_id' => '987654321098765',
            'wa_access_token' => 'EAADemo2TokenSalon',
            'portal_token'    => \Illuminate\Support\Str::uuid(),
            'active'          => true,
            'tenant_id'       => $tenant->id,
        ]);

        Service::factory()->createMany([
            ['client_id' => $salon->id, 'name' => 'Manicure',        'duration_minutes' => 45,  'active' => true],
            ['client_id' => $salon->id, 'name' => 'Pedicure',        'duration_minutes' => 60,  'active' => true],
            ['client_id' => $salon->id, 'name' => 'Tinte',           'duration_minutes' => 120, 'active' => true],
            ['client_id' => $salon->id, 'name' => 'Corte femenino',  'duration_minutes' => 45,  'active' => true],
            ['client_id' => $salon->id, 'name' => 'Peinado',         'duration_minutes' => 60,  'active' => true],
        ]);

        // Asignar agente a ambos negocios
        $agent->clients()->attach([$barberia->id, $salon->id]);

        // Conversaciones barbería
        $contactosBarberia = [
            ['name' => 'Juan Pérez',    'phone' => '+573001234567'],
            ['name' => 'Andrés García', 'phone' => '+573009876543'],
            ['name' => 'Miguel Torres', 'phone' => '+573005554433'],
        ];

        $mensajesBarberia = [
            ['Hola! quiero agendar una cita',             'outbound', 'Claro! ¿Para qué servicio?'],
            ['Necesito un corte urgente para mañana',     'outbound', 'Tenemos disponibilidad a las 3pm, ¿te queda bien?'],
            ['¿Cuál es el precio del corte + barba?',     'outbound', 'El combo corte + barba está en $25.000'],
        ];

        foreach ($contactosBarberia as $i => $datos) {
            $contact = Contact::create([
                'client_id'   => $barberia->id,
                'phone'       => $datos['phone'],
                'name'        => $datos['name'],
                'last_seen_at' => now()->subMinutes(rand(5, 120)),
            ]);

            $lastMsg = $mensajesBarberia[$i];
            $conv = Conversation::create([
                'client_id'        => $barberia->id,
                'contact_id'       => $contact->id,
                'status'           => $i === 2 ? 'resolved' : 'open',
                'unread_count'     => $i === 0 ? 2 : 0,
                'last_message_at'  => now()->subMinutes(rand(2, 60)),
                'last_message_body' => $lastMsg[2],
            ]);

            Message::create(['conversation_id' => $conv->id, 'direction' => 'inbound',  'body' => $lastMsg[0], 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
            Message::create(['conversation_id' => $conv->id, 'direction' => $lastMsg[1], 'body' => '¿Para qué servicio?', 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
            Message::create(['conversation_id' => $conv->id, 'direction' => 'outbound', 'body' => $lastMsg[2], 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
        }

        // Conversaciones salón
        $contactosSalon = [
            ['name' => 'Laura Martínez',  'phone' => '+573012345678'],
            ['name' => 'Sofía Rodríguez', 'phone' => '+573018765432'],
        ];

        $mensajesSalon = [
            ['Buenas! ¿tienen disponibilidad para manicure hoy?', 'outbound', 'Sí tenemos a las 4pm y 5:30pm 💅'],
            ['Quiero hacerme el tinte, ¿cuánto tiempo toma?',    'outbound', 'El tinte toma aprox 2 horas, incluye lavado y secado'],
        ];

        foreach ($contactosSalon as $i => $datos) {
            $contact = Contact::create([
                'client_id'    => $salon->id,
                'phone'        => $datos['phone'],
                'name'         => $datos['name'],
                'last_seen_at' => now()->subMinutes(rand(5, 60)),
            ]);

            $lastMsg = $mensajesSalon[$i];
            $conv = Conversation::create([
                'client_id'        => $salon->id,
                'contact_id'       => $contact->id,
                'status'           => 'open',
                'unread_count'     => $i === 0 ? 1 : 0,
                'last_message_at'  => now()->subMinutes(rand(2, 30)),
                'last_message_body' => $lastMsg[2],
            ]);

            Message::create(['conversation_id' => $conv->id, 'direction' => 'inbound',  'body' => $lastMsg[0], 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
            Message::create(['conversation_id' => $conv->id, 'direction' => 'outbound', 'body' => $lastMsg[2], 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
        }
    }
}
```

- [ ] **Step 2: Run seeder on a fresh DB to verify**

```bash
php artisan migrate:fresh --seed
```

Expected: No errors. `superadmin@admin.com` user exists with `tenant_id = null`. `admin@admin.com` and `agente@admin.com` have `tenant_id = 1`.

- [ ] **Step 3: Commit**

```bash
git add database/seeders/DatabaseSeeder.php
git commit -m "feat: update DatabaseSeeder to create demo tenant and assign to users and clients"
```

---

### Task 9: Update UserList and ClientList to pass tenant_id

**Files:**
- Modify: `app/Livewire/Users/UserList.php`
- Modify: `app/Livewire/Clients/ClientList.php` (read the current file first)

- [ ] **Step 1: Write test** (add to `MultiTenancyTest.php`)

```php
public function test_admin_creates_user_in_their_own_tenant(): void
{
    $tenant = Tenant::factory()->create();
    $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
    app()->instance('currentTenant', $tenant);

    \Livewire\Livewire::actingAs($admin)
        ->test(\App\Livewire\Users\UserList::class)
        ->call('openCreate')
        ->set('name', 'Nuevo Agente')
        ->set('email', 'nuevo@test.com')
        ->set('password', 'password123')
        ->set('role', 'agent')
        ->call('save');

    $newUser = User::withoutGlobalScopes()->where('email', 'nuevo@test.com')->first();
    $this->assertNotNull($newUser);
    $this->assertEquals($tenant->id, $newUser->tenant_id);
}
```

- [ ] **Step 2: Run test to verify it fails**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_admin_creates_user_in_their_own_tenant
```

Expected: FAIL — new user has `tenant_id = null`.

- [ ] **Step 3: Update `app/Livewire/Users/UserList.php`** — add `tenant_id` to user creation

In the `save()` method, in the `else` branch where a new user is created, add `'tenant_id' => auth()->user()->tenant_id`:

```php
} else {
    $user = User::create([
        'name'      => $validated['name'],
        'email'     => $validated['email'],
        'password'  => Hash::make($validated['password']),
        'role'      => $validated['role'],
        'tenant_id' => auth()->user()->tenant_id,
    ]);
}
```

Also update the `render()` method to use `User::withoutGlobalScopes()` only for superadmin, or just rely on the global scope (which is the correct behavior — each admin sees only their tenant's users):

The current `render()` is:
```php
'users' => User::whereIn('role', ['admin', 'agent'])->with('clients')->orderBy('name')->get(),
```

This is already correct — the TenantScope will auto-filter by the current tenant. No change needed to the query.

- [ ] **Step 4: Read the current `app/Livewire/Clients/ClientList.php`** to find where clients are created

The `ClientList` Livewire component delegates creation to a separate form component. Check if there's a `ClientForm` component:

```bash
ls app/Livewire/Clients/
```

- [ ] **Step 5: Find the client creation code and add `tenant_id`**

If there's a `ClientForm.php`, open it and find the `save()` method. Add `'tenant_id' => auth()->user()->tenant_id` to the `Client::create()` call.

If creation is directly in `ClientList.php`, add it there.

Read the file: `app/Livewire/Clients/ClientForm.php` or wherever `Client::create()` is called.

- [ ] **Step 6: Run the test**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_admin_creates_user_in_their_own_tenant
```

Expected: PASS.

- [ ] **Step 7: Run full test suite**

```bash
php artisan test
```

Expected: All tests pass.

- [ ] **Step 8: Commit**

```bash
git add app/Livewire/Users/UserList.php app/Livewire/Clients/
git commit -m "feat: pass tenant_id when creating users and clients from Livewire components"
```

---

### Task 10: Update Register page — add org name, create tenant in transaction

**Files:**
- Modify: `resources/views/livewire/pages/auth/register.blade.php`

- [ ] **Step 1: Write test** (add to `MultiTenancyTest.php`)

```php
public function test_registration_creates_tenant_and_admin_user(): void
{
    \Livewire\Livewire::test('pages.auth.register')
        ->set('organizationName', 'Nueva Empresa')
        ->set('name', 'María López')
        ->set('email', 'maria@nuevaempresa.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register');

    $tenant = Tenant::where('name', 'Nueva Empresa')->first();
    $this->assertNotNull($tenant);

    $user = User::withoutGlobalScopes()->where('email', 'maria@nuevaempresa.com')->first();
    $this->assertNotNull($user);
    $this->assertEquals('admin', $user->role);
    $this->assertEquals($tenant->id, $user->tenant_id);
}
```

- [ ] **Step 2: Run test to verify it fails**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_registration_creates_tenant_and_admin_user
```

Expected: FAIL — no `organizationName` property on the register component.

- [ ] **Step 3: Replace `resources/views/livewire/pages/auth/register.blade.php`**

```php
<?php

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $organizationName = '';
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $this->validate([
            'organizationName' => ['required', 'string', 'max:255'],
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'         => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = DB::transaction(function () {
            $tenant = Tenant::create(['name' => $this->organizationName]);

            return User::create([
                'name'      => $this->name,
                'email'     => $this->email,
                'password'  => Hash::make($this->password),
                'role'      => 'admin',
                'tenant_id' => $tenant->id,
                'active'    => true,
            ]);
        });

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Crear cuenta</h2>
        <p class="text-sm text-gray-500 mt-1">Registra tu organización y comienza a usar el sistema</p>
    </div>

    <form wire:submit="register" class="space-y-5">

        {{-- Nombre organización --}}
        <div>
            <label for="organizationName" class="block text-sm font-medium text-gray-700 mb-1.5">
                Nombre de la organización
            </label>
            <input wire:model="organizationName" id="organizationName" type="text"
                required autofocus autocomplete="organization"
                placeholder="Ej: Salón Belleza Total"
                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
            @error('organizationName')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tu nombre --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Tu nombre</label>
            <input wire:model="name" id="name" type="text"
                required autocomplete="name"
                placeholder="Nombre completo"
                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                Correo electrónico
            </label>
            <input wire:model="email" id="email" type="email"
                required autocomplete="username"
                placeholder="tu@email.com"
                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Contraseña --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Contraseña</label>
            <input wire:model="password" id="password" type="password"
                required autocomplete="new-password"
                placeholder="Mínimo 8 caracteres"
                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirmar contraseña --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">
                Confirmar contraseña
            </label>
            <input wire:model="password_confirmation" id="password_confirmation" type="password"
                required autocomplete="new-password"
                placeholder="Repite tu contraseña"
                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
        </div>

        <button type="submit"
            class="w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold py-2.5 px-4 rounded-lg transition focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-60"
            wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="register">Crear cuenta</span>
            <span wire:loading wire:target="register" class="flex items-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Creando cuenta...
            </span>
        </button>

        <p class="text-center text-sm text-gray-500">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}" wire:navigate class="text-green-600 hover:text-green-700 font-medium">Ingresar</a>
        </p>

    </form>
</div>
```

- [ ] **Step 4: Run the registration test**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_registration_creates_tenant_and_admin_user
```

Expected: PASS.

- [ ] **Step 5: Run full test suite**

```bash
php artisan test
```

Expected: All tests pass.

- [ ] **Step 6: Commit**

```bash
git add resources/views/livewire/pages/auth/register.blade.php
git commit -m "feat: update register page to create tenant + admin user in transaction"
```

---

### Task 11: Superadmin TenantList panel

**Files:**
- Modify: `app/Livewire/SuperAdmin/TenantList.php`
- Modify: `resources/views/livewire/super-admin/tenant-list.blade.php`

- [ ] **Step 1: Write test** (add to `MultiTenancyTest.php`)

```php
public function test_superadmin_sees_all_tenants_in_panel(): void
{
    $t1 = Tenant::factory()->create(['name' => 'Empresa Alfa']);
    $t2 = Tenant::factory()->create(['name' => 'Empresa Beta']);
    $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

    \Livewire\Livewire::actingAs($superadmin)
        ->test(\App\Livewire\SuperAdmin\TenantList::class)
        ->assertSee('Empresa Alfa')
        ->assertSee('Empresa Beta');
}

public function test_superadmin_can_toggle_tenant_active(): void
{
    $tenant = Tenant::factory()->create(['active' => true]);
    $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

    \Livewire\Livewire::actingAs($superadmin)
        ->test(\App\Livewire\SuperAdmin\TenantList::class)
        ->call('toggleActive', $tenant->id);

    $this->assertFalse($tenant->fresh()->active);
}

public function test_superadmin_can_create_tenant_with_admin_user(): void
{
    $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

    \Livewire\Livewire::actingAs($superadmin)
        ->test(\App\Livewire\SuperAdmin\TenantList::class)
        ->set('newOrgName', 'Nueva Org')
        ->set('newAdminName', 'José García')
        ->set('newAdminEmail', 'jose@nuevaorg.com')
        ->call('createTenant');

    $this->assertDatabaseHas('tenants', ['name' => 'Nueva Org']);
    $user = User::withoutGlobalScopes()->where('email', 'jose@nuevaorg.com')->first();
    $this->assertNotNull($user);
    $this->assertEquals('admin', $user->role);
}
```

- [ ] **Step 2: Run tests to verify they fail**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_superadmin_sees_all_tenants_in_panel
```

Expected: FAIL — TenantList renders stub view with no tenants.

- [ ] **Step 3: Replace `app/Livewire/SuperAdmin/TenantList.php`**

```php
<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class TenantList extends Component
{
    use WithPagination;

    public bool $showCreate = false;
    public string $newOrgName = '';
    public string $newAdminName = '';
    public string $newAdminEmail = '';
    public ?string $createdPassword = null;

    public function toggleActive(int $id): void
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->update(['active' => !$tenant->active]);
    }

    public function openCreate(): void
    {
        $this->reset(['newOrgName', 'newAdminName', 'newAdminEmail', 'createdPassword']);
        $this->showCreate = true;
    }

    public function createTenant(): void
    {
        $this->validate([
            'newOrgName'    => 'required|string|max:255',
            'newAdminName'  => 'required|string|max:255',
            'newAdminEmail' => 'required|email|unique:users,email',
        ], [
            'newOrgName.required'    => 'El nombre de la organización es requerido.',
            'newAdminName.required'  => 'El nombre del administrador es requerido.',
            'newAdminEmail.required' => 'El correo es requerido.',
            'newAdminEmail.unique'   => 'Este correo ya está registrado.',
        ]);

        $password = \Illuminate\Support\Str::random(12);

        $tenant = Tenant::create(['name' => $this->newOrgName]);

        User::create([
            'name'      => $this->newAdminName,
            'email'     => $this->newAdminEmail,
            'password'  => Hash::make($password),
            'role'      => 'admin',
            'tenant_id' => $tenant->id,
            'active'    => true,
        ]);

        $this->createdPassword = $password;
        $this->reset(['newOrgName', 'newAdminName', 'newAdminEmail']);
    }

    public function render()
    {
        $tenants = Tenant::withCount([
            'users as users_count' => fn ($q) => $q->whereIn('role', ['admin', 'agent']),
            'clients as clients_count',
        ])->orderBy('name')->paginate(20);

        return view('livewire.super-admin.tenant-list', ['tenants' => $tenants])
            ->layout('components.layouts.app');
    }
}
```

- [ ] **Step 4: Replace `resources/views/livewire/super-admin/tenant-list.blade.php`**

```html
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Organizaciones</h1>
            <p class="text-sm text-gray-500 mt-0.5">Panel de superadmin</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva organización
        </button>
    </div>

    {{-- Tabla --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Organización</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Creada</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Usuarios</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Negocios</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($tenants as $tenant)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $tenant->name }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $tenant->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-center text-gray-700">{{ $tenant->users_count }}</td>
                    <td class="px-4 py-3 text-center text-gray-700">{{ $tenant->clients_count }}</td>
                    <td class="px-4 py-3 text-center">
                        <button wire:click="toggleActive({{ $tenant->id }})"
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition
                                {{ $tenant->active
                                    ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                    : 'bg-red-100 text-red-600 hover:bg-red-200' }}">
                            {{ $tenant->active ? 'Activo' : 'Suspendido' }}
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($tenants->isEmpty())
            <div class="py-12 text-center text-gray-400 text-sm">No hay organizaciones registradas.</div>
        @endif
    </div>

    {{ $tenants->links() }}

    {{-- Modal crear tenant --}}
    @if($showCreate)
    <div class="fixed inset-0 bg-black/40 z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md z-50">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-900">Nueva organización</h3>
                <button wire:click="$set('showCreate', false)" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @if($createdPassword)
            <div class="px-6 py-4 bg-green-50 border-b border-green-200">
                <p class="text-sm font-semibold text-green-800 mb-1">¡Organización creada!</p>
                <p class="text-sm text-green-700">Contraseña temporal del administrador:</p>
                <code class="block mt-1 bg-white border border-green-300 rounded px-3 py-2 text-sm font-mono text-green-900 select-all">{{ $createdPassword }}</code>
                <p class="text-xs text-green-600 mt-1">Copia esta contraseña — no se mostrará de nuevo.</p>
                <button wire:click="$set('showCreate', false)" class="mt-3 w-full bg-green-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-green-700 transition">
                    Listo
                </button>
            </div>
            @else
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre de la organización</label>
                    <input wire:model="newOrgName" type="text" placeholder="Ej: Barbería Don Luis"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('newOrgName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre del administrador</label>
                    <input wire:model="newAdminName" type="text" placeholder="Nombre completo"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('newAdminName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Correo del administrador</label>
                    <input wire:model="newAdminEmail" type="email" placeholder="admin@empresa.com"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('newAdminEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 px-6 py-4 border-t">
                <button type="button" wire:click="$set('showCreate', false)"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="button" wire:click="createTenant"
                    class="px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm font-semibold transition">
                    Crear organización
                </button>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
```

- [ ] **Step 5: Run the superadmin tests**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_superadmin_sees_all_tenants_in_panel
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_superadmin_can_toggle_tenant_active
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_superadmin_can_create_tenant_with_admin_user
```

Expected: All 3 PASS.

- [ ] **Step 6: Run full test suite**

```bash
php artisan test
```

Expected: All tests pass.

- [ ] **Step 7: Commit**

```bash
git add app/Livewire/SuperAdmin/TenantList.php resources/views/livewire/super-admin/tenant-list.blade.php
git commit -m "feat: implement superadmin TenantList panel with create and toggle active"
```

---

### Task 12: Tenant isolation test + make clients tenant_id not nullable

**Files:**
- Create: `database/migrations/2026_04_03_210002_make_clients_tenant_id_required.php`
- Modify: `tests/Feature/MultiTenancyTest.php`

- [ ] **Step 1: Write tenant isolation test** (add to `MultiTenancyTest.php`)

```php
public function test_tenant_a_cannot_see_tenant_b_clients(): void
{
    $tenantA = Tenant::factory()->create();
    $tenantB = Tenant::factory()->create();

    $clientA = Client::factory()->create(['tenant_id' => $tenantA->id]);
    $clientB = Client::factory()->create(['tenant_id' => $tenantB->id]);

    // Simulate tenant A context
    app()->instance('currentTenant', $tenantA);

    $visible = Client::all()->pluck('id');

    $this->assertContains($clientA->id, $visible->toArray());
    $this->assertNotContains($clientB->id, $visible->toArray());
}

public function test_tenant_a_cannot_see_tenant_b_users(): void
{
    $tenantA = Tenant::factory()->create();
    $tenantB = Tenant::factory()->create();

    $userA = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenantA->id]);
    $userB = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenantB->id]);

    app()->instance('currentTenant', $tenantA);

    $visible = User::all()->pluck('id');

    $this->assertContains($userA->id, $visible->toArray());
    $this->assertNotContains($userB->id, $visible->toArray());
}
```

- [ ] **Step 2: Run tests to verify they pass**

```bash
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_tenant_a_cannot_see_tenant_b_clients
php artisan test tests/Feature/MultiTenancyTest.php --filter=test_tenant_a_cannot_see_tenant_b_users
```

Expected: Both PASS (TenantScope already applied in Tasks 4+).

- [ ] **Step 3: Create migration to make clients.tenant_id NOT NULL**

```php
<?php
// database/migrations/2026_04_03_210002_make_clients_tenant_id_required.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->change();
        });
    }
};
```

- [ ] **Step 4: Run migration**

```bash
php artisan migrate
```

Expected: migrated successfully.

- [ ] **Step 5: Run full test suite one final time**

```bash
php artisan test
```

Expected: All tests pass.

- [ ] **Step 6: Final commit**

```bash
git add database/migrations/2026_04_03_210002_make_clients_tenant_id_required.php tests/Feature/MultiTenancyTest.php
git commit -m "feat: add tenant isolation tests, make clients.tenant_id NOT NULL"
```

---

## Self-Review

**Spec coverage:**
- ✅ `tenants` table with name, slug, active — Task 1
- ✅ `tenant_id` on users (nullable for superadmin) — Task 1
- ✅ `tenant_id` on clients (not nullable after migration) — Tasks 1 + 12
- ✅ TenantScope global scope on User and Client — Tasks 3 + 4
- ✅ TenantMiddleware — resolves tenant, enforces active check, skips superadmin — Task 5
- ✅ Three roles: superadmin, admin, agent — Tasks 2 + 4
- ✅ isAdmin() returns true for superadmin — Task 4
- ✅ isSuperAdmin() method — Task 4
- ✅ Gates work for superadmin — Task 7
- ✅ SuperAdminOnly middleware — Task 5
- ✅ Middleware aliases registered — Task 5
- ✅ Routes: tenant middleware on all auth routes — Task 6
- ✅ Routes: /superadmin/tenants — Task 6
- ✅ UserFactory and ClientFactory updated — Task 4
- ✅ DatabaseSeeder creates tenant, assigns to all seeded users/clients — Task 8
- ✅ UserList passes tenant_id when creating users — Task 9
- ✅ ClientList passes tenant_id when creating clients — Task 9
- ✅ Register page creates tenant + admin in transaction — Task 10
- ✅ Superadmin panel: list tenants, toggle active, create tenant — Task 11
- ✅ Slug uniqueness (handled in Tenant::booted()) — Task 3
- ✅ Backfill existing data to default tenant — Task 1
- ✅ Tenant isolation tests — Task 12

**Type consistency:** All references to `Tenant`, `TenantScope`, `isSuperAdmin()`, `app('currentTenant')` are consistent across all tasks.
