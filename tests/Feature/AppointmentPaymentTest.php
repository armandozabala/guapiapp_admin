<?php

namespace Tests\Feature;

use App\Livewire\Calendar\CalendarView;
use App\Livewire\Services\ServiceList;
use App\Models\Appointment;
use App\Models\AppointmentPayment;
use App\Models\Client;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AppointmentPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_set_service_price(): void
    {
        $admin   = User::factory()->create(['role' => 'admin']);
        $client  = Client::factory()->create();
        $service = Service::factory()->create(['client_id' => $client->id, 'price' => null]);

        Livewire::actingAs($admin)
            ->test(ServiceList::class, ['client' => $client])
            ->call('openEdit', $service->id)
            ->set('price', '80000')
            ->call('save');

        $this->assertDatabaseHas('services', ['id' => $service->id, 'price' => 80000]);
    }

    public function test_admin_can_register_abono(): void
    {
        $admin       = User::factory()->create(['role' => 'admin']);
        $appointment = Appointment::factory()->create();

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('openPayment', $appointment->id)
            ->set('paymentType', 'abono')
            ->set('paymentAmount', '30000')
            ->set('paymentMethod', 'efectivo')
            ->set('paymentDate', now()->format('Y-m-d'))
            ->call('savePayment');

        $this->assertDatabaseHas('appointment_payments', [
            'appointment_id' => $appointment->id,
            'type'           => 'abono',
            'amount'         => 30000,
            'method'         => 'efectivo',
        ]);
    }

    public function test_admin_can_register_final_payment(): void
    {
        $admin       = User::factory()->create(['role' => 'admin']);
        $appointment = Appointment::factory()->create();
        AppointmentPayment::create([
            'appointment_id' => $appointment->id,
            'type'           => 'abono',
            'amount'         => 30000,
            'method'         => 'efectivo',
            'paid_at'        => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(CalendarView::class)
            ->call('openPayment', $appointment->id)
            ->set('paymentType', 'final')
            ->set('paymentAmount', '70000')
            ->set('paymentMethod', 'transferencia')
            ->set('paymentDate', now()->format('Y-m-d'))
            ->call('savePayment');

        $this->assertDatabaseHas('appointment_payments', [
            'appointment_id' => $appointment->id,
            'type'           => 'final',
            'amount'         => 70000,
        ]);
    }

    public function test_payment_status_returns_correct_values(): void
    {
        $appointment = Appointment::factory()->create();
        $this->assertEquals('unpaid', $appointment->payment_status);

        AppointmentPayment::create([
            'appointment_id' => $appointment->id,
            'type'           => 'abono',
            'amount'         => 30000,
            'method'         => 'efectivo',
            'paid_at'        => now(),
        ]);

        $appointment->refresh()->load('payments');
        $this->assertEquals('partial', $appointment->payment_status);

        AppointmentPayment::create([
            'appointment_id' => $appointment->id,
            'type'           => 'final',
            'amount'         => 70000,
            'method'         => 'transferencia',
            'paid_at'        => now(),
        ]);

        $appointment->refresh()->load('payments');
        $this->assertEquals('paid', $appointment->payment_status);
    }
}
