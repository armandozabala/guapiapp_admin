<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Client;
use App\Models\Tenant;
use Livewire\Component;
use Livewire\WithPagination;

class ClientsOverview extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $filterTenantId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterTenantId(): void
    {
        $this->resetPage();
    }

    public function toggleActive(int $id): void
    {
        $client = Client::withoutGlobalScopes()->findOrFail($id);
        $client->update(['active' => !$client->active]);
    }

    public function render()
    {
        $tenants = Tenant::orderBy('name')->get();

        $query = Client::withoutGlobalScopes()
            ->with('tenant')
            ->withCount('services')
            ->orderBy('name');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->filterTenantId) {
            $query->where('tenant_id', $this->filterTenantId);
        }

        $clients = $query->paginate(20);

        return view('livewire.super-admin.clients-overview', [
            'clients' => $clients,
            'tenants' => $tenants,
        ])->layout('components.layouts.app');
    }
}
