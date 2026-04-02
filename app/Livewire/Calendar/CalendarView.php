<?php

namespace App\Livewire\Calendar;

use App\Actions\SyncGoogleCalendar;
use App\Models\Appointment;
use App\Models\Client;
use Carbon\Carbon;
use Livewire\Component;

class CalendarView extends Component
{
    public string $view = 'day';
    public string $currentDate;
    public ?int $filterClientId = null;

    public function mount(): void
    {
        $this->currentDate = now()->format('Y-m-d');
    }

    public function previous(): void
    {
        $this->currentDate = Carbon::parse($this->currentDate)
            ->sub($this->view === 'day' ? '1 day' : '1 week')
            ->format('Y-m-d');
    }

    public function next(): void
    {
        $this->currentDate = Carbon::parse($this->currentDate)
            ->add($this->view === 'day' ? '1 day' : '1 week')
            ->format('Y-m-d');
    }

    public function goToday(): void
    {
        $this->currentDate = now()->format('Y-m-d');
    }

    public function confirm(int $id): void
    {
        $appointment = Appointment::findOrFail($id);
        $this->authorize('access-client', $appointment->client);
        $appointment->update(['status' => 'confirmed']);
    }

    public function cancel(int $id): void
    {
        $appointment = Appointment::findOrFail($id);
        $this->authorize('access-client', $appointment->client);
        $appointment->update(['status' => 'cancelled']);
        app(SyncGoogleCalendar::class)->delete($appointment);
    }

    public function render()
    {
        $user = auth()->user();
        $date = Carbon::parse($this->currentDate);

        [$start, $end] = $this->view === 'week'
            ? [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()]
            : [$date->copy()->startOfDay(), $date->copy()->endOfDay()];

        $clientIds = $user->isAdmin()
            ? null
            : $user->clients()->pluck('clients.id');

        $query = Appointment::with(['contact', 'client', 'service'])
            ->whereBetween('scheduled_at', [$start, $end])
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at');

        if ($this->filterClientId) {
            $query->where('client_id', $this->filterClientId);
        } elseif ($clientIds) {
            $query->whereIn('client_id', $clientIds);
        }

        $clients = $user->isAdmin()
            ? Client::where('active', true)->orderBy('name')->get()
            : $user->clients()->where('active', true)->orderBy('name')->get();

        $date = Carbon::parse($this->currentDate);
        $dateLabel = $this->view === 'week'
            ? $date->copy()->startOfWeek()->isoFormat('D MMM') . ' – ' . $date->copy()->endOfWeek()->isoFormat('D MMM YYYY')
            : $date->isoFormat('dddd D [de] MMMM YYYY');

        return view('livewire.calendar.calendar-view', [
            'appointments' => $query->get(),
            'clients' => $clients,
            'dateLabel' => $dateLabel,
        ]);
    }
}
