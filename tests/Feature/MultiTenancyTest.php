<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenants_table_exists(): void
    {
        $tenant = Tenant::create(['name' => 'Acme Corp', 'slug' => 'acme-corp']);
        $this->assertDatabaseHas('tenants', ['slug' => 'acme-corp']);
    }

    public function test_user_can_belong_to_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $this->assertEquals($tenant->id, $user->fresh()->tenant_id);
    }

    public function test_client_can_belong_to_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $client = Client::factory()->create(['tenant_id' => $tenant->id]);
        $this->assertEquals($tenant->id, $client->fresh()->tenant_id);
    }

    public function test_superadmin_role_exists(): void
    {
        $user = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);
        $this->assertEquals('superadmin', $user->fresh()->role);
    }

    public function test_inactive_tenant_user_gets_redirected(): void
    {
        $tenant = Tenant::factory()->create(['active' => false]);
        $user = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);

        $response = $this->actingAs($user)->get('/agenda');
        // TenantMiddleware redirects to no-access route for suspended tenants
        $response->assertRedirect();
        $response->assertStatus(302);
    }

    public function test_superadmin_can_access_without_tenant(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

        $response = $this->actingAs($superadmin)->get('/agenda');
        $response->assertStatus(200);
    }

    public function test_non_superadmin_cannot_access_superadmin_panel(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);

        $response = $this->actingAs($admin)->get('/superadmin/tenants');
        $response->assertStatus(403);
    }

    public function test_superadmin_can_access_superadmin_panel(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

        $response = $this->actingAs($superadmin)->get('/superadmin/tenants');
        $response->assertStatus(200);
    }

    public function test_superadmin_passes_manage_clients_gate(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);
        $client = Client::factory()->create();

        $this->assertTrue($superadmin->can('manage-clients'));
        $this->assertTrue($superadmin->can('access-client', $client));
    }

    public function test_admin_creates_user_in_their_own_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenant', $tenant);

        $recepRole = \App\Models\Role::firstOrCreate(
            ['slug' => 'recepcionista', 'tenant_id' => null],
            ['name' => 'Recepcionista', 'is_system' => true, 'default_permissions' => []]
        );

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Users\UserList::class)
            ->call('openCreate')
            ->set('name', 'Nuevo Agente')
            ->set('email', 'nuevo@test.com')
            ->set('password', 'password123')
            ->set('roleId', $recepRole->id)
            ->call('save');

        $newUser = User::withoutGlobalScopes()->where('email', 'nuevo@test.com')->first();
        $this->assertNotNull($newUser);
        $this->assertEquals($tenant->id, $newUser->tenant_id);
    }

    public function test_registration_creates_tenant_and_admin_user(): void
    {
        \Livewire\Livewire::test('pages.auth.register')
            ->set('organizationName', 'Nueva Empresa')
            ->set('name', 'María López')
            ->set('email', 'maria@nuevaempresa.com')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register');

        $tenant = \App\Models\Tenant::where('name', 'Nueva Empresa')->first();
        $this->assertNotNull($tenant);

        $user = User::withoutGlobalScopes()->where('email', 'maria@nuevaempresa.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('admin', $user->role);
        $this->assertEquals($tenant->id, $user->tenant_id);
    }

    public function test_superadmin_sees_all_tenants_in_panel(): void
    {
        $t1 = \App\Models\Tenant::factory()->create(['name' => 'Empresa Alfa']);
        $t2 = \App\Models\Tenant::factory()->create(['name' => 'Empresa Beta']);
        $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

        \Livewire\Livewire::actingAs($superadmin)
            ->test(\App\Livewire\SuperAdmin\TenantList::class)
            ->assertSee('Empresa Alfa')
            ->assertSee('Empresa Beta');
    }

    public function test_superadmin_can_toggle_tenant_active(): void
    {
        $tenant = \App\Models\Tenant::factory()->create(['active' => true]);
        $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

        \Livewire\Livewire::actingAs($superadmin)
            ->test(\App\Livewire\SuperAdmin\TenantList::class)
            ->call('toggleActive', $tenant->id);

        $this->assertFalse($tenant->fresh()->active);
    }

    public function test_superadmin_can_create_tenant_with_admin_user(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'tenant_id' => null]);

        \Livewire\Livewire::actingAs($superadmin)
            ->test(\App\Livewire\SuperAdmin\TenantList::class)
            ->set('newOrgName', 'Nueva Org')
            ->set('newAdminName', 'José García')
            ->set('newAdminEmail', 'jose@nuevaorg.com')
            ->call('createTenant');

        $this->assertDatabaseHas('tenants', ['name' => 'Nueva Org']);
        $user = User::withoutGlobalScopes()->where('email', 'jose@nuevaorg.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('admin', $user->role);
    }

    public function test_tenant_a_cannot_see_tenant_b_clients(): void
    {
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();
        $clientA = Client::factory()->create(['tenant_id' => $tenantA->id]);
        $clientB = Client::factory()->create(['tenant_id' => $tenantB->id]);

        app()->instance('currentTenant', $tenantA);

        $visible = Client::all()->pluck('id');

        $this->assertContains($clientA->id, $visible->toArray());
        $this->assertNotContains($clientB->id, $visible->toArray());
    }

    public function test_tenant_a_cannot_see_tenant_b_users(): void
    {
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();
        $userA = User::factory()->create(['tenant_id' => $tenantA->id, 'role' => 'agent']);
        $userB = User::factory()->create(['tenant_id' => $tenantB->id, 'role' => 'agent']);

        app()->instance('currentTenant', $tenantA);

        $visible = User::all()->pluck('id');

        $this->assertContains($userA->id, $visible->toArray());
        $this->assertNotContains($userB->id, $visible->toArray());
    }
}
