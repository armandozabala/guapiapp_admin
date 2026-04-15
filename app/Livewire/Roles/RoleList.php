<?php

namespace App\Livewire\Roles;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Support\Str;
use Livewire\Component;

class RoleList extends Component
{
    public bool $showForm  = false;
    public ?int $editingId = null;
    public bool $showConfirm = false;
    public ?int $confirmId   = null;

    public string $name          = '';
    public array  $selectedPerms = [];

    protected function rules(): array
    {
        return [
            'name'            => 'required|string|max:80',
            'selectedPerms'   => 'array',
            'selectedPerms.*' => 'string|exists:permissions,key',
        ];
    }

    public function openCreate(): void
    {
        $this->authorize('manage-users');
        $this->reset(['name', 'selectedPerms', 'editingId']);
        $this->showForm = true;
    }

    private function authorizeRoleAccess(Role $role): void
    {
        if (!$role->is_system && $role->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-users');
        $role = Role::findOrFail($id);
        $this->authorizeRoleAccess($role);
        $this->editingId     = $id;
        $this->name          = $role->name;
        $this->selectedPerms = $role->default_permissions ?? [];
        $this->showForm      = true;
    }

    public function save(): void
    {
        $this->authorize('manage-users');
        $this->validate();

        $tenantId = auth()->user()->tenant_id;

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);
            $this->authorizeRoleAccess($role);
            $data = ['default_permissions' => $this->selectedPerms];
            if (!$role->is_system) {
                $data['name'] = $this->name;
                $data['slug'] = Str::slug($this->name);
            }
            $role->update($data);
        } else {
            Role::create([
                'tenant_id'           => $tenantId,
                'name'                => $this->name,
                'slug'                => Str::slug($this->name),
                'is_system'           => false,
                'default_permissions' => $this->selectedPerms,
            ]);
        }

        $this->reset(['name', 'selectedPerms', 'editingId', 'showForm']);
    }

    public function askDelete(int $id): void
    {
        $this->authorize('manage-users');
        $role = Role::findOrFail($id);
        $this->authorizeRoleAccess($role);
        if ($role->is_system) return;
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-users');
        if ($this->confirmId) {
            $role = Role::findOrFail($this->confirmId);
            $this->authorizeRoleAccess($role);
            if (!$role->is_system) {
                $role->delete();
            }
        }
        $this->showConfirm = false;
        $this->confirmId   = null;
    }

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;
        $roles    = Role::forTenant($tenantId);
        $allPerms = Permission::all()->groupBy('group');

        return view('livewire.roles.role-list', [
            'roles'    => $roles,
            'allPerms' => $allPerms,
        ]);
    }
}
