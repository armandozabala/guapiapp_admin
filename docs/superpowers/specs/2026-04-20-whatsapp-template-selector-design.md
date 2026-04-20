# WhatsApp Template Selector — Design Spec

**Date:** 2026-04-20  
**Status:** Approved

---

## Context

When an admin sets an appointment to `confirmed` in the calendar modal, a green WhatsApp card appears with a single "Enviar" button. Currently it always sends the `recordatorios_negocios` template. The business needs to also send a welcome template (`bienvenida_whatsapp`) for contacts that are new to the business.

---

## Goal

Replace the single send button with two direct-action buttons inside the existing WhatsApp card — no new modals. Each button sends its respective Meta template immediately on click.

---

## UI Design

**Location:** `calendar-view.blade.php` lines ~1992–2030, inside the green WhatsApp card that appears when `$editStatus === 'confirmed'`.

**Normal state — two buttons side by side:**

```
┌─────────────────────────────────────────────┐
│  [WA icon]  Enviar por WhatsApp             │
│             María García · +57 300 123 4567 │
│                                             │
│  ┌──────────────────┐ ┌──────────────────┐  │
│  │  👋 Bienvenida   │ │  📅 Recordatorio │  │
│  │  Primera vez     │ │  Recurrente      │  │
│  └──────────────────┘ └──────────────────┘  │
└─────────────────────────────────────────────┘
```

- Left button: white background, green border
- Right button: solid green (`#25D366`) background, white text

**Post-send state:**

- Both buttons become disabled and greyed out
- A success row replaces/appends: `✓ Bienvenida enviada a María García`
- Error state (if API fails): red row with the error message (existing `$waError` pattern)

---

## Templates

| Button | Template name (Meta) | Parameters |
|---|---|---|
| 👋 Bienvenida (primera vez) | `bienvenida_whatsapp` | `{{1}}` nombre del negocio |
| 📅 Recordatorio (recurrente) | `recordatorios_negocios` | `{{1}}` nombre del negocio · `{{2}}` nombre del servicio · `{{3}}` fecha y hora (combined, e.g. `"viernes 25 de abril 10:00 AM"`) |

**Note:** The existing `sendWhatsAppReminder()` method currently passes 4 separate parameters (date and time split). This must be corrected to pass them combined as a single `{{3}}` parameter.

---

## Backend Changes

### `CalendarView.php`

**New property:**
```php
public string $waTemplateType = ''; // 'welcome' | 'reminder' — set on send, persists until modal closes
```

**Refactor `sendWhatsAppReminder()`** → rename/split into a single unified method:
```php
public function sendWhatsApp(int $id, string $type): void
```

- `$type = 'welcome'` → sends `bienvenida_whatsapp` with `{{1}}` = `$client->name`
- `$type = 'reminder'` → sends `recordatorios_negocios` with `{{1}}` = `$client->name`, `{{2}}` = `$service->name`, `{{3}}` = combined date+time string
- On success: sets `$this->waSuccess` and `$this->waTemplateType = $type` (used to disable buttons in the view)
- On error: sets `$this->waError` (existing pattern)
- Reset `$waTemplateType` when the edit modal closes (in `closeEdit()` / `resetEditForm()`)

**Message body saved to conversation:**
- Welcome: `"¡Hola! 👋 Te damos la bienvenida a {$client->name}. ..."` (use actual template body)
- Reminder: existing body format

### `calendar-view.blade.php`

Replace the single-button WhatsApp card with the two-button layout. Use `wire:loading` on each button independently via a dedicated loading target per type:

```
wire:click="sendWhatsApp({{ $editId }}, 'welcome')"
wire:target="sendWhatsApp"
```

Disable both buttons when `$waTemplateType !== ''` (already sent).

---

## Out of Scope

- Auto-detection of first-time vs. recurring contacts (admin chooses manually)
- Any changes to the automated reminders command (`SendAppointmentReminders`)
- Changes to the booking wizard or portal confirmation page

---

## Files Changed

1. `app/Livewire/Calendar/CalendarView.php` — add property, add `sendWhatsApp()`, update `resetEditForm()`
2. `resources/views/livewire/calendar/calendar-view.blade.php` — replace WhatsApp card buttons
