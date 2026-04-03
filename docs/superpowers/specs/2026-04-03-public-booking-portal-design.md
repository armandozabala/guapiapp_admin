# Public Booking Portal — Design Spec

**Date:** 2026-04-03  
**Status:** Approved

---

## Overview

Extend the existing `/portal/{token}` route to become a public mini-landing where end customers can browse a business's services, check real availability, and book an appointment. The business receives an email notification for each new booking.

---

## Data Model

### 1. `clients` table — new column
| Column | Type | Notes |
|--------|------|-------|
| `booking_email` | `string\|null` | Email that receives booking notifications. If null, no email is sent. |

### 2. New table `client_schedules`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | |
| `client_id` | FK → clients | `cascadeOnDelete` |
| `day_of_week` | tinyint (0–6) | 0 = Sunday, 6 = Saturday |
| `opens_at` | time | e.g. `08:00` |
| `closes_at` | time | e.g. `18:00` |
| `active` | boolean | Default false |
| `timestamps` | | |

One record per day of the week per client. Days without a record or with `active = false` show no available slots.

### Slot calculation logic
1. Get the `client_schedule` for the requested day.
2. Divide the time range (`opens_at` → `closes_at`) into slots matching the selected service's `duration_minutes`.
3. Remove slots that overlap with existing confirmed/pending `Appointment` records.
4. Remove slots that overlap with active `AgendaBlock` records.
5. Return remaining slots as available.

---

## New Model

**`ClientSchedule`**
- `belongsTo(Client)`
- Scope `activeDay(int $dayOfWeek)` — returns the active schedule for a given day.

---

## Public Booking Flow (3-step wizard)

**Route:** `GET /portal/{token}` (existing route, new behavior)

### Step 1 — Choose a service
- Show cards for each active service of the client.
- Each card displays: name, duration, price.
- Clicking a card advances to Step 2.

### Step 2 — Choose date and time
- Week view (same visual style as internal calendar).
- Available slots shown in green, occupied/blocked in grey.
- Customer navigates weeks with prev/next buttons.
- Clicking an available slot advances to Step 3.

### Step 3 — Personal details + confirm
Form fields:
- Name (required)
- Phone (required)
- Email (required)

On submit:
1. Validate inputs.
2. `Contact::firstOrCreate(['client_id' => ..., 'phone' => ...], ['name' => ..., 'email' => ...])`.
3. Create `Appointment` with `status = confirmed`.
4. If `client->booking_email` is set, send notification email.
5. Redirect to success screen showing: service name, date, time, and business name.

### Page header
Shows business name and logo (if `logo_path` is set).

---

## Email Notification

**Recipient:** `client->booking_email`  
**Subject:** `Nueva reserva — {service name} — {date} {time}`  
**Body (plain + HTML):**
- Customer name, phone, email
- Service name, duration
- Date and time of appointment

Uses Laravel's built-in `Mail` facade with a Mailable class `BookingConfirmedMail`.

---

## Admin Configuration UI

Location: business detail page in admin panel (new tab or section added to existing client management).

### 1. Booking notification email
Simple text input saved to `clients.booking_email`.

### 2. Weekly schedule
Table with 7 rows (one per day). Each row:
- Toggle (active/inactive)
- "Opens at" time input
- "Closes at" time input

Saved via a Livewire component that upserts `client_schedules` records.

### 3. Share link
"Copy link" button that copies `/portal/{token}` to clipboard.

---

## Files to Create / Modify

| Action | File |
|--------|------|
| Create | `database/migrations/..._add_booking_email_to_clients_table.php` |
| Create | `database/migrations/..._create_client_schedules_table.php` |
| Create | `app/Models/ClientSchedule.php` |
| Modify | `app/Models/Client.php` — add `hasMany(ClientSchedule)`, add `booking_email` to `$fillable` |
| Modify | `app/Http/Controllers/ClientPortalController.php` — rewrite `show()` for wizard |
| Create | `resources/views/portal/booking.blade.php` — 3-step wizard view |
| Create | `app/Livewire/Portal/BookingWizard.php` — Livewire component for wizard |
| Create | `app/Mail/BookingConfirmedMail.php` |
| Create | `resources/views/emails/booking-confirmed.blade.php` |
| Modify | `app/Livewire/Clients/ClientList.php` (or detail component) — add schedule config UI |
| Create | `app/Livewire/Clients/ScheduleEditor.php` — weekly schedule editor |
| Create | `resources/views/livewire/clients/schedule-editor.blade.php` |

---

## Constraints & Notes

- The existing internal portal (showing appointments for internal use) is replaced by the booking wizard. If needed, the internal view can be moved to an authenticated route.
- Slot granularity is determined by the selected service's `duration_minutes` — no fixed 30-min slots.
- `Contact` is matched by `(client_id, phone)` uniqueness; if found, name/email are not overwritten.
- No payment is collected at booking time — payments are handled internally after the appointment.
- No SMS/WhatsApp confirmation to the end customer in this version.
