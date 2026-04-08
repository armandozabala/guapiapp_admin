<?php

namespace App\Livewire\Reports;

use App\Models\Appointment;
use App\Models\AppointmentPayment;
use App\Models\Client;
use Carbon\Carbon;
use Livewire\Component;

class PaymentReport extends Component
{
    public ?int   $filterClientId = null;
    public string $filterMode  = 'day';   // 'day' | 'month'
    public string $filterDate;
    public string $filterMonth;

    public function mount(): void
    {
        $this->filterDate  = now()->format('Y-m-d');
        $this->filterMonth = now()->format('Y-m');
    }

    public function render()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $clients = Client::where('active', true)->orderBy('name')->get();
            $tenantClientIds = null; // ve todo
        } elseif ($user->isAdmin()) {
            $clients = Client::where('tenant_id', $user->tenant_id)->where('active', true)->orderBy('name')->get();
            $tenantClientIds = $clients->pluck('id');
        } else {
            $clients = $user->clients()->where('active', true)->orderBy('name')->get();
            $tenantClientIds = $clients->pluck('id');
        }

        $query = Appointment::with(['contact', 'service', 'client.staffMembers', 'payments', 'staffMember'])
            ->whereHas('payments')
            ->orderBy('scheduled_at');

        if ($this->filterMode === 'month') {
            $period = Carbon::parse($this->filterMonth . '-01');
            $query->whereYear('scheduled_at', $period->year)
                  ->whereMonth('scheduled_at', $period->month);
            $periodLabel = $period->translatedFormat('F \d\e Y');
        } else {
            $query->whereDate('scheduled_at', $this->filterDate);
            $periodLabel = Carbon::parse($this->filterDate)->translatedFormat('l, j \d\e F \d\e Y');
        }

        if ($this->filterClientId) {
            $query->where('client_id', $this->filterClientId);
        } elseif ($tenantClientIds !== null) {
            $query->whereIn('client_id', $tenantClientIds);
        }

        $appointments = $query->get()->filter(fn ($a) => $a->client !== null);

        // Group by client → compute per-client totals and running accumulation
        $byClient = $appointments
            ->groupBy('client_id')
            ->map(function ($appts) {
                $rows = $appts->map(function ($appt) {
                    return [
                        'appt'   => $appt,
                        'paid'   => (float) $appt->payments->sum('amount'),
                        'status' => $appt->payment_status,
                    ];
                })->sortBy(fn($r) => $r['appt']->scheduled_at);

                $cumulative = 0;
                $rows = $rows->map(function ($r) use (&$cumulative) {
                    $cumulative += $r['paid'];
                    $r['cumulative'] = $cumulative;
                    return $r;
                })->values();

                return [
                    'client'   => $appts->first()->client,
                    'rows'     => $rows,
                    'total'    => (float) $appts->sum(fn($a) => $a->payments->sum('amount')),
                    'count'    => $appts->count(),
                    'hasStaff' => $appts->first()->client->staffMembers->isNotEmpty(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $grandTotal = (float) $byClient->sum('total');
        $grandCount = $byClient->sum('count');

        return view('livewire.reports.payment-report', [
            'clients'     => $clients,
            'byClient'    => $byClient,
            'grandTotal'  => $grandTotal,
            'grandCount'  => $grandCount,
            'periodLabel' => $periodLabel,
        ]);
    }
}
