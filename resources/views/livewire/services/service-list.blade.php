<div>
    @if($saved)
        <div
            x-data
            x-init="setTimeout(() => $wire.set('saved', false), 3000)"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            style="position:fixed;top:24px;right:24px;z-index:9999;background:#16a34a;color:#fff;padding:12px 18px;border-radius:12px;font-size:14px;font-weight:500;display:flex;align-items:center;gap:8px;box-shadow:0 8px 24px rgba(0,0,0,0.15);"
        >
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            {{ $savedMessage }}
        </div>
    @endif
    @if($branches->count() > 1)
    <div class="mb-4">
        <select wire:model.live="filterBranchId"
            class="border border-gray-200 rounded-xl px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
            <option value="">Todas las sucursales</option>
            @foreach($branches as $b)
                <option value="{{ $b->id }}">{{ $b->name }}</option>
            @endforeach
        </select>
    </div>
    @endif

    <div class="flex justify-between items-center mb-5">
        <h3 class="font-semibold text-gray-900">Servicios</h3>
        <button wire:click="openCreate"
            class="flex items-center gap-1.5 text-sm bg-green-600 text-white px-3 py-2 rounded-lg hover:bg-green-700 transition font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar servicio
        </button>
    </div>

    @if($showForm)
        <form wire:submit="save"
            class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-5 space-y-3">
            <h4 class="text-sm font-semibold text-gray-700">
                {{ $editingId ? 'Editar servicio' : 'Nuevo servicio' }}
            </h4>
            <div class="flex gap-3 items-start">
                <div class="flex-1">
                    <input wire:model="name" type="text" placeholder="Nombre del servicio"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="w-36">
                    <div class="relative">
                        <input wire:model="duration_minutes" type="number" placeholder="30" min="5" max="480"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <span class="absolute right-3 top-2.5 text-xs text-gray-400">min</span>
                    </div>
                    @error('duration_minutes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="w-36">
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-xs text-gray-400">$</span>
                        <input wire:model="price" type="number" placeholder="0.00" min="0" step="0.01"
                            class="w-full border border-gray-300 rounded-lg pl-6 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit"
                    class="bg-green-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700 transition shrink-0">
                    Guardar
                </button>
                <button type="button" wire:click="$set('showForm', false)"
                    class="border border-gray-300 px-4 py-2.5 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition shrink-0">
                    Cancelar
                </button>
            </div>
        </form>
    @endif

    <div class="space-y-2">
        @forelse($services as $service)
            <div class="flex items-center justify-between bg-white border border-gray-200 rounded-xl px-4 py-3 hover:shadow-sm transition">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-medium text-sm text-gray-900">{{ $service->name }}</span>
                        <span class="text-gray-400 text-xs ml-2">{{ $service->duration_label }}</span>
                        @if($service->price)
                            <span class="text-gray-500 text-xs ml-2 font-medium">${{ number_format($service->price, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                        {{ $service->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $service->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $service->active ? 'Activo' : 'Inactivo' }}
                    </span>
                    <button wire:click="openEdit({{ $service->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        Editar
                    </button>
                    <button wire:click="toggleActive({{ $service->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        {{ $service->active ? 'Pausar' : 'Activar' }}
                    </button>
                    <button wire:click="askDelete({{ $service->id }})"
                        class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                        Eliminar
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-10 text-gray-400">
                <svg class="w-10 h-10 mx-auto text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm">Sin servicios registrados aún</p>
            </div>
        @endforelse
    </div>

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar servicio"
        message="¿Estás seguro de que deseas eliminar este servicio?"
        action="delete"
        label="Sí, eliminar"
    />
</div>
