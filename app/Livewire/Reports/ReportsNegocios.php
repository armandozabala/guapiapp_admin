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

class ReportsNegocios extends Component
{
    #[Url(keep: true)]
    public string $period   = 'month';

    #[Url]
    public ?int $clientId   = null;

    #[Url]
    public ?int $branchId   = null;

    #[Url]
    public ?int $staffId    = null;

    public function updatedClientId(): void
    {
        $this->branchId = null;
        $this->staffId  = null;
    }

    public function updatedBranchId(): void
    {
        $this->staffId = null;
    }

    public function render()
    {
        $user = auth()->user();
        [$from, $to] = $this->periodDates();
        [$prevFrom, $prevTo] = $this->prevPeriodDates();

        $accessibleIds = $this->accessibleClientIds($user);

        // Clientes disponibles para el selector
        $clients = Client::query()
            ->when($accessibleIds !== null, fn($q) => $q->whereIn('id', $accessibleIds))
            ->where('active', true)->orderBy('name')->get();

        // Si solo tiene acceso a uno y no es superadmin, preseleccionar
        if ($this->clientId === null && $clients->count() === 1 && !$user->isSuperAdmin()) {
            $this->clientId = $clients->first()->id;
        }

        $selectedClient = $this->clientId ? Client::find($this->clientId) : null;
        $branches = $selectedClient ? Branch::where('client_id', $this->clientId)->where('active', true)->get() : collect();
        $selectedBranch = $this->branchId ? Branch::find($this->branchId) : null;

        $staffMembers = collect();
        if ($this->clientId) {
            $staffQuery = StaffMember::where('client_id', $this->clientId)->where('active', true);
            if ($this->branchId) {
                $staffQuery->where('branch_id', $this->branchId);
            }
            $staffMembers = $staffQuery->orderBy('name')->get();
        }

        // ── Vista de detalle de empleado individual ──
        if ($this->staffId) {
            $staff = StaffMember::find($this->staffId);
            $staffData = $this->buildStaffDetail($staff, $from, $to);
            return view('livewire.reports.negocios', compact(
                'clients', 'branches', 'staffMembers', 'selectedClient', 'selectedBranch',
                'staffData', 'from', 'to'
            ))->layout('layouts.app');
        }

        // ── Vista de detalle de negocio (con sucursales) ──
        if ($this->clientId) {
            $clientData = $this->buildClientDetail($selectedClient, $from, $to, $prevFrom, $prevTo);
            return view('livewire.reports.negocios', compact(
                'clients', 'branches', 'staffMembers', 'selectedClient', 'selectedBranch',
                'clientData', 'from', 'to'
            ))->layout('layouts.app');
        }

        // ── Vista de tabla de todos los negocios ──
        $rows = $clients->map(fn($c) => $this->buildClientRow($c, $from, $to, $prevFrom, $prevTo));
        $totals = [
            'citas'      => $rows->sum('citas'),
            'ingresos'   => $rows->sum('ingresos'),
            'pendientes' => $rows->sum('pendientes'),
        ];

        return view('livewire.reports.negocios', compact(
            'clients', 'branches', 'staffMembers', 'selectedClient', 'selectedBranch',
            'rows', 'totals'
        ))->layout('layouts.app');
    }

    private function buildClientRow(Client $client, $from, $to, $prevFrom, $prevTo): array
    {
        $base = Appointment::where('client_id', $client->id)->whereBetween('scheduled_at', [$from, $to]);
        $prev = Appointment::where('client_id', $client->id)->whereBetween('scheduled_at', [$prevFrom, $prevTo]);

        $citas        = (clone $base)->count();
        $confirmed    = (clone $base)->where('status', 'confirmed')->count();
        $cancelled    = (clone $base)->where('status', 'cancelled')->count();
        $prevCitas    = (clone $prev)->count();
        $citasDiff    = $prevCitas > 0 ? round((($citas - $prevCitas) / $prevCitas) * 100) : null;

        $ingresos = AppointmentPayment::whereHas('appointment',
            fn($q) => $q->where('client_id', $client->id)->whereBetween('scheduled_at', [$from, $to])
        )->sum('amount');

        $serviceTotal = Appointment::where('appointments.client_id', $client->id)
            ->whereBetween('appointments.scheduled_at', [$from, $to])
            ->where('appointments.status', '!=', 'cancelled')
            ->whereNotNull('appointments.service_id')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->sum('services.price');

        $cobrado = AppointmentPayment::whereHas('appointment',
            fn($q) => $q->where('client_id', $client->id)->whereBetween('scheduled_at', [$from, $to])
        )->sum('amount');

        $pendientes = max(0, $serviceTotal - $cobrado);

        return [
            'client'      => $client,
            'citas'       => $citas,
            'citasDiff'   => $citasDiff,
            'confirmed'   => $citas > 0 ? round(($confirmed / $citas) * 100) : 0,
            'cancelled'   => $citas > 0 ? round(($cancelled / $citas) * 100) : 0,
            'ingresos'    => (float) $ingresos,
            'pendientes'  => (float) $pendientes,
        ];
    }

    private function buildClientDetail(Client $client, $from, $to, $prevFrom, $prevTo): array
    {
        $row = $this->buildClientRow($client, $from, $to, $prevFrom, $prevTo);

        $branches = Branch::where('client_id', $client->id)->where('active', true)->get()
            ->map(fn($b) => $this->buildBranchCard($b, $from, $to));

        $employees = StaffMember::where('client_id', $client->id)
            ->when($this->branchId, fn($q) => $q->where('branch_id', $this->branchId))
            ->where('active', true)->orderBy('name')->get()
            ->map(fn($s) => $this->buildStaffRow($s, $from, $to))
            ->sortByDesc('citas')->values();

        return array_merge($row, ['branches' => $branches, 'employees' => $employees]);
    }

    private function buildBranchCard(Branch $branch, $from, $to): array
    {
        $base = Appointment::where('branch_id', $branch->id)->whereBetween('scheduled_at', [$from, $to]);
        $citas     = (clone $base)->count();
        $confirmed = (clone $base)->where('status', 'confirmed')->count();
        $cancelled = (clone $base)->where('status', 'cancelled')->count();
        $ingresos  = AppointmentPayment::whereHas('appointment',
            fn($q) => $q->where('branch_id', $branch->id)->whereBetween('scheduled_at', [$from, $to])
        )->sum('amount');

        $topService = Appointment::where('branch_id', $branch->id)
            ->whereBetween('scheduled_at', [$from, $to])
            ->whereNotNull('service_id')
            ->selectRaw('service_id, count(*) as total')
            ->groupBy('service_id')->orderByDesc('total')
            ->with('service')->first();

        $staffCount = StaffMember::where('branch_id', $branch->id)->where('active', true)->count();

        return [
            'branch'      => $branch,
            'citas'       => $citas,
            'confirmed'   => $citas > 0 ? round(($confirmed / $citas) * 100) : 0,
            'cancelled'   => $citas > 0 ? round(($cancelled / $citas) * 100) : 0,
            'ingresos'    => (float) $ingresos,
            'staffCount'  => $staffCount,
            'topService'  => $topService?->service?->name,
            'alert'       => $citas > 0 && round(($cancelled / $citas) * 100) > 10,
        ];
    }

    private function buildStaffRow(StaffMember $staff, $from, $to): array
    {
        $base = Appointment::where('staff_member_id', $staff->id)->whereBetween('scheduled_at', [$from, $to]);
        $citas     = (clone $base)->count();
        $confirmed = (clone $base)->where('status', 'confirmed')->count();
        $cancelled = (clone $base)->where('status', 'cancelled')->count();
        $ingresos  = AppointmentPayment::whereHas('appointment',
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
            'confirmed'  => $citas > 0 ? round(($confirmed / $citas) * 100) : 0,
            'cancelled'  => $citas > 0 ? round(($cancelled / $citas) * 100) : 0,
            'ingresos'   => (float) $ingresos,
            'topService' => $topService?->service?->name,
        ];
    }

    private function buildStaffDetail(StaffMember $staff, $from, $to): array
    {
        $row = $this->buildStaffRow($staff, $from, $to);

        $services = Appointment::where('staff_member_id', $staff->id)
            ->whereBetween('scheduled_at', [$from, $to])
            ->whereNotNull('service_id')
            ->selectRaw('service_id, count(*) as total')
            ->groupBy('service_id')->orderByDesc('total')
            ->with('service')->get()
            ->filter(fn($a) => $a->service);

        $dow = Appointment::where('staff_member_id', $staff->id)
            ->whereBetween('scheduled_at', [$from, $to])
            ->selectRaw('DAYOFWEEK(scheduled_at) as dow, count(*) as total')
            ->groupBy('dow')->pluck('total', 'dow');

        return array_merge($row, ['services' => $services, 'dow' => $dow]);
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

    public function periodLabel(): string
    {
        return match ($this->period) {
            'prev_month' => 'Mes anterior',
            '3months'    => 'Últimos 3 meses',
            'year'       => 'Este año',
            default      => 'Este mes',
        };
    }
}
