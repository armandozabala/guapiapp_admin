<?php

namespace App\Livewire\Reports;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Service;
use Carbon\Carbon;
use Livewire\Attributes\Url;
use Livewire\Component;

class ReportsServicios extends Component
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
            ? \App\Models\Branch::where('client_id', $this->clientId)->where('active', true)->get()
            : collect();

        // Servicios del período actual
        $servicesQuery = Appointment::query()
            ->when($accessibleIds !== null, fn($q) => $q->whereIn('client_id', $accessibleIds))
            ->when($this->clientId, fn($q) => $q->where('client_id', $this->clientId))
            ->when($this->branchId, fn($q) => $q->where('branch_id', $this->branchId))
            ->whereBetween('scheduled_at', [$from, $to])
            ->whereNotNull('service_id')
            ->selectRaw('service_id, count(*) as total_citas')
            ->groupBy('service_id')
            ->with('service')
            ->get()
            ->filter(fn($a) => $a->service)
            ->map(function ($item) use ($prevFrom, $prevTo) {
                $prevCitas = Appointment::where('service_id', $item->service_id)
                    ->whereBetween('scheduled_at', [$prevFrom, $prevTo])
                    ->count();

                $ingresos = $item->total_citas * ($item->service->price ?? 0);
                $diff = $prevCitas > 0 ? round((($item->total_citas - $prevCitas) / $prevCitas) * 100) : null;

                $staffNames = \App\Models\StaffMember::whereHas('services', fn($q) => $q->where('services.id', $item->service_id))
                    ->limit(3)->pluck('name')->implode(', ');

                return [
                    'service'    => $item->service,
                    'citas'      => $item->total_citas,
                    'ingresos'   => (float) $ingresos,
                    'prevCitas'  => $prevCitas,
                    'diff'       => $diff,
                    'staffNames' => $staffNames,
                ];
            });

        // Ordenar
        $services = $this->sortBy === 'ingresos'
            ? $servicesQuery->sortByDesc('ingresos')->values()
            : $servicesQuery->sortByDesc('citas')->values();

        $maxCitas = $services->max('citas') ?: 1;

        $alta = $services->take(3);
        $baja = $services->sortBy('citas')->take(3)->values();

        // Insights automáticos de servicios
        $insights = $this->buildInsights($services);

        // Análisis de horarios
        $horariosDow = $this->buildHorariosDow($accessibleIds, $from, $to);
        $horariosFranja = $this->buildHorariosFranja($accessibleIds, $from, $to);

        return view('livewire.reports.servicios', compact(
            'clients', 'branches', 'services', 'alta', 'baja',
            'maxCitas', 'insights', 'horariosDow', 'horariosFranja'
        ))->layout('layouts.app');
    }

    private function buildHorariosDow(?array $clientIds, $from, $to): array
    {
        $results = Appointment::query()
            ->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
            ->when($this->clientId, fn($q) => $q->where('client_id', $this->clientId))
            ->when($this->branchId, fn($q) => $q->where('branch_id', $this->branchId))
            ->whereBetween('scheduled_at', [$from, $to])
            ->selectRaw('DAYOFWEEK(scheduled_at) as dow, count(*) as total')
            ->groupBy('dow')
            ->pluck('total', 'dow');

        // DAYOFWEEK: 1=Sun, 2=Mon...7=Sat
        $days = [
            2 => 'Lunes', 3 => 'Martes', 4 => 'Miércoles',
            5 => 'Jueves', 6 => 'Viernes', 7 => 'Sábado', 1 => 'Domingo',
        ];

        $data = [];
        foreach ($days as $num => $name) {
            $data[] = ['label' => $name, 'total' => (int) ($results[$num] ?? 0)];
        }

        usort($data, fn($a, $b) => $b['total'] - $a['total']);
        $max = collect($data)->max('total') ?: 1;
        foreach ($data as &$d) {
            $d['pct'] = round(($d['total'] / $max) * 100);
        }

        return ['data' => $data, 'max' => $max];
    }

    private function buildHorariosFranja(?array $clientIds, $from, $to): array
    {
        $results = Appointment::query()
            ->when($clientIds !== null, fn($q) => $q->whereIn('client_id', $clientIds))
            ->when($this->clientId, fn($q) => $q->where('client_id', $this->clientId))
            ->when($this->branchId, fn($q) => $q->where('branch_id', $this->branchId))
            ->whereBetween('scheduled_at', [$from, $to])
            ->selectRaw('HOUR(scheduled_at) as hour, count(*) as total')
            ->groupBy('hour')
            ->pluck('total', 'hour');

        $franjas = [
            ['label' => '8am – 10am',  'hours' => [8, 9]],
            ['label' => '10am – 12pm', 'hours' => [10, 11]],
            ['label' => '12pm – 2pm',  'hours' => [12, 13]],
            ['label' => '2pm – 4pm',   'hours' => [14, 15]],
            ['label' => '4pm – 6pm',   'hours' => [16, 17]],
            ['label' => '6pm – 8pm',   'hours' => [18, 19]],
        ];

        $data = [];
        foreach ($franjas as $f) {
            $total = collect($f['hours'])->sum(fn($h) => (int) ($results[$h] ?? 0));
            $data[] = ['label' => $f['label'], 'total' => $total];
        }

        usort($data, fn($a, $b) => $b['total'] - $a['total']);
        $max = collect($data)->max('total') ?: 1;
        foreach ($data as &$d) {
            $d['pct'] = round(($d['total'] / $max) * 100);
        }

        return ['data' => $data, 'max' => $max];
    }

    private function buildInsights($services): array
    {
        $insights = [];
        $avgCitas = $services->avg('citas') ?: 0;

        foreach ($services as $s) {
            // Caída > 20%
            if ($s['diff'] !== null && $s['diff'] < -20) {
                $insights[] = [
                    'type' => 'warning',
                    'title' => "{$s['service']->name} cayó {$s['diff']}% este período",
                    'body' => "Solo {$s['citas']} citas. Considera incluirlo en un paquete combo o hacer una promoción para impulsarlo.",
                ];
            }
            // Alto precio pero pocas citas
            if ($s['service']->price > 0 && $s['citas'] < $avgCitas * 0.6 && $s['citas'] > 0) {
                $insights[] = [
                    'type' => 'info',
                    'title' => "{$s['service']->name} genera buen valor por cita pero se reserva poco",
                    'body' => "Precio: \${$s['service']->price}. Promocionarlo activamente puede aumentar ingresos sin necesitar más citas.",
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
