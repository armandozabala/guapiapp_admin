<?php

namespace Tests\Feature;

use App\Livewire\Users\UserList;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use App\Models\UserScopeAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_user_with_scope_assignments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create(['active' => true]);

        $role = Role::firstOrCreate(
            ['slug' => 'recepcionista', 'tenant_id' => null],
            ['name' => 'Recepcionista', 'is_system' => true, 'default_permissions' => []]
        );

        Livewire::actingAs($admin)
            ->test(UserList::class)
            ->set('name', 'Juan Pérez')
            ->set('email', 'juan@test.com')
            ->set('password', 'password123')
            ->set('roleId', $role->id)
            ->set('scopeClientIds', [$client->id])
            ->call('save');

        $user = User::where('email', 'juan@test.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals($role->slug, $user->role);
        $this->assertEquals($role->id, $user->role_id);

        $this->assertTrue(
            UserScopeAssignment::where('user_id', $user->id)
                ->where('client_id', $client->id)
                ->exists()
        );
    }

    public function test_admin_can_update_scope_assignments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = User::factory()->create(['role' => 'recepcionista']);
        $client1 = Client::factory()->create(['active' => true]);
        $client2 = Client::factory()->create(['active' => true]);

        UserScopeAssignment::create(['user_id' => $agent->id, 'client_id' => $client1->id]);

        Livewire::actingAs($admin)
            ->test(UserList::class)
            ->call('openEdit', $agent->id)
            ->set('scopeClientIds', [$client2->id])
            ->call('save');

        $this->assertFalse(
            UserScopeAssignment::where('user_id', $agent->id)
                ->where('client_id', $client1->id)
                ->exists()
        );
        $this->assertTrue(
            UserScopeAssignment::where('user_id', $agent->id)
                ->where('client_id', $client2->id)
                ->exists()
        );
    }
}
