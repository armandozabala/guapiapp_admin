# Negocios Menu Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Reorganize the business management section into a top-nav dropdown with three dedicated pages: Negocios (with Sucursales tab in modal), Profesionales, and Servicios (with category accordion).

**Architecture:** New Livewire components for ProfessionalList and ServiceCategoryList replace the monolithic `clients/show.blade.php`. The navigation gains an Alpine.js dropdown. A new `ServiceCategory` model with its migration introduces per-business service categories. The existing `BranchList` and `ClientForm` components are embedded/reused.

**Tech Stack:** Laravel 11, Livewire 3, Alpine.js, Tailwind CSS, MySQL

---

## File Map

**New files:**
| File | Purpose |
|------|---------|
| `database/migrations/2026_04_14_100001_create_service_categories_table.php` | service_categories table |
| `database/migrations/2026_04_14_100002_add_service_category_id_to_services_table.php` | FK column on services |
| `app/Models/ServiceCategory.php` | ServiceCategory model |
| `app/Livewire/Professionals/ProfessionalList.php` | Global staff management component |
| `resources/views/livewire/professionals/professional-list.blade.php` | Professionals page view |
| `app/Livewire/Services/ServiceCategoryList.php` | Services with category accordion |
| `resources/views/livewire/services/service-category-list.blade.php` | Services page view |

**Modified files:**
| File | Change |
|------|--------|
| `app/Models/Service.php` | Add `service_category_id` to fillable + `category()` relationship |
| `routes/web.php` | Add `/profesionales`, `/servicios`; remove `/negocios/{client}/servicios` |
| `resources/views/livewire/layout/navigation.blade.php` | Replace "Negocios" link with dropdown |
| `resources/views/components/layouts/app.blade.php` | Add mobile nav items for Profesionales/Servicios |
| `app/Livewire/Clients/ClientList.php` | Add `activeModalTab` property |
| `resources/views/livewire/clients/client-list.blade.php` | Add tabs to modal; remove "Servicios" link |

---

## Task 1: Database migrations + ServiceCategory model

**Files:**
- Create: `database/migrations/2026_04_14_100001_create_service_categories_table.php`
- Create: `database/migrations/2026_04_14_100002_add_service_category_id_to_services_table.php`
- Create: `app/Models/ServiceCategory.php`
- Modify: `app/Models/Service.php`

- [ ] **Step 1: Create service_categories migration**

```php
<?php
// database/migrations/2026_04_14_100001_create_service_categories_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('emoji', 10)->nullable();
            $table->string('color', 7)->nullable()->default('#6366f1');
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_categories');
    }
};
```

- [ ] **Step 2: Create add_service_category_id migration**

```php
<?php
// database/migrations/2026_04_14_100002_add_service_category_id_to_services_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('service_category_id')
                ->nullable()
                ->after('branch_id')
                ->constrained('service_categories')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['service_category_id']);
            $table->dropColumn('service_category_id');
        });
    }
};
```

- [ ] **Step 3: Run migrations**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin && php artisan migrate
```

Expected: 2 new migrations run with DONE status.

- [ ] **Step 4: Create ServiceCategory model**

```php
<?php
// app/Models/ServiceCategory.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    protected $fillable = ['client_id', 'name', 'emoji', 'color', 'active', 'order'];

    protected $casts = [
        'active' => 'boolean',
        'order'  => 'integer',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
```

- [ ] **Step 5: Update Service model — add category relationship**

In `app/Models/Service.php`:
- Add `'service_category_id'` to `$fillable`
- Add `category()` relationship

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'branch_id', 'service_category_id',
        'name', 'duration_minutes', 'price', 'active',
    ];

    protected $casts = [
        'active'              => 'boolean',
        'duration_minutes'    => 'integer',
        'price'               => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function staffMembers(): BelongsToMany
    {
        return $this->belongsToMany(StaffMember::class);
    }

    public function getDurationLabelAttribute(): string
    {
        if ($this->duration_minutes < 60) {
            return $this->duration_minutes . ' min';
        }
        $hours = intdiv($this->duration_minutes, 60);
        $mins  = $this->duration_minutes % 60;
        return $mins > 0 ? "{$hours}h {$mins}min" : "{$hours}h";
    }
}
```

- [ ] **Step 6: Verify with tinker**

```bash
php artisan tinker --execute="echo \App\Models\ServiceCategory::count() . ' categories, ' . \App\Models\Service::whereNotNull('service_category_id')->count() . ' services with category';"
```

Expected: `0 categories, 0 services with category`

- [ ] **Step 7: Commit**

```bash
git add database/migrations/2026_04_14_100001_create_service_categories_table.php \
        database/migrations/2026_04_14_100002_add_service_category_id_to_services_table.php \
        app/Models/ServiceCategory.php \
        app/Models/Service.php
git commit -m "feat: add ServiceCategory model and migration, add category FK to services"
```

---

## Task 2: Navigation dropdown

**Files:**
- Modify: `resources/views/livewire/layout/navigation.blade.php`

- [ ] **Step 1: Replace the "Negocios" link with a dropdown in the admin nav section**

In `resources/views/livewire/layout/navigation.blade.php`, find the `@else` block (non-superadmin nav, around line 83) and replace the "Negocios" link with an Alpine.js dropdown. The outer `<header>` already has `x-data="{ userOpen: false }"` — add `negociosOpen: false` to it.

**Change the `x-data` on the `<header>` tag:**

```blade
<header class="hidden md:flex items-center bg-gray-900 h-14 shrink-0 z-30 px-4 gap-0"
        x-data="{ userOpen: false, negociosOpen: false }"
        @click.outside="userOpen = false; negociosOpen = false">
```

**Replace the "Negocios" `<a>` link inside the `@else` block with this dropdown:**

```blade
{{-- Dropdown Negocios --}}
@if(auth()->user()->hasPermission('manage_businesses') || auth()->user()->hasPermission('manage_employees') || auth()->user()->hasPermission('manage_services'))
<div class="relative flex items-stretch h-full" x-data>
    <button
        @click="negociosOpen = !negociosOpen"
        class="{{ $lnk }} {{ request()->routeIs('clients.*') || request()->routeIs('professionals.*') || request()->routeIs('services.*') ? $on : $off }}">
        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
        Negocios
        <svg class="w-3 h-3 opacity-60 transition-transform duration-150 shrink-0" :class="negociosOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="negociosOpen"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 scale-95"
         @click.outside="negociosOpen = false"
         class="absolute left-0 top-[calc(100%+1px)] w-56 bg-white rounded-xl shadow-xl shadow-black/10 z-50 border border-gray-200 py-1.5 overflow-hidden">

        @if(auth()->user()->hasPermission('manage_businesses'))
        <a href="{{ route('clients.index') }}" wire:navigate @click="negociosOpen = false"
           class="flex items-start gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors group">
            <span class="text-lg mt-0.5">🏢</span>
            <div>
                <div class="text-sm font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors">Negocios</div>
                <div class="text-xs text-gray-400 mt-0.5">Info y sucursales</div>
            </div>
        </a>
        @endif

        @if(auth()->user()->hasPermission('manage_employees'))
        <a href="{{ route('professionals.index') }}" wire:navigate @click="negociosOpen = false"
           class="flex items-start gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors group">
            <span class="text-lg mt-0.5">👤</span>
            <div>
                <div class="text-sm font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors">Profesionales</div>
                <div class="text-xs text-gray-400 mt-0.5">Gestionar equipo</div>
            </div>
        </a>
        @endif

        @if(auth()->user()->hasPermission('manage_services'))
        <a href="{{ route('services.index') }}" wire:navigate @click="negociosOpen = false"
           class="flex items-start gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors group">
            <span class="text-lg mt-0.5">✂️</span>
            <div>
                <div class="text-sm font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors">Servicios</div>
                <div class="text-xs text-gray-400 mt-0.5">Catálogo y categorías</div>
            </div>
        </a>
        @endif
    </div>
</div>
@endif
```

Also update the user role badge on line ~166 (currently shows "Agente" for non-admin non-superadmin users) — change to use the actual role name:

```blade
{{-- Before: --}}
{{ $isSuperAdmin ? 'Super Admin' : (auth()->user()->isAdmin() ? 'Admin' : 'Agente') }}

{{-- After: --}}
{{ $isSuperAdmin ? 'Super Admin' : (auth()->user()->isAdmin() ? 'Admin' : (auth()->user()->assignedRole?->name ?? 'Usuario')) }}
```

Apply the same fix to the duplicate occurrence of this text in the dropdown user card (around line 203).

- [ ] **Step 2: Run the app and verify the dropdown appears**

```bash
php artisan test 2>&1 | tail -3
```

Expected: same test count as before (no regressions from nav change).

- [ ] **Step 3: Commit**

```bash
git add resources/views/livewire/layout/navigation.blade.php
git commit -m "feat: add Negocios dropdown to top nav with Profesionales and Servicios items"
```

---

## Task 3: Add Sucursales tab to ClientList modal

**Files:**
- Modify: `app/Livewire/Clients/ClientList.php`
- Modify: `resources/views/livewire/clients/client-list.blade.php`

- [ ] **Step 1: Add `activeModalTab` to ClientList.php**

In `app/Livewire/Clients/ClientList.php`, add a public property and reset it when the form opens/closes:

```php
<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ClientList extends Component
{
    use WithPagination;

    public bool $showForm      = false;
    public ?int $editingId     = null;
    public bool $showConfirm   = false;
    public ?int $confirmId     = null;
    public string $activeModalTab = 'info'; // 'info' | 'branches'

    public function openCreate(): void
    {
        $this->authorize('manage-clients');
        $this->editingId      = null;
        $this->activeModalTab = 'info';
        $this->showForm       = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-clients');
        $this->editingId      = $id;
        $this->activeModalTab = 'info';
        $this->showForm       = true;
    }

    public function setModalTab(string $tab): void
    {
        $this->activeModalTab = $tab;
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-clients');
        $client = Client::findOrFail($id);
        $client->update(['active' => !$client->active]);
    }

    public function askDelete(int $id): void
    {
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-clients');
        if ($this->confirmId) {
            Client::findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId   = null;
        }
    }

    #[On('client-saved')]
    public function onClientSaved(string $message = ''): void
    {
        $this->closeForm();
        if ($message) {
            $this->dispatch('toast', message: $message);
        }
    }

    #[On('client-cancelled')]
    public function onClientCancelled(): void
    {
        $this->closeForm();
    }

    public function closeForm(): void
    {
        $this->showForm       = false;
        $this->editingId      = null;
        $this->activeModalTab = 'info';
    }

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;

        $clients = Client::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.clients.client-list', ['clients' => $clients]);
    }
}
```

- [ ] **Step 2: Update the modal in client-list.blade.php**

In `resources/views/livewire/clients/client-list.blade.php`:

**a) Remove the "Servicios" link button** from each client card (the one that links to `route('clients.services', $client)`) — delete that `<a>` block entirely.

**b) Update the modal section** (starting at `@if($showForm)`) to add tabs. Replace the modal's inner content:

```blade
{{-- ── Modal formulario ───────────────────────────────── --}}
@if($showForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-data
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/40" wire:click="closeForm"></div>

        {{-- Dialog --}}
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">
                        {{ $editingId ? 'Editar negocio' : 'Nuevo negocio' }}
                    </h2>
                </div>
                <button wire:click="closeForm" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Tabs (only show when editing an existing client) --}}
            @if($editingId)
            <div class="flex border-b shrink-0 px-6 bg-gray-50">
                <button wire:click="setModalTab('info')"
                    class="px-4 py-3 text-sm font-medium border-b-2 transition-colors
                        {{ $activeModalTab === 'info'
                            ? 'border-indigo-500 text-indigo-600'
                            : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    Info del negocio
                </button>
                <button wire:click="setModalTab('branches')"
                    class="px-4 py-3 text-sm font-medium border-b-2 transition-colors
                        {{ $activeModalTab === 'branches'
                            ? 'border-indigo-500 text-indigo-600'
                            : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                    Sucursales
                </button>
            </div>
            @endif

            {{-- Tab content --}}
            <div class="overflow-y-auto flex-1">
                @if($activeModalTab === 'info')
                    <div class="p-6">
                        <livewire:clients.client-form :clientId="$editingId" :key="'client-form-'.($editingId ?? 'new')" />
                    </div>
                @else
                    {{-- Sucursales tab — only accessible when editing --}}
                    @if($editingId)
                        @php $client = \App\Models\Client::find($editingId) @endphp
                        @if($client)
                            <livewire:clients.branch-list :client="$client" :key="'branch-list-'.$editingId" />
                        @endif
                    @endif
                @endif
            </div>
        </div>
    </div>
@endif
```

- [ ] **Step 3: Run tests**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin && php artisan test tests/Feature/ClientManagementTest.php
```

Expected: all pass.

- [ ] **Step 4: Commit**

```bash
git add app/Livewire/Clients/ClientList.php resources/views/livewire/clients/client-list.blade.php
git commit -m "feat: add Sucursales tab to Negocios modal"
```

---

## Task 4: New routes + remove obsolete route

**Files:**
- Modify: `routes/web.php`

- [ ] **Step 1: Update routes/web.php**

Find the `admin-only` middleware group and make these changes:

**a) Remove** the `/negocios/{client}/servicios` route entirely.

**b) Add** two new routes after the `/negocios` route, in the general `auth+verified+tenant` group (not admin-only, since recepcionistas can access):

```php
// In the auth+verified+tenant group (around line 123), add:
Route::get('/profesionales', \App\Livewire\Professionals\ProfessionalList::class)
    ->middleware('permission:manage_employees')
    ->name('professionals.index');

Route::get('/servicios', \App\Livewire\Services\ServiceCategoryList::class)
    ->middleware('permission:manage_services')
    ->name('services.index');
```

The `/negocios` route stays in the `admin-only` group unchanged.

The final `auth+verified+tenant` group relevant section should look like:

```php
Route::middleware(['auth', 'verified', 'tenant'])->group(function () {
    Route::view('/configuracion', 'settings')->name('settings');
    Route::get('/agenda', CalendarView::class)->name('calendar');

    Route::get('/bandeja', InboxPanel::class)
        ->middleware('permission:view_whatsapp')
        ->name('inbox');

    Route::get('/profesionales', \App\Livewire\Professionals\ProfessionalList::class)
        ->middleware('permission:manage_employees')
        ->name('professionals.index');

    Route::get('/servicios', \App\Livewire\Services\ServiceCategoryList::class)
        ->middleware('permission:manage_services')
        ->name('services.index');

    Route::middleware('permission:view_reports')->group(function () {
        Route::get('/reportes', ReportsDashboard::class)->name('reports.dashboard');
        // ... rest unchanged
    });
});

Route::middleware(['auth', 'verified', 'tenant', 'admin-only'])->group(function () {
    Route::get('/negocios', ClientList::class)->name('clients.index');
    // Remove /negocios/{client}/servicios
    Route::get('/usuarios', UserList::class)->name('users.index');
    Route::get('/roles', \App\Livewire\Roles\RoleList::class)->name('roles.index');
    Route::get('/clientes', CustomerList::class)->name('customers.index');
});
```

- [ ] **Step 2: Verify route list**

```bash
php artisan route:list --columns=method,uri,name 2>&1 | grep -E "profesionales|servicios|negocios"
```

Expected:
```
GET  /negocios            clients.index
GET  /profesionales       professionals.index
GET  /servicios           services.index
```
(No `/negocios/{client}/servicios` should appear.)

- [ ] **Step 3: Commit**

```bash
git add routes/web.php
git commit -m "feat: add /profesionales and /servicios routes, remove obsolete /negocios/{client}/servicios"
```

---

## Task 5: ProfessionalList component

**Files:**
- Create: `app/Livewire/Professionals/ProfessionalList.php`
- Create: `resources/views/livewire/professionals/professional-list.blade.php`

- [ ] **Step 1: Create the ProfessionalList Livewire component**

```php
<?php
// app/Livewire/Professionals/ProfessionalList.php
namespace App\Livewire\Professionals;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Service;
use App\Models\StaffMember;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfessionalList extends Component
{
    use WithFileUploads;

    // Filter
    public ?int $filterClientId = null;

    // Form
    public bool $showForm    = false;
    public ?int $editingId   = null;
    public bool $showConfirm = false;
    public ?int $confirmId   = null;

    // Fields
    public string $name        = '';
    public string $color       = '#6366f1';
    public string $phoneCode   = '+57';
    public string $phoneNumber = '';
    public ?int   $clientId    = null;
    public ?int   $branchId    = null;
    public $photo              = null;
    public ?string $existingPhoto = null;
    public array $selectedServiceIds = [];

    const PHONE_CODES = ['+1','+52','+53','+54','+55','+56','+57','+58',
                          '+591','+593','+595','+598','+51','+502','+503',
                          '+504','+505','+506','+507','+34','+44','+49','+33','+39'];

    protected function rules(): array
    {
        return [
            'name'               => 'required|string|max:120',
            'color'              => 'required|string|size:7',
            'phoneCode'          => 'nullable|string|max:6',
            'phoneNumber'        => 'nullable|string|max:25',
            'clientId'           => 'required|exists:clients,id',
            'branchId'           => 'nullable|exists:branches,id',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'selectedServiceIds' => 'array',
            'selectedServiceIds.*' => 'exists:services,id',
        ];
    }

    public function openCreate(): void
    {
        $this->authorize('manage-clients');
        $this->reset(['name', 'color', 'phoneCode', 'phoneNumber', 'clientId', 'branchId',
                       'editingId', 'photo', 'existingPhoto', 'selectedServiceIds']);
        $this->color     = '#6366f1';
        $this->phoneCode = '+57';
        $this->showForm  = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-clients');
        $staff = StaffMember::with('services')->findOrFail($id);

        $this->editingId    = $id;
        $this->name         = $staff->name;
        $this->color        = $staff->color;
        $this->clientId     = $staff->client_id;
        $this->branchId     = $staff->branch_id;
        $this->existingPhoto = $staff->avatar_path;
        $this->photo        = null;

        $phone = $staff->phone ?? '';
        $this->phoneCode   = '+57';
        $this->phoneNumber = $phone;
        foreach (self::PHONE_CODES as $code) {
            if (str_starts_with($phone, $code)) {
                $this->phoneCode   = $code;
                $this->phoneNumber = substr($phone, strlen($code));
                break;
            }
        }

        $this->selectedServiceIds = $staff->services->pluck('id')->map(fn($id) => (string) $id)->toArray();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('manage-clients');
        $validated = $this->validate();

        $fullPhone = $this->phoneNumber
            ? trim($this->phoneCode . $this->phoneNumber)
            : null;

        $avatarPath = $this->existingPhoto;
        if ($this->photo) {
            if ($this->existingPhoto) {
                Storage::disk('uploads')->delete($this->existingPhoto);
            }
            $avatarPath = $this->photo->store('staff', 'uploads');
        }

        $data = [
            'name'        => $this->name,
            'color'       => $this->color,
            'phone'       => $fullPhone,
            'avatar_path' => $avatarPath,
            'client_id'   => $this->clientId,
            'branch_id'   => $this->branchId,
        ];

        $serviceIds = array_map('intval', $this->selectedServiceIds);

        if ($this->editingId) {
            $staff = StaffMember::findOrFail($this->editingId);
            $staff->update($data);
            $staff->services()->sync($serviceIds);
        } else {
            $staff = StaffMember::create($data);
            $staff->services()->sync($serviceIds);
        }

        $msg = $this->editingId ? 'Profesional actualizado' : 'Profesional creado';
        $this->reset(['name', 'color', 'phoneCode', 'phoneNumber', 'clientId', 'branchId',
                       'editingId', 'showForm', 'photo', 'existingPhoto', 'selectedServiceIds']);
        $this->dispatch('toast', message: $msg, type: 'success');
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-clients');
        $staff = StaffMember::findOrFail($id);
        $staff->update(['active' => !$staff->active]);
    }

    public function askDelete(int $id): void
    {
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-clients');
        if ($this->confirmId) {
            StaffMember::findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId   = null;
        }
    }

    /** Returns branches for the currently selected clientId (used by the form). */
    public function getBranchesForSelectedClientProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->clientId) return collect();
        return Branch::where('client_id', $this->clientId)->where('active', true)->orderBy('name')->get();
    }

    /** Returns services for the currently selected clientId (used by the form). */
    public function getServicesForSelectedClientProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->clientId) return collect();
        return Service::where('client_id', $this->clientId)->where('active', true)->orderBy('name')->get();
    }

    public function render()
    {
        $user      = auth()->user();
        $tenantId  = $user->tenant_id;

        $clientIds = $user->isSuperAdmin()
            ? null
            : Client::where('tenant_id', $tenantId)->where('active', true)->pluck('id');

        $query = StaffMember::with(['client', 'branch', 'services'])
            ->when($clientIds, fn($q) => $q->whereIn('client_id', $clientIds))
            ->when($this->filterClientId, fn($q) => $q->where('client_id', $this->filterClientId))
            ->orderBy('name');

        $clients = Client::when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.professionals.professional-list', [
            'professionals' => $query->get(),
            'clients'       => $clients,
        ]);
    }
}
```

- [ ] **Step 2: Create the view**

```blade
{{-- resources/views/livewire/professionals/professional-list.blade.php --}}
<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Profesionales</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona el equipo de trabajo</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar
        </button>
    </div>

    {{-- Filtro de negocio --}}
    @if($clients->count() > 1)
    <div class="mb-4 flex items-center gap-3">
        <label class="text-sm text-gray-600 font-medium">Negocio:</label>
        <select wire:model.live="filterClientId"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
            <option value="">Todos</option>
            @foreach($clients as $client)
                <option value="{{ $client->id }}">{{ $client->name }}</option>
            @endforeach
        </select>
    </div>
    @endif

    {{-- Lista --}}
    <div class="space-y-3">
        @forelse($professionals as $professional)
            <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-sm transition">
                <div class="flex items-start gap-3">
                    {{-- Avatar --}}
                    <div class="w-10 h-10 rounded-full shrink-0 overflow-hidden flex items-center justify-center font-semibold text-sm text-white"
                         style="{{ $professional->avatar_path ? '' : 'background-color: '.$professional->color.';' }}">
                        @if($professional->avatar_path)
                            <img src="{{ asset('uploads/' . $professional->avatar_path) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($professional->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-gray-900 text-sm">{{ $professional->name }}</span>
                            <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                                {{ $professional->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $professional->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ $professional->active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            {{ $professional->client?->name }}
                            @if($professional->branch) · {{ $professional->branch->name }} @endif
                        </div>
                        @if($professional->services->isNotEmpty())
                            <div class="flex flex-wrap gap-1 mt-1.5">
                                @foreach($professional->services->take(3) as $service)
                                    <span class="text-xs px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded-full">{{ $service->name }}</span>
                                @endforeach
                                @if($professional->services->count() > 3)
                                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full">+{{ $professional->services->count() - 3 }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-2 flex-wrap">
                    <button wire:click="openEdit({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        Editar
                    </button>
                    <button wire:click="toggleActive({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        {{ $professional->active ? 'Desactivar' : 'Activar' }}
                    </button>
                    <button wire:click="askDelete({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium ml-auto">
                        Eliminar
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm font-medium">No hay profesionales todavía</p>
                <p class="text-xs mt-1">Agrega tu primer profesional para comenzar</p>
            </div>
        @endforelse
    </div>

    {{-- Modal crear/editar --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>

            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <h2 class="text-base font-semibold text-gray-900">
                        {{ $editingId ? 'Editar profesional' : 'Nuevo profesional' }}
                    </h2>
                    <button wire:click="$set('showForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="overflow-y-auto px-6 py-5">
                    <form wire:submit="save" class="space-y-4">

                        {{-- Photo --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto de perfil</label>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-full overflow-hidden shrink-0 flex items-center justify-center font-bold text-white text-xl"
                                     style="background-color: {{ $color }}">
                                    @if($photo)
                                        <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif($existingPhoto)
                                        <img src="{{ asset('uploads/' . $existingPhoto) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}
                                    @endif
                                </div>
                                <label class="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg px-3 py-2 hover:bg-gray-50 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    {{ $existingPhoto ? 'Cambiar foto' : 'Subir foto' }}
                                    <input wire:model="photo" type="file" accept="image/*" class="hidden">
                                </label>
                            </div>
                        </div>

                        {{-- Name + Color --}}
                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Nombre <span class="text-red-500">*</span>
                                </label>
                                <input wire:model="name" type="text" placeholder="Nombre completo"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Color</label>
                                <input wire:model="color" type="color"
                                    class="w-full h-10 rounded-lg border border-gray-300 cursor-pointer p-1">
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Teléfono</label>
                            <div class="flex gap-2">
                                <select wire:model="phoneCode"
                                    class="border border-gray-300 rounded-lg px-2 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500">
                                    @foreach(['+57','+1','+52','+34','+44','+49','+33','+39','+55','+54','+56','+51'] as $code)
                                        <option value="{{ $code }}">{{ $code }}</option>
                                    @endforeach
                                </select>
                                <input wire:model="phoneNumber" type="text" placeholder="300 123 4567"
                                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>

                        {{-- Business selector --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Negocio <span class="text-red-500">*</span>
                            </label>
                            <select wire:model.live="clientId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Selecciona un negocio</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('clientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Branch selector (depends on clientId) --}}
                        @if($clientId)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Sucursal</label>
                            <select wire:model="branchId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Sin sucursal específica</option>
                                @foreach($this->branchesForSelectedClient as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        {{-- Services --}}
                        @if($clientId && $this->servicesForSelectedClient->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Servicios asignados</label>
                            <div class="space-y-1.5 border border-gray-200 rounded-lg p-3 bg-gray-50 max-h-40 overflow-y-auto">
                                @foreach($this->servicesForSelectedClient as $service)
                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                        <input type="checkbox"
                                            wire:model="selectedServiceIds"
                                            value="{{ $service->id }}"
                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                        <span class="text-gray-700">{{ $service->name }}</span>
                                        <span class="text-xs text-gray-400 ml-auto">{{ $service->duration_label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingId ? 'Guardar cambios' : 'Crear profesional' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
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
        title="Eliminar profesional"
        message="¿Estás seguro de que deseas eliminar este profesional? Esta acción no se puede deshacer."
        action="delete"
        label="Sí, eliminar"
    />
</div>
```

- [ ] **Step 3: Run tests**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin && php artisan test 2>&1 | tail -3
```

Expected: same passing count, no regressions.

- [ ] **Step 4: Commit**

```bash
git add app/Livewire/Professionals/ProfessionalList.php \
        resources/views/livewire/professionals/professional-list.blade.php
git commit -m "feat: add ProfessionalList component with global view and business filter"
```

---

## Task 6: ServiceCategoryList component

**Files:**
- Create: `app/Livewire/Services/ServiceCategoryList.php`
- Create: `resources/views/livewire/services/service-category-list.blade.php`

- [ ] **Step 1: Create ServiceCategoryList component**

```php
<?php
// app/Livewire/Services/ServiceCategoryList.php
namespace App\Livewire\Services;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\StaffMember;
use Livewire\Component;

class ServiceCategoryList extends Component
{
    // Filter
    public ?int $filterClientId = null;

    // Category form
    public bool $showCategoryForm   = false;
    public ?int $editingCategoryId  = null;
    public string $categoryName     = '';
    public string $categoryEmoji    = '';
    public string $categoryColor    = '#6366f1';
    public ?int   $categoryClientId = null;

    // Service form
    public bool  $showServiceForm    = false;
    public ?int  $editingServiceId   = null;
    public ?int  $serviceForCategory = null; // category_id for new service
    public string $serviceName       = '';
    public string $serviceDuration   = '';
    public string $servicePrice      = '';
    public ?int   $serviceClientId   = null;
    public ?int   $serviceBranchId   = null;
    public ?int   $serviceCategoryId = null;
    public array  $selectedStaffIds  = [];

    // Accordion state: array of open category IDs
    public array $openCategories = [];

    // Delete confirm
    public bool   $showConfirm   = false;
    public ?int   $confirmId     = null;
    public string $confirmType   = ''; // 'category' | 'service'

    protected function categoryRules(): array
    {
        return [
            'categoryName'     => 'required|string|max:100',
            'categoryEmoji'    => 'nullable|string|max:10',
            'categoryColor'    => 'required|string|size:7',
            'categoryClientId' => 'required|exists:clients,id',
        ];
    }

    protected function serviceRules(): array
    {
        return [
            'serviceName'       => 'required|string|max:255',
            'serviceDuration'   => 'required|integer|min:5|max:480',
            'servicePrice'      => 'nullable|numeric|min:0',
            'serviceClientId'   => 'required|exists:clients,id',
            'serviceBranchId'   => 'nullable|exists:branches,id',
            'serviceCategoryId' => 'nullable|exists:service_categories,id',
            'selectedStaffIds'  => 'array',
            'selectedStaffIds.*' => 'exists:staff_members,id',
        ];
    }

    public function toggleCategory(int $id): void
    {
        if (in_array($id, $this->openCategories)) {
            $this->openCategories = array_values(array_filter($this->openCategories, fn($v) => $v !== $id));
        } else {
            $this->openCategories[] = $id;
        }
    }

    // ── Category CRUD ──────────────────────────────────────

    public function openCreateCategory(): void
    {
        $this->authorize('manage-clients');
        $this->reset(['categoryName', 'categoryEmoji', 'editingCategoryId']);
        $this->categoryColor    = '#6366f1';
        $this->categoryClientId = $this->filterClientId;
        $this->showCategoryForm = true;
    }

    public function openEditCategory(int $id): void
    {
        $this->authorize('manage-clients');
        $cat = ServiceCategory::findOrFail($id);
        $this->editingCategoryId  = $id;
        $this->categoryName       = $cat->name;
        $this->categoryEmoji      = $cat->emoji ?? '';
        $this->categoryColor      = $cat->color ?? '#6366f1';
        $this->categoryClientId   = $cat->client_id;
        $this->showCategoryForm   = true;
    }

    public function saveCategory(): void
    {
        $this->authorize('manage-clients');
        $this->validate($this->categoryRules());

        $data = [
            'name'      => $this->categoryName,
            'emoji'     => $this->categoryEmoji ?: null,
            'color'     => $this->categoryColor,
            'client_id' => $this->categoryClientId,
        ];

        if ($this->editingCategoryId) {
            ServiceCategory::findOrFail($this->editingCategoryId)->update($data);
        } else {
            $cat = ServiceCategory::create($data);
            $this->openCategories[] = $cat->id;
        }

        $this->reset(['categoryName', 'categoryEmoji', 'editingCategoryId', 'showCategoryForm']);
        $this->dispatch('toast', message: 'Categoría guardada', type: 'success');
    }

    // ── Service CRUD ───────────────────────────────────────

    public function openCreateService(?int $categoryId = null): void
    {
        $this->authorize('manage-clients');
        $this->reset(['serviceName', 'serviceDuration', 'servicePrice', 'serviceBranchId',
                       'selectedStaffIds', 'editingServiceId']);
        $this->serviceForCategory = $categoryId;
        $this->serviceCategoryId  = $categoryId;
        $this->serviceClientId    = $this->filterClientId
            ?? (ServiceCategory::find($categoryId)?->client_id);
        $this->showServiceForm    = true;
    }

    public function openEditService(int $id): void
    {
        $this->authorize('manage-clients');
        $service = Service::with('staffMembers')->findOrFail($id);
        $this->editingServiceId   = $id;
        $this->serviceName        = $service->name;
        $this->serviceDuration    = (string) $service->duration_minutes;
        $this->servicePrice       = $service->price !== null ? (string) $service->price : '';
        $this->serviceClientId    = $service->client_id;
        $this->serviceBranchId    = $service->branch_id;
        $this->serviceCategoryId  = $service->service_category_id;
        $this->selectedStaffIds   = $service->staffMembers->pluck('id')->map(fn($id) => (string) $id)->toArray();
        $this->showServiceForm    = true;
    }

    public function saveService(): void
    {
        $this->authorize('manage-clients');
        $this->validate($this->serviceRules());

        $price = $this->servicePrice !== '' ? $this->servicePrice : null;
        $staffIds = array_map('intval', $this->selectedStaffIds);

        $data = [
            'name'                => $this->serviceName,
            'duration_minutes'    => (int) $this->serviceDuration,
            'price'               => $price,
            'client_id'           => $this->serviceClientId,
            'branch_id'           => $this->serviceBranchId,
            'service_category_id' => $this->serviceCategoryId,
        ];

        if ($this->editingServiceId) {
            $service = Service::findOrFail($this->editingServiceId);
            $service->update($data);
            $service->staffMembers()->sync($staffIds);
        } else {
            $service = Service::create($data);
            $service->staffMembers()->sync($staffIds);
        }

        $this->reset(['serviceName', 'serviceDuration', 'servicePrice', 'serviceBranchId',
                       'serviceClientId', 'serviceCategoryId', 'selectedStaffIds',
                       'editingServiceId', 'showServiceForm', 'serviceForCategory']);
        $this->dispatch('toast', message: 'Servicio guardado', type: 'success');
    }

    // ── Delete ─────────────────────────────────────────────

    public function askDeleteCategory(int $id): void
    {
        $this->confirmId   = $id;
        $this->confirmType = 'category';
        $this->showConfirm = true;
    }

    public function askDeleteService(int $id): void
    {
        $this->confirmId   = $id;
        $this->confirmType = 'service';
        $this->showConfirm = true;
    }

    public function confirmDelete(): void
    {
        $this->authorize('manage-clients');
        if ($this->confirmType === 'category') {
            ServiceCategory::findOrFail($this->confirmId)->delete();
        } else {
            Service::findOrFail($this->confirmId)->delete();
        }
        $this->showConfirm = false;
        $this->confirmId   = null;
        $this->confirmType = '';
    }

    // ── Computed properties for form selectors ─────────────

    public function getClientBranchesProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->serviceClientId) return collect();
        return Branch::where('client_id', $this->serviceClientId)->where('active', true)->orderBy('name')->get();
    }

    public function getClientStaffProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->serviceClientId) return collect();
        return StaffMember::where('client_id', $this->serviceClientId)->where('active', true)->orderBy('name')->get();
    }

    public function getClientCategoriesProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->serviceClientId) return collect();
        return ServiceCategory::where('client_id', $this->serviceClientId)->where('active', true)->orderBy('order')->orderBy('name')->get();
    }

    public function render()
    {
        $user     = auth()->user();
        $tenantId = $user->tenant_id;

        $clients = Client::when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->where('active', true)->orderBy('name')->get();

        // Build categories with their services
        $categoryQuery = ServiceCategory::with(['services' => fn($q) => $q->with('staffMembers')->orderBy('name')])
            ->when($this->filterClientId, fn($q) => $q->where('client_id', $this->filterClientId))
            ->when(!$this->filterClientId && $tenantId, function($q) use ($clients) {
                $q->whereIn('client_id', $clients->pluck('id'));
            })
            ->orderBy('order')
            ->orderBy('name');

        // Services without category
        $uncategorizedQuery = Service::with('staffMembers')
            ->whereNull('service_category_id')
            ->when($this->filterClientId, fn($q) => $q->where('client_id', $this->filterClientId))
            ->when(!$this->filterClientId && $tenantId, function($q) use ($clients) {
                $q->whereIn('client_id', $clients->pluck('id'));
            })
            ->orderBy('name');

        return view('livewire.services.service-category-list', [
            'categories'     => $categoryQuery->get(),
            'uncategorized'  => $uncategorizedQuery->get(),
            'clients'        => $clients,
        ]);
    }
}
```

- [ ] **Step 2: Create the view**

```blade
{{-- resources/views/livewire/services/service-category-list.blade.php --}}
<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Servicios</h1>
            <p class="text-sm text-gray-500 mt-0.5">Catálogo de servicios por categoría</p>
        </div>
        <button wire:click="openCreateCategory"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva categoría
        </button>
    </div>

    {{-- Filtro de negocio --}}
    @if($clients->count() > 1)
    <div class="mb-4 flex items-center gap-3">
        <label class="text-sm text-gray-600 font-medium">Negocio:</label>
        <select wire:model.live="filterClientId"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
            <option value="">Todos</option>
            @foreach($clients as $client)
                <option value="{{ $client->id }}">{{ $client->name }}</option>
            @endforeach
        </select>
    </div>
    @endif

    {{-- Acordeón de categorías --}}
    <div class="space-y-3">

        @forelse($categories as $category)
        @php $isOpen = in_array($category->id, $openCategories); @endphp
        <div class="border border-gray-200 rounded-xl overflow-hidden">

            {{-- Category header --}}
            <div class="flex items-center gap-3 px-4 py-3 bg-white cursor-pointer hover:bg-gray-50 transition"
                 wire:click="toggleCategory({{ $category->id }})">
                @if($category->emoji)
                    <span class="text-xl">{{ $category->emoji }}</span>
                @else
                    <div class="w-5 h-5 rounded-full shrink-0" style="background-color: {{ $category->color }}"></div>
                @endif
                <div class="flex-1 min-w-0">
                    <span class="font-semibold text-gray-900 text-sm">{{ $category->name }}</span>
                    <span class="text-xs text-gray-400 ml-2">{{ $category->services->count() }} servicio(s)</span>
                </div>
                <div class="flex items-center gap-1">
                    <button wire:click.stop="openEditCategory({{ $category->id }})"
                        class="text-xs px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-white text-gray-600 transition">
                        Editar
                    </button>
                    <button wire:click.stop="askDeleteCategory({{ $category->id }})"
                        class="text-xs px-2.5 py-1.5 border border-red-200 text-red-500 rounded-lg hover:bg-red-50 transition">
                        Eliminar
                    </button>
                    <svg class="w-4 h-4 text-gray-400 ml-1 transition-transform duration-200 {{ $isOpen ? 'rotate-180' : '' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            {{-- Services list (expanded) --}}
            @if($isOpen)
            <div class="border-t border-gray-100">
                @forelse($category->services as $service)
                <div class="flex items-center gap-3 px-5 py-3 bg-white border-b border-gray-50 last:border-b-0 hover:bg-gray-50 transition">
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800">{{ $service->name }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            {{ $service->duration_label }}
                            @if($service->price !== null) · ${{ number_format($service->price, 0, ',', '.') }} @endif
                            @if($service->staffMembers->isNotEmpty())
                                · {{ $service->staffMembers->pluck('name')->join(', ') }}
                            @endif
                        </div>
                    </div>
                    <span class="inline-flex items-center text-xs px-2 py-0.5 rounded-full
                        {{ $service->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $service->active ? 'Activo' : 'Inactivo' }}
                    </span>
                    <button wire:click="openEditService({{ $service->id }})"
                        class="text-xs px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-white text-gray-600 transition shrink-0">
                        Editar
                    </button>
                    <button wire:click="askDeleteService({{ $service->id }})"
                        class="text-xs px-2.5 py-1.5 border border-red-200 text-red-500 rounded-lg hover:bg-red-50 transition shrink-0">
                        ×
                    </button>
                </div>
                @empty
                <div class="px-5 py-4 text-xs text-gray-400 text-center">No hay servicios en esta categoría todavía</div>
                @endforelse

                {{-- Add service button --}}
                <div class="px-5 py-3 bg-gray-50 border-t border-gray-100">
                    <button wire:click="openCreateService({{ $category->id }})"
                        class="flex items-center gap-1.5 text-sm text-indigo-600 hover:text-indigo-700 font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Nuevo servicio
                    </button>
                </div>
            </div>
            @endif
        </div>
        @empty
        <div class="text-center py-16 text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
            <p class="text-sm font-medium">No hay categorías todavía</p>
            <p class="text-xs mt-1">Crea tu primera categoría para organizar los servicios</p>
        </div>
        @endforelse

        {{-- Servicios sin categoría --}}
        @if($uncategorized->isNotEmpty())
        <div class="border border-dashed border-gray-300 rounded-xl overflow-hidden">
            @php $uncatOpen = in_array(-1, $openCategories); @endphp
            <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 cursor-pointer hover:bg-gray-100 transition"
                 wire:click="toggleCategory(-1)">
                <span class="text-xl">📋</span>
                <div class="flex-1">
                    <span class="font-semibold text-gray-600 text-sm">Sin categoría</span>
                    <span class="text-xs text-gray-400 ml-2">{{ $uncategorized->count() }} servicio(s)</span>
                </div>
                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 {{ $uncatOpen ? 'rotate-180' : '' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
            @if($uncatOpen)
            <div class="border-t border-gray-100">
                @foreach($uncategorized as $service)
                <div class="flex items-center gap-3 px-5 py-3 bg-white border-b border-gray-50 last:border-b-0 hover:bg-gray-50 transition">
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800">{{ $service->name }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $service->duration_label }}</div>
                    </div>
                    <button wire:click="openEditService({{ $service->id }})"
                        class="text-xs px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-white text-gray-600 transition">
                        Editar
                    </button>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif
    </div>

    {{-- ── Modal: Category form ─────────────────────────────── --}}
    @if($showCategoryForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showCategoryForm', false)"></div>
            <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <h2 class="text-base font-semibold text-gray-900">
                        {{ $editingCategoryId ? 'Editar categoría' : 'Nueva categoría' }}
                    </h2>
                    <button wire:click="$set('showCategoryForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="overflow-y-auto px-6 py-5">
                    <form wire:submit="saveCategory" class="space-y-4">

                        {{-- Negocio --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Negocio <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="categoryClientId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Selecciona un negocio</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('categoryClientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Name --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="categoryName" type="text" placeholder="Ej: Cortes de cabello"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('categoryName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Emoji + Color --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Emoji</label>
                                <input wire:model="categoryEmoji" type="text" placeholder="✂️"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                                <p class="text-xs text-gray-400 mt-1">Opcional — pega un emoji</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Color</label>
                                <input wire:model="categoryColor" type="color"
                                    class="w-full h-10 rounded-lg border border-gray-300 cursor-pointer p-1">
                            </div>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingCategoryId ? 'Guardar' : 'Crear categoría' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showCategoryForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal: Service form ──────────────────────────────── --}}
    @if($showServiceForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showServiceForm', false)"></div>
            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <h2 class="text-base font-semibold text-gray-900">
                        {{ $editingServiceId ? 'Editar servicio' : 'Nuevo servicio' }}
                    </h2>
                    <button wire:click="$set('showServiceForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="overflow-y-auto px-6 py-5">
                    <form wire:submit="saveService" class="space-y-4">

                        {{-- Name --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="serviceName" type="text" placeholder="Ej: Corte dama"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('serviceName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Duration + Price --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Duración (min) <span class="text-red-500">*</span>
                                </label>
                                <input wire:model="serviceDuration" type="number" min="5" max="480" placeholder="60"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                                @error('serviceDuration') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Precio</label>
                                <input wire:model="servicePrice" type="number" step="0.01" min="0" placeholder="35000"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>

                        {{-- Client --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Negocio <span class="text-red-500">*</span>
                            </label>
                            <select wire:model.live="serviceClientId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Selecciona un negocio</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Category --}}
                        @if($serviceClientId && $this->clientCategories->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Categoría</label>
                            <select wire:model="serviceCategoryId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Sin categoría</option>
                                @foreach($this->clientCategories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->emoji }} {{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        {{-- Branch --}}
                        @if($serviceClientId && $this->clientBranches->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Sucursal</label>
                            <select wire:model="serviceBranchId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Todas las sucursales</option>
                                @foreach($this->clientBranches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        {{-- Staff --}}
                        @if($serviceClientId && $this->clientStaff->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Profesionales asignados</label>
                            <div class="space-y-1.5 border border-gray-200 rounded-lg p-3 bg-gray-50 max-h-36 overflow-y-auto">
                                @foreach($this->clientStaff as $staff)
                                    <label class="flex items-center gap-3 text-sm cursor-pointer">
                                        <input type="checkbox"
                                            wire:model="selectedStaffIds"
                                            value="{{ $staff->id }}"
                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                        <div class="w-5 h-5 rounded-full shrink-0" style="background-color: {{ $staff->color }}"></div>
                                        <span class="text-gray-700">{{ $staff->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingServiceId ? 'Guardar' : 'Crear servicio' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showServiceForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Confirm delete modal --}}
    <x-confirm-modal
        model="showConfirm"
        title="{{ $confirmType === 'category' ? 'Eliminar categoría' : 'Eliminar servicio' }}"
        message="{{ $confirmType === 'category' ? 'Se eliminará la categoría y sus servicios quedarán sin categoría. ¿Continuar?' : '¿Estás seguro de que deseas eliminar este servicio?' }}"
        action="confirmDelete"
        label="Sí, eliminar"
    />
</div>
```

- [ ] **Step 3: Run tests**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin && php artisan test 2>&1 | tail -3
```

Expected: same passing count, no regressions.

- [ ] **Step 4: Commit**

```bash
git add app/Livewire/Services/ServiceCategoryList.php \
        resources/views/livewire/services/service-category-list.blade.php
git commit -m "feat: add ServiceCategoryList component with accordion by category"
```

---

## Task 7: Mobile navigation + cleanup

**Files:**
- Modify: `resources/views/components/layouts/app.blade.php`
- Modify: `resources/views/livewire/clients/client-list.blade.php` (remove "Servicios" link if not done in Task 3)

- [ ] **Step 1: Update mobile nav in app.blade.php**

In `resources/views/components/layouts/app.blade.php`, find the bottom mobile nav for non-superadmin users. The current nav has: Inicio, Bandeja, Agenda, Reportes, Config.

After the Agenda link, add conditional links for Profesionales and Servicios:

```blade
@if(auth()->user()->hasPermission('manage_employees'))
<a href="{{ route('professionals.index') }}" wire:navigate
   class="flex-1 flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('professionals.*') ? $active : $inactive }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
    </svg>
    <span>Equipo</span>
</a>
@endif

@if(auth()->user()->hasPermission('manage_services'))
<a href="{{ route('services.index') }}" wire:navigate
   class="flex-1 flex flex-col items-center justify-center gap-0.5 text-xs transition-colors {{ request()->routeIs('services.*') ? $active : $inactive }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
    </svg>
    <span>Servicios</span>
</a>
@endif
```

> Note: The mobile nav may get crowded with 7 items. The Config item is kept as it leads to user/roles settings. If the nav is too full, collapse Equipo+Servicios under a "Más" button — but for now add them and test on a real device.

- [ ] **Step 2: Run full test suite**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin && php artisan test 2>&1 | tail -5
```

Expected: 100 passed, ≤11 failed (same pre-existing failures, no new ones).

- [ ] **Step 3: Final commit**

```bash
git add resources/views/components/layouts/app.blade.php
git commit -m "feat: add Profesionales and Servicios to mobile navigation"
```

---

## Post-implementation checklist

- [ ] Open the app as admin: verify dropdown shows Negocios / Profesionales / Servicios
- [ ] Click Negocios → verify modal has 2 tabs (Info + Sucursales) when editing
- [ ] Creating new negocio: verify only Info tab appears (no Sucursales tab on create)
- [ ] Sucursales tab: verify BranchList renders correctly inside the modal
- [ ] Open `/profesionales`: verify global list with business filter works
- [ ] Create a professional: verify business selector → branch selector cascade works
- [ ] Open `/servicios`: verify empty state shows correctly
- [ ] Create a category → verify accordion section appears
- [ ] Create a service inside a category → verify it appears in the accordion
- [ ] Open as recepcionista: verify dropdown only shows Profesionales + Servicios (no Negocios)
- [ ] Verify old route `/negocios/{id}/servicios` returns 404
