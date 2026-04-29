<?php

namespace App\Livewire\Services;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\StaffMember;
use Livewire\Attributes\Url;
use Livewire\Component;

class ServiceCategoryList extends Component
{
    #[Url(as: 'negocio', except: null)]
    public ?int $filterClientId  = null;
    #[Url(as: 'sucursal', except: null)]
    public ?int $filterBranchId = null;

    // Category form
    public bool   $showCategoryForm   = false;
    public ?int   $editingCategoryId  = null;
    public string $categoryName       = '';
    public string $categoryEmoji      = '';
    public string $categoryColor      = '#6366f1';
    public ?int   $categoryClientId   = null;

    // Service form
    public bool   $showServiceForm    = false;
    public ?int   $editingServiceId   = null;
    public string $serviceName        = '';
    public string $serviceDuration    = '';
    public string $servicePrice       = '';
    public ?int   $serviceClientId    = null;
    public ?int   $serviceBranchId    = null;
    public ?int   $serviceCategoryId  = null;
    // Note: staff-service assignment is managed exclusively from the Professional's profile
    // to avoid duplication. Services here are read-only regarding staff assignment.

    // Accordion open state
    public array $openCategories = [];

    // Delete confirm
    public bool   $showConfirm  = false;
    public ?int   $confirmId    = null;
    public string $confirmType  = ''; // 'category' | 'service'

    // Staff modal
    public bool  $showStaffModal      = false;
    public ?int  $staffModalServiceId = null;
    public ?int  $staffModalClientId  = null; // client del servicio (independiente del filtro)
    public array $staffModalIds       = [];

    protected function categoryRules(): array
    {
        return [
            'categoryName'     => 'required|string|max:100',
            'categoryEmoji'    => 'nullable|string|max:10',
            'categoryColor'    => 'required|string|size:7',
            'categoryClientId' => 'required|exists:clients,id',
        ];
    }

    protected function serviceRules(): array
    {
        return [
            'serviceName'        => 'required|string|max:255',
            'serviceDuration'    => 'required|integer|min:5|max:480',
            'servicePrice'       => 'nullable|numeric|min:0',
            'serviceClientId'    => 'required|exists:clients,id',
            'serviceBranchId'    => 'nullable|exists:branches,id',
            'serviceCategoryId'  => 'nullable|exists:service_categories,id',
        ];
    }

    public function toggleCategory(int $id): void
    {
        if (in_array($id, $this->openCategories)) {
            $this->openCategories = array_values(array_filter($this->openCategories, fn($v) => $v !== $id));
        } else {
            $this->openCategories[] = $id;
        }
    }

    // ── Category CRUD ──────────────────────────────────────

    public function updatedFilterClientId(): void
    {
        $this->filterBranchId  = null;
        $this->serviceClientId = $this->filterClientId;
        $this->serviceBranchId = null;
    }

    public function openStaffModal(int $serviceId): void
    {
        // Buscar el servicio sin filtro de client_id (funciona con "Todos los negocios")
        $service = Service::findOrFail($serviceId);
        $this->staffModalServiceId = $serviceId;
        $this->staffModalClientId  = $service->client_id;
        $this->staffModalIds       = $service->staffMembers()
            ->pluck('staff_members.id')
            ->map(fn($id) => (string) $id)
            ->toArray();
        $this->showStaffModal = true;
    }

    public function saveStaffModal(): void
    {
        $this->authorize('manage-services');
        if (! $this->staffModalServiceId) return;
        $service = Service::findOrFail($this->staffModalServiceId);
        $service->staffMembers()->sync(array_map('intval', $this->staffModalIds));
        $this->showStaffModal      = false;
        $this->staffModalServiceId = null;
        $this->staffModalClientId  = null;
        $this->staffModalIds       = [];
        $this->dispatch('toast', message: 'Profesionales actualizados', type: 'success');
    }

    public function closeStaffModal(): void
    {
        $this->showStaffModal      = false;
        $this->staffModalServiceId = null;
        $this->staffModalClientId  = null;
        $this->staffModalIds       = [];
    }

    public function openCreateCategory(): void
    {
        $this->authorize('manage-services');
        $this->reset(['categoryName', 'categoryEmoji', 'editingCategoryId']);
        $this->categoryColor    = '#6366f1';
        $this->categoryClientId = $this->filterClientId;
        $this->showCategoryForm = true;
    }

    public function openEditCategory(int $id): void
    {
        $this->authorize('manage-services');
        $cat = ServiceCategory::findOrFail($id);
        $allowed = $this->allowedClientIds();
        if (!empty($allowed)) {
            abort_unless(in_array($cat->client_id, $allowed), 403);
        }
        $this->editingCategoryId = $id;
        $this->categoryName      = $cat->name;
        $this->categoryEmoji     = $cat->emoji ?? '';
        $this->categoryColor     = $cat->color ?? '#6366f1';
        $this->categoryClientId  = $cat->client_id;
        $this->showCategoryForm  = true;
    }

    public function saveCategory(): void
    {
        $this->authorize('manage-services');
        $this->validate($this->categoryRules());

        $data = [
            'name'      => $this->categoryName,
            'emoji'     => $this->categoryEmoji ?: null,
            'color'     => $this->categoryColor,
            'client_id' => $this->categoryClientId,
        ];

        if ($this->editingCategoryId) {
            ServiceCategory::findOrFail($this->editingCategoryId)->update($data);
        } else {
            $cat = ServiceCategory::create($data);
            $this->openCategories[] = $cat->id;
        }

        $this->reset(['categoryName', 'categoryEmoji', 'editingCategoryId', 'showCategoryForm']);
        $this->dispatch('toast', message: 'Categoría guardada', type: 'success');
    }

    // ── Service CRUD ───────────────────────────────────────

    public function openCreateService(?int $categoryId = null): void
    {
        $this->authorize('manage-services');
        $this->reset(['serviceName', 'serviceDuration', 'servicePrice', 'editingServiceId']);
        $this->serviceCategoryId = $categoryId;
        $this->serviceClientId   = $this->filterClientId
            ?? ServiceCategory::find($categoryId)?->client_id;
        // Pre-fill branch from active filter so the service is created for the right sede
        $this->serviceBranchId = $this->filterBranchId;
        $this->showServiceForm  = true;
    }

    public function openEditService(int $id): void
    {
        $this->authorize('manage-services');
        $service = Service::findOrFail($id);
        $allowed = $this->allowedClientIds();
        if (!empty($allowed)) {
            abort_unless(in_array($service->client_id, $allowed), 403);
        }
        $this->editingServiceId  = $id;
        $this->serviceName       = $service->name;
        $this->serviceDuration   = (string) $service->duration_minutes;
        $this->servicePrice      = $service->price !== null ? (string) $service->price : '';
        $this->serviceClientId   = $service->client_id;
        $this->serviceBranchId   = $service->branch_id;
        $this->serviceCategoryId = $service->service_category_id;
        $this->showServiceForm   = true;
    }

    public function saveService(): void
    {
        $this->authorize('manage-services');
        $this->validate($this->serviceRules());

        $price = $this->servicePrice !== '' ? $this->servicePrice : null;
        $msg   = $this->editingServiceId ? 'Servicio actualizado' : 'Servicio creado';

        $data = [
            'name'                => $this->serviceName,
            'duration_minutes'    => (int) $this->serviceDuration,
            'price'               => $price,
            'client_id'           => $this->serviceClientId,
            'branch_id'           => $this->serviceBranchId,
            'service_category_id' => $this->serviceCategoryId,
        ];

        if ($this->editingServiceId) {
            $service = Service::findOrFail($this->editingServiceId);
            $service->update($data);
            // Staff assignment is managed from the Professional's profile only
        } else {
            Service::create($data);
        }

        $this->reset(['serviceName', 'serviceDuration', 'servicePrice', 'serviceBranchId',
                       'serviceClientId', 'serviceCategoryId',
                       'editingServiceId', 'showServiceForm']);
        $this->dispatch('toast', message: $msg, type: 'success');
    }

    // ── Delete ─────────────────────────────────────────────

    public function askDeleteCategory(int $id): void
    {
        $this->authorize('manage-services');
        $this->confirmId   = $id;
        $this->confirmType = 'category';
        $this->showConfirm = true;
    }

    public function askDeleteService(int $id): void
    {
        $this->authorize('manage-services');
        $this->confirmId   = $id;
        $this->confirmType = 'service';
        $this->showConfirm = true;
    }

    public function confirmDelete(): void
    {
        $this->authorize('manage-services');
        if ($this->confirmType === 'category') {
            ServiceCategory::findOrFail($this->confirmId)->delete();
        } else {
            Service::findOrFail($this->confirmId)->delete();
        }
        $this->showConfirm = false;
        $this->confirmId   = null;
        $this->confirmType = '';
    }

    // ── Computed properties ────────────────────────────────

    public function getClientBranchesProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->serviceClientId) return new \Illuminate\Database\Eloquent\Collection();
        return Branch::where('client_id', $this->serviceClientId)->where('active', true)
            ->orderByDesc('is_main')->orderBy('name')->get();
    }

    public function getFilterBranchesProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->filterClientId) return new \Illuminate\Database\Eloquent\Collection();
        return Branch::where('client_id', $this->filterClientId)->where('active', true)
            ->orderByDesc('is_main')->orderBy('name')->get();
    }

    public function getClientStaffProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->serviceClientId) return collect();
        return StaffMember::where('client_id', $this->serviceClientId)->where('active', true)->orderBy('name')->get();
    }

    public function getClientCategoriesProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->serviceClientId) return collect();
        return ServiceCategory::where('client_id', $this->serviceClientId)
            ->where('active', true)->orderBy('order')->orderBy('name')->get();
    }

    private function allowedClientIds(): array
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) return [];
        return Client::where('tenant_id', $user->tenant_id)->pluck('id')->toArray();
    }

    public function render()
    {
        $user     = auth()->user();
        $tenantId = $user->tenant_id;

        $clients = Client::when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->where('active', true)->orderBy('name')->get();

        $clientScope = $this->filterClientId
            ? [$this->filterClientId]
            : ($tenantId ? $clients->pluck('id')->toArray() : null);

        $categories = ServiceCategory::with(['client',
            'services' => function ($q) use ($clientScope) {
                $q->with(['staffMembers', 'branch'])
                  ->when($clientScope !== null, fn($q) => $q->whereIn('client_id', $clientScope))
                  ->when($this->filterBranchId, function ($q) {
                      $q->where(function ($inner) {
                          $inner->whereNull('branch_id')
                                ->orWhere('branch_id', $this->filterBranchId);
                      });
                  })
                  ->orderBy('name');
            },
        ])
            ->when($clientScope !== null, fn($q) => $q->whereIn('client_id', $clientScope))
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        $uncategorized = Service::with(['staffMembers', 'branch'])
            ->whereNull('service_category_id')
            ->when($clientScope !== null, fn($q) => $q->whereIn('client_id', $clientScope))
            ->when($this->filterBranchId, function ($q) {
                $q->where(function ($inner) {
                    $inner->whereNull('branch_id')
                          ->orWhere('branch_id', $this->filterBranchId);
                });
            })
            ->orderBy('name')
            ->get();

        // Para el modal: usar el client_id del servicio seleccionado si no hay filtro activo
        $staffClientId = $this->staffModalClientId ?? $this->filterClientId;
        $clientStaff = $staffClientId
            ? \App\Models\StaffMember::where('client_id', $staffClientId)
                ->when($this->filterBranchId && ! $this->staffModalClientId, fn($q) => $q->where('branch_id', $this->filterBranchId))
                ->where('active', true)->orderBy('name')->get()
            : collect();

        return view('livewire.services.service-category-list', [
            'categories'     => $categories,
            'uncategorized'  => $uncategorized,
            'clients'        => $clients,
            'filterBranches' => $this->filterBranches,
            'clientStaff'    => $clientStaff,
        ]);
    }
}
