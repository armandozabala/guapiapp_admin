<?php

namespace Tests\Feature;

use App\Livewire\Calendar\CalendarView;
use App\Livewire\Inbox\AppointmentModal;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_appointment_created_with_correct_end_time(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create();
        $contact = Contact::factory()->create(['client_id' => $client->id]);
        $service = Service::factory()->create(['client_id' => $client->id, 'duration_minutes' => 60]);
        $conversation = Conversation::factory()->create([
            'client_id' => $client->id,
            'contact_id' => $contact->id,
        ]);

        Livewire::actingAs($admin)
            ->test(AppointmentModal::class, ['conversationId' => $conversation->id])
            ->set('serviceId', $service->id)
            ->set('date', '2026-05-01')
            ->set('time', '10:00')
            ->call('save');

        $appointment = Appointment::first();
        $this->assertNotNull($appointment);
        $this->assertEquals('2026-05-01 10:00:00', $appointment->scheduled_at->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-05-01 11:00:00', $appointment->ends_at->format('Y-m-d H:i:s'));
    }

    public function test_calendar_shows_appointments_for_current_day(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $appointment = Appointment::factory()->create([
            'scheduled_at' => now()->setTime(10, 0),
            'ends_at' => now()->setTime(11, 0),
            'status' => 'confirmed',
        ]);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->assertSee($appointment->contact->name ?? $appointment->contact->phone);
    }

    public function test_agent_cannot_see_unassigned_client_appointments(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $unassignedClient = Client::factory()->create();
        $appointment = Appointment::factory()->create(['client_id' => $unassignedClient->id]);

        Livewire::actingAs($agent)
            ->test(CalendarView::class)
            ->assertDontSee($appointment->contact->name ?? $appointment->contact->phone);
    }

    public function test_cancel_appointment_changes_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $appointment = Appointment::factory()->create([
            'scheduled_at' => now()->setTime(10, 0),
            'ends_at' => now()->setTime(11, 0),
            'status' => 'confirmed',
        ]);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('askCancel', $appointment->id)
            ->call('cancel');

        $this->assertEquals('cancelled', $appointment->fresh()->status);
    }
}
