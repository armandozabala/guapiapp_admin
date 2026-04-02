<?php

namespace Tests\Feature;

use App\Livewire\Services\ServiceList;
use App\Models\Client;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_service(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create();

        Livewire::actingAs($admin)
            ->test(ServiceList::class, ['client' => $client])
            ->set('name', 'Corte de cabello')
            ->set('duration_minutes', '45')
            ->call('save');

        $this->assertDatabaseHas('services', [
            'client_id' => $client->id,
            'name' => 'Corte de cabello',
            'duration_minutes' => 45,
        ]);
    }

    public function test_service_duration_label_formats_correctly(): void
    {
        $service = Service::factory()->make(['duration_minutes' => 90]);
        $this->assertEquals('1h 30min', $service->duration_label);

        $service2 = Service::factory()->make(['duration_minutes' => 45]);
        $this->assertEquals('45 min', $service2->duration_label);
    }

    public function test_admin_can_toggle_service_active(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create();
        $service = Service::factory()->create(['client_id' => $client->id, 'active' => true]);

        Livewire::actingAs($admin)
            ->test(ServiceList::class, ['client' => $client])
            ->call('toggleActive', $service->id);

        $this->assertFalse($service->fresh()->active);
    }
}
