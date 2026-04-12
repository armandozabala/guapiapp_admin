<?php

namespace App\Livewire\Reports;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Client;
use Carbon\Carbon;
use Livewire\Attributes\Url;
use Livewire\Component;

class PaymentReport extends Component
{
    #[Url(keep: true)]
    public string $period = 'month'; // today | month | prev_month | 3months | year | custom

    #[Url]
    public string $filterDate = '';

    #[Url]
    public ?int $clientId = null;

    #[Url]
    public ?int $branchId = null;

    #[Url]
    public string $filterStatus = ''; // '' = todos | 'paid' | 'partial'

    public function mount(): void
    {
        if (empty($this->filterDate)) {
            $this->filterDate = now()->format('Y-m-d');
        }
    }

    public function updatedClientId(): void
    {
        $this->branchId = null;
    }

    public function render()
    {
        $user = auth()->user();

        $accessibleIds = $this->accessibleClientIds($user);

        $clients = Client::query()
            ->when($accessibleIds !== null, fn($q) => $q->whereIn('id', $accessibleIds))
            ->where('active', true)->orderBy('name')->get();

        if ($this->clientId === null && $clients->count() === 1 && !$user->isSuperAdmin()) {
            $this->clientId = $clients->first()->id;
        }

        // Sucursales del negocio seleccionado
        $branches = $this->clientId
            ? Branch::where('client_id', $this->clientId)->where('active', true)->orderBy('name')->get()
            : collect();

        [$from, $to, $periodLabel] = $this->resolvePeriod();

        $query = Appointment::with(['contact', 'service', 'client.staffMembers', 'payments', 'staffMember', 'branch'])
            ->whereHas('payments')
            ->whereBetween('scheduled_at', [$from, $to])
            ->orderBy('scheduled_at');

        if ($this->clientId) {
            $query->where('client_id', $this->clientId);
        } elseif ($accessibleIds !== null) {
            $query->whereIn('client_id', $accessibleIds);
        }

        if ($this->branchId) {
            $query->where('branch_id', $this->branchId);
        }

        $appointments = $query->get()->filter(fn($a) => $a->client !== null);

        // Filtrar por estado de pago
        if ($this->filterStatus) {
            $appointments = $appointments->filter(fn($a) => $a->payment_status === $this->filterStatus);
        }

        // Group by client → sub-group by branch
        $byClient = $appointments
            ->groupBy('client_id')
            ->map(function ($appts) {
                $client    = $appts->first()->client;
                $hasStaff  = $client->staffMembers->isNotEmpty();

                // ¿Tiene citas con sucursal asignada?
                $hasBranches = $appts->filter(fn($a) => $a->branch_id !== null)->isNotEmpty();

                // Sub-agrupar por sucursal
                $byBranch = $appts
                    ->groupBy(fn($a) => $a->branch_id ?? 0) // 0 = sin sucursal
                    ->map(function ($branchAppts) use ($hasStaff) {
                        $branch     = $branchAppts->first()->branch; // null si branch_id = 0
                        $cumulative = 0;

                        $rows = $branchAppts
                            ->sortBy(fn($a) => $a->scheduled_at)
                            ->map(function ($appt) use (&$cumulative) {
                                $paid       = (float) $appt->payments->sum('amount');
                                $cumulative += $paid;
                                return [
                                    'appt'       => $appt,
                                    'paid'       => $paid,
                                    'status'     => $appt->payment_status,
                                    'cumulative' => $cumulative,
                                ];
                            })->values();

                        return [
                            'branch'   => $branch,
                            'rows'     => $rows,
                            'total'    => (float) $branchAppts->sum(fn($a) => $a->payments->sum('amount')),
                            'count'    => $branchAppts->count(),
                            'hasStaff' => $hasStaff,
                        ];
                    })
                    ->sortByDesc('total')
                    ->values();

                return [
                    'client'      => $client,
                    'byBranch'    => $byBranch,
                    'total'       => (float) $appts->sum(fn($a) => $a->payments->sum('amount')),
                    'count'       => $appts->count(),
                    'hasStaff'    => $hasStaff,
                    'hasBranches' => $hasBranches,
                ];
            })
            ->sortByDesc('total')
            ->values();

        $grandTotal = (float) $byClient->sum('total');
        $grandCount = $byClient->sum('count');
        $avgPerAppt = $grandCount > 0 ? $grandTotal / $grandCount : 0;

        // Desglose por tipo de pago
        $allPayments  = $appointments->flatMap->payments;
        $totalFinal   = (float) $allPayments->where('type', 'final')->sum('amount');
        $totalAbono   = (float) $allPayments->where('type', 'abono')->sum('amount');
        $countPagados = $appointments->filter(fn($a) => $a->payment_status === 'paid')->count();
        $countAbonos  = $appointments->filter(fn($a) => $a->payment_status === 'partial')->count();

        // Top clientes (contactos) por monto cobrado
        $topContactos = $appointments
            ->groupBy('contact_id')
            ->map(fn($appts) => [
                'contact' => $appts->first()->contact,
                'total'   => (float) $appts->sum(fn($a) => $a->payments->sum('amount')),
                'count'   => $appts->count(),
            ])
            ->sortByDesc('total')
            ->take(5)
            ->values();

        $maxContacto = $topContactos->max('total') ?: 1;

        return view('livewire.reports.payment-report', [
            'clients'      => $clients,
            'branches'     => $branches,
            'byClient'     => $byClient,
            'grandTotal'   => $grandTotal,
            'grandCount'   => $grandCount,
            'avgPerAppt'   => $avgPerAppt,
            'periodLabel'  => $periodLabel,
            'totalFinal'   => $totalFinal,
            'totalAbono'   => $totalAbono,
            'countPagados' => $countPagados,
            'countAbonos'  => $countAbonos,
            'topContactos' => $topContactos,
            'maxContacto'  => $maxContacto,
        ]);
    }

    private function resolvePeriod(): array
    {
        switch ($this->period) {
            case 'today':
                $from  = now()->startOfDay();
                $to    = now()->endOfDay();
                $label = 'Hoy, ' . now()->locale('es')->isoFormat('D [de] MMMM');
                break;
            case 'prev_month':
                $from  = now()->subMonth()->startOfMonth();
                $to    = now()->subMonth()->endOfMonth();
                $label = ucfirst(now()->subMonth()->locale('es')->isoFormat('MMMM YYYY'));
                break;
            case '3months':
                $from  = now()->subMonths(3)->startOfDay();
                $to    = now()->endOfDay();
                $label = 'Últimos 3 meses';
                break;
            case 'year':
                $from  = now()->startOfYear();
                $to    = now()->endOfDay();
                $label = 'Este año ' . now()->year;
                break;
            case 'custom':
                $from  = Carbon::parse($this->filterDate)->startOfDay();
                $to    = Carbon::parse($this->filterDate)->endOfDay();
                $label = Carbon::parse($this->filterDate)->locale('es')->isoFormat('dddd D [de] MMMM');
                break;
            default: // month
                $from  = now()->startOfMonth();
                $to    = now()->endOfDay();
                $label = ucfirst(now()->locale('es')->isoFormat('MMMM YYYY'));
                break;
        }

        return [$from, $to, $label];
    }

    private function accessibleClientIds($user): ?array
    {
        if ($user->isSuperAdmin()) return null;
        if ($user->isAdmin()) {
            return Client::where('tenant_id', $user->tenant_id)->where('active', true)->pluck('id')->toArray();
        }
        return $user->clients()->where('active', true)->pluck('clients.id')->toArray();
    }
}
