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
}
