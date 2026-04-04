# Booking Reminders Design

## Goal

Send automatic 24-hour appointment reminders to customers via WhatsApp and email, using the business's existing WhatsApp credentials.

## Architecture

Laravel Scheduler runs an Artisan command hourly. The command queries confirmed appointments in a ±1h window around the 24h mark, sends WhatsApp + email for each, then marks them as reminded. No queues, no extra dependencies — just a cron-driven command and a nullable timestamp column.

**Tech Stack:** Laravel 13, existing `SendWhatsAppMessage` action, Laravel Mail, Laravel Scheduler.

---

## Data Model

### Modified table: `appointments`

Add column: `reminder_sent_at` — nullable datetime, null means not yet sent.

---

## Reminder Command

**Class:** `App\Console\Commands\SendAppointmentReminders`
**Artisan name:** `app:send-appointment-reminders`

### Query logic

```php
Appointment::query()
    ->with(['contact', 'service', 'client'])
    ->where('status', 'confirmed')
    ->whereNull('reminder_sent_at')
    ->whereBetween('scheduled_at', [now()->addHours(23), now()->addHours(25)])
    ->get()
```

The 2-hour window (23h–25h ahead) ensures that even if the scheduler runs up to 59 minutes late, the appointment is still caught. Because `reminder_sent_at` is set after sending, no appointment is reminded twice.

### Per-appointment logic

1. **WhatsApp** — call `SendWhatsAppMessage` with the client's `wa_access_token` and `phone_number_id`, sending to `contact->phone`. Message format:
   > "Hola [contact.name], te recordamos que tenés un turno mañana: [service.name] a las [HH:mm]. — [client.name]"

2. **Email** — if `contact->email` is set, send `BookingReminderMail` to that address. If email is null, skip silently.

3. **Mark sent** — update `appointment->reminder_sent_at = now()`.

### Error handling

- If WhatsApp send throws (invalid token, unreachable API): log the error with `Log::error()`, skip marking `reminder_sent_at` so it will retry next hour. Maximum 2 retries within the 2h window.
- If email send throws: log and skip email only — WhatsApp is still sent and `reminder_sent_at` is marked.
- Each appointment is processed independently — one failure does not stop the rest.

---

## Email

**Mailable:** `App\Mail\BookingReminderMail`
**Template:** `resources/views/emails/booking-reminder.blade.php`
**Recipient:** `contact->email` (skipped if null)

Subject: `Recordatorio: [service.name] mañana a las [HH:mm] — [client.name]`

Content: appointment summary (service, date, time, duration, business name and contact).

Follows the same pattern as existing `BookingConfirmedMail`.

---

## Scheduler Registration

In `routes/console.php`:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('app:send-appointment-reminders')->hourly();
```

The server cron must have `* * * * * php artisan schedule:run` configured. No additional setup required.

---

## What is NOT in scope

- Reminders at intervals other than 24h (e.g. 1h before)
- Customer-initiated cancellation or rescheduling
- SMS reminders
- Admin UI to enable/disable reminders per business
- Retry UI or reminder delivery status in the admin panel
