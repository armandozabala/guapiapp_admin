<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use App\Models\UserScopeAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createRecepcionista(): User
    {
        return User::factory()->create(['role' => 'recepcionista']);
    }

    public function test_admin_can_manage_clients(): void
    {
        $admin = $this->createAdmin();
        $this->assertTrue($admin->can('manage-clients'));
    }

    public function test_recepcionista_cannot_manage_clients(): void
    {
        $user = $this->createRecepcionista();
        $this->assertFalse($user->can('manage-clients'));
    }

    public function test_admin_can_manage_users(): void
    {
        $admin = $this->createAdmin();
        $this->assertTrue($admin->can('manage-users'));
    }

    public function test_recepcionista_cannot_manage_users(): void
    {
        $user = $this->createRecepcionista();
        $this->assertFalse($user->can('manage-users'));
    }

    public function test_admin_with_no_scope_assignments_can_access_tenant_client(): void
    {
        $tenant = Tenant::factory()->create();
        $admin  = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $client = Client::factory()->create(['tenant_id' => $tenant->id]);
        $this->assertTrue($admin->can('access-client', $client));
    }

    public function test_admin_with_scope_can_only_access_assigned_client(): void
    {
        $tenant         = Tenant::factory()->create();
        $admin          = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $assignedClient = Client::factory()->create(['tenant_id' => $tenant->id]);
        $otherClient    = Client::factory()->create(['tenant_id' => $tenant->id]);
        UserScopeAssignment::create(['user_id' => $admin->id, 'client_id' => $assignedClient->id]);

        $this->assertTrue($admin->fresh()->can('access-client', $assignedClient));
        $this->assertFalse($admin->fresh()->can('access-client', $otherClient));
    }

    public function test_recepcionista_can_access_assigned_client(): void
    {
        $user   = $this->createRecepcionista();
        $client = Client::factory()->create();
        UserScopeAssignment::create(['user_id' => $user->id, 'client_id' => $client->id]);

        $this->assertTrue($user->fresh()->can('access-client', $client));
    }

    public function test_recepcionista_cannot_access_unassigned_client(): void
    {
        $user   = $this->createRecepcionista();
        $client = Client::factory()->create();

        $this->assertFalse($user->can('access-client', $client));
    }

    public function test_recepcionista_assigned_to_branch_can_access_its_client(): void
    {
        $user   = $this->createRecepcionista();
        $client = Client::factory()->create();
        $branch = Branch::factory()->create(['client_id' => $client->id]);
        UserScopeAssignment::create(['user_id' => $user->id, 'branch_id' => $branch->id]);

        $this->assertTrue($user->fresh()->can('access-client', $client));
    }
}
