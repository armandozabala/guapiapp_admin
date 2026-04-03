<?php

namespace App\Livewire\Calendar;

use App\Actions\SyncGoogleCalendar;
use App\Models\AgendaBlock;
use App\Models\Appointment;
use App\Models\Client;
use Carbon\Carbon;
use Livewire\Component;

class CalendarView extends Component
{
    public string $view = 'day';
    public string $currentDate;
    public ?int $filterClientId = null;

    public bool $showShare = false;

    // Block modal
    public bool $showBlock = false;
    public string $blockDate = '';
    public string $blockStartTime = '08:00';
    public string $blockEndTime = '18:00';
    public bool $blockAllDay = false;
    public string $blockReason = '';
    public ?int $confirmBlockId = null;
    public bool $showConfirmBlock = false;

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

    public function openBlock(): void
    {
        $this->reset(['blockDate', 'blockStartTime', 'blockEndTime', 'blockAllDay', 'blockReason']);
        $this->blockDate      = $this->currentDate;
        $this->blockStartTime = '08:00';
        $this->blockEndTime   = '18:00';
        $this->showBlock = true;
    }

    public function saveBlock(): void
    {
        $this->authorize('manage-clients');

        $this->validate([
            'blockDate'   => 'required|date',
            'blockReason' => 'required|string|max:255',
        ], [
            'blockDate.required'   => 'La fecha es requerida.',
            'blockReason.required' => 'El motivo es requerido.',
        ]);

        if (!$this->blockAllDay) {
            $this->validate([
                'blockStartTime' => 'required',
                'blockEndTime'   => 'required',
            ]);
            if ($this->blockEndTime <= $this->blockStartTime) {
                $this->addError('blockEndTime', 'La hora fin debe ser posterior a la hora inicio.');
                return;
            }
            $starts = \Carbon\Carbon::parse("{$this->blockDate} {$this->blockStartTime}");
            $ends   = \Carbon\Carbon::parse("{$this->blockDate} {$this->blockEndTime}");
        } else {
            $starts = \Carbon\Carbon::parse($this->blockDate)->startOfDay();
            $ends   = \Carbon\Carbon::parse($this->blockDate)->endOfDay();
        }

        AgendaBlock::create([
            'starts_at' => $starts,
            'ends_at'   => $ends,
            'all_day'   => $this->blockAllDay,
            'reason'    => $this->blockReason,
        ]);

        $this->showBlock = false;
    }

    public function askDeleteBlock(int $id): void
    {
        $this->confirmBlockId   = $id;
        $this->showConfirmBlock = true;
    }

    public function deleteBlock(): void
    {
        if (!$this->confirmBlockId) return;
        $this->authorize('manage-clients');
        AgendaBlock::findOrFail($this->confirmBlockId)->delete();
        $this->showConfirmBlock = false;
        $this->confirmBlockId   = null;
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

        $blocks = AgendaBlock::overlapping($start, $end)->get();

        $blocksByDay = [];
        foreach ($blocks as $block) {
            $cursor = $block->starts_at->copy()->startOfDay();
            $endDay = $block->ends_at->copy()->startOfDay();
            while ($cursor->lte($endDay)) {
                $blocksByDay[$cursor->format('Y-m-d')][] = $block;
                $cursor->addDay();
            }
        }

        return view('livewire.calendar.calendar-view', [
            'appointments' => $query->get(),
            'clients'      => $clients,
            'dateLabel'    => $dateLabel,
            'blocks'       => $blocks,
            'blocksByDay'  => $blocksByDay,
        ]);
    }
}
