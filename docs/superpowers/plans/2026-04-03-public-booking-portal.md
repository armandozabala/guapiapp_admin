# Public Booking Portal Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Transform `/portal/{token}` into a public 3-step booking wizard where end customers pick a service, choose an available time slot, fill in their data, and the business receives an email.

**Architecture:** A Livewire component (`BookingWizard`) drives the 3-step wizard state. The existing `ClientPortalController` is rewritten to render a standalone blade that mounts the component. Slot availability is computed in the component from `ClientSchedule`, existing `Appointment`s, and `AgendaBlock`s. Admin configures weekly hours via a new `ScheduleEditor` Livewire component on the client detail page.

**Tech Stack:** Laravel 13, Livewire 3, Tailwind CSS (Vite), Laravel Mail (Mailable), Carbon.

---

## File Map

| Action | Path | Responsibility |
|--------|------|----------------|
| Create | `database/migrations/..._add_booking_fields_to_clients_and_contacts.php` | Add `booking_email` to clients, add `email` to contacts |
| Create | `database/migrations/..._create_client_schedules_table.php` | Weekly schedule per client |
| Create | `app/Models/ClientSchedule.php` | Schedule model |
| Modify | `app/Models/Client.php` | Add `booking_email` fillable + `schedules()` relation |
| Modify | `app/Models/Contact.php` | Add `email` fillable |
| Modify | `app/Http/Controllers/ClientPortalController.php` | Render booking view with client |
| Create | `app/Livewire/Portal/BookingWizard.php` | 3-step wizard logic + slot calculation |
| Create | `resources/views/livewire/portal/booking-wizard.blade.php` | Wizard UI |
| Create | `resources/views/portal/booking.blade.php` | Standalone public page shell |
| Create | `app/Mail/BookingConfirmedMail.php` | Mailable for business notification |
| Create | `resources/views/emails/booking-confirmed.blade.php` | Email HTML |
| Create | `app/Livewire/Clients/ScheduleEditor.php` | Admin weekly schedule editor |
| Create | `resources/views/livewire/clients/schedule-editor.blade.php` | Schedule editor UI |
| Modify | `resources/views/clients/show.blade.php` | Add ScheduleEditor + booking_email + copy link |

---

## Task 1: Migrations

**Files:**
- Create: `database/migrations/2026_04_03_300000_add_booking_fields_to_clients_and_contacts.php`
- Create: `database/migrations/2026_04_03_300001_create_client_schedules_table.php`

- [ ] **Step 1: Create migration for booking_email + contact email**

```bash
php artisan make:migration add_booking_fields_to_clients_and_contacts
```

Edit the generated file:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('booking_email')->nullable()->after('email');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->string('email')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('booking_email');
        });
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }
};
```

- [ ] **Step 2: Create migration for client_schedules**

```bash
php artisan make:migration create_client_schedules_table
```

Edit the generated file:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('client_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('day_of_week'); // 0=Sunday, 6=Saturday
            $table->time('opens_at');
            $table->time('closes_at');
            $table->boolean('active')->default(false);
            $table->timestamps();

            $table->unique(['client_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_schedules');
    }
};
```

- [ ] **Step 3: Run migrations**

```bash
php artisan migrate
```

Expected output: two new migrations ran successfully.

- [ ] **Step 4: Commit**

```bash
git add database/migrations/
git commit -m "feat: add booking_email, contact email, and client_schedules migration"
```

---

## Task 2: Models

**Files:**
- Create: `app/Models/ClientSchedule.php`
- Modify: `app/Models/Client.php`
- Modify: `app/Models/Contact.php`

- [ ] **Step 1: Create ClientSchedule model**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientSchedule extends Model
{
    protected $fillable = ['client_id', 'day_of_week', 'opens_at', 'closes_at', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
```

- [ ] **Step 2: Update Client model**

Add to `$fillable`:
```php
protected $fillable = [
    'name', 'email', 'logo_path', 'description', 'address',
    'phone_number_id', 'wa_access_token',
    'google_calendar_id', 'portal_token', 'active', 'booking_email',
];
```

Add relation after `activeServices()`:
```php
public function schedules(): HasMany
{
    return $this->hasMany(ClientSchedule::class)->orderBy('day_of_week');
}
```

- [ ] **Step 3: Update Contact model**

Add `email` to fillable:
```php
protected $fillable = ['client_id', 'phone', 'name', 'email', 'last_seen_at'];
```

- [ ] **Step 4: Commit**

```bash
git add app/Models/
git commit -m "feat: add ClientSchedule model and update Client/Contact fillable"
```

---

## Task 3: BookingConfirmedMail

**Files:**
- Create: `app/Mail/BookingConfirmedMail.php`
- Create: `resources/views/emails/booking-confirmed.blade.php`

- [ ] **Step 1: Create Mailable**

```bash
php artisan make:mail BookingConfirmedMail
```

Edit `app/Mail/BookingConfirmedMail.php`:

```php
<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        $appt = $this->appointment;
        $service = $appt->service->name;
        $date = $appt->scheduled_at->format('d/m/Y H:i');
        return new Envelope(subject: "Nueva reserva — {$service} — {$date}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-confirmed');
    }
}
```

- [ ] **Step 2: Create email view**

Create `resources/views/emails/booking-confirmed.blade.php`:

```html
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Nueva reserva</title></head>
<body style="font-family:sans-serif;background:#f9fafb;padding:24px;">
<div style="max-width:520px;margin:0 auto;background:#fff;border-radius:12px;padding:32px;border:1px solid #e5e7eb;">

    <h2 style="margin:0 0 4px;color:#111827;font-size:20px;">Nueva reserva 📅</h2>
    <p style="margin:0 0 24px;color:#6b7280;font-size:14px;">{{ $appointment->client->name }}</p>

    <table style="width:100%;border-collapse:collapse;font-size:14px;">
        <tr>
            <td style="padding:8px 0;color:#6b7280;width:130px;">Servicio</td>
            <td style="padding:8px 0;color:#111827;font-weight:600;">{{ $appointment->service->name }}</td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Fecha y hora</td>
            <td style="padding:8px 0;color:#111827;font-weight:600;">
                {{ $appointment->scheduled_at->isoFormat('dddd D [de] MMMM YYYY, H:mm') }}
            </td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Duración</td>
            <td style="padding:8px 0;color:#111827;">{{ $appointment->service->duration_minutes }} min</td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Cliente</td>
            <td style="padding:8px 0;color:#111827;font-weight:600;">{{ $appointment->contact->name }}</td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Teléfono</td>
            <td style="padding:8px 0;color:#111827;">{{ $appointment->contact->phone }}</td>
        </tr>
        <tr style="border-top:1px solid #f3f4f6;">
            <td style="padding:8px 0;color:#6b7280;">Email</td>
            <td style="padding:8px 0;color:#111827;">{{ $appointment->contact->email ?? '—' }}</td>
        </tr>
    </table>

    @if($appointment->notes)
    <div style="margin-top:16px;background:#f9fafb;border-radius:8px;padding:12px;font-size:13px;color:#374151;">
        <strong>Notas:</strong> {{ $appointment->notes }}
    </div>
    @endif

</div>
</body>
</html>
```

- [ ] **Step 3: Commit**

```bash
git add app/Mail/ resources/views/emails/
git commit -m "feat: add BookingConfirmedMail mailable and email template"
```

---

## Task 4: BookingWizard Livewire Component

**Files:**
- Create: `app/Livewire/Portal/BookingWizard.php`
- Create: `resources/views/livewire/portal/booking-wizard.blade.php`

- [ ] **Step 1: Create the component class**

```bash
php artisan make:livewire Portal/BookingWizard
```

Replace `app/Livewire/Portal/BookingWizard.php` with:

```php
<?php

namespace App\Livewire\Portal;

use App\Mail\BookingConfirmedMail;
use App\Models\AgendaBlock;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\ClientSchedule;
use App\Models\Contact;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class BookingWizard extends Component
{
    public Client $client;

    // Step management
    public int $step = 1;

    // Step 1 — Service selection
    public ?int $selectedServiceId = null;

    // Step 2 — Date/time selection
    public string $weekStart;
    public ?string $selectedDate = null;
    public ?string $selectedTime = null;

    // Step 3 — Customer data
    public string $customerName  = '';
    public string $customerPhone = '';
    public string $customerEmail = '';

    // Success
    public bool $booked = false;
    public ?int $bookedAppointmentId = null;

    public function mount(Client $client): void
    {
        $this->client    = $client;
        $this->weekStart = now()->startOfWeek()->format('Y-m-d');
    }

    // ── Step navigation ──────────────────────────────────────

    public function selectService(int $serviceId): void
    {
        $this->selectedServiceId = $serviceId;
        $this->selectedDate      = null;
        $this->selectedTime      = null;
        $this->step              = 2;
    }

    public function selectSlot(string $date, string $time): void
    {
        $this->selectedDate = $date;
        $this->selectedTime = $time;
        $this->step         = 3;
    }

    public function previousWeek(): void
    {
        $this->weekStart = Carbon::parse($this->weekStart)->subWeek()->format('Y-m-d');
    }

    public function nextWeek(): void
    {
        $this->weekStart = Carbon::parse($this->weekStart)->addWeek()->format('Y-m-d');
    }

    public function backToStep(int $step): void
    {
        $this->step = $step;
    }

    // ── Slot calculation ─────────────────────────────────────

    public function availableSlotsForWeek(): array
    {
        if (!$this->selectedServiceId) return [];

        $service  = Service::find($this->selectedServiceId);
        $duration = $service->duration_minutes;
        $result   = [];

        $weekStart = Carbon::parse($this->weekStart);

        for ($d = 0; $d < 7; $d++) {
            $day       = $weekStart->copy()->addDays($d);
            $dayKey    = $day->format('Y-m-d');
            $dayOfWeek = (int) $day->format('w'); // 0=Sunday

            $schedule = ClientSchedule::where('client_id', $this->client->id)
                ->where('day_of_week', $dayOfWeek)
                ->where('active', true)
                ->first();

            if (!$schedule || $day->isPast() && !$day->isToday()) {
                $result[$dayKey] = [];
                continue;
            }

            $slots = $this->computeSlots($day, $schedule->opens_at, $schedule->closes_at, $duration);
            $result[$dayKey] = $slots;
        }

        return $result;
    }

    private function computeSlots(Carbon $day, string $opensAt, string $closesAt, int $durationMinutes): array
    {
        [$oh, $om] = explode(':', $opensAt);
        [$ch, $cm] = explode(':', $closesAt);

        $current = $day->copy()->setTime((int)$oh, (int)$om);
        $closes  = $day->copy()->setTime((int)$ch, (int)$cm);

        // Pre-load occupied ranges for the day
        $appointments = Appointment::where('client_id', $this->client->id)
            ->whereDate('scheduled_at', $day)
            ->whereIn('status', ['confirmed', 'pending'])
            ->get(['scheduled_at', 'ends_at']);

        $blocks = AgendaBlock::where('client_id', $this->client->id)
            ->where(function ($q) use ($day) {
                $q->where('all_day', true)
                  ->orWhere(function ($q2) use ($day) {
                      $q2->whereDate('starts_at', '<=', $day)
                         ->whereDate('ends_at',   '>=', $day);
                  });
            })
            ->active()
            ->get(['starts_at', 'ends_at', 'all_day']);

        $slots = [];

        while ($current->copy()->addMinutes($durationMinutes)->lte($closes)) {
            $slotStart = $current->copy();
            $slotEnd   = $current->copy()->addMinutes($durationMinutes);

            $occupied = false;

            foreach ($appointments as $appt) {
                if ($slotStart->lt($appt->ends_at) && $slotEnd->gt($appt->scheduled_at)) {
                    $occupied = true;
                    break;
                }
            }

            if (!$occupied) {
                foreach ($blocks as $block) {
                    if ($block->all_day) { $occupied = true; break; }
                    if ($slotStart->lt($block->ends_at) && $slotEnd->gt($block->starts_at)) {
                        $occupied = true;
                        break;
                    }
                }
            }

            $slots[] = [
                'time'      => $slotStart->format('H:i'),
                'available' => !$occupied && $slotStart->isFuture(),
            ];

            $current->addMinutes($durationMinutes);
        }

        return $slots;
    }

    // ── Booking submission ───────────────────────────────────

    public function confirm(): void
    {
        $this->validate([
            'customerName'  => 'required|string|max:120',
            'customerPhone' => 'required|string|max:30',
            'customerEmail' => 'required|email|max:120',
            'selectedDate'  => 'required|date',
            'selectedTime'  => 'required',
            'selectedServiceId' => 'required|exists:services,id',
        ]);

        $service     = Service::findOrFail($this->selectedServiceId);
        $scheduledAt = Carbon::parse("{$this->selectedDate} {$this->selectedTime}");
        $endsAt      = $scheduledAt->copy()->addMinutes($service->duration_minutes);

        $contact = Contact::firstOrCreate(
            ['client_id' => $this->client->id, 'phone' => $this->customerPhone],
            ['name' => $this->customerName, 'email' => $this->customerEmail]
        );

        $appointment = Appointment::create([
            'client_id'    => $this->client->id,
            'contact_id'   => $contact->id,
            'service_id'   => $service->id,
            'title'        => $service->name,
            'scheduled_at' => $scheduledAt,
            'ends_at'      => $endsAt,
            'status'       => 'confirmed',
        ]);

        if ($this->client->booking_email) {
            Mail::to($this->client->booking_email)
                ->send(new BookingConfirmedMail($appointment->load(['service', 'contact', 'client'])));
        }

        $this->bookedAppointmentId = $appointment->id;
        $this->booked              = true;
    }

    public function render()
    {
        $services     = $this->client->activeServices;
        $selectedService = $this->selectedServiceId
            ? Service::find($this->selectedServiceId)
            : null;
        $weekSlots    = $this->step === 2 ? $this->availableSlotsForWeek() : [];
        $weekDays     = collect(range(0, 6))->map(
            fn($d) => Carbon::parse($this->weekStart)->addDays($d)
        );

        return view('livewire.portal.booking-wizard', [
            'services'        => $services,
            'selectedService' => $selectedService,
            'weekSlots'       => $weekSlots,
            'weekDays'        => $weekDays,
        ]);
    }
}
```

- [ ] **Step 2: Create the wizard blade view**

Create `resources/views/livewire/portal/booking-wizard.blade.php`:

```blade
<div>

{{-- ── STEP 1: Choose service ──────────────────────────── --}}
@if($step === 1)
<div>
    <h2 class="text-base font-bold text-gray-900 mb-4">Elige un servicio</h2>

    @if($services->isEmpty())
        <p class="text-gray-500 text-sm">Este negocio no tiene servicios disponibles por el momento.</p>
    @else
        <div class="space-y-3">
            @foreach($services as $service)
            <button wire:click="selectService({{ $service->id }})"
                class="w-full text-left bg-white rounded-2xl p-4 shadow-sm border border-gray-100
                       hover:border-green-400 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-gray-900 group-hover:text-green-700 transition">{{ $service->name }}</p>
                        <p class="text-sm text-gray-500 mt-0.5">
                            <span>⏱ {{ $service->duration_minutes }} min</span>
                            @if($service->price)
                                <span class="mx-2">·</span>
                                <span class="font-semibold text-gray-700">${{ number_format($service->price, 0, ',', '.') }}</span>
                            @endif
                        </p>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-green-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </button>
            @endforeach
        </div>
    @endif
</div>
@endif

{{-- ── STEP 2: Choose date/time ────────────────────────── --}}
@if($step === 2)
<div>
    <button wire:click="backToStep(1)" class="flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800 mb-4 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Volver
    </button>

    <div class="flex items-center justify-between mb-1">
        <h2 class="text-base font-bold text-gray-900">Elige fecha y hora</h2>
        <div class="flex gap-1">
            <button wire:click="previousWeek"
                class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button wire:click="nextWeek"
                class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
    <p class="text-xs text-gray-400 mb-4">{{ $selectedService->name }} · {{ $selectedService->duration_minutes }} min</p>

    <div class="space-y-5">
        @foreach($weekDays as $day)
            @php
                $dayKey   = $day->format('Y-m-d');
                $slots    = $weekSlots[$dayKey] ?? [];
                $hasSlots = collect($slots)->where('available', true)->isNotEmpty();
            @endphp

            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-semibold uppercase tracking-wider
                        {{ $day->isToday() ? 'text-green-600' : 'text-gray-500' }}">
                        {{ $day->isoFormat('ddd D MMM') }}
                    </span>
                    @if(!$hasSlots)
                        <span class="text-xs text-gray-300">Sin disponibilidad</span>
                    @endif
                </div>

                @if($hasSlots)
                <div class="flex flex-wrap gap-2">
                    @foreach($slots as $slot)
                        @if($slot['available'])
                            <button wire:click="selectSlot('{{ $dayKey }}', '{{ $slot['time'] }}')"
                                class="px-3 py-1.5 rounded-xl text-sm font-semibold bg-green-50 text-green-700
                                       border border-green-200 hover:bg-green-500 hover:text-white hover:border-green-500 transition">
                                {{ $slot['time'] }}
                            </button>
                        @else
                            <span class="px-3 py-1.5 rounded-xl text-sm text-gray-300 bg-gray-50 border border-gray-100 line-through">
                                {{ $slot['time'] }}
                            </span>
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- ── STEP 3: Customer data ────────────────────────────── --}}
@if($step === 3)
<div>
    <button wire:click="backToStep(2)" class="flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800 mb-4 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Volver
    </button>

    <h2 class="text-base font-bold text-gray-900 mb-1">Confirmá tu reserva</h2>
    <div class="bg-green-50 border border-green-100 rounded-xl px-4 py-3 mb-5 text-sm">
        <p class="font-semibold text-green-800">{{ $selectedService->name }}</p>
        <p class="text-green-600 mt-0.5">
            {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }}
            · {{ $selectedTime }}
            @if($selectedService->price)
                · ${{ number_format($selectedService->price, 0, ',', '.') }}
            @endif
        </p>
    </div>

    <div class="space-y-3">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Nombre completo *</label>
            <input wire:model="customerName" type="text" placeholder="Tu nombre"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
            @error('customerName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Teléfono *</label>
            <input wire:model="customerPhone" type="tel" placeholder="+57 300 000 0000"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
            @error('customerPhone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Email *</label>
            <input wire:model="customerEmail" type="email" placeholder="tu@email.com"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
            @error('customerEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button wire:click="confirm" wire:loading.attr="disabled"
            class="w-full mt-2 bg-green-500 hover:bg-green-600 disabled:opacity-60 text-white font-semibold
                   py-3 rounded-xl transition text-sm">
            <span wire:loading.remove wire:target="confirm">Confirmar reserva</span>
            <span wire:loading wire:target="confirm">Reservando...</span>
        </button>
    </div>
</div>
@endif

{{-- ── SUCCESS ──────────────────────────────────────────── --}}
@if($booked)
<div class="text-center py-8">
    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
    </div>
    <h2 class="text-xl font-bold text-gray-900 mb-2">¡Reserva confirmada!</h2>
    <p class="text-gray-500 text-sm mb-1">{{ $selectedService->name }}</p>
    <p class="text-green-600 font-semibold text-sm">
        {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }} · {{ $selectedTime }}
    </p>
    <p class="text-gray-400 text-xs mt-4">Te esperamos. ¡Hasta pronto!</p>
</div>
@endif

</div>
```

- [ ] **Step 3: Commit**

```bash
git add app/Livewire/Portal/ resources/views/livewire/portal/
git commit -m "feat: add BookingWizard Livewire component with 3-step flow"
```

---

## Task 5: Public Portal Page

**Files:**
- Create: `resources/views/portal/booking.blade.php`
- Modify: `app/Http/Controllers/ClientPortalController.php`

- [ ] **Step 1: Create the standalone public page**

Create `resources/views/portal/booking.blade.php`:

```blade
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar cita — {{ $client->name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>body { font-family: 'Figtree', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="bg-gray-900 text-white">
        <div class="max-w-lg mx-auto px-4 pt-8 pb-6">
            <div class="flex items-center gap-3">
                @if($client->logo_path)
                    <img src="{{ Storage::url($client->logo_path) }}"
                         class="w-12 h-12 rounded-2xl object-cover shadow-lg shrink-0" alt="{{ $client->name }}">
                @else
                    <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg shrink-0">
                        {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h1 class="text-lg font-bold leading-tight">{{ $client->name }}</h1>
                    <p class="text-gray-400 text-xs mt-0.5">Reservá tu cita en línea</p>
                </div>
            </div>
            @if($client->description)
                <p class="text-gray-300 text-sm mt-3 leading-relaxed">{{ $client->description }}</p>
            @endif
        </div>
    </div>

    {{-- Wizard --}}
    <div class="max-w-lg mx-auto px-4 py-6">
        <div class="bg-white rounded-2xl shadow-sm p-5">
            <livewire:portal.booking-wizard :client="$client" />
        </div>
    </div>

    @livewireScripts
</body>
</html>
```

- [ ] **Step 2: Rewrite ClientPortalController**

```php
<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientPortalController extends Controller
{
    public function show(Request $request, string $token): \Illuminate\View\View
    {
        $client = Client::where('portal_token', $token)
            ->where('active', true)
            ->firstOrFail();

        return view('portal.booking', compact('client'));
    }
}
```

- [ ] **Step 3: Commit**

```bash
git add resources/views/portal/booking.blade.php app/Http/Controllers/ClientPortalController.php
git commit -m "feat: rewrite portal as public booking landing page"
```

---

## Task 6: ScheduleEditor — Admin Weekly Schedule UI

**Files:**
- Create: `app/Livewire/Clients/ScheduleEditor.php`
- Create: `resources/views/livewire/clients/schedule-editor.blade.php`
- Modify: `resources/views/clients/show.blade.php`

- [ ] **Step 1: Create ScheduleEditor component**

```bash
php artisan make:livewire Clients/ScheduleEditor
```

Replace `app/Livewire/Clients/ScheduleEditor.php`:

```php
<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use App\Models\ClientSchedule;
use Livewire\Component;

class ScheduleEditor extends Component
{
    public Client $client;
    public string $bookingEmail = '';
    public array  $days = [];
    public bool   $saved = false;

    const DAY_NAMES = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];

    public function mount(Client $client): void
    {
        $this->client       = $client;
        $this->bookingEmail = $client->booking_email ?? '';

        // Initialize all 7 days
        $schedules = $client->schedules->keyBy('day_of_week');
        for ($i = 0; $i <= 6; $i++) {
            $s = $schedules->get($i);
            $this->days[$i] = [
                'active'    => $s?->active ?? false,
                'opens_at'  => $s?->opens_at ?? '08:00',
                'closes_at' => $s?->closes_at ?? '18:00',
            ];
        }
    }

    public function save(): void
    {
        $this->validate([
            'bookingEmail'        => 'nullable|email|max:120',
            'days.*.opens_at'     => 'required|date_format:H:i',
            'days.*.closes_at'    => 'required|date_format:H:i',
        ]);

        $this->client->update(['booking_email' => $this->bookingEmail ?: null]);

        for ($i = 0; $i <= 6; $i++) {
            ClientSchedule::updateOrCreate(
                ['client_id' => $this->client->id, 'day_of_week' => $i],
                [
                    'active'    => $this->days[$i]['active'],
                    'opens_at'  => $this->days[$i]['opens_at'],
                    'closes_at' => $this->days[$i]['closes_at'],
                ]
            );
        }

        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.clients.schedule-editor', [
            'dayNames'   => self::DAY_NAMES,
            'portalLink' => route('portal.agenda', $this->client->portal_token),
        ]);
    }
}
```

- [ ] **Step 2: Create the blade view**

Create `resources/views/livewire/clients/schedule-editor.blade.php`:

```blade
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mt-6">

    <h3 class="text-sm font-bold text-gray-900 mb-4">Configuración de reservas online</h3>

    {{-- Booking email --}}
    <div class="mb-5">
        <label class="block text-xs font-medium text-gray-600 mb-1.5">
            Email para notificaciones de nuevas reservas
        </label>
        <input wire:model="bookingEmail" type="email" placeholder="reservas@tunegocio.com"
            class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
        @error('bookingEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Share link --}}
    <div class="mb-5 flex items-center gap-2">
        <div class="flex-1 bg-gray-50 border border-gray-100 rounded-xl px-3 py-2 text-xs text-gray-500 truncate">
            {{ $portalLink }}
        </div>
        <button type="button"
            x-data
            @click="navigator.clipboard.writeText('{{ $portalLink }}').then(() => { $el.textContent = '¡Copiado!'; setTimeout(() => $el.textContent = 'Copiar link', 2000) })"
            class="shrink-0 px-3 py-2 bg-gray-900 text-white text-xs font-semibold rounded-xl hover:bg-gray-700 transition">
            Copiar link
        </button>
    </div>

    {{-- Weekly schedule --}}
    <div class="mb-5">
        <p class="text-xs font-medium text-gray-600 mb-3">Horario de atención</p>
        <div class="space-y-2">
            @foreach($dayNames as $i => $name)
            <div class="flex items-center gap-3">
                {{-- Toggle --}}
                <label class="flex items-center cursor-pointer shrink-0 w-28 gap-2">
                    <div class="relative">
                        <input type="checkbox" wire:model.live="days.{{ $i }}.active" class="sr-only peer">
                        <div class="w-8 h-4 bg-gray-200 rounded-full peer-checked:bg-green-500 transition"></div>
                        <div class="absolute top-0.5 left-0.5 w-3 h-3 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                    </div>
                    <span class="text-sm {{ $days[$i]['active'] ? 'text-gray-900 font-medium' : 'text-gray-400' }}">{{ $name }}</span>
                </label>

                @if($days[$i]['active'])
                <div class="flex items-center gap-1.5 text-sm flex-1">
                    <input wire:model="days.{{ $i }}.opens_at" type="time"
                        class="border border-gray-200 rounded-lg px-2 py-1 text-sm focus:ring-1 focus:ring-green-500 outline-none">
                    <span class="text-gray-400 text-xs">→</span>
                    <input wire:model="days.{{ $i }}.closes_at" type="time"
                        class="border border-gray-200 rounded-lg px-2 py-1 text-sm focus:ring-1 focus:ring-green-500 outline-none">
                </div>
                @else
                    <span class="text-xs text-gray-300 italic">No disponible</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    {{-- Save button --}}
    <div class="flex items-center gap-3">
        <button wire:click="save"
            class="px-5 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold rounded-xl transition">
            Guardar configuración
        </button>
        @if($saved)
            <span class="text-xs text-green-600 font-medium" x-data x-init="setTimeout(() => $el.remove(), 3000)">
                ✓ Guardado
            </span>
        @endif
    </div>
</div>
```

- [ ] **Step 3: Add ScheduleEditor to client detail page**

Replace `resources/views/clients/show.blade.php`:

```blade
<x-app-layout>
    <div class="p-6 overflow-auto h-full">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('clients.index') }}" class="hover:text-gray-700 transition">Negocios</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 font-medium">{{ $client->name }}</span>
        </div>

        <div class="max-w-2xl">
            <livewire:services.service-list :client="$client" />
            <livewire:clients.schedule-editor :client="$client" />
        </div>
    </div>
</x-app-layout>
```

- [ ] **Step 4: Commit**

```bash
git add app/Livewire/Clients/ScheduleEditor.php \
        resources/views/livewire/clients/schedule-editor.blade.php \
        resources/views/clients/show.blade.php
git commit -m "feat: add ScheduleEditor component for weekly hours and booking email"
```

---

## Task 7: Build Assets & Smoke Test

- [ ] **Step 1: Build frontend assets**

```bash
npm run build
```

Expected: compiled without errors, new `public/build/` assets generated.

- [ ] **Step 2: Smoke test the portal**

1. Go to `/negocios/{id}/servicios` in the admin panel.
2. Add at least one working day with hours (e.g. Monday 08:00–18:00).
3. Set a `booking_email`.
4. Copy the portal link.
5. Open the link in an incognito window.
6. Verify: services appear with name, duration, price.
7. Select a service → week view loads with available slots in green.
8. Select a slot → step 3 form appears.
9. Fill in name, phone, email → click "Confirmar reserva".
10. Verify: success screen appears, appointment is in the DB, email was sent.

- [ ] **Step 3: Final commit**

```bash
git add -A
git commit -m "feat: public booking portal — services, availability, booking + email notification"
```
