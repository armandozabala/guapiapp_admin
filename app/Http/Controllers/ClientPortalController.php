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

        // History: past appointments grouped by month (most recent first)
        $history = Appointment::with(['contact', 'service', 'payments'])
            ->where('client_id', $client->id)
            ->where('scheduled_at', '<', now()->startOfDay())
            ->orderByDesc('scheduled_at')
            ->limit(60)
            ->get()
            ->groupBy(fn ($a) => $a->scheduled_at->isoFormat('MMMM YYYY'));

        return view('portal.agenda', [
            'client'       => $client,
            'appointments' => $appointments,
            'currentDate'  => $currentDate,
            'prevDate'     => $currentDate->copy()->subDay()->format('Y-m-d'),
            'nextDate'     => $currentDate->copy()->addDay()->format('Y-m-d'),
            'weekDays'     => $weekDays,
            'upcoming'     => $upcoming,
            'history'      => $history,
        ]);
    }
}
