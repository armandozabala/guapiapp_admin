<?php

namespace App\Livewire\Services;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Service;
use Livewire\Component;

class ServiceList extends Component
{
    public Client $client;
    public ?int $filterBranchId = null;
    public bool $showForm = false;
    public bool $showConfirm = false;
    public ?int $confirmId = null;
    public string $name = '';
    public string $duration_minutes = '';
    public string $price = '';
    public ?int $editingId = null;
    public array $selectedStaffIds = [];
    public bool $saved = false;
    public string $savedMessage = '';

    // Staff modal
    public bool  $showStaffModal       = false;
    public ?int  $staffModalServiceId  = null;
    public array $staffModalIds        = [];

    protected array $rules = [
        'name'             => 'required|string|max:255',
        'duration_minutes' => 'required|integer|min:5|max:480',
        'price'            => 'nullable|numeric|min:0',
    ];

    public function mount(Client $client): void
    {
        $this->client = $client;
        // Default to main branch
        $main = $client->mainBranch;
        if ($main) {
            $this->filterBranchId = $main->id;
        }
    }

    public function openCreate(): void
    {
        $this->reset(['name', 'duration_minutes', 'price', 'editingId', 'selectedStaffIds']);
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        // If clicking edit on the same service, close it (toggle)
        if ($this->editingId === $id) {
            $this->reset(['name', 'duration_minutes', 'price', 'editingId', 'selectedStaffIds']);
            return;
        }
        $service = Service::where('client_id', $this->client->id)->findOrFail($id);
        $this->showForm          = false; // close create form if open
        $this->editingId         = $id;
        $this->name              = $service->name;
        $this->duration_minutes  = (string) $service->duration_minutes;
        $this->price             = $service->price !== null ? (string) $service->price : '';
        $this->selectedStaffIds  = $service->staffMembers()->pluck('staff_members.id')->map(fn($id) => (string) $id)->toArray();
    }

    public function save(): void
    {
        $this->authorize('manage-clients');
        $validated = $this->validate();

        if (isset($validated['price']) && $validated['price'] === '') {
            $validated['price'] = null;
        }

        $staffIds = array_map('intval', $this->selectedStaffIds);

        if ($this->editingId) {
            $service = Service::where('client_id', $this->client->id)->findOrFail($this->editingId);
            $service->update($validated);
            $service->staffMembers()->sync($staffIds);
        } else {
            $service = Service::create(array_merge($validated, [
                'client_id' => $this->client->id,
                'branch_id' => $this->filterBranchId,
            ]));
            $service->staffMembers()->sync($staffIds);
        }

        $wasEditing = (bool) $this->editingId;
        $this->reset(['name', 'duration_minutes', 'price', 'editingId', 'selectedStaffIds', 'showForm']);
        $this->savedMessage = $wasEditing ? 'Servicio actualizado' : 'Servicio creado';
        $this->saved = true;
    }

    public function toggleStaff(int $staffId): void
    {
        $id = (string) $staffId;
        if (in_array($id, $this->selectedStaffIds)) {
            $this->selectedStaffIds = array_values(array_filter($this->selectedStaffIds, fn($v) => $v !== $id));
        } else {
            $this->selectedStaffIds[] = $id;
        }
    }

    public function openStaffModal(int $serviceId): void
    {
        $service = Service::where('client_id', $this->client->id)->findOrFail($serviceId);
        $this->staffModalServiceId = $serviceId;
        $this->staffModalIds       = $service->staffMembers()
            ->pluck('staff_members.id')
            ->map(fn($id) => (string) $id)
            ->toArray();
        $this->showStaffModal = true;
    }

    public function saveStaffModal(): void
    {
        $this->authorize('manage-clients');
        if (! $this->staffModalServiceId) {
            return;
        }
        $service = Service::where('client_id', $this->client->id)->findOrFail($this->staffModalServiceId);
        $service->staffMembers()->sync(array_map('intval', $this->staffModalIds));
        $this->showStaffModal      = false;
        $this->staffModalServiceId = null;
        $this->staffModalIds       = [];
        $this->dispatch('toast', message: 'Profesionales actualizados', type: 'success');
    }

    public function closeStaffModal(): void
    {
        $this->showStaffModal      = false;
        $this->staffModalServiceId = null;
        $this->staffModalIds       = [];
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-clients');
        $service = Service::where('client_id', $this->client->id)->findOrFail($id);
        $service->update(['active' => ! $service->active]);
    }

    public function askDelete(int $id): void
    {
        Service::where('client_id', $this->client->id)->findOrFail($id);
        $this->confirmId = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-clients');
        if ($this->confirmId) {
            Service::where('client_id', $this->client->id)->findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId = null;
        }
    }

    public function render()
    {
        $query = Service::where('client_id', $this->client->id);
        if ($this->filterBranchId) {
            $query->where('branch_id', $this->filterBranchId);
        }

        $staffQuery = $this->filterBranchId
            ? \App\Models\StaffMember::where('branch_id', $this->filterBranchId)->where('active', true)
            : \App\Models\StaffMember::where('client_id', $this->client->id)->where('active', true);

        return view('livewire.services.service-list', [
            'services'     => $query->with('staffMembers')->orderBy('name')->get(),
            'branches'     => $this->client->activeBranches()->get(),
            'clientStaff'  => $staffQuery->orderBy('name')->get(),
        ]);
    }
}
