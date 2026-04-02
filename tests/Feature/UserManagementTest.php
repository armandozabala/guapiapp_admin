<?php

namespace Tests\Feature;

use App\Livewire\Users\UserList;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_agent_with_client_assignments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create();

        Livewire::actingAs($admin)
            ->test(UserList::class)
            ->set('name', 'Juan Pérez')
            ->set('email', 'juan@test.com')
            ->set('password', 'password123')
            ->set('selectedClients', [$client->id])
            ->call('save');

        $user = User::where('email', 'juan@test.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('agent', $user->role);
        $this->assertTrue($user->clients->contains($client));
    }

    public function test_admin_can_update_client_assignments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = User::factory()->create(['role' => 'agent']);
        $client1 = Client::factory()->create();
        $client2 = Client::factory()->create();
        $agent->clients()->attach($client1);

        Livewire::actingAs($admin)
            ->test(UserList::class)
            ->call('openEdit', $agent->id)
            ->set('selectedClients', [$client2->id])
            ->call('save');

        $this->assertFalse($agent->fresh()->clients->contains($client1));
        $this->assertTrue($agent->fresh()->clients->contains($client2));
    }
}
