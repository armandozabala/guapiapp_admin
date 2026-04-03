<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Component;

class ClientForm extends Component
{
    public ?int $clientId = null;
    public string $name = '';
    public string $phone_number_id = '';
    public string $wa_access_token = '';
    public string $google_calendar_id = '';

    protected array $rules = [
        'name' => 'required|string|max:255',
        'phone_number_id' => 'required|string|max:255|unique:clients,phone_number_id',
        'wa_access_token' => 'required|string',
        'google_calendar_id' => 'nullable|string|max:255',
    ];

    public function mount(?int $clientId = null): void
    {
        $this->clientId = $clientId;
        if ($clientId) {
            $client = Client::findOrFail($clientId);
            $this->name = $client->name;
            $this->phone_number_id = $client->phone_number_id;
            $this->wa_access_token = $client->wa_access_token;
            $this->google_calendar_id = $client->google_calendar_id ?? '';
            $this->rules['phone_number_id'] = "required|string|max:255|unique:clients,phone_number_id,{$clientId}";
        }
    }

    public function save(): void
    {
        $this->authorize('manage-clients');
        $validated = $this->validate();

        if ($this->clientId) {
            Client::findOrFail($this->clientId)->update($validated);
        } else {
            Client::create([
                ...$validated,
                'tenant_id' => auth()->user()->tenant_id,
            ]);
        }

        $this->dispatch('client-saved');
    }

    public function render()
    {
        return view('livewire.clients.client-form');
    }
}
