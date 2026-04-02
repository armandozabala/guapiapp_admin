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

        $appointments = Appointment::with(['contact', 'service'])
            ->where('client_id', $client->id)
            ->whereDate('scheduled_at', $currentDate)
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at')
            ->get();

        return view('portal.agenda', [
            'client' => $client,
            'appointments' => $appointments,
            'currentDate' => $currentDate,
            'prevDate' => $currentDate->copy()->subDay()->format('Y-m-d'),
            'nextDate' => $currentDate->copy()->addDay()->format('Y-m-d'),
        ]);
    }
}
