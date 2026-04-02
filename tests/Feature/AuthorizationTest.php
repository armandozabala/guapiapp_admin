<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_clients(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->assertTrue($admin->can('manage-clients'));
    }

    public function test_agent_cannot_manage_clients(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $this->assertFalse($agent->can('manage-clients'));
    }

    public function test_admin_can_access_any_client(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create();
        $this->assertTrue($admin->can('access-client', $client));
    }

    public function test_agent_can_only_access_assigned_clients(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $assignedClient = Client::factory()->create();
        $otherClient = Client::factory()->create();

        $agent->clients()->attach($assignedClient);

        $this->assertTrue($agent->can('access-client', $assignedClient));
        $this->assertFalse($agent->can('access-client', $otherClient));
    }
}
