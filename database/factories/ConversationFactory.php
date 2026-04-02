<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConversationFactory extends Factory
{
    public function definition(): array
    {
        $client = Client::factory()->create();
        return [
            'client_id' => $client->id,
            'contact_id' => Contact::factory()->create(['client_id' => $client->id])->id,
            'status' => 'open',
            'unread_count' => 0,
            'last_message_at' => now(),
        ];
    }
}
