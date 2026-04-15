<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;
use App\Livewire\Clients\ClientList;

class ClientManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_see_clients_page(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $this->actingAs($admin)
            ->get('/negocios')
            ->assertOk();
    }

    public function test_agent_cannot_access_clients_page(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['role' => 'recepcionista', 'tenant_id' => $tenant->id]);
        $this->actingAs($user)
            ->get('/negocios')
            ->assertForbidden();
    }

    public function test_admin_can_open_create_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(ClientList::class)
            ->call('openCreate')
            ->assertSet('showForm', true);
    }

    public function test_admin_can_toggle_client_active_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create(['active' => true]);

        Livewire::actingAs($admin)
            ->test(ClientList::class)
            ->call('toggleActive', $client->id);

        $this->assertFalse($client->fresh()->active);
    }

    public function test_admin_can_delete_client(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $client = Client::factory()->create(['tenant_id' => $tenant->id]);

        Livewire::actingAs($admin)
            ->test(ClientList::class)
            ->call('askDelete', $client->id)
            ->call('delete');

        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }
}
