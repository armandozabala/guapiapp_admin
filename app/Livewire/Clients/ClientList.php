<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Component;
use Livewire\WithPagination;

class ClientList extends Component
{
    use WithPagination;

    public bool $showForm = false;
    public ?int $editingId = null;

    public function openCreate(): void
    {
        $this->authorize('manage-clients');
        $this->editingId = null;
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-clients');
        $this->editingId = $id;
        $this->showForm = true;
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-clients');
        $client = Client::findOrFail($id);
        $client->update(['active' => !$client->active]);
    }

    public function delete(int $id): void
    {
        $this->authorize('manage-clients');
        Client::findOrFail($id)->delete();
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
    }

    public function render()
    {
        return view('livewire.clients.client-list', [
            'clients' => Client::orderBy('name')->paginate(15),
        ]);
    }
}
