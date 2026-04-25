# Notification Email Settings Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Permitir configurar un email dedicado por negocio para recibir notificaciones de reservas/cancelaciones, que reemplaza (no suma) los emails de los admins cuando está configurado.

**Architecture:** Se modifica `Client::adminNotificationEmails()` para retornar exclusivamente `booking_email` cuando está presente. Se crea un nuevo componente Livewire `NotificationSettings` que se monta en la página de Settings como una card dedicada. El campo `booking_email` ya existe en la tabla `clients`, por lo que no hay migraciones.

**Tech Stack:** Laravel 11, Livewire 3, Blade, SQLite (tests), PHPUnit, Tailwind CSS

---

## File Map

| Acción   | Archivo                                                                        | Responsabilidad                                |
|----------|--------------------------------------------------------------------------------|------------------------------------------------|
| Modify   | `app/Models/Client.php`                                                        | Cambiar lógica de `adminNotificationEmails()`  |
| Create   | `app/Livewire/Settings/NotificationSettings.php`                               | Lógica del componente Livewire                 |
| Create   | `resources/views/livewire/settings/notification-settings.blade.php`            | Vista del componente                           |
| Modify   | `resources/views/settings.blade.php`                                           | Incluir el nuevo componente                    |
| Create   | `tests/Feature/NotificationEmailTest.php`                                      | Tests de la lógica y el componente             |

---

## Task 1: Cambiar lógica de `adminNotificationEmails()`

**Files:**
- Modify: `app/Models/Client.php`
- Create: `tests/Feature/NotificationEmailTest.php`

- [ ] **Step 1: Crear el archivo de test**

Crear `tests/Feature/NotificationEmailTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationEmailTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
        $this->client = Client::factory()->create(['tenant_id' => $this->tenant->id, 'booking_email' => null]);
    }

    public function test_returns_only_booking_email_when_configured(): void
    {
        User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id, 'active' => true, 'email' => 'admin@test.com']);
        $this->client->update(['booking_email' => 'citas@negocio.com']);

        $emails = $this->client->adminNotificationEmails();

        $this->assertSame(['citas@negocio.com'], $emails);
        $this->assertNotContains('admin@test.com', $emails);
    }

    public function test_returns_admin_emails_when_booking_email_is_null(): void
    {
        User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id, 'active' => true, 'email' => 'admin@test.com']);
        // booking_email is null by default in setUp

        $emails = $this->client->adminNotificationEmails();

        $this->assertContains('admin@test.com', $emails);
    }

    public function test_inactive_admins_are_excluded_when_no_booking_email(): void
    {
        User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id, 'active' => false, 'email' => 'inactive@test.com']);
        User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id, 'active' => true, 'email' => 'active@test.com']);

        $emails = $this->client->adminNotificationEmails();

        $this->assertContains('active@test.com', $emails);
        $this->assertNotContains('inactive@test.com', $emails);
    }

    public function test_returns_empty_array_when_no_booking_email_and_no_admins(): void
    {
        $emails = $this->client->adminNotificationEmails();

        $this->assertSame([], $emails);
    }
}
```

- [ ] **Step 2: Correr los tests para verificar que fallan**

```bash
php artisan test tests/Feature/NotificationEmailTest.php --verbose
```

Resultado esperado: `test_returns_only_booking_email_when_configured` FALLA porque el comportamiento actual es aditivo (devuelve ambos emails).

- [ ] **Step 3: Modificar `adminNotificationEmails()` en `app/Models/Client.php`**

Reemplazar el método actual (líneas 121-137) con:

```php
/**
 * Retorna los emails donde enviar notificaciones de admin.
 * Si booking_email está configurado, es el único destinatario.
 * Si no, se usan los emails de los admins activos del tenant como fallback.
 */
public function adminNotificationEmails(): array
{
    if ($this->booking_email) {
        return [$this->booking_email];
    }

    return User::withoutGlobalScopes()
        ->where('tenant_id', $this->tenant_id)
        ->where('role', 'admin')
        ->where('active', true)
        ->pluck('email')
        ->toArray();
}
```

- [ ] **Step 4: Correr los tests para verificar que pasan**

```bash
php artisan test tests/Feature/NotificationEmailTest.php --verbose
```

Resultado esperado: 4 tests PASS.

- [ ] **Step 5: Correr la suite completa para verificar que no hay regresiones**

```bash
php artisan test --verbose
```

Resultado esperado: todos los tests existentes siguen en PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Models/Client.php tests/Feature/NotificationEmailTest.php
git commit -m "feat: make booking_email exclusive recipient for admin notifications"
```

---

## Task 2: Crear el componente Livewire `NotificationSettings`

**Files:**
- Create: `app/Livewire/Settings/NotificationSettings.php`
- Create: `resources/views/livewire/settings/notification-settings.blade.php`
- Modify: `tests/Feature/NotificationEmailTest.php`

- [ ] **Step 1: Agregar tests del componente Livewire al archivo de tests existente**

Agregar al final de `tests/Feature/NotificationEmailTest.php` (antes del cierre `}`):

```php
    // ── Tests del componente Livewire ──────────────────────────────────────────

    public function test_notification_settings_renders_for_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id]);

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->assertOk();
    }

    public function test_notification_settings_loads_existing_booking_email(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id]);
        $this->client->update(['booking_email' => 'citas@negocio.com']);

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->assertSet("emails.{$this->client->id}", 'citas@negocio.com');
    }

    public function test_notification_settings_saves_valid_email(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id]);

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->set("emails.{$this->client->id}", 'nuevo@email.com')
            ->call('save', $this->client->id)
            ->assertDispatched('toast');

        $this->assertDatabaseHas('clients', ['id' => $this->client->id, 'booking_email' => 'nuevo@email.com']);
    }

    public function test_notification_settings_rejects_invalid_email(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id]);

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->set("emails.{$this->client->id}", 'no-es-un-email')
            ->call('save', $this->client->id)
            ->assertHasErrors(["emails.{$this->client->id}"]);
    }

    public function test_notification_settings_clears_email_when_empty(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id]);
        $this->client->update(['booking_email' => 'citas@negocio.com']);

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->set("emails.{$this->client->id}", '')
            ->call('save', $this->client->id);

        $this->assertDatabaseHas('clients', ['id' => $this->client->id, 'booking_email' => null]);
    }

    public function test_notification_settings_cannot_save_to_other_tenant_client(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id]);
        $otherTenant = Tenant::factory()->create();
        $otherClient = Client::factory()->create(['tenant_id' => $otherTenant->id]);

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->call('save', $otherClient->id)
            ->assertStatus(404);
    }
```

- [ ] **Step 2: Correr los nuevos tests para verificar que fallan**

```bash
php artisan test tests/Feature/NotificationEmailTest.php --filter="notification_settings" --verbose
```

Resultado esperado: FAIL con "Class App\Livewire\Settings\NotificationSettings not found".

- [ ] **Step 3: Crear el componente Livewire**

Crear `app/Livewire/Settings/NotificationSettings.php`:

```php
<?php

namespace App\Livewire\Settings;

use App\Models\Client;
use Livewire\Component;

class NotificationSettings extends Component
{
    public array $emails = [];

    public function mount(): void
    {
        foreach ($this->clients() as $client) {
            $this->emails[$client->id] = $client->booking_email ?? '';
        }
    }

    public function save(int $clientId): void
    {
        $this->validate([
            "emails.$clientId" => 'nullable|email|max:255',
        ]);

        $client = Client::where('tenant_id', auth()->user()->tenant_id)
            ->findOrFail($clientId);

        $client->update(['booking_email' => $this->emails[$clientId] ?: null]);

        $this->dispatch('toast', message: 'Email de notificaciones actualizado', type: 'success');
    }

    public function render()
    {
        return view('livewire.settings.notification-settings', [
            'clients' => $this->clients(),
        ]);
    }

    private function clients()
    {
        return Client::where('tenant_id', auth()->user()->tenant_id)
            ->where('active', true)
            ->orderBy('name')
            ->get();
    }
}
```

- [ ] **Step 4: Crear la vista Blade**

Crear `resources/views/livewire/settings/notification-settings.blade.php`:

```blade
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

    <div class="flex items-center gap-3 p-5 border-b border-gray-100">
        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <h2 class="font-semibold text-gray-900">Notificaciones por email</h2>
            <p class="text-xs text-gray-500 mt-0.5">
                El correo configurado recibirá las reservas y cancelaciones de clientes.<br>
                Si no configurás uno, se usan los correos de los administradores.
            </p>
        </div>
    </div>

    <div class="p-5 space-y-4">
        @forelse($clients as $client)
            <div>
                @if(count($clients) > 1)
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        {{ $client->name }}
                    </p>
                @endif
                <div class="flex gap-2">
                    <input wire:model="emails.{{ $client->id }}"
                        type="email"
                        placeholder="notificaciones@minegocio.com"
                        class="flex-1 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                    <button wire:click="save({{ $client->id }})"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-70"
                        wire:target="save({{ $client->id }})"
                        class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition shrink-0">
                        <span wire:loading.remove wire:target="save({{ $client->id }})">Guardar</span>
                        <span wire:loading wire:target="save({{ $client->id }})">Guardando...</span>
                    </button>
                </div>
                @error("emails.$client->id")
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-4">No hay negocios activos</p>
        @endforelse
    </div>

</div>
```

- [ ] **Step 5: Correr los tests del componente para verificar que pasan**

```bash
php artisan test tests/Feature/NotificationEmailTest.php --verbose
```

Resultado esperado: todos los tests PASS.

- [ ] **Step 6: Correr la suite completa**

```bash
php artisan test --verbose
```

Resultado esperado: todos los tests en PASS.

- [ ] **Step 7: Commit**

```bash
git add app/Livewire/Settings/NotificationSettings.php \
        resources/views/livewire/settings/notification-settings.blade.php \
        tests/Feature/NotificationEmailTest.php
git commit -m "feat: add NotificationSettings Livewire component"
```

---

## Task 3: Integrar el componente en la página de Settings

**Files:**
- Modify: `resources/views/settings.blade.php`

- [ ] **Step 1: Agregar la card en `settings.blade.php`**

En `resources/views/settings.blade.php`, dentro del bloque `@else` (vista admin, línea ~158), agregar `<livewire:settings.notification-settings />` **entre** la card de "Accesos rápidos" y la card de "Configuración de WhatsApp".

Localizar el cierre de la card de accesos rápidos (buscar `{{-- WhatsApp Config --}}`). Insertar antes de esa línea:

```blade
                {{-- Notificaciones por email --}}
                <livewire:settings.notification-settings />

```

El bloque queda así:

```blade
                {{-- Accesos rápidos --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    ...
                </div>

                {{-- Notificaciones por email --}}
                <livewire:settings.notification-settings />

                {{-- WhatsApp Config --}}
                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden" x-data="{ step: null }">
```

- [ ] **Step 2: Verificar manualmente en el navegador**

1. Arrancar el servidor: `php artisan serve`
2. Ingresar como admin (no superadmin)
3. Ir a `/settings`
4. Verificar que aparece la card "Notificaciones por email"
5. Ingresar un email válido → tocar "Guardar" → debe aparecer el toast de éxito
6. Recargar la página → el email debe persistir en el campo
7. Borrar el email → "Guardar" → recargar → el campo debe quedar vacío
8. Ingresar un email inválido (ej: "hola") → "Guardar" → debe mostrar el error de validación debajo del campo

- [ ] **Step 3: Correr la suite completa una vez más**

```bash
php artisan test --verbose
```

Resultado esperado: todos los tests PASS.

- [ ] **Step 4: Commit final**

```bash
git add resources/views/settings.blade.php
git commit -m "feat: add notification email card to settings page"
```
