# Booking Reminders Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Send automatic 24-hour appointment reminders to customers via WhatsApp and email using each business's existing WhatsApp credentials.

**Architecture:** A Laravel Artisan command runs hourly via the scheduler. It queries confirmed appointments in a 23h–25h window ahead, sends WhatsApp + email for each, then stamps `reminder_sent_at` to prevent double-sending. No queues required.

**Tech Stack:** Laravel 13, Laravel Scheduler, Laravel Mail, Meta WhatsApp Cloud API (existing), Illuminate\Http\Client.

---

## File Map

| File | Action | Purpose |
|------|--------|---------|
| `database/migrations/2026_04_03_220000_add_reminder_sent_at_to_appointments.php` | Create | Add nullable `reminder_sent_at` column |
| `app/Models/Appointment.php` | Modify | Add `reminder_sent_at` to `$fillable` and `$casts` |
| `app/Console/Commands/SendAppointmentReminders.php` | Create | Artisan command that queries and sends |
| `app/Mail/BookingReminderMail.php` | Create | Mailable for customer reminder email |
| `resources/views/emails/booking-reminder.blade.php` | Create | HTML email template (matches existing style) |
| `routes/console.php` | Modify | Register command to run hourly |
| `tests/Feature/BookingReminderTest.php` | Create | Feature tests for command behavior |

---

## Task 1: Migration — add `reminder_sent_at` to appointments

**Files:**
- Create: `database/migrations/2026_04_03_220000_add_reminder_sent_at_to_appointments.php`
- Modify: `app/Models/Appointment.php`

- [ ] **Step 1: Write the failing test**

Create `tests/Feature/BookingReminderTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_appointments_table_has_reminder_sent_at_column(): void
    {
        $tenant  = Tenant::factory()->create();
        $client  = Client::factory()->create(['tenant_id' => $tenant->id]);
        $contact = Contact::factory()->create(['client_id' => $client->id]);
        $service = Service::factory()->create(['client_id' => $client->id]);

        $appt = Appointment::factory()->create([
            'client_id'  => $client->id,
            'contact_id' => $contact->id,
            'service_id' => $service->id,
            'status'     => 'confirmed',
            'scheduled_at' => now()->addHours(24),
            'ends_at'      => now()->addHours(25),
        ]);

        $this->assertNull($appt->reminder_sent_at);

        $appt->update(['reminder_sent_at' => now()]);
        $this->assertNotNull($appt->fresh()->reminder_sent_at);
    }
}
```

- [ ] **Step 2: Run test to verify it fails**

```bash
php artisan test --filter=test_appointments_table_has_reminder_sent_at_column
```

Expected: FAIL — column does not exist yet.

- [ ] **Step 3: Create the migration**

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
            $table->timestamp('reminder_sent_at')->nullable()->after('google_event_id');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('reminder_sent_at');
        });
    }
};
```

- [ ] **Step 4: Add `reminder_sent_at` to Appointment model**

Open `app/Models/Appointment.php` and update `$fillable` and `$casts`:

```php
protected $fillable = [
    'client_id', 'contact_id', 'service_id',
    'title', 'scheduled_at', 'ends_at',
    'status', 'notes', 'google_event_id',
    'reminder_sent_at',
];

protected $casts = [
    'scheduled_at'     => 'datetime',
    'ends_at'          => 'datetime',
    'reminder_sent_at' => 'datetime',
];
```

- [ ] **Step 5: Run the migration and the test**

```bash
php artisan migrate
php artisan test --filter=test_appointments_table_has_reminder_sent_at_column
```

Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add database/migrations/2026_04_03_220000_add_reminder_sent_at_to_appointments.php \
        app/Models/Appointment.php \
        tests/Feature/BookingReminderTest.php
git commit -m "feat: add reminder_sent_at to appointments"
```

---

## Task 2: BookingReminderMail + email template

**Files:**
- Create: `app/Mail/BookingReminderMail.php`
- Create: `resources/views/emails/booking-reminder.blade.php`

- [ ] **Step 1: Write the failing test**

Add to `tests/Feature/BookingReminderTest.php`:

```php
use App\Mail\BookingReminderMail;
use Illuminate\Support\Facades\Mail;

public function test_booking_reminder_mail_has_correct_subject(): void
{
    $tenant  = Tenant::factory()->create();
    $client  = Client::factory()->create(['tenant_id' => $tenant->id]);
    $contact = Contact::factory()->create(['client_id' => $client->id]);
    $service = Service::factory()->create(['client_id' => $client->id, 'name' => 'Corte de pelo']);

    $appt = Appointment::factory()->create([
        'client_id'    => $client->id,
        'contact_id'   => $contact->id,
        'service_id'   => $service->id,
        'status'       => 'confirmed',
        'scheduled_at' => now()->addHours(24),
        'ends_at'      => now()->addHours(25),
    ]);

    $appt->load(['client', 'contact', 'service']);

    $mailable = new BookingReminderMail($appt);
    $subject  = $mailable->envelope()->subject;

    $this->assertStringContainsString('Recordatorio', $subject);
    $this->assertStringContainsString('Corte de pelo', $subject);
}
```

- [ ] **Step 2: Run test to verify it fails**

```bash
php artisan test --filter=test_booking_reminder_mail_has_correct_subject
```

Expected: FAIL — class not found.

- [ ] **Step 3: Create the mailable**

Create `app/Mail/BookingReminderMail.php`:

```php
<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        $service = $this->appointment->service->name;
        $time    = $this->appointment->scheduled_at->format('H:i');
        $client  = $this->appointment->client->name;

        return new Envelope(
            subject: "Recordatorio: {$service} mañana a las {$time} — {$client}"
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-reminder');
    }
}
```

- [ ] **Step 4: Create the email template**

Create `resources/views/emails/booking-reminder.blade.php`:

```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recordatorio de turno</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Helvetica Neue',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 16px;">
<tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;">

    {{-- Header --}}
    <tr>
        <td style="background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:16px 16px 0 0;padding:36px 32px 28px;text-align:center;">
            <div style="width:56px;height:56px;background:rgba(255,255,255,0.2);border-radius:16px;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;">
                <span style="font-size:28px;">⏰</span>
            </div>
            <h1 style="margin:0;color:#fff;font-size:22px;font-weight:700;">Recordatorio de turno</h1>
            <p style="margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:14px;">
                Tu cita es mañana
            </p>
        </td>
    </tr>

    {{-- Body --}}
    <tr>
        <td style="background:#ffffff;padding:28px 32px;border-left:1px solid #e2e8f0;border-right:1px solid #e2e8f0;">

            <p style="margin:0 0 20px;color:#374151;font-size:14px;">
                Hola <strong>{{ $appointment->contact->name }}</strong>, te recordamos que tenés un turno mañana:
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
                @if($appointment->client->address)
                <tr>
                    <td style="padding:14px 16px;">
                        <span style="display:block;font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px;">Lugar</span>
                        <span style="color:#374151;font-size:14px;">{{ $appointment->client->address }}</span>
                    </td>
                </tr>
                @endif
            </table>

            <p style="margin:24px 0 0;color:#6b7280;font-size:13px;line-height:1.6;">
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

- [ ] **Step 5: Run the test**

```bash
php artisan test --filter=test_booking_reminder_mail_has_correct_subject
```

Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Mail/BookingReminderMail.php \
        resources/views/emails/booking-reminder.blade.php \
        tests/Feature/BookingReminderTest.php
git commit -m "feat: add BookingReminderMail and email template"
```

---

## Task 3: Artisan command `app:send-appointment-reminders`

**Files:**
- Create: `app/Console/Commands/SendAppointmentReminders.php`

- [ ] **Step 1: Write the failing tests**

Add to `tests/Feature/BookingReminderTest.php`:

```php
use App\Mail\BookingReminderMail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

public function test_command_sends_email_to_appointments_in_window(): void
{
    Mail::fake();

    $tenant  = Tenant::factory()->create();
    $client  = Client::factory()->create([
        'tenant_id'       => $tenant->id,
        'wa_access_token' => 'fake-token',
        'phone_number_id' => '111222333',
    ]);
    $contact = Contact::factory()->create([
        'client_id' => $client->id,
        'email'     => 'customer@example.com',
    ]);
    $service = Service::factory()->create(['client_id' => $client->id]);

    // Appointment in the 23-25h window
    $appt = Appointment::factory()->create([
        'client_id'    => $client->id,
        'contact_id'   => $contact->id,
        'service_id'   => $service->id,
        'status'       => 'confirmed',
        'scheduled_at' => now()->addHours(24),
        'ends_at'      => now()->addHours(25),
        'reminder_sent_at' => null,
    ]);

    Http::fake(['*' => Http::response(['messages' => [['id' => 'wamid.123']]], 200)]);

    $this->artisan('app:send-appointment-reminders')->assertSuccessful();

    Mail::assertSent(BookingReminderMail::class, fn ($m) =>
        $m->hasTo('customer@example.com')
    );

    $this->assertNotNull($appt->fresh()->reminder_sent_at);
}

public function test_command_skips_already_reminded_appointments(): void
{
    Mail::fake();

    $tenant  = Tenant::factory()->create();
    $client  = Client::factory()->create([
        'tenant_id'       => $tenant->id,
        'wa_access_token' => 'fake-token',
        'phone_number_id' => '111222333',
    ]);
    $contact = Contact::factory()->create(['client_id' => $client->id, 'email' => 'x@x.com']);
    $service = Service::factory()->create(['client_id' => $client->id]);

    Appointment::factory()->create([
        'client_id'        => $client->id,
        'contact_id'       => $contact->id,
        'service_id'       => $service->id,
        'status'           => 'confirmed',
        'scheduled_at'     => now()->addHours(24),
        'ends_at'          => now()->addHours(25),
        'reminder_sent_at' => now()->subMinutes(10), // already sent
    ]);

    Http::fake(['*' => Http::response([], 200)]);

    $this->artisan('app:send-appointment-reminders')->assertSuccessful();

    Mail::assertNothingSent();
}

public function test_command_skips_appointments_outside_window(): void
{
    Mail::fake();

    $tenant  = Tenant::factory()->create();
    $client  = Client::factory()->create(['tenant_id' => $tenant->id]);
    $contact = Contact::factory()->create(['client_id' => $client->id, 'email' => 'x@x.com']);
    $service = Service::factory()->create(['client_id' => $client->id]);

    // Too soon (12h away)
    Appointment::factory()->create([
        'client_id'        => $client->id,
        'contact_id'       => $contact->id,
        'service_id'       => $service->id,
        'status'           => 'confirmed',
        'scheduled_at'     => now()->addHours(12),
        'ends_at'          => now()->addHours(13),
        'reminder_sent_at' => null,
    ]);

    $this->artisan('app:send-appointment-reminders')->assertSuccessful();

    Mail::assertNothingSent();
}

public function test_command_skips_contact_with_no_email(): void
{
    Mail::fake();

    $tenant  = Tenant::factory()->create();
    $client  = Client::factory()->create([
        'tenant_id'       => $tenant->id,
        'wa_access_token' => 'fake-token',
        'phone_number_id' => '111222333',
    ]);
    $contact = Contact::factory()->create([
        'client_id' => $client->id,
        'email'     => null,
    ]);
    $service = Service::factory()->create(['client_id' => $client->id]);

    $appt = Appointment::factory()->create([
        'client_id'        => $client->id,
        'contact_id'       => $contact->id,
        'service_id'       => $service->id,
        'status'           => 'confirmed',
        'scheduled_at'     => now()->addHours(24),
        'ends_at'          => now()->addHours(25),
        'reminder_sent_at' => null,
    ]);

    Http::fake(['*' => Http::response(['messages' => [['id' => 'wamid.456']]], 200)]);

    $this->artisan('app:send-appointment-reminders')->assertSuccessful();

    Mail::assertNothingSent();
    // But reminder_sent_at IS still marked (WhatsApp sent)
    $this->assertNotNull($appt->fresh()->reminder_sent_at);
}
```

- [ ] **Step 2: Run tests to verify they fail**

```bash
php artisan test --filter=BookingReminderTest
```

Expected: 4 failures — command class does not exist.

- [ ] **Step 3: Create the command**

Create `app/Console/Commands/SendAppointmentReminders.php`:

```php
<?php

namespace App\Console\Commands;

use App\Mail\BookingReminderMail;
use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendAppointmentReminders extends Command
{
    protected $signature   = 'app:send-appointment-reminders';
    protected $description = 'Send 24-hour reminder via WhatsApp and email for upcoming confirmed appointments';

    public function handle(): int
    {
        $appointments = Appointment::query()
            ->with(['contact', 'service', 'client'])
            ->where('status', 'confirmed')
            ->whereNull('reminder_sent_at')
            ->whereBetween('scheduled_at', [now()->addHours(23), now()->addHours(25)])
            ->get();

        $this->info("Found {$appointments->count()} appointment(s) to remind.");

        foreach ($appointments as $appt) {
            $whatsappOk = $this->sendWhatsApp($appt);
            $this->sendEmail($appt);

            if ($whatsappOk) {
                $appt->update(['reminder_sent_at' => now()]);
            }
        }

        return self::SUCCESS;
    }

    private function sendWhatsApp(Appointment $appt): bool
    {
        $client  = $appt->client;
        $contact = $appt->contact;
        $service = $appt->service;
        $time    = $appt->scheduled_at->format('H:i');

        $body = "Hola {$contact->name}, te recordamos que tenés un turno mañana: "
              . "{$service->name} a las {$time}. — {$client->name}";

        try {
            Http::withToken($client->wa_access_token)
                ->post("https://graph.facebook.com/v19.0/{$client->phone_number_id}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => $contact->phone,
                    'type'              => 'text',
                    'text'              => ['body' => $body],
                ])
                ->throw();

            return true;
        } catch (\Throwable $e) {
            Log::error("WhatsApp reminder failed for appointment {$appt->id}: " . $e->getMessage());
            return false;
        }
    }

    private function sendEmail(Appointment $appt): void
    {
        if (! $appt->contact->email) {
            return;
        }

        try {
            Mail::to($appt->contact->email)->send(new BookingReminderMail($appt));
        } catch (\Throwable $e) {
            Log::error("Email reminder failed for appointment {$appt->id}: " . $e->getMessage());
        }
    }
}
```

- [ ] **Step 4: Run all BookingReminderTest tests**

```bash
php artisan test --filter=BookingReminderTest
```

Expected: all 5 tests PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Console/Commands/SendAppointmentReminders.php \
        tests/Feature/BookingReminderTest.php
git commit -m "feat: add SendAppointmentReminders command"
```

---

## Task 4: Register command in scheduler

**Files:**
- Modify: `routes/console.php`

- [ ] **Step 1: Write the failing test**

Add to `tests/Feature/BookingReminderTest.php`:

```php
use Illuminate\Console\Scheduling\Schedule;

public function test_reminder_command_is_scheduled_hourly(): void
{
    /** @var Schedule $schedule */
    $schedule = app(Schedule::class);

    $commandNames = collect($schedule->events())
        ->map(fn ($e) => $e->command ?? '')
        ->toArray();

    $found = collect($commandNames)->contains(
        fn ($cmd) => str_contains($cmd, 'send-appointment-reminders')
    );

    $this->assertTrue($found, 'app:send-appointment-reminders is not registered in the scheduler');
}
```

- [ ] **Step 2: Run test to verify it fails**

```bash
php artisan test --filter=test_reminder_command_is_scheduled_hourly
```

Expected: FAIL — command not scheduled yet.

- [ ] **Step 3: Register in `routes/console.php`**

Replace the entire file content:

```php
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:send-appointment-reminders')->hourly();
```

- [ ] **Step 4: Run the test**

```bash
php artisan test --filter=test_reminder_command_is_scheduled_hourly
```

Expected: PASS.

- [ ] **Step 5: Run full suite**

```bash
php artisan test
```

Expected: same pass count as before + 6 new tests passing, no new failures.

- [ ] **Step 6: Commit**

```bash
git add routes/console.php tests/Feature/BookingReminderTest.php
git commit -m "feat: register appointment reminder command in scheduler"
```
