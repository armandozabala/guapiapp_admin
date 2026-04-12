<?php

namespace App\Livewire\Customers;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Service;
use App\Models\StaffMember;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use WithPagination;

    // ── Filtros ───────────────────────────────────────────────────────────────
    public string $search       = '';
    public string $filterService  = '';
    public string $filterStaff    = '';
    public string $filterBranch   = '';
    public string $filterDateFrom = '';
    public string $filterDateTo   = '';
    public string $filterStatus   = '';

    // ── Paginación ────────────────────────────────────────────────────────────
    public int $perPage = 10;

    // ── Ordenamiento ──────────────────────────────────────────────────────────
    public string $sortBy  = 'last_appointment';
    public string $sortDir = 'desc';

    // ── Helpers de ordenamiento ───────────────────────────────────────────────
    public function sortBy(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy  = $column;
            $this->sortDir = 'desc';
        }
        $this->resetPage();
    }

    // ── Reset paginación cuando cambia cualquier filtro ───────────────────────
    public function updatedSearch(): void        { $this->resetPage(); }
    public function updatedFilterService(): void  { $this->resetPage(); }
    public function updatedFilterStaff(): void    { $this->resetPage(); }
    public function updatedFilterBranch(): void   { $this->resetPage(); }
    public function updatedFilterDateFrom(): void  { $this->resetPage(); }
    public function updatedFilterDateTo(): void    { $this->resetPage(); }
    public function updatedFilterStatus(): void    { $this->resetPage(); }
    public function updatedPerPage(): void         { $this->resetPage(); }

    public function resetFilters(): void
    {
        $this->search        = '';
        $this->filterService  = '';
        $this->filterStaff    = '';
        $this->filterBranch   = '';
        $this->filterDateFrom = '';
        $this->filterDateTo   = '';
        $this->filterStatus   = '';
        $this->resetPage();
    }

    // ── Query base (reutilizada en render() y exportCsv()) ────────────────────
    private function getCustomersQuery(): Builder
    {
        // Client tiene TenantScope global — pluck('id') ya filtra por tenant del usuario autenticado
        $clientIds = Client::pluck('id');

        $query = Contact::query()
            ->whereIn('client_id', $clientIds)
            ->withCount('appointments')
            ->withMax('appointments', 'scheduled_at')
            ->withMin('appointments', 'scheduled_at');

        // Búsqueda libre
        if ($this->search !== '') {
            $search = $this->search;
            $query->where(fn ($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            );
        }

        // Filtro por servicio
        if ($this->filterService !== '') {
            $serviceId = (int) $this->filterService;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('service_id', $serviceId)
            );
        }

        // Filtro por profesional
        if ($this->filterStaff !== '') {
            $staffId = (int) $this->filterStaff;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('staff_member_id', $staffId)
            );
        }

        // Filtro por negocio/sucursal
        if ($this->filterBranch !== '') {
            $branchId = (int) $this->filterBranch;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('branch_id', $branchId)
            );
        }

        // Filtro por fecha desde
        if ($this->filterDateFrom !== '') {
            $query->whereHas('appointments', fn ($q) =>
                $q->where('scheduled_at', '>=', $this->filterDateFrom)
            );
        }

        // Filtro por fecha hasta
        if ($this->filterDateTo !== '') {
            $query->whereHas('appointments', fn ($q) =>
                $q->where('scheduled_at', '<=', $this->filterDateTo . ' 23:59:59')
            );
        }

        // Filtro por estado (calculado sobre agregados)
        $sixtyDaysAgo = now()->subDays(60)->toDateTimeString();
        if ($this->filterStatus === 'nuevo') {
            $query->havingRaw('appointments_count < 3')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'regular') {
            $query->havingRaw('appointments_count BETWEEN 3 AND 4')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'frecuente') {
            $query->havingRaw('appointments_count >= 5')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'inactivo') {
            $query->havingRaw(
                '(appointments_count = 0 OR appointments_max_scheduled_at < ?)',
                [$sixtyDaysAgo]
            );
        }

        // Ordenamiento
        $dir = in_array(strtolower($this->sortDir), ['asc', 'desc']) ? $this->sortDir : 'desc';
        $query = match ($this->sortBy) {
            'name'             => $query->orderBy('name', $dir),
            'total_reservas'   => $query->orderBy('appointments_count', $dir),
            'primera_visita'   => $query->orderBy('appointments_min_scheduled_at', $dir),
            default            => $query->orderByRaw(
                "CASE WHEN appointments_max_scheduled_at IS NULL THEN 1 ELSE 0 END, appointments_max_scheduled_at {$dir}"
            ),
        };

        return $query;
    }

    // ── Stats rápidas ─────────────────────────────────────────────────────────
    private function getStats(): array
    {
        // Client tiene TenantScope global — filtra automáticamente por tenant
        $clientIds = Client::pluck('id');

        $base = Contact::query()->whereIn('client_id', $clientIds);

        $total = (clone $base)->count();

        $activeIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->where('scheduled_at', '>=', now()->subDays(30))
            ->distinct()
            ->pluck('contact_id');
        $activos = $activeIds->count();

        $frecuentesIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->selectRaw('contact_id, COUNT(*) as cnt')
            ->groupBy('contact_id')
            ->havingRaw('cnt >= 5')
            ->pluck('contact_id');
        $frecuentes = $frecuentesIds->count();

        $inactivosIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->selectRaw('contact_id, MAX(scheduled_at) as last_appt')
            ->groupBy('contact_id')
            ->havingRaw('last_appt < ?', [now()->subDays(60)->toDateTimeString()])
            ->pluck('contact_id');
        // También incluir contactos sin ninguna cita
        $sinCitas = (clone $base)
            ->whereDoesntHave('appointments')
            ->count();
        $inactivos = $inactivosIds->count() + $sinCitas;

        return compact('total', 'activos', 'frecuentes', 'inactivos');
    }

    // ── Exportar CSV ──────────────────────────────────────────────────────────
    public function exportCsv()
    {
        $contacts = $this->getCustomersQuery()
            ->with(['appointments.service', 'appointments.staffMember', 'appointments.branch'])
            ->get();

        $filename = 'clientes-export-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->streamDownload(function () use ($contacts) {
            $handle = fopen('php://output', 'w');
            // BOM para Excel en Windows
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Nombre', 'Teléfono', 'Email',
                'Servicios', 'Profesional (más frecuente)', 'Negocio/Sucursal (más frecuente)',
                'Total Reservas', 'Última Visita', 'Primera Visita', 'Estado',
            ]);

            foreach ($contacts as $contact) {
                $services  = $contact->appointments->pluck('service.name')->filter()->unique()->implode(', ');
                $staffName = $contact->appointments
                    ->groupBy('staff_member_id')
                    ->sortByDesc(fn ($g) => $g->count())
                    ->first()?->first()?->staffMember?->name ?? '—';
                $branchName = $contact->appointments
                    ->groupBy('branch_id')
                    ->sortByDesc(fn ($g) => $g->count())
                    ->first()?->first()?->branch?->name ?? '—';

                $lastAppt  = $contact->appointments_max_scheduled_at
                    ? \Carbon\Carbon::parse($contact->appointments_max_scheduled_at)->format('d/m/Y')
                    : '—';
                $firstAppt = $contact->appointments_min_scheduled_at
                    ? \Carbon\Carbon::parse($contact->appointments_min_scheduled_at)->format('d/m/Y')
                    : '—';

                fputcsv($handle, [
                    $contact->name    ?? '(sin nombre)',
                    $contact->phone,
                    $contact->email   ?? '',
                    $services,
                    $staffName,
                    $branchName,
                    $contact->appointments_count,
                    $lastAppt,
                    $firstAppt,
                    $this->resolveStatus($contact),
                ]);
            }

            fclose($handle);
        }, $filename, $headers);
    }

    // ── Helper: calcular estado de un contacto ────────────────────────────────
    private function resolveStatus(Contact $contact): string
    {
        $count   = $contact->appointments_count ?? 0;
        $lastRaw = $contact->appointments_max_scheduled_at;

        if ($lastRaw === null || \Carbon\Carbon::parse($lastRaw)->lt(now()->subDays(60))) {
            return 'Inactivo';
        }
        if ($count >= 5)           return 'Frecuente';
        if ($count >= 3)           return 'Regular';
        return 'Nuevo';
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render()
    {
        $customers = $this->getCustomersQuery()
            ->with([
                'appointments' => fn ($q) => $q->with(['service', 'staffMember', 'branch'])
                                              ->orderBy('scheduled_at', 'desc'),
            ])
            ->paginate($this->perPage);

        $stats    = $this->getStats();
        $clientIds = Client::pluck('id');
        $services = Service::whereIn('client_id', $clientIds)
            ->where('active', true)->orderBy('name')->get(['id', 'name']);
        $staffMembers = StaffMember::whereIn('client_id', $clientIds)
            ->where('active', true)->orderBy('name')->get(['id', 'name']);
        $branches = Branch::whereIn('client_id', $clientIds)
            ->where('active', true)->orderBy('name')->get(['id', 'name']);
        $resolveStatus = fn(Contact $contact): string => $this->resolveStatus($contact);

        return view('livewire.customers.customer-list', compact(
            'customers', 'stats', 'services', 'staffMembers', 'branches', 'resolveStatus'
        ));
    }
}
