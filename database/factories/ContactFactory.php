<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'phone' => fake()->unique()->numerify('+5730########'),
            'name' => fake()->name(),
            'last_seen_at' => now(),
        ];
    }
}
