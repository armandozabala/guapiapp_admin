<?php

namespace App\Livewire\Reports;

use App\Models\Appointment;
use App\Models\AppointmentPayment;
use App\Models\Branch;
use App\Models\Client;
use App\Models\StaffMember;
use Carbon\Carbon;
use Livewire\Attributes\Url;
use Livewire\Component;

class ReportsEmpleados extends Component
{
    #[Url(keep: true)]
    public string $period   = 'month';

    #[Url]
    public ?int $clientId   = null;

    #[Url]
    public ?int $branchId   = null;

    #[Url(keep: true)]
    public string $sortBy   = 'citas';

    public function updatedClientId(): void
    {
        $this->branchId = null;
    }

    public function render()
    {
        $user = auth()->user();
        [$from, $to] = $this->periodDates();
        [$prevFrom, $prevTo] = $this->prevPeriodDates();

        $accessibleIds = $this->accessibleClientIds($user);

        $clients = Client::query()
            ->when($accessibleIds !== null, fn($q) => $q->whereIn('id', $accessibleIds))
            ->where('active', true)->orderBy('name')->get();

        if ($this->clientId === null && $clients->count() === 1 && !$user->isSuperAdmin()) {
            $this->clientId = $clients->first()->id;
        }

        $branches = $this->clientId
            ? Branch::where('client_id', $this->clientId)->where('active', true)->get()
            : collect();

        // Empleados del período
        $staffQuery = StaffMember::query()
            ->when($accessibleIds !== null, fn($q) => $q->whereIn('client_id', $accessibleIds))
            ->when($this->clientId, fn($q) => $q->where('client_id', $this->clientId))
            ->when($this->branchId, fn($q) => $q->where('branch_id', $this->branchId))
            ->where('active', true)
            ->with(['branch'])
            ->get()
            ->map(function ($staff) use ($from, $to, $prevFrom, $prevTo) {
                $base = Appointment::where('staff_member_id', $staff->id)
                    ->whereBetween('scheduled_at', [$from, $to]);
                $prev = Appointment::where('staff_member_id', $staff->id)
                    ->whereBetween('scheduled_at', [$prevFrom, $prevTo]);

                $citas      = (clone $base)->count();
                $prevCitas  = (clone $prev)->count();
                $confirmed  = (clone $base)->where('status', 'confirmed')->count();
                $cancelled  = (clone $base)->where('status', 'cancelled')->count();
                $diff       = $prevCitas > 0 ? round((($citas - $prevCitas) / $prevCitas) * 100) : null;

                $ingresos = AppointmentPayment::whereHas('appointment',
                    fn($q) => $q->where('staff_member_id', $staff->id)->whereBetween('scheduled_at', [$from, $to])
                )->sum('amount');

                $topService = Appointment::where('staff_member_id', $staff->id)
                    ->whereBetween('scheduled_at', [$from, $to])
                    ->whereNotNull('service_id')
                    ->selectRaw('service_id, count(*) as total')
                    ->groupBy('service_id')->orderByDesc('total')
                    ->with('service')->first();

                return [
                    'staff'      => $staff,
                    'citas'      => $citas,
                    'prevCitas'  => $prevCitas,
                    'diff'       => $diff,
                    'confirmed'  => $citas > 0 ? round(($confirmed / $citas) * 100) : 0,
                    'cancelled'  => $citas > 0 ? round(($cancelled / $citas) * 100) : 0,
                    'ingresos'   => (float) $ingresos,
                    'topService' => $topService?->service?->name,
                ];
            });

        // Ordenar
        $employees = $this->sortBy === 'ingresos'
            ? $staffQuery->sortByDesc('ingresos')->values()
            : $staffQuery->sortByDesc('citas')->values();

        $maxCitas    = $employees->max('citas') ?: 1;
        $maxIngresos = $employees->max('ingresos') ?: 1;

        // Insights automáticos
        $insights = $this->buildInsights($employees);

        return view('livewire.reports.empleados', compact(
            'clients', 'branches', 'employees', 'maxCitas', 'maxIngresos', 'insights'
        ))->layout('layouts.app');
    }

    private function buildInsights($employees): array
    {
        $insights = [];

        foreach ($employees as $e) {
            // Empleado con crecimiento > 15%
            if ($e['diff'] !== null && $e['diff'] > 15) {
                $insights[] = [
                    'type'  => 'success',
                    'title' => "{$e['staff']->name} creció {$e['diff']}% este período",
                    'body'  => "{$e['citas']} citas registradas. Considera asignarle más horarios o destacarlo en tu comunicación.",
                ];
            }
            // Baja utilización + alta cancelación
            if ($e['citas'] > 0 && $e['cancelled'] > 10) {
                $insights[] = [
                    'type'  => 'warning',
                    'title' => "{$e['staff']->name} tiene {$e['cancelled']}% de cancelaciones",
                    'body'  => "Revisar disponibilidad y comunicación con clientes puede ayudar a reducir esta tasa.",
                ];
            }
        }

        return array_slice($insights, 0, 3);
    }

    private function accessibleClientIds($user): ?array
    {
        if ($user->isSuperAdmin()) return null;
        if ($user->isAdmin()) {
            return Client::where('tenant_id', $user->tenant_id)->where('active', true)->pluck('id')->toArray();
        }
        return $user->clients()->where('active', true)->pluck('clients.id')->toArray();
    }

    private function periodDates(): array
    {
        return match ($this->period) {
            'prev_month' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            '3months'    => [now()->subMonths(3)->startOfDay(), now()->endOfDay()],
            'year'       => [now()->startOfYear(), now()->endOfDay()],
            default      => [now()->startOfMonth(), now()->endOfDay()],
        };
    }

    private function prevPeriodDates(): array
    {
        [$from, $to] = $this->periodDates();
        $duration = $from->diffInDays($to) + 1;
        return [$from->copy()->subDays($duration), $from->copy()->subDay()];
    }
}
