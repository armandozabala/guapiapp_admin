<?php

namespace Tests\Unit\Models;

use App\Models\Client;
use App\Models\Service;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_generates_portal_token_on_create(): void
    {
        $tenant = Tenant::factory()->create();
        $client = Client::create([
            'name' => 'Peluquería Ana',
            'phone_number_id' => '123456',
            'wa_access_token' => 'token123',
            'tenant_id' => $tenant->id,
        ]);

        $this->assertNotNull($client->portal_token);
        $this->assertTrue(\Illuminate\Support\Str::isUuid($client->portal_token));
    }

    public function test_client_has_services(): void
    {
        $client = Client::factory()->create();
        Service::factory()->count(3)->create(['client_id' => $client->id]);

        $this->assertCount(3, $client->services);
    }

    public function test_active_services_excludes_inactive(): void
    {
        $client = Client::factory()->create();
        Service::factory()->create(['client_id' => $client->id, 'active' => true]);
        Service::factory()->create(['client_id' => $client->id, 'active' => false]);

        $this->assertCount(1, $client->activeServices);
    }
}
