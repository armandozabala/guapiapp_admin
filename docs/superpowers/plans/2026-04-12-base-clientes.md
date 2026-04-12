# Base de Clientes — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Crear la sección "Base de Clientes" — una tabla paginada con filtros, stats rápidas y exportación CSV, accesible únicamente para administradores.

**Architecture:** Componente Livewire `CustomerList` que agrega datos del modelo `Contact` con sus `Appointment` relacionadas usando `withCount`, `withMax`, `withMin` y subqueries. Sin nueva migración ni modelo — se usa la estructura existente. El estado del cliente (Nuevo/Regular/Frecuente/Inactivo) se calcula en PHP sobre los valores agregados.

**Tech Stack:** Laravel 10, Livewire 3, Blade, Tailwind CSS, Alpine.js, `WithPagination`.

**Spec:** `docs/superpowers/specs/2026-04-12-base-clientes-design.md`

---

## File Map

| Acción | Archivo | Responsabilidad |
|--------|---------|-----------------|
| CREAR | `app/Livewire/Customers/CustomerList.php` | Lógica del componente: filtros, stats, query, paginación, export CSV |
| CREAR | `resources/views/livewire/customers/customer-list.blade.php` | Vista: header, stats cards, barra filtros, tabla, paginación |
| MODIFICAR | `routes/web.php` | Agregar ruta `/clientes` en grupo `admin-only` |
| MODIFICAR | `resources/views/livewire/layout/navigation.blade.php` | Agregar link "Clientes" para admins |
| MODIFICAR | `app/Models/Contact.php` | Agregar relación `appointments()` |

---

## Task 1: Agregar relación `appointments` al modelo Contact

**Files:**
- Modify: `app/Models/Contact.php`

El modelo `Contact` no tiene relación `appointments()` definida. La necesitamos para `withCount`, `withMax`, `withMin` y `whereHas`.

- [ ] **Step 1: Agregar la relación**

Abrir `app/Models/Contact.php` y añadir al final de la clase (antes del cierre `}`):

```php
use Illuminate\Database\Eloquent\Relations\HasMany;

// Agregar este import al bloque de use existente:
use App\Models\Appointment;

public function appointments(): HasMany
{
    return $this->hasMany(Appointment::class);
}
```

El archivo completo quedará así:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'phone', 'name', 'email', 'last_seen_at'];

    protected $casts = ['last_seen_at' => 'datetime'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
```

- [ ] **Step 2: Verificar que el modelo carga sin errores**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin
php artisan tinker --execute="echo App\Models\Contact::withCount('appointments')->first()?->appointments_count ?? 'null';"
```

Resultado esperado: un número entero (o `null` si no hay contactos). Sin errores PHP.

- [ ] **Step 3: Commit**

```bash
git add app/Models/Contact.php
git commit -m "feat: add appointments relation to Contact model"
```

---

## Task 2: Agregar ruta y link de navegación

**Files:**
- Modify: `routes/web.php` líneas 133-140
- Modify: `resources/views/livewire/layout/navigation.blade.php` líneas 112-131

- [ ] **Step 1: Agregar ruta en web.php**

En `routes/web.php`, agregar el import al bloque de `use` al inicio del archivo:

```php
use App\Livewire\Customers\CustomerList;
```

Luego, dentro del grupo `admin-only` (líneas 133-140), agregar la ruta:

```php
Route::middleware(['auth', 'verified', 'tenant', 'admin-only'])->group(function () {
    Route::view('/configuracion', 'settings')->name('settings');
    Route::get('/negocios', ClientList::class)->name('clients.index');
    Route::get('/negocios/{client}/servicios', function (App\Models\Client $client) {
        return view('clients.show', ['client' => $client]);
    })->name('clients.services');
    Route::get('/usuarios', UserList::class)->name('users.index');
    Route::get('/clientes', CustomerList::class)->name('customers.index'); // <-- AGREGAR
});
```

- [ ] **Step 2: Agregar link en navigation.blade.php**

En `resources/views/livewire/layout/navigation.blade.php`, dentro del bloque `@if($isAdmin)` (después del link de "Negocios", antes del link de "Usuarios"), agregar:

```blade
@if($isAdmin)
    <a href="{{ route('clients.index') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('clients.*') ? $on : $off }}">
        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
        Negocios
    </a>
    {{-- NUEVO: link de Clientes --}}
    <a href="{{ route('customers.index') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('customers.*') ? $on : $off }}">
        <svg class="w-4 h-4 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        Clientes
    </a>
    <a href="{{ route('users.index') }}" wire:navigate class="{{ $lnk }} {{ request()->routeIs('users.index') ? $on : $off }}">
        ...
    </a>
```

- [ ] **Step 3: Verificar que la ruta existe (el componente aún no, habrá error 500 pero la ruta debe resolverse)**

```bash
php artisan route:list --name=customers
```

Resultado esperado:
```
GET|HEAD  /clientes  customers.index  App\Livewire\Customers\CustomerList
```

- [ ] **Step 4: Commit**

```bash
git add routes/web.php resources/views/livewire/layout/navigation.blade.php
git commit -m "feat: add /clientes route and nav link for admin users"
```

---

## Task 3: Crear el componente Livewire CustomerList

**Files:**
- Create: `app/Livewire/Customers/CustomerList.php`

- [ ] **Step 1: Crear el directorio y el archivo**

```bash
mkdir -p app/Livewire/Customers
```

Crear `app/Livewire/Customers/CustomerList.php` con el siguiente contenido:

```php
<?php

namespace App\Livewire\Customers;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Service;
use App\Models\StaffMember;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use WithPagination;

    // ── Filtros ───────────────────────────────────────────────────────────────
    public string $search       = '';
    public string $filterService  = '';
    public string $filterStaff    = '';
    public string $filterBranch   = '';
    public string $filterDateFrom = '';
    public string $filterDateTo   = '';
    public string $filterStatus   = '';

    // ── Ordenamiento ──────────────────────────────────────────────────────────
    public string $sortBy  = 'last_appointment';
    public string $sortDir = 'desc';

    // ── Helpers de ordenamiento ───────────────────────────────────────────────
    public function sortBy(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy  = $column;
            $this->sortDir = 'desc';
        }
        $this->resetPage();
    }

    // ── Reset paginación cuando cambia cualquier filtro ───────────────────────
    public function updatedSearch(): void       { $this->resetPage(); }
    public function updatedFilterService(): void { $this->resetPage(); }
    public function updatedFilterStaff(): void   { $this->resetPage(); }
    public function updatedFilterBranch(): void  { $this->resetPage(); }
    public function updatedFilterDateFrom(): void { $this->resetPage(); }
    public function updatedFilterDateTo(): void   { $this->resetPage(); }
    public function updatedFilterStatus(): void   { $this->resetPage(); }

    // ── Query base (reutilizada en render() y exportCsv()) ────────────────────
    private function getCustomersQuery(): Builder
    {
        // Client tiene TenantScope global — pluck('id') ya filtra por tenant del usuario autenticado
        $clientIds = Client::pluck('id');

        $query = Contact::query()
            ->whereIn('client_id', $clientIds)
            ->withCount('appointments')
            ->withMax('appointments', 'scheduled_at')
            ->withMin('appointments', 'scheduled_at');

        // Búsqueda libre
        if ($this->search !== '') {
            $search = $this->search;
            $query->where(fn ($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            );
        }

        // Filtro por servicio
        if ($this->filterService !== '') {
            $serviceId = (int) $this->filterService;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('service_id', $serviceId)
            );
        }

        // Filtro por profesional
        if ($this->filterStaff !== '') {
            $staffId = (int) $this->filterStaff;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('staff_member_id', $staffId)
            );
        }

        // Filtro por negocio/sucursal
        if ($this->filterBranch !== '') {
            $branchId = (int) $this->filterBranch;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('branch_id', $branchId)
            );
        }

        // Filtro por fecha desde
        if ($this->filterDateFrom !== '') {
            $query->whereHas('appointments', fn ($q) =>
                $q->where('scheduled_at', '>=', $this->filterDateFrom)
            );
        }

        // Filtro por fecha hasta
        if ($this->filterDateTo !== '') {
            $query->whereHas('appointments', fn ($q) =>
                $q->where('scheduled_at', '<=', $this->filterDateTo . ' 23:59:59')
            );
        }

        // Filtro por estado (calculado sobre agregados)
        $sixtyDaysAgo = now()->subDays(60)->toDateTimeString();
        if ($this->filterStatus === 'nuevo') {
            $query->havingRaw('appointments_count < 3')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'regular') {
            $query->havingRaw('appointments_count BETWEEN 3 AND 4')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'frecuente') {
            $query->havingRaw('appointments_count >= 5')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'inactivo') {
            $query->havingRaw(
                '(appointments_count = 0 OR appointments_max_scheduled_at < ?)',
                [$sixtyDaysAgo]
            );
        }

        // Ordenamiento
        $query = match ($this->sortBy) {
            'name'             => $query->orderBy('name', $this->sortDir),
            'total_reservas'   => $query->orderBy('appointments_count', $this->sortDir),
            'primera_visita'   => $query->orderBy('appointments_min_scheduled_at', $this->sortDir),
            default            => $query->orderByRaw(
                "CASE WHEN appointments_max_scheduled_at IS NULL THEN 1 ELSE 0 END, appointments_max_scheduled_at {$this->sortDir}"
            ),
        };

        return $query;
    }

    // ── Stats rápidas ─────────────────────────────────────────────────────────
    private function getStats(): array
    {
        // Client tiene TenantScope global — filtra automáticamente por tenant
        $clientIds = Client::pluck('id');

        $base = Contact::query()->whereIn('client_id', $clientIds);

        $total = (clone $base)->count();

        $activeIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->where('scheduled_at', '>=', now()->subDays(30))
            ->distinct()
            ->pluck('contact_id');
        $activos = $activeIds->count();

        $frecuentesIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->selectRaw('contact_id, COUNT(*) as cnt')
            ->groupBy('contact_id')
            ->havingRaw('cnt >= 5')
            ->pluck('contact_id');
        $frecuentes = $frecuentesIds->count();

        $inactivosIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->selectRaw('contact_id, MAX(scheduled_at) as last_appt')
            ->groupBy('contact_id')
            ->havingRaw('last_appt < ?', [now()->subDays(60)->toDateTimeString()])
            ->pluck('contact_id');
        // También incluir contactos sin ninguna cita
        $sinCitas = (clone $base)
            ->whereDoesntHave('appointments')
            ->count();
        $inactivos = $inactivosIds->count() + $sinCitas;

        return compact('total', 'activos', 'frecuentes', 'inactivos');
    }

    // ── Exportar CSV ──────────────────────────────────────────────────────────
    public function exportCsv()
    {
        $contacts = $this->getCustomersQuery()
            ->with(['appointments.service', 'appointments.staffMember', 'appointments.branch'])
            ->get();

        $filename = 'clientes-export-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->streamDownload(function () use ($contacts) {
            $handle = fopen('php://output', 'w');
            // BOM para Excel en Windows
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Nombre', 'Teléfono', 'Email',
                'Servicios', 'Profesional (más frecuente)', 'Negocio/Sucursal (más frecuente)',
                'Total Reservas', 'Última Visita', 'Primera Visita', 'Estado',
            ]);

            foreach ($contacts as $contact) {
                $services  = $contact->appointments->pluck('service.name')->filter()->unique()->implode(', ');
                $staffName = $contact->appointments
                    ->groupBy('staff_member_id')
                    ->sortByDesc(fn ($g) => $g->count())
                    ->first()?->first()?->staffMember?->name ?? '—';
                $branchName = $contact->appointments
                    ->groupBy('branch_id')
                    ->sortByDesc(fn ($g) => $g->count())
                    ->first()?->first()?->branch?->name ?? '—';

                $lastAppt  = $contact->appointments_max_scheduled_at
                    ? \Carbon\Carbon::parse($contact->appointments_max_scheduled_at)->format('d/m/Y')
                    : '—';
                $firstAppt = $contact->appointments_min_scheduled_at
                    ? \Carbon\Carbon::parse($contact->appointments_min_scheduled_at)->format('d/m/Y')
                    : '—';

                fputcsv($handle, [
                    $contact->name    ?? '(sin nombre)',
                    $contact->phone,
                    $contact->email   ?? '',
                    $services,
                    $staffName,
                    $branchName,
                    $contact->appointments_count,
                    $lastAppt,
                    $firstAppt,
                    $this->resolveStatus($contact),
                ]);
            }

            fclose($handle);
        }, $filename, $headers);
    }

    // ── Helper: calcular estado de un contacto ────────────────────────────────
    public function resolveStatus(Contact $contact): string
    {
        $count   = $contact->appointments_count ?? 0;
        $lastRaw = $contact->appointments_max_scheduled_at;

        if ($lastRaw === null || \Carbon\Carbon::parse($lastRaw)->lt(now()->subDays(60))) {
            return 'Inactivo';
        }
        if ($count >= 5)           return 'Frecuente';
        if ($count >= 3)           return 'Regular';
        return 'Nuevo';
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render()
    {
        $clientId = auth()->user()->client_id ?? null;

        $customers = $this->getCustomersQuery()
            ->with([
                'appointments' => fn ($q) => $q->with(['service', 'staffMember', 'branch'])
                                              ->orderBy('scheduled_at', 'desc'),
            ])
            ->paginate(15);

        $stats    = $this->getStats();
        $clientIds = Client::pluck('id');
        $services = Service::whereIn('client_id', $clientIds)
            ->orderBy('name')->get(['id', 'name']);
        $staffMembers = StaffMember::whereIn('client_id', $clientIds)
            ->where('active', true)->orderBy('name')->get(['id', 'name']);
        $branches = Branch::whereIn('client_id', $clientIds)
            ->where('active', true)->orderBy('name')->get(['id', 'name']);

        return view('livewire.customers.customer-list', compact(
            'customers', 'stats', 'services', 'staffMembers', 'branches'
        ));
    }
}
```

- [ ] **Step 2: Verificar que la clase carga sin errores de sintaxis**

```bash
php artisan route:list --name=customers
```

Si la ruta ya estaba registrada en Task 2, ahora debe mostrarse sin error. Luego:

```bash
php -l app/Livewire/Customers/CustomerList.php
```

Resultado esperado: `No syntax errors detected in app/Livewire/Customers/CustomerList.php`

- [ ] **Step 3: Commit**

```bash
git add app/Livewire/Customers/CustomerList.php
git commit -m "feat: add CustomerList Livewire component with filters, stats and CSV export"
```

---

## Task 4: Crear la vista Blade

**Files:**
- Create: `resources/views/livewire/customers/customer-list.blade.php`

- [ ] **Step 1: Crear el directorio y la vista**

```bash
mkdir -p resources/views/livewire/customers
```

Crear `resources/views/livewire/customers/customer-list.blade.php`:

```blade
<div class="min-h-screen bg-gray-50 py-6 px-4 sm:px-6 lg:px-8">

    {{-- ── HEADER ──────────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Base de Clientes</h1>
            <p class="text-sm text-gray-500 mt-0.5">Historial de clientes registrados a través de reservas</p>
        </div>
        <button wire:click="exportCsv"
                wire:loading.attr="disabled"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm transition-colors disabled:opacity-50">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            <span wire:loading.remove wire:target="exportCsv">Exportar CSV</span>
            <span wire:loading wire:target="exportCsv">Generando...</span>
        </button>
    </div>

    {{-- ── STATS RÁPIDAS ───────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Total de clientes</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['activos']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Activos (últimos 30 días)</div>
            @if($stats['total'] > 0)
                <div class="text-xs text-blue-600 font-semibold mt-1">{{ round($stats['activos'] / $stats['total'] * 100) }}% del total</div>
            @endif
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['frecuentes']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Clientes frecuentes (5+ citas)</div>
            @if($stats['total'] > 0)
                <div class="text-xs text-green-600 font-semibold mt-1">{{ round($stats['frecuentes'] / $stats['total'] * 100) }}% del total</div>
            @endif
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['inactivos']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Inactivos (+60 días sin visita)</div>
            @if($stats['inactivos'] > 0)
                <div class="text-xs text-amber-600 font-semibold mt-1">Requieren seguimiento</div>
            @endif
        </div>
    </div>

    {{-- ── BARRA DE FILTROS ─────────────────────────────────────────────── --}}
    <div class="bg-white border border-gray-200 rounded-xl p-3.5 mb-4">
        <div class="flex flex-wrap items-center gap-2">

            {{-- Búsqueda --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search"
                       type="text"
                       placeholder="Buscar nombre, teléfono, email..."
                       class="pl-9 pr-3 py-1.5 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent w-56 transition-all">
            </div>

            <div class="w-px h-5 bg-gray-200"></div>

            {{-- Filtro servicio --}}
            <select wire:model.live="filterService"
                    class="text-sm border border-gray-200 rounded-lg py-1.5 pl-3 pr-7 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Todos los servicios</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                @endforeach
            </select>

            {{-- Filtro profesional --}}
            <select wire:model.live="filterStaff"
                    class="text-sm border border-gray-200 rounded-lg py-1.5 pl-3 pr-7 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Todos los profesionales</option>
                @foreach($staffMembers as $staff)
                    <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                @endforeach
            </select>

            {{-- Filtro negocio/sucursal --}}
            <select wire:model.live="filterBranch"
                    class="text-sm border border-gray-200 rounded-lg py-1.5 pl-3 pr-7 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Todos los negocios</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                @endforeach
            </select>

            {{-- Filtro estado --}}
            <select wire:model.live="filterStatus"
                    class="text-sm border border-gray-200 rounded-lg py-1.5 pl-3 pr-7 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Todos los estados</option>
                <option value="nuevo">Nuevo</option>
                <option value="regular">Regular</option>
                <option value="frecuente">Frecuente</option>
                <option value="inactivo">Inactivo</option>
            </select>

            {{-- Filtro fechas --}}
            <div class="flex items-center gap-1.5">
                <input wire:model.live="filterDateFrom" type="date"
                       class="text-sm border border-gray-200 rounded-lg py-1.5 px-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <span class="text-xs text-gray-400">—</span>
                <input wire:model.live="filterDateTo" type="date"
                       class="text-sm border border-gray-200 rounded-lg py-1.5 px-3 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>

            {{-- Limpiar filtros --}}
            @if($search || $filterService || $filterStaff || $filterBranch || $filterDateFrom || $filterDateTo || $filterStatus)
                <button wire:click="$set('search', ''); $set('filterService', ''); $set('filterStaff', ''); $set('filterBranch', ''); $set('filterDateFrom', ''); $set('filterDateTo', ''); $set('filterStatus', '');"
                        class="text-xs text-indigo-600 hover:text-indigo-800 font-medium ml-1">
                    Limpiar filtros
                </button>
            @endif

            <span class="ml-auto text-xs text-gray-400">{{ $customers->total() }} {{ $customers->total() === 1 ? 'cliente' : 'clientes' }}</span>
        </div>
    </div>

    {{-- ── TABLA ────────────────────────────────────────────────────────── --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        {{-- Nombre --}}
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortBy('name')"
                                    class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700">
                                Cliente
                                @if($sortBy === 'name')
                                    <svg class="w-3 h-3 {{ $sortDir === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Teléfono</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Servicios</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Profesional</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Negocio</th>
                        {{-- Total reservas --}}
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortBy('total_reservas')"
                                    class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700">
                                Reservas
                                @if($sortBy === 'total_reservas')
                                    <svg class="w-3 h-3 {{ $sortDir === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        {{-- Última visita --}}
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortBy('last_appointment')"
                                    class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700">
                                Última visita
                                @if($sortBy === 'last_appointment')
                                    <svg class="w-3 h-3 {{ $sortDir === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        {{-- Primera visita --}}
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortBy('primera_visita')"
                                    class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700">
                                Primera visita
                                @if($sortBy === 'primera_visita')
                                    <svg class="w-3 h-3 {{ $sortDir === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $contact)
                        @php
                            // Avatar color determinista basado en el id
                            $colors = ['bg-indigo-500','bg-violet-500','bg-pink-500','bg-rose-500','bg-orange-500','bg-amber-500','bg-emerald-500','bg-teal-500','bg-cyan-500','bg-sky-500'];
                            $avatarColor = $colors[$contact->id % count($colors)];
                            $initial = strtoupper(substr($contact->name ?? $contact->phone, 0, 1));

                            // Servicios únicos del contacto
                            $contactServices = $contact->appointments
                                ->pluck('service.name')
                                ->filter()
                                ->unique()
                                ->values();

                            // Profesional más frecuente
                            $topStaff = $contact->appointments
                                ->whereNotNull('staff_member_id')
                                ->groupBy('staff_member_id')
                                ->sortByDesc(fn($g) => $g->count())
                                ->first()
                                ?->first()
                                ?->staffMember
                                ?->name;

                            // Negocio más frecuente
                            $topBranch = $contact->appointments
                                ->whereNotNull('branch_id')
                                ->groupBy('branch_id')
                                ->sortByDesc(fn($g) => $g->count())
                                ->first()
                                ?->first()
                                ?->branch
                                ?->name;

                            // Última visita
                            $lastAppt = $contact->appointments_max_scheduled_at
                                ? \Carbon\Carbon::parse($contact->appointments_max_scheduled_at)
                                : null;
                            $isInactive = $lastAppt && $lastAppt->lt(now()->subDays(60));

                            // Estado
                            $status = $this->resolveStatus($contact);
                            $statusClasses = match($status) {
                                'Frecuente' => 'bg-green-100 text-green-700',
                                'Regular'   => 'bg-indigo-100 text-indigo-700',
                                'Nuevo'     => 'bg-violet-100 text-violet-700',
                                default     => 'bg-gray-100 text-gray-500',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            {{-- Cliente --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 {{ $avatarColor }} rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">
                                        {{ $initial }}
                                    </div>
                                    <span class="font-medium text-gray-900">
                                        {{ $contact->name ?? '(sin nombre)' }}
                                    </span>
                                </div>
                            </td>
                            {{-- Teléfono --}}
                            <td class="px-4 py-3">
                                <a href="{{ route('inbox') }}?phone={{ $contact->phone }}"
                                   wire:navigate
                                   class="flex items-center gap-1.5 text-gray-600 hover:text-green-600 transition-colors text-xs">
                                    <svg class="w-3.5 h-3.5 text-green-500 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.558 4.14 1.535 5.878L0 24l6.304-1.511A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.978 0-3.82-.527-5.406-1.443l-.386-.23-4.002.958.99-3.903-.253-.4A9.962 9.962 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                                    </svg>
                                    {{ $contact->phone }}
                                </a>
                            </td>
                            {{-- Email --}}
                            <td class="px-4 py-3 text-xs text-gray-500">
                                {{ $contact->email ?? '—' }}
                            </td>
                            {{-- Servicios --}}
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($contactServices->take(2) as $svcName)
                                        <span class="inline-block px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full text-xs">
                                            {{ $svcName }}
                                        </span>
                                    @endforeach
                                    @if($contactServices->count() > 2)
                                        <span class="inline-block px-2 py-0.5 bg-indigo-100 text-indigo-600 rounded-full text-xs font-medium">
                                            +{{ $contactServices->count() - 2 }}
                                        </span>
                                    @endif
                                    @if($contactServices->isEmpty())
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </div>
                            </td>
                            {{-- Profesional --}}
                            <td class="px-4 py-3 text-xs text-gray-600">
                                {{ $topStaff ?? '—' }}
                            </td>
                            {{-- Negocio --}}
                            <td class="px-4 py-3 text-xs text-gray-600">
                                {{ $topBranch ?? '—' }}
                            </td>
                            {{-- Reservas --}}
                            <td class="px-4 py-3">
                                <span class="font-semibold {{ $contact->appointments_count > 0 ? 'text-indigo-600' : 'text-gray-400' }}">
                                    {{ $contact->appointments_count }}
                                </span>
                            </td>
                            {{-- Última visita --}}
                            <td class="px-4 py-3 text-xs {{ $isInactive ? 'text-red-500' : 'text-gray-600' }}">
                                {{ $lastAppt ? $lastAppt->diffForHumans() : '—' }}
                            </td>
                            {{-- Primera visita --}}
                            <td class="px-4 py-3 text-xs text-gray-400">
                                @if($contact->appointments_min_scheduled_at)
                                    {{ \Carbon\Carbon::parse($contact->appointments_min_scheduled_at)->format('M Y') }}
                                @else
                                    —
                                @endif
                            </td>
                            {{-- Estado --}}
                            <td class="px-4 py-3">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-16 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-400">
                                    <svg class="w-10 h-10 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <p class="text-sm font-medium">No se encontraron clientes</p>
                                    @if($search || $filterService || $filterStaff || $filterBranch || $filterDateFrom || $filterDateTo || $filterStatus)
                                        <p class="text-xs">Probá ajustando los filtros</p>
                                    @else
                                        <p class="text-xs">Los clientes aparecerán aquí cuando se registren reservas</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        @if($customers->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between">
                <p class="text-xs text-gray-500">
                    Mostrando {{ $customers->firstItem() }}–{{ $customers->lastItem() }} de {{ number_format($customers->total()) }} clientes
                </p>
                <div>
                    {{ $customers->links() }}
                </div>
            </div>
        @else
            <div class="px-4 py-3 border-t border-gray-100">
                <p class="text-xs text-gray-500">{{ number_format($customers->total()) }} {{ $customers->total() === 1 ? 'cliente' : 'clientes' }}</p>
            </div>
        @endif
    </div>

</div>
```

- [ ] **Step 2: Verificar que la vista carga sin errores**

Abrir en el navegador: `http://localhost/clientes` (o el puerto que uses localmente).

Resultado esperado: la página carga sin errores 500, muestra el header "Base de Clientes" y la tabla (puede estar vacía si no hay datos).

- [ ] **Step 3: Commit**

```bash
git add resources/views/livewire/customers/customer-list.blade.php
git commit -m "feat: add customer-list blade view with stats, filters, table and pagination"
```

---

## Task 5: Verificación funcional end-to-end

- [ ] **Step 1: Verificar la página carga correctamente como admin**

Loguear con un usuario admin y navegar a `/clientes`. Verificar:
- El link "Clientes" aparece en la nav
- La página carga sin errores
- Las 4 stats muestran números (o ceros si no hay datos)
- La tabla muestra los contactos o el empty state

- [ ] **Step 2: Verificar los filtros funcionan**

Probar cada filtro uno a uno:
- Escribir en el buscador → la tabla se actualiza sin recargar la página
- Cambiar el select de servicios → tabla se filtra
- Cambiar el select de profesional → tabla se filtra
- Cambiar el select de negocio → tabla se filtra
- Seleccionar un estado → tabla se filtra
- Poner un rango de fechas → tabla se filtra

- [ ] **Step 3: Verificar el ordenamiento**

Hacer click en los headers "Cliente", "Reservas", "Última visita", "Primera visita":
- Al primer click ordena descendente (flecha abajo)
- Al segundo click ordena ascendente (flecha arriba)

- [ ] **Step 4: Verificar la exportación CSV**

1. Hacer click en "Exportar CSV"
2. Verificar que se descarga un archivo `clientes-export-YYYY-MM-DD.csv`
3. Abrir en Excel/Google Sheets y confirmar que tiene los encabezados correctos y datos reales

- [ ] **Step 5: Verificar que agentes NO pueden acceder**

Loguear con un usuario sin rol admin e intentar acceder a `/clientes`.
Resultado esperado: redirección (403 o redirect) — la ruta está protegida por `admin-only`.

- [ ] **Step 6: Commit final**

```bash
git add .
git commit -m "feat: complete base de clientes section - filters, stats, table, CSV export"
```

---

## Notas de implementación

- **Tenant filtering**: Se usa `Client::pluck('id')` en vez de `auth()->user()->client_id` porque los usuarios tienen `tenant_id`, no `client_id`. El `TenantScope` global en `Client` filtra automáticamente los negocios del tenant autenticado.
- **`Branch` model**: Si el modelo `Branch` no existe o usa otro nombre, ajustar el import en `CustomerList.php` y en la query de `$branches`.
- **Filtro de estado con `havingRaw`**: Requiere que `withCount`/`withMax` estén en la query. Si el ORM genera un alias diferente al esperado (`appointments_count`, `appointments_max_scheduled_at`), ajustar los nombres en `havingRaw`.
- **BOM en CSV**: El byte-order mark `\xEF\xBB\xBF` al inicio del CSV asegura que Excel en Windows muestre los acentos correctamente.
