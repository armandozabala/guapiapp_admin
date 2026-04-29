<?php

namespace Tests\Feature;

use App\Livewire\Calendar\CalendarView;
use App\Models\Client;
use App\Models\StaffMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StaffWeekFilterTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin  = User::factory()->create(['role' => 'admin']);
        $this->client = Client::factory()->create();
    }

    public function test_select_staff_week_sets_filter_and_week_view(): void
    {
        $staff = StaffMember::create([
            'client_id' => $this->client->id,
            'name'      => 'Ana Pérez',
            'color'     => '#6366f1',
            'active'    => true,
        ]);

        Livewire::actingAs($this->admin)
            ->test(CalendarView::class)
            ->set('filterClientId', $this->client->id)
            ->call('selectStaffWeek', $staff->id)
            ->assertSet('filterStaffId', $staff->id)
            ->assertSet('view', 'week');
    }

    public function test_clear_staff_week_resets_filter_and_view(): void
    {
        $staff = StaffMember::create([
            'client_id' => $this->client->id,
            'name'      => 'Ana Pérez',
            'color'     => '#6366f1',
            'active'    => true,
        ]);

        Livewire::actingAs($this->admin)
            ->test(CalendarView::class)
            ->set('filterClientId', $this->client->id)
            ->set('filterStaffId', $staff->id)
            ->set('view', 'week')
            ->call('clearStaffWeek')
            ->assertSet('filterStaffId', null)
            ->assertSet('view', '3days');
    }
}
