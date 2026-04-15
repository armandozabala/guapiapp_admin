<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\Models\UserScopeAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\PermissionSeeder::class);
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function adminRole(): Role
    {
        return Role::where('slug', 'admin')->whereNull('tenant_id')->firstOrFail();
    }

    private function recepcionistaRole(): Role
    {
        return Role::where('slug', 'recepcionista')->whereNull('tenant_id')->firstOrFail();
    }

    public function test_superadmin_has_all_permissions(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);
        $this->assertTrue($user->hasPermission('view_whatsapp'));
        $this->assertTrue($user->hasPermission('manage_users'));
        $this->assertTrue($user->hasPermission('anything_random'));
    }

    public function test_admin_role_has_all_permissions(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id]);
        $this->assertTrue($user->hasPermission('view_whatsapp'));
        $this->assertTrue($user->hasPermission('manage_users'));
        $this->assertTrue($user->hasPermission('view_agenda'));
    }

    public function test_recepcionista_cannot_view_whatsapp(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $this->assertFalse($user->hasPermission('view_whatsapp'));
        $this->assertFalse($user->hasPermission('manage_users'));
        $this->assertTrue($user->hasPermission('view_agenda'));
    }

    public function test_override_can_grant_permission_to_recepcionista(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        UserPermissionOverride::create(['user_id' => $user->id, 'permission_key' => 'view_reports', 'granted' => true]);

        $this->assertTrue($user->fresh()->hasPermission('view_reports'));
    }

    public function test_override_can_revoke_permission_from_admin(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id]);
        UserPermissionOverride::create(['user_id' => $user->id, 'permission_key' => 'view_whatsapp', 'granted' => false]);

        $this->assertFalse($user->fresh()->hasPermission('view_whatsapp'));
    }

    public function test_get_scoped_client_ids_via_direct_assignment(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $client = Client::factory()->create();
        UserScopeAssignment::create(['user_id' => $user->id, 'client_id' => $client->id]);

        $ids = $user->fresh()->getScopedClientIds();
        $this->assertTrue($ids->contains($client->id));
    }

    public function test_get_scoped_client_ids_via_branch_assignment(): void
    {
        $user   = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $client = Client::factory()->create();
        $branch = Branch::factory()->create(['client_id' => $client->id]);
        UserScopeAssignment::create(['user_id' => $user->id, 'branch_id' => $branch->id]);

        $ids = $user->fresh()->getScopedClientIds();
        $this->assertTrue($ids->contains($client->id));
    }

    public function test_is_admin_true_for_admin_role(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id]);
        $this->assertTrue($user->isAdmin());
    }

    public function test_is_admin_false_for_recepcionista(): void
    {
        $user = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $this->assertFalse($user->isAdmin());
    }

    public function test_admin_with_no_scope_assignments_accesses_all_tenant_clients(): void
    {
        $tenant = \App\Models\Tenant::factory()->create();
        $user   = User::factory()->create(['role' => 'admin', 'role_id' => $this->adminRole()->id, 'tenant_id' => $tenant->id]);
        $client = Client::factory()->create(['tenant_id' => $tenant->id]);

        $ids = $user->getScopedClientIds();
        $this->assertTrue($ids->contains($client->id));
    }

    public function test_get_scoped_branch_ids_via_direct_branch_assignment(): void
    {
        $user   = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $client = Client::factory()->create();
        $branch = Branch::factory()->create(['client_id' => $client->id]);
        UserScopeAssignment::create(['user_id' => $user->id, 'branch_id' => $branch->id]);

        $ids = $user->fresh()->getScopedBranchIds();
        $this->assertTrue($ids->contains($branch->id));
    }

    public function test_get_scoped_branch_ids_via_client_assignment(): void
    {
        $user   = User::factory()->create(['role' => 'recepcionista', 'role_id' => $this->recepcionistaRole()->id]);
        $client = Client::factory()->create();
        $branch = Branch::factory()->create(['client_id' => $client->id]);
        UserScopeAssignment::create(['user_id' => $user->id, 'client_id' => $client->id]);

        $ids = $user->fresh()->getScopedBranchIds();
        $this->assertTrue($ids->contains($branch->id));
    }
}
