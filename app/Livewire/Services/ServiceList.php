<?php

namespace App\Livewire\Services;

use App\Models\Client;
use App\Models\Service;
use Livewire\Component;

class ServiceList extends Component
{
    public Client $client;
    public bool $showForm = false;
    public string $name = '';
    public string $duration_minutes = '';
    public ?int $editingId = null;

    protected array $rules = [
        'name' => 'required|string|max:255',
        'duration_minutes' => 'required|integer|min:5|max:480',
    ];

    public function openCreate(): void
    {
        $this->reset(['name', 'duration_minutes', 'editingId']);
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $service = Service::findOrFail($id);
        $this->editingId = $id;
        $this->name = $service->name;
        $this->duration_minutes = (string) $service->duration_minutes;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('manage-clients');
        $validated = $this->validate();

        if ($this->editingId) {
            Service::findOrFail($this->editingId)->update($validated);
        } else {
            $this->client->services()->create($validated);
        }

        $this->reset(['name', 'duration_minutes', 'editingId', 'showForm']);
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-clients');
        $service = Service::findOrFail($id);
        $service->update(['active' => !$service->active]);
    }

    public function delete(int $id): void
    {
        $this->authorize('manage-clients');
        Service::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.services.service-list', [
            'services' => $this->client->services()->orderBy('name')->get(),
        ]);
    }
}
