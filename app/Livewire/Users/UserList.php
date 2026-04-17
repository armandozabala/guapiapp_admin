<?php

namespace App\Livewire\Users;

use App\Models\Client;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\Models\UserScopeAssignment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserList extends Component
{
    use WithFileUploads;

    public bool $showForm    = false;
    public ?int $editingId   = null;
    public bool $showConfirm = false;
    public ?int $confirmId   = null;

    // User fields
    public string $name     = '';
    public string $email    = '';
    public string $password = '';
    public ?int   $roleId   = null;
    public $avatar          = null;
    public ?string $existingAvatar = null;

    // Scope assignments
    public array $scopeClientIds = [];
    public array $scopeBranchIds = [];

    // Permission overrides: ['permission_key' => bool]
    public array $permissionOverrides = [];

    protected function rules(): array
    {
        $tenantId = auth()->user()->tenant_id;
        $roleIds  = Role::forTenant($tenantId)->pluck('id')->implode(',');

        return [
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email' . ($this->editingId ? ",{$this->editingId}" : ''),
            'password'              => $this->editingId ? 'nullable|min:8' : 'required|min:8',
            'roleId'                => "required|in:{$roleIds}",
            'scopeClientIds'        => 'array',
            'scopeClientIds.*'      => 'exists:clients,id',
            'scopeBranchIds'        => 'array',
            'scopeBranchIds.*'      => 'exists:branches,id',
            'permissionOverrides'   => 'array',
            'avatar'                => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ];
    }

    public function openCreate(): void
    {
        $this->authorize('manage-users');
        $this->reset(['name', 'email', 'password', 'roleId', 'scopeClientIds', 'scopeBranchIds',
                       'permissionOverrides', 'editingId', 'avatar', 'existingAvatar']);
        $this->roleId = Role::where('slug', 'recepcionista')->whereNull('tenant_id')->value('id');
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-users');
        $user = User::with(['assignedRole', 'scopeAssignments', 'permissionOverrides'])->findOrFail($id);

        $this->editingId      = $id;
        $this->name           = $user->name;
        $this->email          = $user->email;
        $this->roleId         = $user->role_id;
        $this->existingAvatar = $user->avatar_path;
        $this->avatar         = null;

        $this->scopeClientIds = $user->scopeAssignments->whereNotNull('client_id')->pluck('client_id')->toArray();
        $this->scopeBranchIds = $user->scopeAssignments->whereNotNull('branch_id')->pluck('branch_id')->toArray();

        $this->permissionOverrides = $user->permissionOverrides
            ->pluck('granted', 'permission_key')
            ->map(fn($v) => (bool) $v)
            ->toArray();

        $this->showForm = true;
    }

    public function removeAvatar(): void
    {
        $this->authorize('manage-users');
        if ($this->existingAvatar) {
            Storage::disk('uploads')->delete($this->existingAvatar);
            if ($this->editingId) {
                User::where('id', $this->editingId)->update(['avatar_path' => null]);
            }
            $this->existingAvatar = null;
        }
        $this->avatar = null;
    }

    public function save(): void
    {
        $this->authorize('manage-users');
        $validated = $this->validate();

        $role = Role::findOrFail($this->roleId);

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $data = [
                'name'    => $validated['name'],
                'email'   => $validated['email'],
                'role'    => $role->slug,
                'role_id' => $role->id,
            ];
            if (!empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }
            if ($this->avatar) {
                if ($user->avatar_path) {
                    Storage::disk('uploads')->delete($user->avatar_path);
                }
                $data['avatar_path'] = $this->avatar->store('avatars', 'uploads');
            }
            $user->update($data);
        } else {
            $user = User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'password'          => Hash::make($validated['password']),
                'role'              => $role->slug,
                'role_id'           => $role->id,
                'tenant_id'         => auth()->user()->tenant_id,
                'email_verified_at' => now(),
            ]);
            if ($this->avatar) {
                $user->update(['avatar_path' => $this->avatar->store('avatars', 'uploads')]);
            }
        }

        // Sync scope assignments
        $user->scopeAssignments()->delete();
        foreach ($this->scopeClientIds as $clientId) {
            $user->scopeAssignments()->create(['client_id' => $clientId]);
        }
        foreach ($this->scopeBranchIds as $branchId) {
            $user->scopeAssignments()->create(['branch_id' => $branchId]);
        }

        // Sync permission overrides (only save where override differs from role default)
        $user->permissionOverrides()->delete();
        foreach ($this->permissionOverrides as $key => $granted) {
            $roleDefault = in_array($key, $role->default_permissions ?? []);
            if ((bool) $granted !== $roleDefault) {
                $user->permissionOverrides()->create([
                    'permission_key' => $key,
                    'granted'        => $granted,
                ]);
            }
        }

        $this->reset(['name', 'email', 'password', 'roleId', 'scopeClientIds', 'scopeBranchIds',
                       'permissionOverrides', 'editingId', 'showForm', 'avatar', 'existingAvatar']);
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-users');
        $user = User::findOrFail($id);
        $user->update(['active' => !$user->active]);
    }

    public function askDelete(int $id): void
    {
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-users');
        if ($this->confirmId) {
            User::findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId   = null;
        }
    }

    public function render()
    {
        $authUser = auth()->user();

        $usersQuery = User::with([
            'assignedRole',
            'scopeAssignments.client',
            'scopeAssignments.branch',
        ])->orderBy('name');

        if (!$authUser->isSuperAdmin()) {
            $usersQuery->where('tenant_id', $authUser->tenant_id)
                       ->whereNotNull('role_id');
        }

        $clientsQuery = Client::where('active', true)->orderBy('name');
        if (!$authUser->isSuperAdmin()) {
            $clientsQuery->where('tenant_id', $authUser->tenant_id);
        }
        $clients = $clientsQuery->with('branches')->get();

        $roles = $authUser->isSuperAdmin()
            ? Role::orderBy('name')->get()
            : Role::forTenant($authUser->tenant_id);

        $allPermissions = Permission::all()->groupBy('group');

        $currentRole = $this->roleId ? Role::find($this->roleId) : null;

        return view('livewire.users.user-list', [
            'users'          => $usersQuery->get(),
            'clients'        => $clients,
            'roles'          => $roles,
            'allPermissions' => $allPermissions,
            'currentRole'    => $currentRole,
            'isSuperAdmin'   => $authUser->isSuperAdmin(),
        ]);
    }
}
