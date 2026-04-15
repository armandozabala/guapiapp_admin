<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BranchFactory extends Factory
{
    protected $model = Branch::class;

    public function definition(): array
    {
        return [
            'client_id'    => Client::factory(),
            'name'         => fake()->words(2, true) . ' Branch',
            'address'      => fake()->address(),
            'phone'        => fake()->phoneNumber(),
            'is_main'      => false,
            'active'       => true,
            'portal_token' => (string) Str::uuid(),
        ];
    }
}
