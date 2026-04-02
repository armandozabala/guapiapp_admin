<div>
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-medium">Servicios de {{ $client->name }}</h3>
        <button wire:click="openCreate"
            class="text-sm bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
            + Agregar servicio
        </button>
    </div>

    @if($showForm)
        <form wire:submit="save" class="bg-gray-50 p-3 rounded-lg border mb-4 space-y-3">
            <div class="flex gap-3">
                <div class="flex-1">
                    <input wire:model="name" type="text" placeholder="Nombre del servicio"
                        class="w-full border rounded px-3 py-2 text-sm">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div class="w-32">
                    <input wire:model="duration_minutes" type="number" placeholder="Min" min="5" max="480"
                        class="w-full border rounded px-3 py-2 text-sm">
                    @error('duration_minutes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded text-sm">
                    Guardar
                </button>
                <button type="button" wire:click="$set('showForm', false)"
                    class="border px-4 py-2 rounded text-sm">
                    Cancelar
                </button>
            </div>
        </form>
    @endif

    <div class="space-y-2">
        @forelse($services as $service)
            <div class="flex items-center justify-between bg-white border rounded p-3">
                <div>
                    <span class="font-medium text-sm">{{ $service->name }}</span>
                    <span class="text-gray-500 text-xs ml-2">&#9201; {{ $service->duration_label }}</span>
                    <span class="ml-2 text-xs {{ $service->active ? 'text-green-600' : 'text-gray-400' }}">
                        {{ $service->active ? '● Activo' : '⏸ Inactivo' }}
                    </span>
                </div>
                <div class="flex gap-2">
                    <button wire:click="openEdit({{ $service->id }})"
                        class="text-xs px-2 py-1 border rounded hover:bg-gray-50">Editar</button>
                    <button wire:click="toggleActive({{ $service->id }})"
                        class="text-xs px-2 py-1 border rounded hover:bg-gray-50">
                        {{ $service->active ? 'Pausar' : 'Activar' }}
                    </button>
                    <button wire:click="delete({{ $service->id }})"
                        wire:confirm="¿Eliminar este servicio?"
                        class="text-xs px-2 py-1 border border-red-200 text-red-600 rounded hover:bg-red-50">
                        Eliminar
                    </button>
                </div>
            </div>
        @empty
            <p class="text-gray-400 text-sm text-center py-4">Sin servicios registrados aún.</p>
        @endforelse
    </div>
</div>
