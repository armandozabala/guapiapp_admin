<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_accessible_with_valid_token(): void
    {
        $client = Client::factory()->create(['active' => true]);

        $this->get("/portal/{$client->portal_token}")
            ->assertOk()
            ->assertSee($client->name);
    }

    public function test_portal_returns_404_with_invalid_token(): void
    {
        $this->get('/portal/token-invalido')->assertNotFound();
    }

    public function test_portal_returns_404_for_inactive_client(): void
    {
        $client = Client::factory()->create(['active' => false]);
        $this->get("/portal/{$client->portal_token}")->assertNotFound();
    }

    public function test_portal_shows_appointments_for_date(): void
    {
        $appointment = Appointment::factory()->create([
            'scheduled_at' => now()->setTime(10, 0),
            'ends_at' => now()->setTime(11, 0),
            'status' => 'confirmed',
        ]);
        $client = $appointment->client;

        $this->get("/portal/{$client->portal_token}?date=" . now()->format('Y-m-d'))
            ->assertOk()
            ->assertSee($appointment->service->name);
    }

    public function test_portal_does_not_show_cancelled_appointments(): void
    {
        $appointment = Appointment::factory()->create([
            'scheduled_at' => now()->setTime(10, 0),
            'ends_at' => now()->setTime(11, 0),
            'status' => 'cancelled',
        ]);
        $client = $appointment->client;

        $this->get("/portal/{$client->portal_token}?date=" . now()->format('Y-m-d'))
            ->assertOk()
            ->assertDontSee($appointment->scheduled_at->format('H:i'));
    }
}
