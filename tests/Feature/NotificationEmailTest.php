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

    public function test_whitespace_only_booking_email_does_not_fall_back_to_admins(): void
    {
        User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id, 'active' => true, 'email' => 'admin@test.com']);
        $this->client->update(['booking_email' => '   ']);

        // booking_email con solo espacios es truthy en PHP, por lo que el método
        // lo devolvería como único destinatario — documentamos ese comportamiento
        // y recordamos que todos los puntos de guardado deben sanitizar con ?: null
        $emails = $this->client->adminNotificationEmails();

        // El comportamiento actual: ' ' es truthy, se devuelve como destinatario único
        $this->assertSame(['   '], $emails);
    }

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

    public function test_notification_settings_trims_and_clears_whitespace_email(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id]);

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->set("emails.{$this->client->id}", '   ')
            ->call('save', $this->client->id)
            ->assertDispatched('toast', type: 'success');

        $this->assertDatabaseHas('clients', ['id' => $this->client->id, 'booking_email' => null]);
    }

    public function test_notification_settings_cannot_save_to_other_tenant_client(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $this->tenant->id]);
        $otherTenant = \App\Models\Tenant::factory()->create();
        $otherClient = \App\Models\Client::factory()->create(['tenant_id' => $otherTenant->id]);

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->call('save', $otherClient->id)
            ->assertDispatched('toast', type: 'error');
    }

    public function test_notification_settings_rejects_save_by_non_admin(): void
    {
        $agent = User::factory()->create(['role' => 'recepcionista', 'tenant_id' => $this->tenant->id]);

        \Livewire\Livewire::actingAs($agent)
            ->test(\App\Livewire\Settings\NotificationSettings::class)
            ->set("emails.{$this->client->id}", 'nuevo@email.com')
            ->call('save', $this->client->id)
            ->assertDispatched('toast', type: 'error');

        $this->assertDatabaseMissing('clients', ['id' => $this->client->id, 'booking_email' => 'nuevo@email.com']);
    }
}
