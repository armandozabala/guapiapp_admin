# Agenda: Ver semana por profesional Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Agregar un botón de ojo en las columnas de profesionales de la agenda que carga la semana filtrada para ese profesional, con un chip pequeño para volver a la vista de todos.

**Architecture:** Dos métodos nuevos en `CalendarView.php` controlan el cambio de vista (`filterStaffId` + `view = 'week'`). La condición `$isStaffView` en el blade se ajusta para ser `false` cuando hay un staff seleccionado, permitiendo que la vista semanal regular tome control. El chip en el toolbar permite volver a la vista de columnas.

**Tech Stack:** Laravel 11, Livewire 3, Alpine.js, Tailwind CSS, PHPUnit/Livewire testing

---

## Mapa de archivos

| Archivo | Acción | Qué cambia |
|---|---|---|
| `app/Livewire/Calendar/CalendarView.php` | Modificar | Agregar `selectStaffWeek()` y `clearStaffWeek()` |
| `resources/views/livewire/calendar/calendar-view.blade.php` | Modificar | (1) Fix `$isStaffView` para excluir staff filtrado; (2) Botón ojo en columnas; (3) Chip en toolbar |
| `tests/Feature/StaffWeekFilterTest.php` | Crear | Tests Livewire para los dos métodos nuevos |

---

## Task 1: Métodos PHP en CalendarView

**Files:**
- Modify: `app/Livewire/Calendar/CalendarView.php`
- Test: `tests/Feature/StaffWeekFilterTest.php`

- [ ] **Step 1: Crear el archivo de test**

Crear `tests/Feature/StaffWeekFilterTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Livewire\Calendar\CalendarView;
use App\Models\Client;
use App\Models\StaffMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StaffWeekFilterTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin  = User::factory()->create(['role' => 'admin']);
        $this->client = Client::factory()->create();
    }

    public function test_select_staff_week_sets_filter_and_week_view(): void
    {
        $staff = StaffMember::create([
            'client_id' => $this->client->id,
            'name'      => 'Ana Pérez',
            'color'     => '#6366f1',
            'active'    => true,
        ]);

        Livewire::actingAs($this->admin)
            ->test(CalendarView::class)
            ->set('filterClientId', $this->client->id)
            ->call('selectStaffWeek', $staff->id)
            ->assertSet('filterStaffId', $staff->id)
            ->assertSet('view', 'week');
    }

    public function test_clear_staff_week_resets_filter_and_view(): void
    {
        $staff = StaffMember::create([
            'client_id' => $this->client->id,
            'name'      => 'Ana Pérez',
            'color'     => '#6366f1',
            'active'    => true,
        ]);

        Livewire::actingAs($this->admin)
            ->test(CalendarView::class)
            ->set('filterClientId', $this->client->id)
            ->set('filterStaffId', $staff->id)
            ->set('view', 'week')
            ->call('clearStaffWeek')
            ->assertSet('filterStaffId', null)
            ->assertSet('view', '3days');
    }
}
```

- [ ] **Step 2: Ejecutar tests y verificar que fallan**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin
php artisan test tests/Feature/StaffWeekFilterTest.php
```

Esperado: FAIL — `Call to undefined method ... selectStaffWeek()`

- [ ] **Step 3: Agregar los dos métodos en CalendarView.php**

Abrir `app/Livewire/Calendar/CalendarView.php`. Después del método `selectClient()` (~línea 263), agregar:

```php
public function selectStaffWeek(int $staffId): void
{
    $this->filterStaffId = $staffId;
    $this->view          = 'week';
    $this->currentDate   = now()->format('Y-m-d');
}

public function clearStaffWeek(): void
{
    $this->filterStaffId = null;
    $this->view          = '3days';
}
```

- [ ] **Step 4: Ejecutar tests y verificar que pasan**

```bash
php artisan test tests/Feature/StaffWeekFilterTest.php
```

Esperado:
```
PASS  Tests\Feature\StaffWeekFilterTest
✓ select staff week sets filter and week view
✓ clear staff week resets filter and view
```

- [ ] **Step 5: Commit**

```bash
git add app/Livewire/Calendar/CalendarView.php tests/Feature/StaffWeekFilterTest.php
git commit -m "feat(agenda): add selectStaffWeek and clearStaffWeek methods"
```

---

## Task 2: Fix $isStaffView para excluir staff filtrado

**Files:**
- Modify: `resources/views/livewire/calendar/calendar-view.blade.php` (~línea 94)

**Contexto crítico:** La variable `$isStaffView` controla si el blade muestra la vista de columnas por profesional o la vista de semana/días regular. Actualmente es `true` siempre que haya staff, así que aunque `view = 'week'` esté seteado, siempre se muestra la vista de columnas. Al agregar `&& !$filterStaffId`, cuando hay un profesional seleccionado, `$isStaffView` pasa a ser `false` y la vista de semana toma control, mostrando las citas ya filtradas por `filterStaffId` (esa lógica ya existe en el render de CalendarView.php).

- [ ] **Step 1: Localizar la línea de $isStaffView**

En `resources/views/livewire/calendar/calendar-view.blade.php`, línea ~94:

```blade
    $isStaffView = $filterClientId && $staffMembers->isNotEmpty();
```

- [ ] **Step 2: Agregar la condición de exclusión**

Reemplazar esa línea por:

```blade
    $isStaffView = $filterClientId && $staffMembers->isNotEmpty() && !$filterStaffId;
```

- [ ] **Step 3: Verificar manualmente que la vista cambia**

En el navegador, con un negocio con 2+ profesionales:
1. Ir a la agenda → se ven columnas de profesionales (isStaffView true, filterStaffId null)
2. Desde el select mobile de empleado, seleccionar uno → debe cambiar a vista de días para ese profesional (isStaffView false)
3. Limpiar el select → vuelven las columnas

- [ ] **Step 4: Commit**

```bash
git add resources/views/livewire/calendar/calendar-view.blade.php
git commit -m "fix(agenda): exclude filtered staff from isStaffView to allow week view"
```

---

## Task 3: Botón ojo en cabeceras de columna

**Files:**
- Modify: `resources/views/livewire/calendar/calendar-view.blade.php` (~línea 1028)

- [ ] **Step 1: Localizar el bloque de cabecera de columna**

En `calendar-view.blade.php`, dentro del `@foreach($staffMembers as $staff)` de la sección "Columnas por empleado" (~línea 1009), encontrar la línea:

```blade
        <span class="text-[10px] font-medium {{ $sc > 0 ? 'text-indigo-500' : 'text-gray-300' }} leading-none">
            {{ $sc > 0 ? $sc . ' ' . ($sc === 1 ? 'cita' : 'citas') : 'libre' }}
        </span>
        @if($staffBookingUrl)
        <button wire:click="openShareForStaff({{ $staff->id }})"
```

- [ ] **Step 2: Insertar el botón ojo entre el contador y el de compartir**

Reemplazar ese bloque por:

```blade
        <span class="text-[10px] font-medium {{ $sc > 0 ? 'text-indigo-500' : 'text-gray-300' }} leading-none">
            {{ $sc > 0 ? $sc . ' ' . ($sc === 1 ? 'cita' : 'citas') : 'libre' }}
        </span>
        @if($staffMembers->count() > 1)
        <button wire:click="selectStaffWeek({{ $staff->id }})"
            wire:loading.attr="disabled"
            wire:loading.class="opacity-50 cursor-wait"
            wire:target="selectStaffWeek({{ $staff->id }})"
            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500 hover:bg-indigo-50 hover:text-indigo-600 transition mt-0.5"
            title="Ver semana de {{ $staff->name }}">
            <span wire:loading.remove wire:target="selectStaffWeek({{ $staff->id }})">
                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </span>
            <span wire:loading wire:target="selectStaffWeek({{ $staff->id }})">
                <svg class="w-3 h-3 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </span>
            Semana
        </button>
        @endif
        @if($staffBookingUrl)
        <button wire:click="openShareForStaff({{ $staff->id }})"
```

- [ ] **Step 3: Verificar visualmente**

En el navegador con 2+ profesionales activos, confirmar:
- El botón `👁 Semana` aparece en gris debajo de cada columna
- Al hacer click: spinner → recarga → vista semanal filtrada para ese profesional

- [ ] **Step 4: Commit**

```bash
git add resources/views/livewire/calendar/calendar-view.blade.php
git commit -m "feat(agenda): add eye/semana button in staff column headers"
```

---

## Task 4: Chip de profesional seleccionado en el toolbar

**Files:**
- Modify: `resources/views/livewire/calendar/calendar-view.blade.php` (~línea 527, toolbar principal)

- [ ] **Step 1: Localizar el punto de inserción en el toolbar**

Buscar en el archivo la línea:
```blade
                {{-- Vista dropdown desktop (oculto en staff view) --}}
```
Está alrededor de la línea 527, dentro del bloque de controles del toolbar principal del calendario.

- [ ] **Step 2: Insertar el chip justo antes de ese comentario**

```blade
                {{-- Chip: profesional seleccionado (solo cuando filterStaffId está activo) --}}
                @if($filterStaffId && $filterClientId)
                @php
                    $chipStaff = $staffMembers->firstWhere('id', $filterStaffId);
                @endphp
                @if($chipStaff)
                <div class="flex items-center gap-1.5 border border-indigo-200 bg-indigo-50 rounded-lg px-2 py-1.5 shrink-0">
                    @if($chipStaff->avatar_path)
                        <img src="{{ asset('uploads/' . $chipStaff->avatar_path) }}"
                             class="w-5 h-5 rounded-full object-cover shrink-0">
                    @else
                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[9px] font-bold shrink-0"
                             style="background-color: {{ $chipStaff->color }}">
                            {{ strtoupper(mb_substr($chipStaff->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="text-xs font-semibold text-indigo-700 max-w-[90px] truncate">{{ $chipStaff->name }}</span>
                    @if($staffMembers->count() > 1)
                    <button wire:click="clearStaffWeek"
                        class="text-indigo-400 hover:text-indigo-700 transition ml-0.5"
                        title="Volver a todos los profesionales">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    @endif
                </div>
                @endif
                @endif
                {{-- Vista dropdown desktop (oculto en staff view) --}}
```

- [ ] **Step 3: Verificar el flujo completo en el navegador**

1. Agenda con 2+ profesionales → se ven columnas, no hay chip
2. Click `👁 Semana` en "Ana" → spinner → vista semanal de Ana
3. Chip aparece: `[A] Ana [×]`
4. Click `×` → vuelve a vista de columnas de todos los profesionales
5. Con 1 solo profesional: botón ojo no aparece, chip tampoco muestra X

- [ ] **Step 4: Ejecutar la suite de tests completa**

```bash
php artisan test
```

Esperado: todos los tests pasan.

- [ ] **Step 5: Commit final**

```bash
git add resources/views/livewire/calendar/calendar-view.blade.php
git commit -m "feat(agenda): add selected professional chip with X in calendar toolbar"
```

---

## Checklist de criterios de aceptación

- [ ] `$isStaffView` es `false` cuando `filterStaffId` está seteado → permite ver semana regular
- [ ] Botón ojo solo aparece cuando hay 2+ profesionales
- [ ] Al hacer click, el botón muestra spinner mientras recarga
- [ ] La vista cambia a semana (`view = 'week'`) filtrada por ese profesional
- [ ] El chip aparece con foto/inicial + nombre del profesional seleccionado
- [ ] El chip muestra X solo si hay 2+ profesionales
- [ ] Hacer click en X vuelve a la vista de columnas (staff view)
- [ ] Tests pasan sin regresiones
