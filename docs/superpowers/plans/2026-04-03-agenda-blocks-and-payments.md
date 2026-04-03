# Agenda Blocks & Appointment Payments Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add two features to the calendar: (1) admin can block time ranges with a reason, and (2) appointments track deposit/final payments with visual badges.

**Architecture:** Three new DB tables (agenda_blocks, appointment_payments + price column on services). Logic added to existing `CalendarView` Livewire component. `ServiceList` gains a price field. New models `AgendaBlock` and `AppointmentPayment`.

**Tech Stack:** Laravel 13, Livewire 3, Tailwind CSS, Carbon, PHP 8.3, SQLite (test) / MySQL (prod).

---

## File Map

| File | Action | Purpose |
|---|---|---|
| `database/migrations/*_create_agenda_blocks_table.php` | Create | agenda_blocks table |
| `database/migrations/*_add_price_to_services_table.php` | Create | price column on services |
| `database/migrations/*_create_appointment_payments_table.php` | Create | appointment_payments table |
| `app/Models/AgendaBlock.php` | Create | AgendaBlock model with scopes |
| `app/Models/AppointmentPayment.php` | Create | AppointmentPayment model |
| `app/Models/Appointment.php` | Modify | Add payments() relation + payment_status accessor |
| `app/Models/Service.php` | Modify | Add price to fillable/casts |
| `database/factories/ServiceFactory.php` | Modify | Add price field |
| `app/Livewire/Calendar/CalendarView.php` | Modify | Add block + payment methods/properties |
| `app/Livewire/Services/ServiceList.php` | Modify | Add price field |
| `resources/views/livewire/calendar/calendar-view.blade.php` | Modify | Block button+modal+strips, payment badges+modal |
| `resources/views/livewire/services/service-list.blade.php` | Modify | Add price input to form |
| `tests/Feature/AgendaBlockTest.php` | Create | Tests for block CRUD and validation |
| `tests/Feature/AppointmentPaymentTest.php` | Create | Tests for payment registration and badges |

---

## Task 1: Migrations

**Files:**
- Create: `database/migrations/*_create_agenda_blocks_table.php`
- Create: `database/migrations/*_add_price_to_services_table.php`
- Create: `database/migrations/*_create_appointment_payments_table.php`

- [ ] **Step 1: Generate the three migration files**

```bash
cd /path/to/project
php artisan make:migration create_agenda_blocks_table
php artisan make:migration add_price_to_services_table
php artisan make:migration create_appointment_payments_table
```

- [ ] **Step 2: Fill in agenda_blocks migration**

Open the generated `*_create_agenda_blocks_table.php` and replace the `up()` method:

```php
public function up(): void
{
    Schema::create('agenda_blocks', function (Blueprint $table) {
        $table->id();
        $table->dateTime('starts_at');
        $table->dateTime('ends_at');
        $table->boolean('all_day')->default(false);
        $table->string('reason');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('agenda_blocks');
}
```

- [ ] **Step 3: Fill in add_price_to_services migration**

Open the generated `*_add_price_to_services_table.php`:

```php
public function up(): void
{
    Schema::table('services', function (Blueprint $table) {
        $table->decimal('price', 10, 2)->nullable()->after('duration_minutes');
    });
}

public function down(): void
{
    Schema::table('services', function (Blueprint $table) {
        $table->dropColumn('price');
    });
}
```

- [ ] **Step 4: Fill in appointment_payments migration**

Open the generated `*_create_appointment_payments_table.php`:

```php
public function up(): void
{
    Schema::create('appointment_payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
        $table->enum('type', ['abono', 'final']);
        $table->decimal('amount', 10, 2);
        $table->enum('method', ['efectivo', 'transferencia', 'tarjeta', 'otro']);
        $table->dateTime('paid_at');
        $table->string('notes')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('appointment_payments');
}
```

- [ ] **Step 5: Run migrations**

```bash
php artisan migrate
```

Expected output: three new migrations applied with no errors.

- [ ] **Step 6: Commit**

```bash
git add database/migrations/
git commit -m "feat: add agenda_blocks, appointment_payments migrations and price to services"
```

---

## Task 2: Models

**Files:**
- Create: `app/Models/AgendaBlock.php`
- Create: `app/Models/AppointmentPayment.php`
- Modify: `app/Models/Appointment.php`
- Modify: `app/Models/Service.php`
- Modify: `database/factories/ServiceFactory.php`

- [ ] **Step 1: Create AgendaBlock model**

Create `app/Models/AgendaBlock.php`:

```php
<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class AgendaBlock extends Model
{
    protected $fillable = ['starts_at', 'ends_at', 'all_day', 'reason'];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
        'all_day'   => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('ends_at', '>', now());
    }

    public function scopeOverlapping($query, Carbon $start, Carbon $end)
    {
        return $query->where('starts_at', '<', $end)
                     ->where('ends_at', '>', $start);
    }
}
```

- [ ] **Step 2: Create AppointmentPayment model**

Create `app/Models/AppointmentPayment.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentPayment extends Model
{
    protected $fillable = ['appointment_id', 'type', 'amount', 'method', 'paid_at', 'notes'];

    protected $casts = [
        'paid_at' => 'datetime',
        'amount'  => 'decimal:2',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
```

- [ ] **Step 3: Update Appointment model**

In `app/Models/Appointment.php`, add the `payments` relation and `payment_status` accessor.

Add this import at the top (after the existing `use` statements):

```php
use Illuminate\Database\Eloquent\Relations\HasMany;
```

Add these methods to the class body (after the existing `isCancelled()` method):

```php
public function payments(): HasMany
{
    return $this->hasMany(AppointmentPayment::class);
}

public function getPaymentStatusAttribute(): string
{
    $payments = $this->relationLoaded('payments') ? $this->payments : $this->payments()->get();
    if ($payments->where('type', 'final')->isNotEmpty()) {
        return 'paid';
    }
    if ($payments->where('type', 'abono')->isNotEmpty()) {
        return 'partial';
    }
    return 'unpaid';
}
```

- [ ] **Step 4: Update Service model**

In `app/Models/Service.php`, update `$fillable` and `$casts`:

```php
protected $fillable = ['client_id', 'name', 'duration_minutes', 'price', 'active'];

protected $casts = [
    'active'           => 'boolean',
    'duration_minutes' => 'integer',
    'price'            => 'decimal:2',
];
```

- [ ] **Step 5: Update ServiceFactory**

In `database/factories/ServiceFactory.php`, add `price` to the definition:

```php
public function definition(): array
{
    return [
        'client_id'        => Client::factory(),
        'name'             => fake()->randomElement(['Corte', 'Tintura', 'Peinado', 'Masaje', 'Manicure']),
        'duration_minutes' => fake()->randomElement([30, 45, 60, 90, 120]),
        'price'            => fake()->randomElement([50000, 80000, 100000, 150000, null]),
        'active'           => true,
    ];
}
```

- [ ] **Step 6: Commit**

```bash
git add app/Models/AgendaBlock.php app/Models/AppointmentPayment.php app/Models/Appointment.php app/Models/Service.php database/factories/ServiceFactory.php
git commit -m "feat: add AgendaBlock and AppointmentPayment models, update Appointment and Service"
```

---

## Task 3: Agenda Blocks — CalendarView Backend

**Files:**
- Modify: `app/Livewire/Calendar/CalendarView.php`

- [ ] **Step 1: Write failing test**

Create `tests/Feature/AgendaBlockTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Livewire\Calendar\CalendarView;
use App\Models\AgendaBlock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AgendaBlockTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_block(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('openBlock')
            ->set('blockDate', '2026-05-10')
            ->set('blockAllDay', false)
            ->set('blockStartTime', '09:00')
            ->set('blockEndTime', '12:00')
            ->set('blockReason', 'Mantenimiento')
            ->call('saveBlock');

        $this->assertDatabaseHas('agenda_blocks', [
            'reason'  => 'Mantenimiento',
            'all_day' => false,
        ]);
    }

    public function test_non_admin_cannot_create_block(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        Livewire::actingAs($user)
            ->test(CalendarView::class)
            ->call('openBlock')
            ->set('blockDate', '2026-05-10')
            ->set('blockReason', 'Test')
            ->call('saveBlock')
            ->assertForbidden();
    }

    public function test_admin_can_create_all_day_block(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('openBlock')
            ->set('blockDate', '2026-05-10')
            ->set('blockAllDay', true)
            ->set('blockReason', 'Feriado')
            ->call('saveBlock');

        $block = AgendaBlock::first();
        $this->assertNotNull($block);
        $this->assertTrue($block->all_day);
        $this->assertEquals('2026-05-10 00:00:00', $block->starts_at->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-05-10 23:59:59', $block->ends_at->format('Y-m-d H:i:s'));
    }

    public function test_admin_can_delete_block(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $block = AgendaBlock::create([
            'starts_at' => '2026-05-10 09:00:00',
            'ends_at'   => '2026-05-10 12:00:00',
            'all_day'   => false,
            'reason'    => 'Test',
        ]);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('askDeleteBlock', $block->id)
            ->call('deleteBlock');

        $this->assertDatabaseMissing('agenda_blocks', ['id' => $block->id]);
    }
}
```

- [ ] **Step 2: Run test to confirm it fails**

```bash
php artisan test tests/Feature/AgendaBlockTest.php
```

Expected: FAIL — methods `openBlock`, `saveBlock`, etc. don't exist yet.

- [ ] **Step 3: Add block properties to CalendarView**

In `app/Livewire/Calendar/CalendarView.php`, add these public properties after the existing `public bool $showShare = false;` line:

```php
// Block modal
public bool $showBlock = false;
public string $blockDate = '';
public string $blockStartTime = '08:00';
public string $blockEndTime = '18:00';
public bool $blockAllDay = false;
public string $blockReason = '';
public ?int $confirmBlockId = null;
public bool $showConfirmBlock = false;
```

- [ ] **Step 4: Add AgendaBlock import to CalendarView**

Add to the `use` imports at the top of the file:

```php
use App\Models\AgendaBlock;
```

- [ ] **Step 5: Add block methods to CalendarView**

Add these methods to the class, after the existing `cancel()` method:

```php
public function openBlock(): void
{
    $this->reset(['blockDate', 'blockStartTime', 'blockEndTime', 'blockAllDay', 'blockReason']);
    $this->blockDate      = $this->currentDate;
    $this->blockStartTime = '08:00';
    $this->blockEndTime   = '18:00';
    $this->showBlock = true;
}

public function saveBlock(): void
{
    $this->authorize('manage-clients');

    $this->validate([
        'blockDate'   => 'required|date',
        'blockReason' => 'required|string|max:255',
    ], [
        'blockDate.required'   => 'La fecha es requerida.',
        'blockReason.required' => 'El motivo es requerido.',
    ]);

    if (!$this->blockAllDay) {
        $this->validate([
            'blockStartTime' => 'required',
            'blockEndTime'   => 'required',
        ]);
        if ($this->blockEndTime <= $this->blockStartTime) {
            $this->addError('blockEndTime', 'La hora fin debe ser posterior a la hora inicio.');
            return;
        }
        $starts = \Carbon\Carbon::parse("{$this->blockDate} {$this->blockStartTime}");
        $ends   = \Carbon\Carbon::parse("{$this->blockDate} {$this->blockEndTime}");
    } else {
        $starts = \Carbon\Carbon::parse($this->blockDate)->startOfDay();
        $ends   = \Carbon\Carbon::parse($this->blockDate)->endOfDay();
    }

    AgendaBlock::create([
        'starts_at' => $starts,
        'ends_at'   => $ends,
        'all_day'   => $this->blockAllDay,
        'reason'    => $this->blockReason,
    ]);

    $this->showBlock = false;
}

public function askDeleteBlock(int $id): void
{
    $this->confirmBlockId   = $id;
    $this->showConfirmBlock = true;
}

public function deleteBlock(): void
{
    if (!$this->confirmBlockId) return;
    $this->authorize('manage-clients');
    AgendaBlock::findOrFail($this->confirmBlockId)->delete();
    $this->showConfirmBlock = false;
    $this->confirmBlockId   = null;
}
```

- [ ] **Step 6: Add block validation in saveCreate**

In `saveCreate()`, add this block after the `$endsAt` line and before the `if ($this->createContactType === 'new')` block:

```php
$conflict = AgendaBlock::active()->overlapping($scheduledAt, $endsAt)->first();
if ($conflict) {
    $this->addError('createDate', "Ese horario está bloqueado: {$conflict->reason}");
    return;
}
```

- [ ] **Step 7: Pass blocks to render**

In the `render()` method, add this query before the `return view(...)` call:

```php
$blocks = AgendaBlock::overlapping($start, $end)->get();

$blocksByDay = [];
foreach ($blocks as $block) {
    $cursor = $block->starts_at->copy()->startOfDay();
    $endDay = $block->ends_at->copy()->startOfDay();
    while ($cursor->lte($endDay)) {
        $blocksByDay[$cursor->format('Y-m-d')][] = $block;
        $cursor->addDay();
    }
}
```

Update the `return view(...)` to include `blocks` and `blocksByDay`:

```php
return view('livewire.calendar.calendar-view', [
    'appointments'   => $query->get(),
    'clients'        => $clients,
    'dateLabel'      => $dateLabel,
    'editServices'   => $editServices,
    'createServices' => $createServices,
    'createContacts' => $createContacts,
    'blocks'         => $blocks,
    'blocksByDay'    => $blocksByDay,
]);
```

- [ ] **Step 8: Run test to confirm it passes**

```bash
php artisan test tests/Feature/AgendaBlockTest.php
```

Expected: all 4 tests PASS.

- [ ] **Step 9: Commit**

```bash
git add app/Livewire/Calendar/CalendarView.php app/Models/AgendaBlock.php tests/Feature/AgendaBlockTest.php
git commit -m "feat: add agenda block logic to CalendarView with validation"
```

---

## Task 4: Agenda Blocks — UI

**Files:**
- Modify: `resources/views/livewire/calendar/calendar-view.blade.php`

- [ ] **Step 1: Add "Bloquear horario" button**

In the top bar `<div class="flex items-center gap-2 flex-wrap">` (around line 87), add this button right after the "Nueva cita" button:

```blade
<button wire:click="openBlock"
    class="flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm shrink-0">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
    </svg>
    Bloquear horario
</button>
```

- [ ] **Step 2: Add block visual strips in time grid (day/week view)**

In the `{{-- Appointment blocks --}}` section inside the day column loop (after the `@foreach($dayAppts as $appt)` block closes with `@endforeach`), add the blocks rendering:

```blade
{{-- Agenda blocks --}}
@foreach($blocksByDay[$dayKey] ?? [] as $block)
    @php
        if ($block->all_day) {
            $blockTop    = 0;
            $blockHeight = $totalHeight;
        } else {
            $bStartH = (int) $block->starts_at->format('H');
            $bStartM = (int) $block->starts_at->format('i');
            $bEndH   = (int) $block->ends_at->format('H');
            $bEndM   = (int) $block->ends_at->format('i');
            $blockTop    = max(0, ($bStartH - $hourStart) * $pxPerHour + ($bStartM / 60 * $pxPerHour));
            $blockEndPx  = min($totalHeight, ($bEndH - $hourStart) * $pxPerHour + ($bEndM / 60 * $pxPerHour));
            $blockHeight = max(20, $blockEndPx - $blockTop);
        }
    @endphp
    <div class="absolute left-0 right-0 z-30 bg-red-100/70 border-l-4 border-red-400 cursor-pointer
                hover:bg-red-100/90 transition-colors group/block"
         style="top: {{ $blockTop + 12 }}px; height: {{ $blockHeight }}px;"
         wire:click="askDeleteBlock({{ $block->id }})"
         title="Bloqueo: {{ $block->reason }} — Click para eliminar">
        <div class="px-2 pt-1 flex items-center gap-1 overflow-hidden">
            <svg class="w-3 h-3 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <span class="text-xs font-semibold text-red-600 truncate">{{ $block->reason }}</span>
        </div>
    </div>
@endforeach
```

- [ ] **Step 3: Add block indicator in month view**

In the month view grid, inside the day cell (after `@if($inMonth && count($dayAppts) > 0)` block, around line 257), add a block indicator:

```blade
@if(count($blocksByDay[$dayKey] ?? []) > 0)
    <div class="w-2 h-2 rounded-full bg-red-400 inline-block ml-1" title="Horario bloqueado"></div>
@endif
```

- [ ] **Step 4: Add block creation modal**

At the bottom of the file, before the last `</div>` closing tag, add the block modal:

```blade
{{-- ── Modal bloqueo de horario ────────────────────────── --}}
@if($showBlock)
    <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
         wire:click.self="$set('showBlock', false)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md"
             @keydown.escape.window="$wire.set('showBlock', false)">

            <div class="flex items-center justify-between px-6 py-4 border-b">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Bloquear horario</h3>
                </div>
                <button wire:click="$set('showBlock', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit="saveBlock" class="px-6 py-5 space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha <span class="text-red-500">*</span></label>
                    <input wire:model="blockDate" type="date"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    @error('blockDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input wire:model.live="blockAllDay" type="checkbox" id="blockAllDay"
                        class="w-4 h-4 text-red-500 rounded focus:ring-red-500">
                    <label for="blockAllDay" class="text-sm font-medium text-gray-700">Todo el día</label>
                </div>

                @if(!$blockAllDay)
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Hora inicio <span class="text-red-500">*</span></label>
                            <input wire:model="blockStartTime" type="time"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            @error('blockStartTime') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Hora fin <span class="text-red-500">*</span></label>
                            <input wire:model="blockEndTime" type="time"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            @error('blockEndTime') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Motivo <span class="text-red-500">*</span></label>
                    <input wire:model="blockReason" type="text" placeholder="Ej: Feriado, Mantenimiento, Vacaciones..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    @error('blockReason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg text-sm font-semibold transition">
                        Guardar bloqueo
                    </button>
                    <button type="button" wire:click="$set('showBlock', false)"
                        class="flex-1 border border-gray-300 text-gray-700 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

{{-- ── Confirm delete block ────────────────────────────── --}}
@if($showConfirmBlock)
    <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Eliminar bloqueo</h3>
            <p class="text-sm text-gray-500 mb-5">¿Estás seguro de que querés eliminar este bloqueo de horario?</p>
            <div class="flex gap-3">
                <button wire:click="deleteBlock"
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg text-sm font-semibold transition">
                    Sí, eliminar
                </button>
                <button wire:click="$set('showConfirmBlock', false)"
                    class="flex-1 border border-gray-300 text-gray-700 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
@endif
```

- [ ] **Step 5: Verify visually in browser**

Open http://127.0.0.1:8000, log in as admin, go to Agenda. Verify:
- "Bloquear horario" button appears in red next to "Nueva cita"
- Clicking it opens the block modal
- Creating a block shows a red strip in the calendar
- Clicking the strip shows delete confirmation

- [ ] **Step 6: Commit**

```bash
git add resources/views/livewire/calendar/calendar-view.blade.php
git commit -m "feat: add agenda block UI — button, modal, and visual strips in calendar"
```

---

## Task 5: Payments — Service Price Field

**Files:**
- Modify: `app/Livewire/Services/ServiceList.php`
- Modify: `resources/views/livewire/services/service-list.blade.php`

- [ ] **Step 1: Write failing test**

Create `tests/Feature/AppointmentPaymentTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Livewire\Calendar\CalendarView;
use App\Livewire\Services\ServiceList;
use App\Models\Appointment;
use App\Models\AppointmentPayment;
use App\Models\Client;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AppointmentPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_set_service_price(): void
    {
        $admin  = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create();
        $service = Service::factory()->create(['client_id' => $client->id, 'price' => null]);

        Livewire::actingAs($admin)
            ->test(ServiceList::class, ['client' => $client])
            ->call('openEdit', $service->id)
            ->set('price', '80000')
            ->call('save');

        $this->assertDatabaseHas('services', ['id' => $service->id, 'price' => 80000]);
    }

    public function test_admin_can_register_abono(): void
    {
        $admin       = User::factory()->create(['role' => 'admin']);
        $appointment = Appointment::factory()->create();

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('openPayment', $appointment->id)
            ->set('paymentType', 'abono')
            ->set('paymentAmount', '30000')
            ->set('paymentMethod', 'efectivo')
            ->set('paymentDate', now()->format('Y-m-d'))
            ->call('savePayment');

        $this->assertDatabaseHas('appointment_payments', [
            'appointment_id' => $appointment->id,
            'type'           => 'abono',
            'amount'         => 30000,
            'method'         => 'efectivo',
        ]);
    }

    public function test_admin_can_register_final_payment(): void
    {
        $admin       = User::factory()->create(['role' => 'admin']);
        $appointment = Appointment::factory()->create();
        AppointmentPayment::create([
            'appointment_id' => $appointment->id,
            'type'           => 'abono',
            'amount'         => 30000,
            'method'         => 'efectivo',
            'paid_at'        => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('openPayment', $appointment->id)
            ->set('paymentType', 'final')
            ->set('paymentAmount', '70000')
            ->set('paymentMethod', 'transferencia')
            ->set('paymentDate', now()->format('Y-m-d'))
            ->call('savePayment');

        $this->assertDatabaseHas('appointment_payments', [
            'appointment_id' => $appointment->id,
            'type'           => 'final',
            'amount'         => 70000,
        ]);
    }

    public function test_payment_status_returns_correct_values(): void
    {
        $appointment = Appointment::factory()->create();
        $this->assertEquals('unpaid', $appointment->payment_status);

        AppointmentPayment::create([
            'appointment_id' => $appointment->id,
            'type'           => 'abono',
            'amount'         => 30000,
            'method'         => 'efectivo',
            'paid_at'        => now(),
        ]);

        $appointment->refresh()->load('payments');
        $this->assertEquals('partial', $appointment->payment_status);

        AppointmentPayment::create([
            'appointment_id' => $appointment->id,
            'type'           => 'final',
            'amount'         => 70000,
            'method'         => 'transferencia',
            'paid_at'        => now(),
        ]);

        $appointment->refresh()->load('payments');
        $this->assertEquals('paid', $appointment->payment_status);
    }
}
```

- [ ] **Step 2: Run test to confirm it fails**

```bash
php artisan test tests/Feature/AppointmentPaymentTest.php
```

Expected: FAIL — `price` field and payment methods don't exist yet.

- [ ] **Step 3: Add price property to ServiceList**

In `app/Livewire/Services/ServiceList.php`:

Add `public string $price = '';` after the existing `public string $duration_minutes = '';` property.

Update `$rules` to include price:

```php
protected array $rules = [
    'name'             => 'required|string|max:255',
    'duration_minutes' => 'required|integer|min:5|max:480',
    'price'            => 'nullable|numeric|min:0',
];
```

Update `openCreate()` reset call:
```php
$this->reset(['name', 'duration_minutes', 'price', 'editingId']);
```

Update `openEdit()` to load price:
```php
$this->price = $service->price !== null ? (string) $service->price : '';
```

Update `save()` reset call:
```php
$this->reset(['name', 'duration_minutes', 'price', 'editingId', 'showForm']);
```

- [ ] **Step 4: Add price input to service form view**

In `resources/views/livewire/services/service-list.blade.php`, add a price input between the duration_minutes input div and the save button, inside `<div class="flex gap-3 items-start">`:

```blade
<div class="w-36">
    <div class="relative">
        <span class="absolute left-3 top-2.5 text-xs text-gray-400">$</span>
        <input wire:model="price" type="number" placeholder="0" min="0" step="100"
            class="w-full border border-gray-300 rounded-lg pl-6 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
    </div>
    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
```

Also display price in the service list rows. In the service row, after `<span class="text-gray-400 text-xs ml-2">{{ $service->duration_label }}</span>`, add:

```blade
@if($service->price)
    <span class="text-gray-500 text-xs ml-2 font-medium">${{ number_format($service->price, 0, ',', '.') }}</span>
@endif
```

- [ ] **Step 5: Run price-related test**

```bash
php artisan test tests/Feature/AppointmentPaymentTest.php::test_admin_can_set_service_price
```

Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Livewire/Services/ServiceList.php resources/views/livewire/services/service-list.blade.php
git commit -m "feat: add price field to services"
```

---

## Task 6: Payments — CalendarView Backend

**Files:**
- Modify: `app/Livewire/Calendar/CalendarView.php`

- [ ] **Step 1: Add AppointmentPayment import**

Add to the `use` imports at the top of `CalendarView.php`:

```php
use App\Models\AppointmentPayment;
```

- [ ] **Step 2: Add payment properties**

Add after the block properties (after `public bool $showConfirmBlock = false;`):

```php
// Payment modal
public bool $showPayment = false;
public ?int $paymentAppointmentId = null;
public string $paymentType = 'abono';
public string $paymentAmount = '';
public string $paymentMethod = 'efectivo';
public string $paymentDate = '';
public string $paymentNotes = '';
```

- [ ] **Step 3: Add payment methods**

Add after the `deleteBlock()` method:

```php
public function openPayment(int $appointmentId): void
{
    $appt = Appointment::with(['payments', 'service'])->findOrFail($appointmentId);
    $this->authorize('access-client', $appt->client);

    $this->paymentAppointmentId = $appointmentId;
    $this->paymentDate          = now()->format('Y-m-d');
    $this->paymentMethod        = 'efectivo';
    $this->paymentNotes         = '';

    $hasAbono = $appt->payments->where('type', 'abono')->isNotEmpty();
    $this->paymentType   = $hasAbono ? 'final' : 'abono';
    $this->paymentAmount = $appt->service?->price ? (string) $appt->service->price : '';

    $this->showPayment = true;
}

public function savePayment(): void
{
    $appt = Appointment::with(['payments', 'client'])->findOrFail($this->paymentAppointmentId);
    $this->authorize('access-client', $appt->client);

    $this->validate([
        'paymentAmount' => 'required|numeric|min:0.01',
        'paymentMethod' => 'required|in:efectivo,transferencia,tarjeta,otro',
        'paymentDate'   => 'required|date',
    ], [
        'paymentAmount.required' => 'El monto es requerido.',
        'paymentAmount.min'      => 'El monto debe ser mayor a cero.',
        'paymentMethod.required' => 'El medio de pago es requerido.',
        'paymentDate.required'   => 'La fecha es requerida.',
    ]);

    AppointmentPayment::create([
        'appointment_id' => $appt->id,
        'type'           => $this->paymentType,
        'amount'         => $this->paymentAmount,
        'method'         => $this->paymentMethod,
        'paid_at'        => \Carbon\Carbon::parse($this->paymentDate),
        'notes'          => $this->paymentNotes ?: null,
    ]);

    $this->showPayment = false;
}
```

- [ ] **Step 4: Eager-load payments in render**

In the `render()` method, update the `$query` Appointment query to include `payments`:

```php
$query = Appointment::with(['contact', 'client', 'service', 'payments'])
    ->whereBetween('scheduled_at', [$start, $end])
    ->where('status', '!=', 'cancelled')
    ->orderBy('scheduled_at');
```

- [ ] **Step 5: Run payment tests**

```bash
php artisan test tests/Feature/AppointmentPaymentTest.php
```

Expected: all 4 tests PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Livewire/Calendar/CalendarView.php
git commit -m "feat: add payment registration logic to CalendarView"
```

---

## Task 7: Payments — UI (Badges + Modal)

**Files:**
- Modify: `resources/views/livewire/calendar/calendar-view.blade.php`

- [ ] **Step 1: Add payment status badge to appointment card (time grid)**

In the appointment block rendering (the `<div class="absolute left-1.5 right-1.5 ...">` block), add a payment badge inside the card, after the `{{-- Pending dot --}}` comment block:

```blade
{{-- Payment badge --}}
@php $ps = $appt->payment_status; @endphp
@if($ps === 'paid')
    <div class="absolute top-1 right-6 bg-green-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full leading-none">✓</div>
@elseif($ps === 'partial')
    <div class="absolute top-1 right-6 bg-yellow-400 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full leading-none">$</div>
@else
    <div class="absolute top-1 right-6 bg-red-400 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full leading-none">!</div>
@endif
```

- [ ] **Step 2: Add payment badge to month view appointment cards**

In the month view appointment card (`<div class="relative flex items-center group/mappt ...">` block), add after the contact name span:

```blade
@php $ps = $appt->payment_status; @endphp
<span class="shrink-0 w-2 h-2 rounded-full ml-1
    {{ $ps === 'paid' ? 'bg-green-500' : ($ps === 'partial' ? 'bg-yellow-400' : 'bg-red-400') }}">
</span>
```

- [ ] **Step 3: Add "Realizar pago" button in edit modal**

In the edit modal (search for `saveEdit` in the blade), at the bottom of the form before the submit buttons, add:

```blade
{{-- Pagos --}}
@php
    $editAppt = $editId ? $appointments->firstWhere('id', $editId) : null;
@endphp
@if($editAppt)
    @php
        $abonoPayment = $editAppt->payments->where('type', 'abono')->first();
        $finalPayment = $editAppt->payments->where('type', 'final')->first();
        $servicePrice = $editAppt->service?->price;
    @endphp
    <div class="border-t pt-4 mt-4">
        <h4 class="text-sm font-semibold text-gray-700 mb-3">Pagos</h4>
        @if($servicePrice)
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-500">Total del servicio:</span>
                <span class="font-semibold">${{ number_format($servicePrice, 0, ',', '.') }}</span>
            </div>
        @endif
        @if($abonoPayment)
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-500">Abono ({{ $abonoPayment->method }}):</span>
                <span class="text-yellow-600 font-semibold">${{ number_format($abonoPayment->amount, 0, ',', '.') }}</span>
            </div>
        @endif
        @if($finalPayment)
            <div class="flex justify-between text-sm mb-2">
                <span class="text-gray-500">Pago final ({{ $finalPayment->method }}):</span>
                <span class="text-green-600 font-semibold">${{ number_format($finalPayment->amount, 0, ',', '.') }}</span>
            </div>
        @endif
        @if(!$finalPayment)
            <button type="button" wire:click="openPayment({{ $editAppt->id }})"
                class="w-full mt-2 flex items-center justify-center gap-2 bg-green-50 hover:bg-green-100 border border-green-200 text-green-700 py-2.5 rounded-lg text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                {{ $abonoPayment ? 'Registrar pago final' : 'Registrar abono' }}
            </button>
        @else
            <div class="flex items-center gap-2 text-sm text-green-600 font-semibold mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Cita pagada completa
            </div>
        @endif
    </div>
@endif
```

Note: for `$editAppt` to have payments loaded, the `$appointments` collection is passed from render with `with(['payments'])` already added in Task 6.

- [ ] **Step 4: Add payment modal**

At the bottom of the file (after the block confirm modal), add:

```blade
{{-- ── Modal registrar pago ─────────────────────────────── --}}
@if($showPayment)
    <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
         wire:click.self="$set('showPayment', false)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md"
             @keydown.escape.window="$wire.set('showPayment', false)">

            <div class="flex items-center justify-between px-6 py-4 border-b">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Registrar pago</h3>
                </div>
                <button wire:click="$set('showPayment', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit="savePayment" class="px-6 py-5 space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de pago</label>
                    <div class="flex gap-3">
                        <label class="flex-1 flex items-center justify-center gap-2 border rounded-lg py-2.5 cursor-pointer transition
                            {{ $paymentType === 'abono' ? 'border-yellow-400 bg-yellow-50 text-yellow-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                            <input type="radio" wire:model.live="paymentType" value="abono" class="sr-only">
                            <span class="text-sm font-semibold">Abono</span>
                        </label>
                        <label class="flex-1 flex items-center justify-center gap-2 border rounded-lg py-2.5 cursor-pointer transition
                            {{ $paymentType === 'final' ? 'border-green-400 bg-green-50 text-green-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                            <input type="radio" wire:model.live="paymentType" value="final" class="sr-only">
                            <span class="text-sm font-semibold">Pago completo</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Monto <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-sm text-gray-400">$</span>
                        <input wire:model="paymentAmount" type="number" min="0.01" step="100" placeholder="0"
                            class="w-full border border-gray-300 rounded-lg pl-7 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    @error('paymentAmount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Medio de pago <span class="text-red-500">*</span></label>
                    <select wire:model="paymentMethod"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white">
                        <option value="efectivo">Efectivo</option>
                        <option value="transferencia">Transferencia</option>
                        <option value="tarjeta">Tarjeta</option>
                        <option value="otro">Otro</option>
                    </select>
                    @error('paymentMethod') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha <span class="text-red-500">*</span></label>
                    <input wire:model="paymentDate" type="date"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('paymentDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Notas (opcional)</label>
                    <input wire:model="paymentNotes" type="text" placeholder="Ej: Transferencia Nequi..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 bg-green-500 hover:bg-green-600 text-white py-2.5 rounded-lg text-sm font-semibold transition">
                        Guardar pago
                    </button>
                    <button type="button" wire:click="$set('showPayment', false)"
                        class="flex-1 border border-gray-300 text-gray-700 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
```

- [ ] **Step 5: Run full test suite**

```bash
php artisan test
```

Expected: all tests pass. If `AppointmentPaymentTest` fails with badge-related issues, check that `with(['payments'])` is correctly added to the query in Task 6 Step 4.

- [ ] **Step 6: Verify visually in browser**

Log in as admin, go to Agenda:
- Appointment cards show a colored dot (red=sin pago, yellow=abonado, green=pagado)
- Editing a cita shows the payment section with "Registrar abono" button
- Registering a payment shows the updated badge on the card
- Service form shows price field; saving shows price in service list

- [ ] **Step 7: Commit**

```bash
git add resources/views/livewire/calendar/calendar-view.blade.php tests/Feature/AppointmentPaymentTest.php
git commit -m "feat: add payment badges and payment modal to calendar UI"
```

---

## Done

Both features are complete:
- **Agenda blocks:** admin can create/delete time blocks with motivo; calendar shows red strips; creating appointments on blocked slots is rejected.
- **Appointment payments:** services have price; appointments track abono + pago final with method and date; calendar cards show payment status badge (red/yellow/green).
