<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold">Negocios</h2>
        <button wire:click="openCreate"
            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            + Agregar negocio
        </button>
    </div>

    @if($showForm)
        <div class="mb-6 bg-gray-50 p-4 rounded-lg border">
            <livewire:clients.client-form
                :client-id="$editingId"
                :key="'form-'.($editingId ?? 'new')"
                x-on:client-saved.window="$wire.closeForm()"
            />
        </div>
    @endif

    <div class="space-y-3">
        @foreach($clients as $client)
            <div class="bg-white border rounded-lg p-4 flex items-center justify-between">
                <div>
                    <div class="font-medium">{{ $client->name }}</div>
                    <div class="text-sm text-gray-500">ID: {{ $client->phone_number_id }}</div>
                    <div class="text-xs mt-1">
                        <span class="{{ $client->active ? 'text-green-600' : 'text-gray-400' }}">
                            {{ $client->active ? '● Activo' : '⏸ Pausado' }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('portal.agenda', $client->portal_token) }}"
                       target="_blank"
                       class="text-sm px-3 py-1 border rounded hover:bg-gray-50 text-blue-600">
                        Ver portal
                    </a>
                    <button wire:click="openEdit({{ $client->id }})"
                        class="text-sm px-3 py-1 border rounded hover:bg-gray-50">
                        Editar
                    </button>
                    <button wire:click="toggleActive({{ $client->id }})"
                        class="text-sm px-3 py-1 border rounded hover:bg-gray-50">
                        {{ $client->active ? 'Pausar' : 'Activar' }}
                    </button>
                    <button wire:click="delete({{ $client->id }})"
                        wire:confirm="¿Eliminar este negocio?"
                        class="text-sm px-3 py-1 border border-red-200 text-red-600 rounded hover:bg-red-50">
                        Eliminar
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $clients->links() }}</div>
</div>
