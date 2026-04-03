<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'               => fake()->company(),
            'phone_number_id'    => fake()->unique()->numerify('##########'),
            'wa_access_token'    => fake()->sha256(),
            'google_calendar_id' => null,
            'active'             => true,
            'tenant_id'          => Tenant::factory(),
        ];
    }
}
