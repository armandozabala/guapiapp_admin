<?php

namespace App\Livewire\Clients;

use App\Models\Branch;
use App\Models\Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
    public string $google_calendar_id = '';
    public string $color = '#6366f1';
    public $logo = null;
    public ?string $existingLogo = null;

    protected function rules(): array
    {
        return [
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email|max:255',
            'description'      => 'nullable|string|max:2000',
            'address'          => 'nullable|string|max:255',
            'google_calendar_id' => 'nullable|string|max:255',
            'logo'             => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'color'            => 'required|string|regex:/^#[0-9a-fA-F]{6}$/',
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
            $this->google_calendar_id = $client->google_calendar_id ?? '';
            $this->existingLogo       = $client->logo_path;
            $this->color              = $client->color ?? '#6366f1';
        }
    }

    public function removeLogo(): void
    {
        $this->authorize('manage-clients');
        if ($this->existingLogo) {
            Storage::disk('uploads')->delete($this->existingLogo);
            if ($this->clientId) {
                Client::where('id', $this->clientId)->update(['logo_path' => null]);
            }
            $this->existingLogo = null;
        }
        $this->logo = null;
    }

    public function save(): void
    {
        $this->authorize('manage-clients');
        $validated = $this->validate();

        $logoPath = $this->existingLogo;
        if ($this->logo) {
            $logoPath = $this->logo->store('logos', 'uploads');
        }

        $data = [
            'name'               => $validated['name'],
            'email'              => $validated['email'] ?? null,
            'description'        => $validated['description'] ?? null,
            'address'            => $validated['address'] ?? null,
            'google_calendar_id' => $validated['google_calendar_id'] ?? null,
            'color'              => $validated['color'],
            'logo_path'          => $logoPath,
        ];

        if ($this->clientId) {
            $client = Client::findOrFail($this->clientId);
            $client->update($data);

            // Keep main branch name in sync with the negocio name
            $client->branches()->where('is_main', true)->update(['name' => $validated['name']]);

            $message = 'Negocio actualizado correctamente';
        } else {
            $client = Client::create([
                ...$data,
                'tenant_id' => auth()->user()->tenant_id,
            ]);

            // Create the sede principal automatically
            Branch::create([
                'client_id'               => $client->id,
                'name'                    => $client->name,
                'address'                 => $client->address,
                'is_main'                 => true,
                'active'                  => true,
                'portal_token'            => (string) Str::uuid(),
                'booking_advance_minutes' => 60,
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
