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
}
