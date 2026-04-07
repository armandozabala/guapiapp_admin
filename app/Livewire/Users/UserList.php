<?php

namespace App\Livewire\Users;

use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserList extends Component
{
    use WithFileUploads;

    public bool $showForm = false;
    public ?int $editingId = null;
    public bool $showConfirm = false;
    public ?int $confirmId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'agent';
    public array $selectedClients = [];
    public $avatar = null;
    public ?string $existingAvatar = null;

    protected function rules(): array
    {
        $allowedRoles = auth()->user()->isSuperAdmin() ? 'admin,agent,superadmin' : 'admin,agent';
        return [
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email' . ($this->editingId ? ",{$this->editingId}" : ''),
            'password'          => $this->editingId ? 'nullable|min:8' : 'required|min:8',
            'role'              => "required|in:{$allowedRoles}",
            'selectedClients'   => 'array',
            'selectedClients.*' => 'exists:clients,id',
            'avatar'            => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ];
    }

    public function openCreate(): void
    {
        $this->authorize('manage-users');
        $this->reset(['name', 'email', 'password', 'selectedClients', 'editingId', 'avatar', 'existingAvatar']);
        $this->role = 'agent';
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-users');
        $user = User::with('clients')->findOrFail($id);
        $this->editingId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role ?? 'agent';
        $this->selectedClients = $user->clients->pluck('id')->toArray();
        $this->existingAvatar = $user->avatar_path;
        $this->avatar = null;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('manage-users');
        $validated = $this->validate();

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $data = ['name' => $validated['name'], 'email' => $validated['email'], 'role' => $validated['role']];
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
                'role'              => $validated['role'],
                'tenant_id'         => auth()->user()->tenant_id,
                'email_verified_at' => now(),
            ]);
            if ($this->avatar) {
                $user->update([
                    'avatar_path' => $this->avatar->store('avatars', 'uploads'),
                ]);
            }
        }

        $user->clients()->sync($this->selectedClients);
        $this->reset(['name', 'email', 'password', 'selectedClients', 'editingId', 'showForm', 'avatar', 'existingAvatar']);
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-users');
        $user = User::findOrFail($id);
        $user->update(['active' => !$user->active]);
    }

    public function askDelete(int $id): void
    {
        $this->confirmId = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-users');
        if ($this->confirmId) {
            User::findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId = null;
        }
    }

    public function render()
    {
        $authUser = auth()->user();

        $usersQuery = User::with('clients')->orderBy('name');

        if ($authUser->isSuperAdmin()) {
            // Superadmin ve todos los usuarios de todos los tenants
        } else {
            // Admin ve solo usuarios de su tenant (sin superadmins)
            $usersQuery->whereIn('role', ['admin', 'agent'])
                       ->where('tenant_id', $authUser->tenant_id);
        }

        $clientsQuery = Client::where('active', true)->orderBy('name');
        if (!$authUser->isSuperAdmin()) {
            $clientsQuery->where('tenant_id', $authUser->tenant_id);
        }

        return view('livewire.users.user-list', [
            'users'   => $usersQuery->get(),
            'clients' => $clientsQuery->get(),
            'isSuperAdmin' => $authUser->isSuperAdmin(),
        ]);
    }
}
