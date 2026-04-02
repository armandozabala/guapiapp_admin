<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'phone_number_id' => fake()->unique()->numerify('##########'),
            'wa_access_token' => fake()->sha256(),
            'google_calendar_id' => null,
            'active' => true,
        ];
    }
}
