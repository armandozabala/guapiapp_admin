<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ClientList extends Component
{
    use WithPagination;

    public bool   $showForm       = false;
    public ?int   $editingId      = null;
    public bool   $showConfirm    = false;
    public ?int   $confirmId      = null;
    public string $activeModalTab = 'info'; // 'info' | 'branches'

    public function openCreate(): void
    {
        $this->authorize('manage-clients');
        $this->editingId      = null;
        $this->activeModalTab = 'info';
        $this->showForm       = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-clients');
        $this->editingId      = $id;
        $this->activeModalTab = 'info';
        $this->showForm       = true;
    }

    public function setModalTab(string $tab): void
    {
        $this->activeModalTab = $tab;
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-clients');
        $client = Client::findOrFail($id);
        $client->update(['active' => !$client->active]);
    }

    public function askDelete(int $id): void
    {
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-clients');
        if ($this->confirmId) {
            Client::findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId   = null;
        }
    }

    #[On('client-saved')]
    public function onClientSaved(string $message = ''): void
    {
        $this->closeForm();
        if ($message) {
            $this->dispatch('toast', message: $message);
        }
    }

    #[On('client-cancelled')]
    public function onClientCancelled(): void
    {
        $this->closeForm();
    }

    public function closeForm(): void
    {
        $this->showForm       = false;
        $this->editingId      = null;
        $this->activeModalTab = 'info';
    }

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;

        $clients = Client::when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.clients.client-list', ['clients' => $clients]);
    }
}
