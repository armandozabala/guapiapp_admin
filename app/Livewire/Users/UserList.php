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
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public array $selectedClients = [];

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email' . ($this->editingId ? ",{$this->editingId}" : ''),
            'password' => $this->editingId ? 'nullable|min:8' : 'required|min:8',
            'selectedClients' => 'array',
            'selectedClients.*' => 'exists:clients,id',
        ];
    }

    public function openCreate(): void
    {
        $this->authorize('manage-users');
        $this->reset(['name', 'email', 'password', 'selectedClients', 'editingId']);
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-users');
        $user = User::with('clients')->findOrFail($id);
        $this->editingId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->selectedClients = $user->clients->pluck('id')->toArray();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('manage-users');
        $validated = $this->validate();

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $data = ['name' => $validated['name'], 'email' => $validated['email']];
            if (!empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }
            $user->update($data);
        } else {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'agent',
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

    public function delete(int $id): void
    {
        $this->authorize('manage-users');
        User::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.users.user-list', [
            'users' => User::where('role', 'agent')->with('clients')->orderBy('name')->get(),
            'clients' => Client::where('active', true)->orderBy('name')->get(),
        ]);
    }
}
