<?php

namespace App\Livewire\Clients;

use App\Models\Branch;
use App\Models\Client;
use App\Models\ClientSchedule;
use Livewire\Component;

class ScheduleEditor extends Component
{
    public Client  $client;
    public ?Branch $branch = null;
    public string  $bookingEmail = '';
    public ?int    $bookingAdvanceMinutes = null;
    public array   $days = [];
    public bool    $saved = false;

    const DAY_NAMES = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];

    public function mount(Client $client, ?Branch $branch = null): void
    {
        $this->client  = $client;
        $this->branch  = $branch ?? $client->mainBranch;

        $this->bookingEmail          = $client->booking_email ?? '';
        $this->bookingAdvanceMinutes = $client->booking_advance_minutes;

        $schedules = ($this->branch
            ? ClientSchedule::where('branch_id', $this->branch->id)
            : $client->schedules()
        )->get()->keyBy('day_of_week');

        for ($i = 0; $i <= 6; $i++) {
            $s = $schedules->get($i);
            $this->days[$i] = [
                'active'    => $s?->active ?? false,
                'opens_at'  => substr($s?->opens_at ?? '08:00', 0, 5),
                'closes_at' => substr($s?->closes_at ?? '18:00', 0, 5),
            ];
        }
    }

    public function save(): void
    {
        $this->validate([
            'bookingEmail'          => 'nullable|email|max:120',
            'bookingAdvanceMinutes' => 'nullable|integer|min:0',
            'days.*.opens_at'       => 'required|date_format:H:i',
            'days.*.closes_at'      => 'required|date_format:H:i',
        ]);

        $this->client->update([
            'booking_email'           => $this->bookingEmail ?: null,
            'booking_advance_minutes' => $this->bookingAdvanceMinutes,
        ]);

        for ($i = 0; $i <= 6; $i++) {
            ClientSchedule::updateOrCreate(
                array_filter([
                    'client_id'  => $this->client->id,
                    'branch_id'  => $this->branch?->id,
                    'day_of_week' => $i,
                ]),
                [
                    'active'    => $this->days[$i]['active'],
                    'opens_at'  => $this->days[$i]['opens_at'],
                    'closes_at' => $this->days[$i]['closes_at'],
                ]
            );
        }

        $this->saved = true;
    }

    public function render()
    {
        $portalLink = $this->branch
            ? route('portal.booking.branch', $this->branch->portal_token)
            : route('portal.booking', $this->client->portal_token);

        return view('livewire.clients.schedule-editor', [
            'dayNames'   => self::DAY_NAMES,
            'portalLink' => $portalLink,
        ]);
    }
}
