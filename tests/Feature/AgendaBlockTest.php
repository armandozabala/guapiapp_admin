<?php

namespace Tests\Feature;

use App\Livewire\Calendar\CalendarView;
use App\Models\AgendaBlock;
use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AgendaBlockTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_block(): void
    {
        $tenant = Tenant::factory()->create();
        $admin  = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $client = Client::factory()->create(['tenant_id' => $tenant->id]);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->set('filterClientId', $client->id)
            ->call('openBlock')
            ->set('blockDate', '2026-05-10')
            ->set('blockAllDay', false)
            ->set('blockStartTime', '09:00')
            ->set('blockEndTime', '12:00')
            ->set('blockReason', 'Mantenimiento')
            ->call('saveBlock');

        $this->assertDatabaseHas('agenda_blocks', [
            'client_id' => $client->id,
            'reason'    => 'Mantenimiento',
            'all_day'   => false,
        ]);
    }

    public function test_non_admin_cannot_create_block(): void
    {
        $user = User::factory()->create(['role' => 'agent']);

        Livewire::actingAs($user)
            ->test(CalendarView::class)
            ->call('openBlock')
            ->set('blockDate', '2026-05-10')
            ->set('blockReason', 'Test')
            ->call('saveBlock')
            ->assertForbidden();
    }

    public function test_admin_can_create_all_day_block(): void
    {
        $tenant = Tenant::factory()->create();
        $admin  = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $client = Client::factory()->create(['tenant_id' => $tenant->id]);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->set('filterClientId', $client->id)
            ->call('openBlock')
            ->set('blockDate', '2026-05-10')
            ->set('blockAllDay', true)
            ->set('blockReason', 'Feriado')
            ->call('saveBlock');

        $block = AgendaBlock::where('client_id', $client->id)->first();
        $this->assertNotNull($block);
        $this->assertTrue($block->all_day);
        $this->assertEquals('2026-05-10 00:00:00', $block->starts_at->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-05-10 23:59:59', $block->ends_at->format('Y-m-d H:i:s'));
    }

    public function test_admin_can_delete_block(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $block = AgendaBlock::create([
            'starts_at' => '2026-05-10 09:00:00',
            'ends_at'   => '2026-05-10 12:00:00',
            'all_day'   => false,
            'reason'    => 'Test',
        ]);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('askDeleteBlock', $block->id)
            ->call('deleteBlock');

        $this->assertDatabaseMissing('agenda_blocks', ['id' => $block->id]);
    }
}
