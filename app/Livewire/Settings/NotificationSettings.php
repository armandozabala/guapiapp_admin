<?php

namespace App\Livewire\Settings;

use App\Models\Client;
use Livewire\Component;

class NotificationSettings extends Component
{
    public array $emails = [];

    public function mount(): void
    {
        foreach ($this->clients() as $client) {
            $this->emails[$client->id] = $client->booking_email ?? '';
        }
    }

    public function save(int $clientId): void
    {
        if (! auth()->user()->isAdmin()) {
            $this->dispatch('toast', message: 'No autorizado', type: 'error');
            return;
        }

        $this->validate([
            "emails.$clientId" => 'nullable|email|max:255',
        ]);

        $client = Client::where('tenant_id', auth()->user()->tenant_id)
            ->find($clientId);

        if (! $client) {
            $this->dispatch('toast', message: 'Negocio no encontrado', type: 'error');
            return;
        }

        $client->update(['booking_email' => trim($this->emails[$clientId] ?? '') ?: null]);

        $this->dispatch('toast', message: 'Email de notificaciones actualizado', type: 'success');
    }

    public function render()
    {
        return view('livewire.settings.notification-settings', [
            'clients' => $this->clients(),
        ]);
    }

    private function clients()
    {
        return Client::where('tenant_id', auth()->user()->tenant_id)
            ->where('active', true)
            ->orderBy('name')
            ->get();
    }
}
