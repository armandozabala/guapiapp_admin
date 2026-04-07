# Appointment Confirmation Flow Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Reservas creadas desde el portal se guardan como `pending`, el cliente recibe un email con link para confirmar, el calendario muestra colores distintos por estado (pending=ámbar, confirmed=color del cliente), y se registra quién confirmó (admin o cliente final) con timestamp.

**Architecture:** Se agrega una migración con 3 columnas (`confirmation_token`, `confirmed_by`, `confirmed_at`). El BookingWizard crea citas como `pending` y envía un email de pendiente con link de confirmación. El admin puede confirmar desde el calendario (registrando su nombre). El cliente final confirma via URL pública con token. En ambos casos se envía email de confirmación al cliente.

**Tech Stack:** Laravel 11, Livewire 3, Eloquent, Laravel Mail (Blade templates inline style), Carbon

---

## File Map

| Archivo | Acción | Responsabilidad |
|---|---|---|
| `database/migrations/2026_04_06_add_confirmation_fields_to_appointments.php` | Crear | Agrega `confirmation_token`, `confirmed_by`, `confirmed_at` |
| `app/Models/Appointment.php` | Modificar | fillable, casts, auto-generar token en `creating` |
| `app/Livewire/Portal/BookingWizard.php` | Modificar | Crear cita como `pending`, enviar mail de pendiente |
| `app/Mail/BookingPendingMail.php` | Crear | Email al cliente con link para confirmar |
| `app/Mail/AppointmentConfirmedMail.php` | Crear | Email al cliente cuando se confirma (por cualquiera) |
| `resources/views/emails/booking-pending.blade.php` | Crear | Template HTML email pendiente |
| `resources/views/emails/appointment-confirmed.blade.php` | Crear | Template HTML email confirmación |
| `app/Http/Controllers/AppointmentConfirmationController.php` | Crear | Confirma cita via token público |
| `resources/views/portal/booking-confirmed.blade.php` | Crear | Página de éxito post-confirmación del cliente |
| `routes/web.php` | Modificar | Agregar ruta `GET /confirmar/{token}` |
| `app/Livewire/Calendar/CalendarView.php` | Modificar | `confirm()` registra `confirmed_by` + envía email |
| `resources/views/livewire/calendar/calendar-view.blade.php` | Modificar | Colores distintos pending vs confirmed, mostrar `confirmed_by` en modal edit |

---

### Task 1: Migración — agregar campos de confirmación

**Files:**
- Create: `database/migrations/2026_04_06_add_confirmation_fields_to_appointments.php`

- [ ] **Step 1: Crear la migración**

```bash
cd /Users/arzabala/Documents/proyecto/whatsapp-admin
php artisan make:migration add_confirmation_fields_to_appointments --table=appointments
```

- [ ] **Step 2: Completar el contenido de la migración**

Reemplazar el contenido del archivo generado con:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('confirmation_token')->nullable()->unique()->after('google_event_id');
            $table->string('confirmed_by')->nullable()->after('confirmation_token');
            $table->timestamp('confirmed_at')->nullable()->after('confirmed_by');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['confirmation_token', 'confirmed_by', 'confirmed_at']);
        });
    }
};
```

- [ ] **Step 3: Correr la migración**

```bash
php artisan migrate
```

Salida esperada:
```
INFO  Running migrations.
  2026_04_06_add_confirmation_fields_to_appointments ........ DONE
```

- [ ] **Step 4: Commit**

```bash
git add database/migrations/
git commit -m "feat: add confirmation_token, confirmed_by, confirmed_at to appointments"
```

---

### Task 2: Appointment model — fillable, casts y auto-token

**Files:**
- Modify: `app/Models/Appointment.php`

- [ ] **Step 1: Actualizar el modelo**

Reemplazar el contenido de `app/Models/Appointment.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'contact_id', 'service_id',
        'title', 'scheduled_at', 'ends_at',
        'status', 'notes', 'google_event_id',
        'reminder_sent_at',
        'confirmation_token', 'confirmed_by', 'confirmed_at',
    ];

    protected $casts = [
        'scheduled_at'     => 'datetime',
        'ends_at'          => 'datetime',
        'reminder_sent_at' => 'datetime',
        'confirmed_at'     => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            if ($appointment->status === 'pending' && !$appointment->confirmation_token) {
                $appointment->confirmation_token = (string) Str::uuid();
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function isPending(): bool { return $this->status === 'pending'; }
    public function isConfirmed(): bool { return $this->status === 'confirmed'; }
    public function isCancelled(): bool { return $this->status === 'cancelled'; }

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
}
```

- [ ] **Step 2: Verificar que la app levanta sin errores**

```bash
php artisan about 2>&1 | head -5
```

- [ ] **Step 3: Commit**

```bash
git add app/Models/Appointment.php
git commit -m "feat: appointment model — confirmation token auto-generation and new fields"
```

---

### Task 3: Email de reserva pendiente (al cliente)

**Files:**
- Create: `app/Mail/BookingPendingMail.php`
- Create: `resources/views/emails/booking-pending.blade.php`

- [ ] **Step 1: Crear la clase Mail**

Crear `app/Mail/BookingPendingMail.php`:

```php
<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingPendingMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        $service = $this->appointment->service->name;
        $date    = $this->appointment->scheduled_at->format('d/m/Y H:i');
        return new Envelope(subject: "Confirmá tu reserva — {$service} — {$date}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-pending');
    }
}
```

- [ ] **Step 2: Crear la vista del email**

Crear `resources/views/emails/booking-pending.blade.php`:

```blade
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmá tu reserva</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Helvetica Neue',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
<tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">

    {{-- Header amber --}}
    <tr>
        <td style="background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:16px 16px 0 0;padding:36px 32px 28px;text-align:center;">
            <div style="width:56px;height:56px;background:rgba(255,255,255,0.2);border-radius:16px;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;">
                <span style="font-size:28px;">📅</span>
            </div>
            <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">¡Tu reserva está pendiente!</h1>
            <p style="margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:14px;">
                Confirmala con un clic para asegurar tu lugar
            </p>
        </td>
    </tr>

    {{-- Body --}}
    <tr>
        <td style="background:#ffffff;padding:28px 32px;border-left:1px solid #e2e8f0;border-right:1px solid #e2e8f0;">

            <p style="margin:0 0 20px;color:#374151;font-size:14px;">
                Hola <strong>{{ $appointment->contact->name }}</strong>, recibimos tu solicitud de reserva con los siguientes detalles:
            </p>

            {{-- Details card --}}
            <table width="100%" cellpadding="0" cellspacing="0"
                   style="background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden;margin-bottom:24px;">
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Negocio</span>
                        <strong style="color:#111827;font-size:15px;">{{ $appointment->client->name }}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Servicio</span>
                        <strong style="color:#111827;font-size:15px;">{{ $appointment->service->name }}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Fecha y hora</span>
                        <strong style="color:#111827;font-size:15px;">
                            {{ $appointment->scheduled_at->isoFormat('dddd D [de] MMMM YYYY') }}
                        </strong>
                        <span style="display:block;color:#d97706;font-size:18px;font-weight:700;margin-top:2px;">
                            {{ $appointment->scheduled_at->format('H:i') }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Duración</span>
                        <span style="color:#374151;font-size:14px;">{{ $appointment->service->duration_minutes }} minutos</span>
                    </td>
                </tr>
                @if($appointment->service->price)
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Precio</span>
                        <span style="color:#374151;font-size:14px;font-weight:600;">${{ number_format($appointment->service->price, 0, ',', '.') }}</span>
                    </td>
                </tr>
                @endif
                @if($appointment->client->address)
                <tr>
                    <td style="padding:14px 16px;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Lugar</span>
                        <span style="color:#374151;font-size:14px;">{{ $appointment->client->address }}</span>
                    </td>
                </tr>
                @endif
            </table>

            {{-- CTA button --}}
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td align="center">
                        <a href="{{ url('/confirmar/' . $appointment->confirmation_token) }}"
                           style="display:inline-block;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;
                                  font-weight:700;font-size:15px;text-decoration:none;padding:14px 36px;
                                  border-radius:10px;letter-spacing:0.02em;">
                            ✅ Confirmar mi reserva
                        </a>
                    </td>
                </tr>
            </table>

            <p style="margin:20px 0 0;color:#9ca3af;font-size:12px;text-align:center;line-height:1.6;">
                Si no solicitaste esta reserva, podés ignorar este correo.<br>
                El enlace de confirmación es de uso único.
            </p>

        </td>
    </tr>

    {{-- Footer --}}
    <tr>
        <td style="background:#f8fafc;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 16px 16px;padding:16px 32px;text-align:center;">
            <p style="margin:0;color:#9ca3af;font-size:12px;">
                Este correo fue enviado automáticamente por <strong>{{ $appointment->client->name }}</strong>
            </p>
        </td>
    </tr>

</table>
</td></tr>
</table>

</body>
</html>
```

- [ ] **Step 3: Commit**

```bash
git add app/Mail/BookingPendingMail.php resources/views/emails/booking-pending.blade.php
git commit -m "feat: add BookingPendingMail with confirmation link"
```

---

### Task 4: Email de confirmación definitiva (al cliente)

**Files:**
- Create: `app/Mail/AppointmentConfirmedMail.php`
- Create: `resources/views/emails/appointment-confirmed.blade.php`

- [ ] **Step 1: Crear la clase Mail**

Crear `app/Mail/AppointmentConfirmedMail.php`:

```php
<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        $service = $this->appointment->service->name;
        $date    = $this->appointment->scheduled_at->format('d/m/Y H:i');
        return new Envelope(subject: "¡Reserva confirmada! — {$service} — {$date}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.appointment-confirmed');
    }
}
```

- [ ] **Step 2: Crear la vista del email**

Crear `resources/views/emails/appointment-confirmed.blade.php`:

```blade
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reserva confirmada</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Helvetica Neue',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
<tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">

    {{-- Header verde --}}
    <tr>
        <td style="background:linear-gradient(135deg,#16a34a,#15803d);border-radius:16px 16px 0 0;padding:36px 32px 28px;text-align:center;">
            <div style="width:56px;height:56px;background:rgba(255,255,255,0.2);border-radius:16px;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;">
                <span style="font-size:28px;">✅</span>
            </div>
            <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">¡Reserva confirmada!</h1>
            <p style="margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:14px;">
                {{ $appointment->client->name }} te espera
            </p>
        </td>
    </tr>

    {{-- Body --}}
    <tr>
        <td style="background:#ffffff;padding:28px 32px;border-left:1px solid #e2e8f0;border-right:1px solid #e2e8f0;">

            <p style="margin:0 0 20px;color:#374151;font-size:14px;">
                Hola <strong>{{ $appointment->contact->name }}</strong>, tu cita ha sido confirmada:
            </p>

            {{-- Details card --}}
            <table width="100%" cellpadding="0" cellspacing="0"
                   style="background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden;">
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Servicio</span>
                        <strong style="color:#111827;font-size:15px;">{{ $appointment->service->name }}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Fecha y hora</span>
                        <strong style="color:#111827;font-size:15px;">
                            {{ $appointment->scheduled_at->isoFormat('dddd D [de] MMMM YYYY') }}
                        </strong>
                        <span style="display:block;color:#16a34a;font-size:18px;font-weight:700;margin-top:2px;">
                            {{ $appointment->scheduled_at->format('H:i') }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Duración</span>
                        <span style="color:#374151;font-size:14px;">{{ $appointment->service->duration_minutes }} minutos</span>
                    </td>
                </tr>
                @if($appointment->service->price)
                <tr>
                    <td style="padding:14px 16px;border-bottom:1px solid #e2e8f0;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Precio</span>
                        <span style="color:#374151;font-size:14px;font-weight:600;">${{ number_format($appointment->service->price, 0, ',', '.') }}</span>
                    </td>
                </tr>
                @endif
                @if($appointment->client->address)
                <tr>
                    <td style="padding:14px 16px;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Lugar</span>
                        <span style="color:#374151;font-size:14px;">{{ $appointment->client->address }}</span>
                    </td>
                </tr>
                @endif
            </table>

            @if($appointment->confirmed_by)
            <p style="margin:20px 0 0;color:#6b7280;font-size:13px;line-height:1.6;background:#f0fdf4;padding:12px 16px;border-radius:8px;border-left:3px solid #16a34a;">
                Confirmada por: <strong>{{ $appointment->confirmed_by }}</strong>
                @if($appointment->confirmed_at)
                    el {{ $appointment->confirmed_at->isoFormat('D [de] MMMM [a las] H:i') }}
                @endif
            </p>
            @endif

            <p style="margin:16px 0 0;color:#6b7280;font-size:13px;line-height:1.6;">
                Si necesitás modificar o cancelar tu cita, contactá directamente al negocio.
            </p>

        </td>
    </tr>

    {{-- Footer --}}
    <tr>
        <td style="background:#f8fafc;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 16px 16px;padding:16px 32px;text-align:center;">
            <p style="margin:0;color:#9ca3af;font-size:12px;">
                Este correo fue enviado automáticamente por <strong>{{ $appointment->client->name }}</strong>
            </p>
        </td>
    </tr>

</table>
</td></tr>
</table>

</body>
</html>
```

- [ ] **Step 3: Commit**

```bash
git add app/Mail/AppointmentConfirmedMail.php resources/views/emails/appointment-confirmed.blade.php
git commit -m "feat: add AppointmentConfirmedMail with confirmed_by info"
```

---

### Task 5: BookingWizard — crear cita como pending y enviar mail correcto

**Files:**
- Modify: `app/Livewire/Portal/BookingWizard.php`

- [ ] **Step 1: Actualizar el método `confirm()` en BookingWizard**

En `app/Livewire/Portal/BookingWizard.php`, cambiar los imports al inicio:

```php
use App\Mail\BookingConfirmedMail;
use App\Mail\BookingPendingMail;
use App\Models\AgendaBlock;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\ClientSchedule;
use App\Models\Contact;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
```

- [ ] **Step 2: Reemplazar el método `confirm()` en BookingWizard**

Reemplazar el método `confirm()` completo (líneas 223-276 del archivo original):

```php
public function confirm(): void
{
    $this->validate([
        'customerName'      => 'required|string|max:120',
        'customerPhone'     => 'required|string|max:30',
        'customerEmail'     => 'required|email|max:120',
        'selectedDate'      => 'required|date',
        'selectedTime'      => 'required',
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
        'status'       => 'pending',
    ]);

    $loaded = $appointment->load(['service', 'contact', 'client']);

    // Notificar al negocio (nueva reserva pendiente)
    if ($this->client->booking_email) {
        try {
            Mail::to($this->client->booking_email)
                ->send(new BookingConfirmedMail($loaded));
        } catch (\Throwable) {}
    }

    // Enviar al cliente el link de confirmación
    if ($this->customerEmail) {
        try {
            Mail::to($this->customerEmail)
                ->send(new BookingPendingMail($loaded));
        } catch (\Throwable) {}
    }

    $this->booked = true;
}
```

- [ ] **Step 3: Verificar que no hay errores de sintaxis**

```bash
php artisan view:clear && php artisan config:clear 2>&1 | tail -3
```

- [ ] **Step 4: Commit**

```bash
git add app/Livewire/Portal/BookingWizard.php
git commit -m "feat: booking wizard creates pending appointments and sends confirmation link email"
```

---

### Task 6: Ruta y controlador de confirmación pública por token

**Files:**
- Create: `app/Http/Controllers/AppointmentConfirmationController.php`
- Create: `resources/views/portal/booking-confirmed.blade.php`
- Modify: `routes/web.php`

- [ ] **Step 1: Crear el controlador**

Crear `app/Http/Controllers/AppointmentConfirmationController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentConfirmedMail;
use App\Mail\BookingConfirmedMail;
use App\Models\Appointment;
use Illuminate\Support\Facades\Mail;

class AppointmentConfirmationController extends Controller
{
    public function confirm(string $token)
    {
        $appointment = Appointment::where('confirmation_token', $token)
            ->with(['service', 'contact', 'client'])
            ->firstOrFail();

        if ($appointment->isCancelled()) {
            return view('portal.booking-confirmed', [
                'appointment' => $appointment,
                'state'       => 'cancelled',
            ]);
        }

        if ($appointment->isConfirmed()) {
            return view('portal.booking-confirmed', [
                'appointment' => $appointment,
                'state'       => 'already_confirmed',
            ]);
        }

        // Confirmar
        $appointment->update([
            'status'       => 'confirmed',
            'confirmed_by' => $appointment->contact->name ?? 'Cliente',
            'confirmed_at' => now(),
        ]);

        // Email de confirmación al cliente
        if ($appointment->contact->email) {
            try {
                Mail::to($appointment->contact->email)
                    ->send(new AppointmentConfirmedMail($appointment));
            } catch (\Throwable) {}
        }

        // Notificar al negocio que el cliente confirmó
        if ($appointment->client->booking_email) {
            try {
                Mail::to($appointment->client->booking_email)
                    ->send(new BookingConfirmedMail($appointment));
            } catch (\Throwable) {}
        }

        return view('portal.booking-confirmed', [
            'appointment' => $appointment,
            'state'       => 'confirmed',
        ]);
    }
}
```

- [ ] **Step 2: Crear la vista de resultado**

Crear `resources/views/portal/booking-confirmed.blade.php`:

```blade
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($state === 'confirmed') Reserva confirmada
        @elseif($state === 'already_confirmed') Ya estaba confirmada
        @else Reserva cancelada
        @endif
        — {{ $appointment->client->name }}
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet"/>
    @vite('resources/css/app.css')
    <style>body { font-family: 'Roboto', sans-serif; background: #f1f3f4; }</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">

        {{-- Header --}}
        <div class="p-8 text-center
            @if($state === 'confirmed') bg-gradient-to-br from-green-500 to-green-700
            @elseif($state === 'already_confirmed') bg-gradient-to-br from-blue-500 to-blue-700
            @else bg-gradient-to-br from-red-400 to-red-600
            @endif">

            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                @if($state === 'confirmed')
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @elseif($state === 'already_confirmed')
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                @else
                    <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                @endif
            </div>

            <h1 class="text-xl font-bold text-white leading-tight">
                @if($state === 'confirmed') ¡Reserva confirmada!
                @elseif($state === 'already_confirmed') Tu reserva ya estaba confirmada
                @else Esta reserva fue cancelada
                @endif
            </h1>
            <p class="text-white/80 text-sm mt-2">{{ $appointment->client->name }}</p>
        </div>

        {{-- Details --}}
        <div class="p-6">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Servicio</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $appointment->service->name }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Fecha y hora</p>
                        <p class="font-semibold text-gray-900 text-sm capitalize">
                            {{ $appointment->scheduled_at->isoFormat('dddd D [de] MMMM YYYY') }}
                        </p>
                        <p class="text-blue-600 font-bold">{{ $appointment->scheduled_at->format('H:i') }}</p>
                    </div>
                </div>

                @if($appointment->client->address)
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Lugar</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $appointment->client->address }}</p>
                    </div>
                </div>
                @endif
            </div>

            @if($state === 'confirmed')
            <div class="mt-5 p-3 bg-green-50 rounded-xl border border-green-100 text-center">
                <p class="text-sm text-green-700 font-medium">
                    Recibirás un recordatorio antes de tu cita.
                </p>
            </div>
            @endif

            @if($state === 'cancelled')
            <div class="mt-5 p-3 bg-red-50 rounded-xl border border-red-100 text-center">
                <p class="text-sm text-red-600">
                    Si querés reagendar, contactá directamente al negocio.
                </p>
            </div>
            @endif
        </div>

        {{-- Footer --}}
        <div class="px-6 pb-6 text-center">
            <p class="text-xs text-gray-400">Powered by AgendaApp</p>
        </div>
    </div>
</div>

</body>
</html>
```

- [ ] **Step 3: Registrar la ruta en `routes/web.php`**

Agregar después de la línea `Route::get('/reservar/{token}'...` (línea 25 del archivo original):

```php
Route::get('/confirmar/{token}', [App\Http\Controllers\AppointmentConfirmationController::class, 'confirm'])
    ->name('appointment.confirm');
```

- [ ] **Step 4: Verificar que la ruta existe**

```bash
php artisan route:list --name=appointment
```

Salida esperada:
```
GET  confirmar/{token}  appointment.confirm  AppointmentConfirmationController@confirm
```

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/AppointmentConfirmationController.php \
        resources/views/portal/booking-confirmed.blade.php \
        routes/web.php
git commit -m "feat: add public confirmation route and controller with states (confirmed/already_confirmed/cancelled)"
```

---

### Task 7: CalendarView — registrar confirmed_by y enviar email al confirmar

**Files:**
- Modify: `app/Livewire/Calendar/CalendarView.php`

- [ ] **Step 1: Agregar import de AppointmentConfirmedMail en CalendarView**

En `app/Livewire/Calendar/CalendarView.php`, agregar al bloque de `use` existente:

```php
use App\Mail\AppointmentConfirmedMail;
use Illuminate\Support\Facades\Mail;
```

- [ ] **Step 2: Reemplazar el método `confirm()` en CalendarView**

Reemplazar el método `confirm(int $id)` (actualmente en líneas 102-107):

```php
public function confirm(int $id): void
{
    $appointment = Appointment::with(['contact', 'client', 'service'])->findOrFail($id);
    $this->authorize('access-client', $appointment->client);

    $appointment->update([
        'status'       => 'confirmed',
        'confirmed_by' => auth()->user()->name,
        'confirmed_at' => now(),
    ]);

    // Notificar al cliente si tiene email
    if ($appointment->contact->email) {
        try {
            Mail::to($appointment->contact->email)
                ->send(new AppointmentConfirmedMail($appointment));
        } catch (\Throwable) {}
    }
}
```

- [ ] **Step 3: Commit**

```bash
git add app/Livewire/Calendar/CalendarView.php
git commit -m "feat: calendar confirm() registers confirmed_by + sends email to client"
```

---

### Task 8: Colores del calendario — pending ámbar, confirmed color del cliente

**Files:**
- Modify: `resources/views/livewire/calendar/calendar-view.blade.php`

Los cambios son en 2 secciones donde se renderizan las citas: la vista de mes (mini pills, línea ~320) y la vista de días/semana (bloques grandes, línea ~493). El patrón es el mismo: si `$appt->isPending()`, usar estilo ámbar; si no, usar el color del cliente.

- [ ] **Step 1: Actualizar colores en la vista de mes (mini pills)**

Encontrar el bloque que empieza en línea ~319 y reemplazar:

```blade
{{-- ANTES --}}
@foreach(array_slice($dayAppts, 0, 3) as $appt)
    @php $color = $clientColor[$appt->client_id] ?? '#4285F4'; @endphp
    <div class="relative flex items-center group/mappt rounded-md mb-1 overflow-hidden"
         style="background-color: {{ $color }}18;">
        <div class="w-1 self-stretch shrink-0 rounded-l-md"
             style="background-color: {{ $color }}"></div>
        <span class="truncate flex-1 text-xs px-1 py-0.5 cursor-pointer font-medium leading-tight"
              style="color: {{ $color }}"
```

```blade
{{-- DESPUÉS --}}
@foreach(array_slice($dayAppts, 0, 3) as $appt)
    @php
        $color = $appt->isPending()
            ? '#d97706'
            : ($clientColor[$appt->client_id] ?? '#4285F4');
        $bgOpacity = $appt->isPending() ? '20' : '18';
    @endphp
    <div class="relative flex items-center group/mappt rounded-md mb-1 overflow-hidden
                {{ $appt->isPending() ? 'border border-amber-300 border-dashed' : '' }}"
         style="background-color: {{ $color }}{{ $bgOpacity }};">
        <div class="w-1 self-stretch shrink-0 rounded-l-md"
             style="background-color: {{ $color }}"></div>
        <span class="truncate flex-1 text-xs px-1 py-0.5 cursor-pointer font-medium leading-tight"
              style="color: {{ $color }}"
```

- [ ] **Step 2: Actualizar colores en la vista de días (bloques grandes)**

Encontrar el bloque que empieza en línea ~493 y reemplazar la asignación de color:

```php
{{-- ANTES --}}
$color  = $clientColor[$appt->client_id] ?? '#4285F4';
```

```php
{{-- DESPUÉS --}}
$color = $appt->isPending()
    ? '#d97706'
    : ($clientColor[$appt->client_id] ?? '#4285F4');
```

Y el div del bloque de cita (línea ~525), agregar borde punteado para pending:

```blade
{{-- ANTES --}}
<div class="absolute left-1.5 right-1.5 rounded-xl overflow-hidden shadow-sm
            border-l-[3px] z-10 group/appt cursor-pointer
            hover:shadow-md hover:brightness-95 transition-all flex"
     style="top: {{ $top + 12 }}px;
            height: {{ $height - 2 }}px;
            background: linear-gradient(135deg, {{ $color }}22 0%, {{ $color }}15 100%);
            border-left-color: {{ $color }};"
```

```blade
{{-- DESPUÉS --}}
<div class="absolute left-1.5 right-1.5 rounded-xl overflow-hidden shadow-sm
            border-l-[3px] z-10 group/appt cursor-pointer
            hover:shadow-md hover:brightness-95 transition-all flex
            {{ $appt->isPending() ? 'opacity-80' : '' }}"
     style="top: {{ $top + 12 }}px;
            height: {{ $height - 2 }}px;
            background: linear-gradient(135deg, {{ $color }}22 0%, {{ $color }}15 100%);
            border-left-color: {{ $color }};
            {{ $appt->isPending() ? 'border-style: dashed;' : '' }}"
```

- [ ] **Step 3: Limpiar caché de vistas y verificar que compila**

```bash
php artisan view:clear
```

- [ ] **Step 4: Commit**

```bash
git add resources/views/livewire/calendar/calendar-view.blade.php
git commit -m "feat: calendar uses amber color for pending appointments with dashed border"
```

---

### Task 9: Mostrar confirmed_by en el modal de edición del calendario

**Files:**
- Modify: `resources/views/livewire/calendar/calendar-view.blade.php`

El modal de edición muestra los datos de la cita. Si tiene `confirmed_by`, mostrar quién confirmó.

- [ ] **Step 1: Agregar badge de confirmación en el modal de edición**

En la vista, dentro del modal de edición (buscar donde se muestra el `editAppt`), agregar después del bloque del estado de pago:

Buscar el texto `$editAppt->payment_status` (línea ~959) y localizar el header del modal. Agregar cerca del inicio del modal (donde se muestran los datos principales del appointment):

```blade
@if($editAppt->isConfirmed() && $editAppt->confirmed_by)
    <div class="px-6 pt-3">
        <div class="flex items-center gap-2 px-3 py-2 bg-green-50 rounded-lg border border-green-100 text-xs text-green-700">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <span>
                Confirmada por <strong>{{ $editAppt->confirmed_by }}</strong>
                @if($editAppt->confirmed_at)
                    · {{ $editAppt->confirmed_at->isoFormat('D MMM [a las] H:i') }}
                @endif
            </span>
        </div>
    </div>
@endif
```

Para saber exactamente dónde insertar, buscar la línea que contiene `$editAppt = Appointment::` en el blade (buscar con grep para el contexto exacto del modal).

- [ ] **Step 2: Limpiar y verificar**

```bash
php artisan view:clear
```

- [ ] **Step 3: Commit**

```bash
git add resources/views/livewire/calendar/calendar-view.blade.php
git commit -m "feat: show confirmed_by badge in appointment edit modal"
```

---

## Revisión Post-Spec

### Cobertura de requisitos:
- ✅ Color inicial en calendario al crear → Task 8 (pending = ámbar con borde punteado)
- ✅ Color cambia al confirmar → Task 8 (confirmed = color del cliente)
- ✅ Registro de quién confirmó → Tasks 2, 6, 7 (campo `confirmed_by` + `confirmed_at`)
- ✅ Admin puede confirmar → Task 7 (CalendarView registra `auth()->user()->name`)
- ✅ Cliente final puede confirmar → Task 6 (ruta pública con token)
- ✅ Email al confirmar → Task 6 y 7 (AppointmentConfirmedMail enviado en ambos paths)
- ✅ Email de pendiente con link → Task 3 y 5 (BookingPendingMail con URL /confirmar/{token})
- ✅ Estados en página de confirmación → Task 6 (confirmed / already_confirmed / cancelled)
