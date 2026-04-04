<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Component;
use Livewire\WithFileUploads;

class ClientForm extends Component
{
    use WithFileUploads;

    public ?int $clientId = null;
    public string $name = '';
    public string $email = '';
    public string $description = '';
    public string $address = '';
    public string $phone_number_id = '';
    public string $wa_access_token = '';
    public string $google_calendar_id = '';
    public $logo = null;
    public ?string $existingLogo = null;

    protected function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email|max:255',
            'description'      => 'nullable|string|max:2000',
            'address'          => 'nullable|string|max:255',
            'phone_number_id'  => [
                'required', 'string', 'max:255',
                \Illuminate\Validation\Rule::unique('clients', 'phone_number_id')
                    ->where('tenant_id', auth()->user()->tenant_id)
                    ->ignore($this->clientId),
            ],
            'wa_access_token'  => 'required|string',
            'google_calendar_id' => 'nullable|string|max:255',
            'logo'             => 'nullable|image|max:2048',
        ];
    }

    public function mount(?int $clientId = null): void
    {
        $this->clientId = $clientId;
        if ($clientId) {
            $client = Client::findOrFail($clientId);
            $this->name               = $client->name;
            $this->email              = $client->email ?? '';
            $this->description        = $client->description ?? '';
            $this->address            = $client->address ?? '';
            $this->phone_number_id    = $client->phone_number_id;
            $this->wa_access_token    = $client->wa_access_token;
            $this->google_calendar_id = $client->google_calendar_id ?? '';
            $this->existingLogo       = $client->logo_path;
        }
    }

    public function save(): void
    {
        $this->authorize('manage-clients');
        $validated = $this->validate();

        $logoPath = $this->existingLogo;
        if ($this->logo) {
            $logoPath = $this->logo->store('logos', 'public');
        }

        $data = [
            'name'               => $validated['name'],
            'email'              => $validated['email'] ?? null,
            'description'        => $validated['description'] ?? null,
            'address'            => $validated['address'] ?? null,
            'phone_number_id'    => $validated['phone_number_id'],
            'wa_access_token'    => $validated['wa_access_token'],
            'google_calendar_id' => $validated['google_calendar_id'] ?? null,
            'logo_path'          => $logoPath,
        ];

        if ($this->clientId) {
            Client::findOrFail($this->clientId)->update($data);
            $message = 'Negocio actualizado correctamente';
        } else {
            Client::create([
                ...$data,
                'tenant_id' => auth()->user()->tenant_id,
            ]);
            $message = 'Negocio creado correctamente';
        }

        $this->dispatch('client-saved', message: $message);
    }

    public function render()
    {
        return view('livewire.clients.client-form');
    }
}
