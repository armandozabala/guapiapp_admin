<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold">Usuarios</h2>
        <button wire:click="openCreate"
            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            + Agregar usuario
        </button>
    </div>

    @if($showForm)
        <div class="mb-6 bg-gray-50 p-4 rounded-lg border">
            <h3 class="font-medium mb-4">{{ $editingId ? 'Editar usuario' : 'Nuevo agente' }}</h3>
            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nombre</label>
                        <input wire:model="name" type="text"
                            class="w-full border rounded-lg px-3 py-2">
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input wire:model="email" type="email"
                            class="w-full border rounded-lg px-3 py-2">
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Contraseña {{ $editingId ? '(dejar vacío para no cambiar)' : '' }}
                    </label>
                    <input wire:model="password" type="password"
                        class="w-full border rounded-lg px-3 py-2">
                    @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Negocios asignados</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($clients as $client)
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox"
                                    wire:model="selectedClients"
                                    value="{{ $client->id }}"
                                    class="rounded">
                                {{ $client->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg">Guardar</button>
                    <button type="button" wire:click="$set('showForm', false)"
                        class="border px-4 py-2 rounded-lg">Cancelar</button>
                </div>
            </form>
        </div>
    @endif

    <div class="space-y-3">
        @foreach($users as $user)
            <div class="bg-white border rounded-lg p-4 flex items-center justify-between">
                <div>
                    <div class="font-medium">{{ $user->name }}</div>
                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                    <div class="text-xs text-gray-400 mt-1">
                        Negocios: {{ $user->clients->pluck('name')->join(', ') ?: 'Ninguno asignado' }}
                    </div>
                </div>
                <div class="flex gap-2">
                    <button wire:click="openEdit({{ $user->id }})"
                        class="text-sm px-3 py-1 border rounded hover:bg-gray-50">Editar</button>
                    <button wire:click="toggleActive({{ $user->id }})"
                        class="text-sm px-3 py-1 border rounded hover:bg-gray-50">
                        {{ $user->active ? 'Desactivar' : 'Activar' }}
                    </button>
                    <button wire:click="delete({{ $user->id }})"
                        wire:confirm="¿Eliminar este usuario?"
                        class="text-sm px-3 py-1 border border-red-200 text-red-600 rounded hover:bg-red-50">
                        Eliminar
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
