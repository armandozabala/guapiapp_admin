<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Contact;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $client = Client::factory()->create();
        $service = Service::factory()->create(['client_id' => $client->id]);
        $contact = Contact::factory()->create(['client_id' => $client->id]);
        $scheduledAt = fake()->dateTimeBetween('now', '+30 days');
        $endsAt = (clone $scheduledAt)->modify("+{$service->duration_minutes} minutes");

        return [
            'client_id' => $client->id,
            'contact_id' => $contact->id,
            'service_id' => $service->id,
            'title' => $service->name,
            'scheduled_at' => $scheduledAt,
            'ends_at' => $endsAt,
            'status' => 'confirmed',
            'notes' => null,
            'google_event_id' => null,
        ];
    }
}
