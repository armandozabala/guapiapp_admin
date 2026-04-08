<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\StaffMember;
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

    public function showStaff(Request $request, string $staffToken): \Illuminate\View\View
    {
        $staff = StaffMember::where('portal_token', $staffToken)
            ->where('active', true)
            ->with('client')
            ->firstOrFail();

        $client = $staff->client;

        if (! $client->active) {
            abort(404);
        }

        $date        = $request->query('date', now()->format('Y-m-d'));
        $currentDate = Carbon::parse($date);

        $appointments = Appointment::with(['contact', 'service', 'payments'])
            ->where('client_id', $client->id)
            ->where('staff_member_id', $staff->id)
            ->whereDate('scheduled_at', $currentDate)
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at')
            ->get();

        $weekStart = $currentDate->copy()->startOfWeek();
        $weekDays  = collect(range(0, 6))->map(fn ($d) => $weekStart->copy()->addDays($d));

        $upcoming = Appointment::with(['contact', 'service'])
            ->where('client_id', $client->id)
            ->where('staff_member_id', $staff->id)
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
            'staff'        => $staff,
            'appointments' => $appointments,
            'currentDate'  => $currentDate,
            'prevDate'     => $currentDate->copy()->subDay()->format('Y-m-d'),
            'nextDate'     => $currentDate->copy()->addDay()->format('Y-m-d'),
            'weekDays'     => $weekDays,
            'upcoming'     => $upcoming,
        ]);
    }

    public function historyStaff(Request $request, string $staffToken): \Illuminate\View\View
    {
        $staff = StaffMember::where('portal_token', $staffToken)
            ->where('active', true)
            ->with('client')
            ->firstOrFail();

        $client = $staff->client;

        if (! $client->active) {
            abort(404);
        }

        $filterMonth   = $request->query('month') ?: now()->format('Y-m');
        $filterPayment = $request->query('payment', 'all');

        $base = Appointment::with(['contact', 'service', 'payments'])
            ->where('client_id', $client->id)
            ->where('staff_member_id', $staff->id)
            ->where('status', '!=', 'cancelled')
            ->orderByDesc('scheduled_at')
            ->get();

        $availableMonths = $base
            ->groupBy(fn ($a) => $a->scheduled_at->format('Y-m'))
            ->keys()
            ->push(now()->format('Y-m'))   // ensure current month always appears
            ->unique()
            ->sortDesc()
            ->values();

        $all = $base;
        if ($filterMonth !== 'all') {
            $all = $all->filter(fn ($a) => $a->scheduled_at->format('Y-m') === $filterMonth)->values();
        }
        if ($filterPayment !== 'all') {
            $all = $all->filter(fn ($a) => $a->payment_status === $filterPayment)->values();
        }

        $history        = $all->groupBy(fn ($a) => $a->scheduled_at->isoFormat('MMMM YYYY'));
        $totalCost      = (float) $all->sum(fn ($a) => (float) ($a->service->price ?? 0));
        $totalCollected = (float) $all->filter(fn ($a) => $a->payment_status === 'paid')
            ->sum(fn ($a) => (float) $a->payments->sum('amount'));
        $grandTotal     = $totalCollected;
        $allPayments    = (float) $all->sum(fn ($a) => (float) $a->payments->sum('amount'));
        $totalRemainder = max(0, $totalCost - $allPayments);

        return view('portal.historial', [
            'client'          => $client,
            'staff'           => $staff,
            'history'         => $history,
            'grandTotal'      => $grandTotal,
            'totalCost'       => $totalCost,
            'totalCollected'  => $totalCollected,
            'totalRemainder'  => $totalRemainder,
            'filterMonth'     => $filterMonth,
            'filterPayment'   => $filterPayment,
            'availableMonths' => $availableMonths,
            'total'           => $all->count(),
        ]);
    }

    public function history(Request $request, string $token): \Illuminate\View\View
    {
        $client = Client::where('portal_token', $token)
            ->where('active', true)
            ->firstOrFail();

        $filterMonth   = $request->query('month') ?: now()->format('Y-m');
        $filterPayment = $request->query('payment', 'all');

        $base = Appointment::with(['contact', 'service', 'payments'])
            ->where('client_id', $client->id)
            ->where('scheduled_at', '<=', now())
            ->orderByDesc('scheduled_at')
            ->get();

        // Available months — always include current month
        $availableMonths = $base
            ->groupBy(fn ($a) => $a->scheduled_at->format('Y-m'))
            ->keys()
            ->push(now()->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();

        // Apply filters in-memory
        $all = $base;
        if ($filterMonth !== 'all') {
            $all = $all->filter(fn ($a) => $a->scheduled_at->format('Y-m') === $filterMonth)->values();
        }
        if ($filterPayment !== 'all') {
            $all = $all->filter(fn ($a) => $a->payment_status === $filterPayment)->values();
        }

        $history = $all->groupBy(fn ($a) => $a->scheduled_at->isoFormat('MMMM YYYY'));

        // Total billed = sum of service prices for all appointments in the filtered set
        $totalCost = (float) $all->sum(fn ($a) => (float) ($a->service->price ?? 0));

        // Cobrado = only fully paid appointments (100%)
        $totalCollected = (float) $all
            ->filter(fn ($a) => $a->payment_status === 'paid')
            ->sum(fn ($a) => (float) $a->payments->sum('amount'));

        // Grand total same as collected (kept for blade compatibility)
        $grandTotal = $totalCollected;

        // Remainder = cost minus all money received (paid + abonos)
        $allPayments = (float) $all->sum(fn ($a) => (float) $a->payments->sum('amount'));
        $totalRemainder = max(0, $totalCost - $allPayments);

        return view('portal.historial', [
            'client'          => $client,
            'history'         => $history,
            'grandTotal'      => $grandTotal,
            'totalCost'       => $totalCost,
            'totalCollected'  => $totalCollected,
            'totalRemainder'  => $totalRemainder,
            'filterMonth'     => $filterMonth,
            'filterPayment'   => $filterPayment,
            'availableMonths' => $availableMonths,
            'total'           => $all->count(),
        ]);
    }
}
