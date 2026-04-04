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
