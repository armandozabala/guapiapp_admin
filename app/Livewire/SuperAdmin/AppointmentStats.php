<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class AppointmentStats extends Component
{
    public string $period    = '30';   // days: 7, 30, 90, 365, all
    public ?int   $tenantId  = null;

    public function render()
    {
        $since = $this->period === 'all'
            ? null
            : now()->subDays((int) $this->period)->startOfDay();

        // Base query sin TenantScope (superadmin ve todo)
        $base = Appointment::withoutGlobalScopes()
            ->when($since, fn($q) => $q->where('scheduled_at', '>=', $since))
            ->when($this->tenantId, fn($q) => $q->whereHas('client', fn($c) => $c->where('tenant_id', $this->tenantId)));

        // Stats globales
        $totalAll       = (clone $base)->count();
        $totalConfirmed = (clone $base)->where('status', 'confirmed')->count();
        $totalCancelled = (clone $base)->where('status', 'cancelled')->count();
        $totalPending   = (clone $base)->where('status', 'pending')->count();

        // Por negocio (Client)
        $clients = Client::withoutGlobalScopes()
            ->with('tenant')
            ->when($this->tenantId, fn($q) => $q->where('tenant_id', $this->tenantId))
            ->orderBy('name')
            ->get()
            ->map(function (Client $client) use ($since) {
                $q = Appointment::withoutGlobalScopes()
                    ->where('client_id', $client->id)
                    ->when($since, fn($q) => $q->where('scheduled_at', '>=', $since));

                $total     = (clone $q)->count();
                $confirmed = (clone $q)->where('status', 'confirmed')->count();
                $cancelled = (clone $q)->where('status', 'cancelled')->count();
                $pending   = (clone $q)->where('status', 'pending')->count();
                $lastAppt  = Appointment::withoutGlobalScopes()
                    ->where('client_id', $client->id)
                    ->latest('scheduled_at')
                    ->first();

                return [
                    'client'    => $client,
                    'total'     => $total,
                    'confirmed' => $confirmed,
                    'cancelled' => $cancelled,
                    'pending'   => $pending,
                    'last_at'   => $lastAppt?->scheduled_at,
                ];
            })
            ->sortByDesc('total');

        // Monthly breakdown (last 6 months)
        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = Appointment::withoutGlobalScopes()
                ->when($this->tenantId, fn($q) => $q->whereHas('client', fn($c) => $c->where('tenant_id', $this->tenantId)))
                ->whereYear('scheduled_at', $month->year)
                ->whereMonth('scheduled_at', $month->month)
                ->count();
            $monthly[] = ['label' => $month->isoFormat('MMM YY'), 'count' => $count];
        }

        $tenants = Tenant::orderBy('name')->get();

        return view('livewire.super-admin.appointment-stats', [
            'totalAll'       => $totalAll,
            'totalConfirmed' => $totalConfirmed,
            'totalCancelled' => $totalCancelled,
            'totalPending'   => $totalPending,
            'clients'        => $clients,
            'monthly'        => $monthly,
            'tenants'        => $tenants,
        ])->layout('layouts.app');
    }
}
