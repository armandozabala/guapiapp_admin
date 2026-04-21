<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class TenantList extends Component
{
    use WithPagination;

    public bool $showCreate = false;
    public string $newOrgName = '';
    public string $newAdminName = '';
    public string $newAdminEmail = '';
    public ?string $createdPassword = null;

    public bool   $showEdit = false;
    public ?int   $editId   = null;
    public string $editName = '';
    public bool   $editActive = true;

    public bool $showConfirm = false;
    public ?int $confirmId   = null;

    // Modal gestión de admins
    public bool   $showAdmins      = false;
    public ?int   $adminsTenantId  = null;
    public string $adminsTenantName = '';
    public string $addAdminName    = '';
    public string $addAdminEmail   = '';
    public ?string $addedPassword  = null;

    // Confirm eliminar admin
    public bool $showConfirmRemoveAdmin = false;
    public ?int $removeAdminId          = null;

    public function openEdit(int $id): void
    {
        $tenant = Tenant::findOrFail($id);
        $this->editId     = $id;
        $this->editName   = $tenant->name;
        $this->editActive = (bool) $tenant->active;
        $this->showEdit   = true;
    }

    public function saveEdit(): void
    {
        $this->validate([
            'editName' => 'required|string|max:255',
        ], [
            'editName.required' => 'El nombre es requerido.',
        ]);

        Tenant::findOrFail($this->editId)->update([
            'name'   => $this->editName,
            'active' => $this->editActive,
        ]);

        $this->showEdit = false;
    }

    public function toggleActive(int $id): void
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->update(['active' => !$tenant->active]);
    }

    public function askDelete(int $id): void
    {
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function deleteTenant(): void
    {
        if ($this->confirmId) {
            Tenant::findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId   = null;
        }
    }

    public function openAdmins(int $tenantId): void
    {
        $tenant = Tenant::findOrFail($tenantId);
        $this->adminsTenantId   = $tenantId;
        $this->adminsTenantName = $tenant->name;
        $this->addAdminName     = '';
        $this->addAdminEmail    = '';
        $this->addedPassword    = null;
        $this->showAdmins       = true;
    }

    public function closeAdmins(): void
    {
        $this->showAdmins      = false;
        $this->adminsTenantId  = null;
        $this->addedPassword   = null;
        $this->reset(['addAdminName', 'addAdminEmail']);
    }

    public function addAdmin(): void
    {
        $this->validateOnly('addAdminName',  ['addAdminName'  => 'required|string|max:255']);
        $this->validateOnly('addAdminEmail', ['addAdminEmail' => 'required|email|unique:users,email']);

        $password = \Illuminate\Support\Str::random(12);

        User::create([
            'name'              => $this->addAdminName,
            'email'             => $this->addAdminEmail,
            'password'          => Hash::make($password),
            'role'              => 'admin',
            'tenant_id'         => $this->adminsTenantId,
            'active'            => true,
            'email_verified_at' => now(),
        ]);

        $this->addedPassword  = $password;
        $this->addAdminName   = '';
        $this->addAdminEmail  = '';
        $this->resetValidation();
    }

    public function askRemoveAdmin(int $userId): void
    {
        $this->removeAdminId          = $userId;
        $this->showConfirmRemoveAdmin = true;
    }

    public function cancelRemoveAdmin(): void
    {
        $this->showConfirmRemoveAdmin = false;
        $this->removeAdminId          = null;
    }

    public function removeAdmin(): void
    {
        if (!$this->removeAdminId) return;
        $adminsCount = User::where('tenant_id', $this->adminsTenantId)
            ->where('role', 'admin')->count();
        if ($adminsCount <= 1) {
            $this->dispatch('toast', message: 'La organización debe tener al menos un admin.', type: 'error');
            $this->cancelRemoveAdmin();
            return;
        }
        User::findOrFail($this->removeAdminId)->delete();
        $this->cancelRemoveAdmin();
    }

    public function openCreate(): void
    {
        $this->reset(['newOrgName', 'newAdminName', 'newAdminEmail', 'createdPassword']);
        $this->showCreate = true;
    }

    public function createTenant(): void
    {
        $this->validate([
            'newOrgName'    => 'required|string|max:255',
            'newAdminName'  => 'required|string|max:255',
            'newAdminEmail' => 'required|email|unique:users,email',
        ], [
            'newOrgName.required'    => 'El nombre de la organización es requerido.',
            'newAdminName.required'  => 'El nombre del administrador es requerido.',
            'newAdminEmail.required' => 'El correo es requerido.',
            'newAdminEmail.unique'   => 'Este correo ya está registrado.',
        ]);

        $password = \Illuminate\Support\Str::random(12);

        $tenant = Tenant::create(['name' => $this->newOrgName]);

        User::create([
            'name'              => $this->newAdminName,
            'email'             => $this->newAdminEmail,
            'password'          => Hash::make($password),
            'role'              => 'admin',
            'tenant_id'         => $tenant->id,
            'active'            => true,
            'email_verified_at' => now(),
        ]);

        $this->createdPassword = $password;
        $this->reset(['newOrgName', 'newAdminName', 'newAdminEmail']);
    }

    public function render()
    {
        $tenants = Tenant::withCount([
            'users as users_count' => fn ($q) => $q->whereIn('role', ['admin', 'recepcionista']),
            'clients as clients_count',
        ])->orderBy('name')->paginate(20);

        $tenantAdmins = $this->adminsTenantId
            ? User::where('tenant_id', $this->adminsTenantId)
                ->where('role', 'admin')
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'active'])
            : collect();

        return view('livewire.super-admin.tenant-list', compact('tenants', 'tenantAdmins'))
            ->layout('components.layouts.app');
    }
}
