<?php

namespace App\Livewire\Users;

use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UserList extends Component
{
    public bool $showForm = false;
    public ?int $editingId = null;
    public bool $showConfirm = false;
    public ?int $confirmId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'agent';
    public array $selectedClients = [];

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email' . ($this->editingId ? ",{$this->editingId}" : ''),
            'password' => $this->editingId ? 'nullable|min:8' : 'required|min:8',
            'role' => 'required|in:admin,agent',
            'selectedClients' => 'array',
            'selectedClients.*' => 'exists:clients,id',
        ];
    }

    public function openCreate(): void
    {
        $this->authorize('manage-users');
        $this->reset(['name', 'email', 'password', 'selectedClients', 'editingId']);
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
            $user->update($data);
        } else {
            $user = User::create([
                'name'      => $validated['name'],
                'email'     => $validated['email'],
                'password'  => Hash::make($validated['password']),
                'role'      => $validated['role'],
                'tenant_id' => auth()->user()->tenant_id,
            ]);
        }

        $user->clients()->sync($this->selectedClients);
        $this->reset(['name', 'email', 'password', 'selectedClients', 'editingId', 'showForm']);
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
        return view('livewire.users.user-list', [
            'users' => User::whereIn('role', ['admin', 'agent'])->with('clients')->orderBy('name')->get(),
            'clients' => Client::where('active', true)->orderBy('name')->get(),
        ]);
    }
}
