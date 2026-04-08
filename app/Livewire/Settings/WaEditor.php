<?php

namespace App\Livewire\Settings;

use App\Models\Client;
use Livewire\Component;

class WaEditor extends Component
{
    public ?int $editingId = null;

    public string $phone_number_id  = '';
    public string $wa_access_token  = '';
    public string $booking_email    = '';

    protected function rules(): array
    {
        return [
            'phone_number_id' => 'required|string|max:50',
            'wa_access_token' => 'required|string|max:1000',
            'booking_email'   => 'nullable|email|max:255',
        ];
    }

    public function openEdit(int $id): void
    {
        $client = Client::where('tenant_id', auth()->user()->tenant_id)->findOrFail($id);

        $this->editingId       = $id;
        $this->phone_number_id = $client->phone_number_id ?? '';
        $this->wa_access_token = $client->wa_access_token ?? '';
        $this->booking_email   = $client->booking_email   ?? '';
        $this->resetValidation();
    }

    public function cancel(): void
    {
        $this->editingId = null;
        $this->reset(['phone_number_id', 'wa_access_token', 'booking_email']);
    }

    public function disconnect(int $id): void
    {
        $client = Client::where('tenant_id', auth()->user()->tenant_id)->findOrFail($id);

        $client->update([
            'phone_number_id' => null,
            'wa_access_token' => null,
        ]);

        if ($this->editingId === $id) {
            $this->cancel();
        }

        $this->dispatch('toast', message: 'WhatsApp desconectado', type: 'warning');
    }

    public function save(): void
    {
        $this->validate();

        $client = Client::where('tenant_id', auth()->user()->tenant_id)->findOrFail($this->editingId);

        $client->update([
            'phone_number_id' => trim($this->phone_number_id),
            'wa_access_token' => trim($this->wa_access_token),
            'booking_email'   => $this->booking_email ?: null,
        ]);

        $this->cancel();
        $this->dispatch('toast', message: 'Configuración guardada', type: 'success');
    }

    public function render()
    {
        $clients = Client::where('tenant_id', auth()->user()->tenant_id)
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.settings.wa-editor', compact('clients'));
    }
}
