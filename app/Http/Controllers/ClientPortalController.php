<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ClientPortalController extends Controller
{
    public function show(Request $request, string $token): \Illuminate\View\View
    {
        $client = Client::where('portal_token', $token)
            ->where('active', true)
            ->firstOrFail();

        $date = $request->query('date', now()->format('Y-m-d'));
        $currentDate = Carbon::parse($date);

        $appointments = Appointment::with(['contact', 'service', 'payments'])
            ->where('client_id', $client->id)
            ->whereDate('scheduled_at', $currentDate)
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at')
            ->get();

        // Week strip centered on current date
        $weekStart = $currentDate->copy()->startOfWeek();
        $weekDays  = collect(range(0, 6))->map(fn ($d) => $weekStart->copy()->addDays($d));

        // Upcoming appointments (next 7 days, excluding today)
        $upcoming = Appointment::with(['contact', 'service'])
            ->where('client_id', $client->id)
            ->whereBetween('scheduled_at', [
                $currentDate->copy()->addDay()->startOfDay(),
                $currentDate->copy()->addDays(7)->endOfDay(),
            ])
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at')
            ->get()
            ->groupBy(fn ($a) => $a->scheduled_at->format('Y-m-d'));

        return view('portal.agenda', [
            'client'       => $client,
            'appointments' => $appointments,
            'currentDate'  => $currentDate,
            'prevDate'     => $currentDate->copy()->subDay()->format('Y-m-d'),
            'nextDate'     => $currentDate->copy()->addDay()->format('Y-m-d'),
            'weekDays'     => $weekDays,
            'upcoming'     => $upcoming,
        ]);
    }

    public function history(Request $request, string $token): \Illuminate\View\View
    {
        $client = Client::where('portal_token', $token)
            ->where('active', true)
            ->firstOrFail();

        $filterStatus  = $request->query('status', 'all');   // all | confirmed | cancelled | pending
        $filterPayment = $request->query('payment', 'all');  // all | paid | partial | unpaid

        $query = Appointment::with(['contact', 'service', 'payments'])
            ->where('client_id', $client->id)
            ->where('scheduled_at', '<', now()->startOfDay())
            ->orderByDesc('scheduled_at');

        if ($filterStatus !== 'all') {
            $query->where('status', $filterStatus);
        }

        $all = $query->get();

        // Apply payment filter in-memory (computed attribute)
        if ($filterPayment !== 'all') {
            $all = $all->filter(fn ($a) => $a->payment_status === $filterPayment)->values();
        }

        $history = $all->groupBy(fn ($a) => $a->scheduled_at->isoFormat('MMMM YYYY'));

        // Earnings summary by service — always from ALL past confirmed appointments (not filtered)
        $earningsByService = Appointment::with(['service', 'payments'])
            ->where('client_id', $client->id)
            ->where('scheduled_at', '<', now()->startOfDay())
            ->where('status', 'confirmed')
            ->get()
            ->filter(fn ($a) => $a->payments->isNotEmpty())
            ->groupBy(fn ($a) => $a->service?->name ?? 'Sin servicio')
            ->map(fn ($appts) => [
                'count'  => $appts->count(),
                'total'  => (float) $appts->sum(fn ($a) => (float) $a->payments->sum('amount')),
            ])
            ->sortByDesc('total');

        // Grand total = sum of payments on the currently filtered appointments
        $grandTotal = (float) $all
            ->sum(fn ($a) => (float) $a->payments->sum('amount'));

        return view('portal.historial', [
            'client'            => $client,
            'history'           => $history,
            'earningsByService' => $earningsByService,
            'grandTotal'        => $grandTotal,
            'filterStatus'      => $filterStatus,
            'filterPayment'     => $filterPayment,
            'total'             => $all->count(),
        ]);
    }
}
