<?php

namespace App\Livewire\Reports;

use App\Models\Appointment;
use App\Models\AppointmentPayment;
use App\Models\Client;
use App\Models\Service;
use App\Models\StaffMember;
use Carbon\Carbon;
use Livewire\Attributes\Url;
use Livewire\Component;

class ReportsDashboard extends Component
{
    #[Url(keep: true)]
    public string $period = 'month'; // month | prev_month | 3months | year | custom

    #[Url]
    public ?string $customMonth = null; // formato: YYYY-MM

    public function updatedPeriod(): void
    {
        if ($this->period !== 'custom') {
            $this->customMonth = null;
        }
    }

    public function render()
    {
        $user = auth()->user();
        [$from, $to] = $this->periodDates();
        [$prevFrom, $prevTo] = $this->prevPeriodDates();

        $clientIds = $this->accessibleClientIds($user);

        $base = Appointment::query()
            ->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
            ->whereBetween('scheduled_at', [$from, $to]);

        $prevBase = Appointment::query()
            ->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
            ->whereBetween('scheduled_at', [$prevFrom, $prevTo]);

        // KPIs globales
        $totalCitas    = (clone $base)->count();
        $prevCitas     = (clone $prevBase)->count();
        $citasDiff     = $prevCitas > 0 ? round((($totalCitas - $prevCitas) / $prevCitas) * 100) : null;

        $totalIngresos = AppointmentPayment::query()
            ->whereHas('appointment', function ($q) use ($clientIds, $from, $to) {
                $q->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
                  ->whereBetween('scheduled_at', [$from, $to]);
            })->sum('amount');

        $prevIngresos = AppointmentPayment::query()
            ->whereHas('appointment', function ($q) use ($clientIds, $prevFrom, $prevTo) {
                $q->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
                  ->whereBetween('scheduled_at', [$prevFrom, $prevTo]);
            })->sum('amount');

        $ingresosDiff = $prevIngresos > 0 ? round((($totalIngresos - $prevIngresos) / $prevIngresos) * 100) : null;

        $totalConfirmadas = (clone $base)->where('status', 'confirmed')->count();
        $tasaConfirmacion = $totalCitas > 0 ? round(($totalConfirmadas / $totalCitas) * 100) : 0;

        $totalCanceladas = (clone $base)->where('status', 'cancelled')->count();
        $tasaCancelacion = $totalCitas > 0 ? round(($totalCanceladas / $totalCitas) * 100) : 0;

        $prevCanceladas = (clone $prevBase)->where('status', 'cancelled')->count();
        $prevTotalCitas = (clone $prevBase)->count();
        $prevTasaCancelacion = $prevTotalCitas > 0 ? round(($prevCanceladas / $prevTotalCitas) * 100) : 0;
        $cancelacionDiff = $tasaCancelacion - $prevTasaCancelacion;

        // Top negocios
        $topNegocios = Client::query()
            ->when($clientIds !== null, fn($q) => $q->whereIn('id', $clientIds))
            ->where('active', true)
            ->get()
            ->map(function ($client) use ($from, $to) {
                $citas = Appointment::where('client_id', $client->id)
                    ->whereBetween('scheduled_at', [$from, $to])->count();
                $ingresos = AppointmentPayment::whereHas('appointment', fn($q) =>
                    $q->where('client_id', $client->id)->whereBetween('scheduled_at', [$from, $to])
                )->sum('amount');
                return ['client' => $client, 'citas' => $citas, 'ingresos' => (float) $ingresos];
            })
            ->sortByDesc('ingresos')
            ->take(3)
            ->values();

        // Top servicios
        $topServicios = Appointment::query()
            ->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
            ->whereBetween('scheduled_at', [$from, $to])
            ->whereNotNull('service_id')
            ->selectRaw('service_id, count(*) as total')
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->take(3)
            ->with('service')
            ->get()
            ->filter(fn($a) => $a->service)
            ->values();

        $maxServicio = $topServicios->max('total') ?: 1;

        // Cobros: desglose por tipo (final vs abono)
        $cobrosPorTipo = AppointmentPayment::query()
            ->whereHas('appointment', function ($q) use ($clientIds, $from, $to) {
                $q->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
                  ->whereBetween('scheduled_at', [$from, $to]);
            })
            ->selectRaw('type, count(DISTINCT appointment_id) as appts, sum(amount) as total')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $cobrosPagados = (int)   ($cobrosPorTipo['final']->appts  ?? 0);
        $cobrosAbono   = (int)   ($cobrosPorTipo['abono']->appts  ?? 0);
        $totalPagados  = (float) ($cobrosPorTipo['final']->total  ?? 0);
        $totalAbono    = (float) ($cobrosPorTipo['abono']->total   ?? 0);

        // Top empleados
        $topEmpleados = Appointment::query()
            ->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
            ->whereBetween('scheduled_at', [$from, $to])
            ->whereNotNull('staff_member_id')
            ->selectRaw('staff_member_id, count(*) as total')
            ->groupBy('staff_member_id')
            ->orderByDesc('total')
            ->take(3)
            ->with('staffMember')
            ->get()
            ->filter(fn($a) => $a->staffMember)
            ->values();

        return view('livewire.reports.dashboard', [
            'totalCitas'        => $totalCitas,
            'citasDiff'         => $citasDiff,
            'totalIngresos'     => (float) $totalIngresos,
            'ingresosDiff'      => $ingresosDiff,
            'tasaConfirmacion'  => $tasaConfirmacion,
            'tasaCancelacion'   => $tasaCancelacion,
            'cancelacionDiff'   => $cancelacionDiff,
            'topNegocios'       => $topNegocios,
            'topServicios'      => $topServicios,
            'maxServicio'       => $maxServicio,
            'topEmpleados'      => $topEmpleados,
            'cobrosPagados'     => $cobrosPagados,
            'cobrosAbono'       => $cobrosAbono,
            'totalPagados'      => $totalPagados,
            'totalAbono'        => $totalAbono,
            'periodLabel'       => $this->periodLabel(),
        ])->layout('layouts.app');
    }

    private function accessibleClientIds($user): ?array
    {
        if ($user->isSuperAdmin()) {
            return null; // ve todo
        }
        if ($user->isAdmin()) {
            return Client::where('tenant_id', $user->tenant_id)
                ->where('active', true)->pluck('id')->toArray();
        }
        return $user->clients()->where('active', true)->pluck('clients.id')->toArray();
    }

    private function periodDates(): array
    {
        return match ($this->period) {
            'prev_month' => [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth(),
            ],
            '3months' => [
                now()->subMonths(3)->startOfDay(),
                now()->endOfDay(),
            ],
            'year' => [
                now()->startOfYear(),
                now()->endOfDay(),
            ],
            'custom' => $this->customMonth
                ? [Carbon::createFromFormat('Y-m', $this->customMonth)->startOfMonth(),
                   Carbon::createFromFormat('Y-m', $this->customMonth)->endOfMonth()]
                : [now()->startOfMonth(), now()->endOfDay()],
            default => [
                now()->startOfMonth(),
                now()->endOfDay(),
            ],
        };
    }

    private function prevPeriodDates(): array
    {
        [$from, $to] = $this->periodDates();
        $duration = $from->diffInDays($to) + 1;
        return [
            $from->copy()->subDays($duration),
            $from->copy()->subDay(),
        ];
    }

    private function periodLabel(): string
    {
        if ($this->period === 'custom' && $this->customMonth) {
            return Carbon::createFromFormat('Y-m', $this->customMonth)->translatedFormat('F Y');
        }
        return match ($this->period) {
            'prev_month' => 'Mes anterior',
            '3months'    => 'Últimos 3 meses',
            'year'       => 'Este año',
            default      => 'Este mes',
        };
    }
}
