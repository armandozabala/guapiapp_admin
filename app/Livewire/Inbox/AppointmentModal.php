<?php

namespace App\Livewire\Inbox;

use App\Actions\SyncGoogleCalendar;
use App\Models\AgendaBlock;
use App\Models\Appointment;
use App\Models\Conversation;
use App\Models\Service;
use Carbon\Carbon;
use Livewire\Component;

class AppointmentModal extends Component
{
    public int $conversationId;
    public bool $show = false;
    public string $serviceId = '';
    public string $date = '';
    public string $time = '';
    public string $notes = '';
    public bool $syncGoogle = false;
    public ?int $durationMinutes = null;
    public string $endsAt = '';

    protected array $rules = [
        'serviceId' => 'required|exists:services,id',
        'date' => 'required|date|after_or_equal:today',
        'time' => 'required|date_format:H:i',
        'notes' => 'nullable|string|max:500',
    ];

    public function mount(int $conversationId): void
    {
        $this->conversationId = $conversationId;
        $this->date = now()->format('Y-m-d');
        $this->time = now()->addHour()->startOfHour()->format('H:i');
    }

    public function updatedServiceId(): void
    {
        if ($this->serviceId) {
            $service = Service::find($this->serviceId);
            $this->durationMinutes = $service ? (int) $service->duration_minutes : null;
            $this->recalculateEnd();
        }
    }

    public function updatedDate(): void { $this->recalculateEnd(); }
    public function updatedTime(): void { $this->recalculateEnd(); }

    private function recalculateEnd(): void
    {
        if ($this->date && $this->time && $this->durationMinutes) {
            $start = Carbon::parse("{$this->date} {$this->time}");
            $this->endsAt = $start->addMinutes($this->durationMinutes)->format('H:i');
        }
    }

    public function save(SyncGoogleCalendar $googleSync): void
    {
        $this->validate();

        $conversation = Conversation::with(['contact', 'client'])->findOrFail($this->conversationId);
        $this->authorize('access-client', $conversation->client);

        $service = Service::findOrFail($this->serviceId);
        $scheduledAt = Carbon::parse("{$this->date} {$this->time}");
        $endsAt = $scheduledAt->copy()->addMinutes((int) $service->duration_minutes);

        $conflict = AgendaBlock::active()->overlapping($scheduledAt, $endsAt)->first();
        if ($conflict) {
            $this->addError('createDate', "Ese horario está bloqueado: {$conflict->reason}");
            return;
        }

        $appointment = Appointment::create([
            'client_id' => $conversation->client_id,
            'contact_id' => $conversation->contact_id,
            'service_id' => $service->id,
            'title' => $service->name,
            'scheduled_at' => $scheduledAt,
            'ends_at' => $endsAt,
            'status' => 'confirmed',
            'notes' => $this->notes ?: null,
        ]);

        if ($this->syncGoogle && $conversation->client->google_calendar_id) {
            $googleSync->create($appointment);
        }

        $this->show = false;
        $this->reset(['serviceId', 'date', 'time', 'notes', 'syncGoogle', 'durationMinutes', 'endsAt']);
        $this->date = now()->format('Y-m-d');
        $this->time = now()->addHour()->startOfHour()->format('H:i');
        $this->dispatch('appointment-saved', conversationId: $this->conversationId);
    }

    public function render()
    {
        $conversation = Conversation::with('client.activeServices')->findOrFail($this->conversationId);

        return view('livewire.inbox.appointment-modal', [
            'services' => $conversation->client->activeServices,
            'contactName' => $conversation->contact->name ?? $conversation->contact->phone,
            'clientName' => $conversation->client->name,
        ]);
    }
}
