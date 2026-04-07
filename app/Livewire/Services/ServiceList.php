<?php

namespace App\Livewire\Services;

use App\Models\Client;
use App\Models\Service;
use Livewire\Component;

class ServiceList extends Component
{
    public Client $client;
    public bool $showForm = false;
    public bool $showConfirm = false;
    public ?int $confirmId = null;
    public string $name = '';
    public string $duration_minutes = '';
    public string $price = '';
    public ?int $editingId = null;
    public bool $saved = false;
    public string $savedMessage = '';

    protected array $rules = [
        'name'             => 'required|string|max:255',
        'duration_minutes' => 'required|integer|min:5|max:480',
        'price'            => 'nullable|numeric|min:0',
    ];

    public function openCreate(): void
    {
        $this->reset(['name', 'duration_minutes', 'price', 'editingId']);
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $service = $this->client->services()->findOrFail($id);
        $this->editingId = $id;
        $this->name = $service->name;
        $this->duration_minutes = (string) $service->duration_minutes;
        $this->price = $service->price !== null ? (string) $service->price : '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('manage-clients');
        $validated = $this->validate();

        if (isset($validated['price']) && $validated['price'] === '') {
            $validated['price'] = null;
        }

        if ($this->editingId) {
            $this->client->services()->findOrFail($this->editingId)->update($validated);
        } else {
            $this->client->services()->create($validated);
        }

        $wasEditing = (bool) $this->editingId;
        $this->reset(['name', 'duration_minutes', 'price', 'editingId', 'showForm']);

        $this->savedMessage = $wasEditing ? 'Servicio actualizado' : 'Servicio creado';
        $this->saved = true;
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-clients');
        $service = $this->client->services()->findOrFail($id);
        $service->update(['active' => ! $service->active]);
    }

    public function askDelete(int $id): void
    {
        $this->client->services()->findOrFail($id); // verifica pertenencia antes de confirmar
        $this->confirmId = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-clients');
        if ($this->confirmId) {
            $this->client->services()->findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId = null;
        }
    }

    public function render()
    {
        return view('livewire.services.service-list', [
            'services' => $this->client->services()->orderBy('name')->get(),
        ]);
    }
}
