<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'remember_token'    => Str::random(10),
            'role'              => 'recepcionista',
            'active'            => true,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function ($user) {
            if (is_null($user->role_id) && $user->role !== 'superadmin') {
                $slug = match ($user->role) {
                    'admin'         => 'admin',
                    'agent'         => 'recepcionista', // legacy name
                    default         => $user->role,     // recepcionista, or any custom
                };

                $role = Role::firstOrCreate(
                    ['slug' => $slug, 'tenant_id' => null],
                    [
                        'name'                => ucfirst($slug),
                        'is_system'           => true,
                        'default_permissions' => $this->defaultPermsFor($slug),
                    ]
                );

                $user->role_id = $role->id;
            }
        });
    }

    private function defaultPermsFor(string $slug): array
    {
        $all = [
            'view_agenda', 'create_appointment', 'edit_appointment',
            'cancel_appointment', 'confirm_appointment', 'change_appointment_status',
            'notify_client', 'block_schedule', 'view_whatsapp',
            'manage_employees', 'manage_services', 'assign_services',
            'manage_users', 'manage_businesses', 'view_reports',
        ];

        $recep = [
            'view_agenda', 'create_appointment', 'edit_appointment',
            'cancel_appointment', 'confirm_appointment', 'change_appointment_status',
            'notify_client', 'block_schedule',
            'manage_employees', 'manage_services', 'assign_services',
        ];

        return match ($slug) {
            'admin'         => $all,
            'recepcionista' => $recep,
            default         => [],
        };
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
