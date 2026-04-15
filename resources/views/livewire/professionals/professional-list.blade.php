<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Profesionales</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona el equipo de trabajo</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar
        </button>
    </div>

    {{-- Filtro de negocio --}}
    @if($clients->count() > 1)
    <div class="mb-4 flex items-center gap-3">
        <label class="text-sm text-gray-600 font-medium">Negocio:</label>
        <select wire:model.live="filterClientId"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
            <option value="">Todos</option>
            @foreach($clients as $client)
                <option value="{{ $client->id }}">{{ $client->name }}</option>
            @endforeach
        </select>
    </div>
    @endif

    {{-- Lista --}}
    <div class="space-y-3">
        @forelse($professionals as $professional)
            <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-sm transition">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full shrink-0 overflow-hidden flex items-center justify-center font-semibold text-sm text-white"
                         style="{{ $professional->avatar_path ? '' : 'background-color: '.$professional->color.';' }}">
                        @if($professional->avatar_path)
                            <img src="{{ asset('uploads/' . $professional->avatar_path) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($professional->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-gray-900 text-sm">{{ $professional->name }}</span>
                            <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                                {{ $professional->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $professional->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ $professional->active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">
                            {{ $professional->client?->name }}
                            @if($professional->branch) · {{ $professional->branch->name }} @endif
                        </div>
                        @if($professional->services->isNotEmpty())
                            <div class="flex flex-wrap gap-1 mt-1.5">
                                @foreach($professional->services->take(3) as $service)
                                    <span class="text-xs px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded-full">{{ $service->name }}</span>
                                @endforeach
                                @if($professional->services->count() > 3)
                                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full">+{{ $professional->services->count() - 3 }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-2 flex-wrap">
                    <button wire:click="openEdit({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        Editar
                    </button>
                    <button wire:click="toggleActive({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        {{ $professional->active ? 'Desactivar' : 'Activar' }}
                    </button>
                    <button wire:click="askDelete({{ $professional->id }})"
                        class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium ml-auto">
                        Eliminar
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm font-medium">No hay profesionales todavía</p>
                <p class="text-xs mt-1">Agrega tu primer profesional para comenzar</p>
            </div>
        @endforelse
    </div>

    {{-- Modal crear/editar --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>

            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">
                            {{ $editingId ? 'Editar profesional' : 'Nuevo profesional' }}
                        </h2>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $editingId ? 'Modifica los datos del profesional' : 'Agrega un nuevo integrante al equipo' }}
                        </p>
                    </div>
                    <button wire:click="$set('showForm', false)" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="overflow-y-auto px-6 py-5">
                    <form wire:submit="save" class="space-y-4">

                        {{-- Foto + Nombre + Color en una fila --}}
                        <div class="flex items-start gap-4">
                            {{-- Avatar --}}
                            <div class="shrink-0">
                                <label class="cursor-pointer block">
                                    <div class="w-14 h-14 rounded-full overflow-hidden flex items-center justify-center font-bold text-xl text-white ring-2 ring-white shadow"
                                         style="background-color: {{ $color ?: '#6366f1' }}">
                                        @if($photo)
                                            <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                                        @elseif($existingPhoto)
                                            <img src="{{ asset('uploads/' . $existingPhoto) }}" class="w-full h-full object-cover">
                                        @else
                                            {{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}
                                        @endif
                                    </div>
                                    <input wire:model="photo" type="file" accept="image/*" class="hidden">
                                </label>
                                <p class="text-[10px] text-gray-400 text-center mt-1">Foto</p>
                            </div>

                            <div class="flex-1 grid grid-cols-3 gap-3">
                                {{-- Nombre --}}
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                        Nombre <span class="text-red-500">*</span>
                                    </label>
                                    <input wire:model="name" type="text" placeholder="Nombre completo"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                {{-- Color --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Color</label>
                                    <div class="relative">
                                        <div class="w-full h-10 rounded-lg border border-gray-300 overflow-hidden cursor-pointer"
                                             style="background-color: {{ $color ?: '#6366f1' }}">
                                        </div>
                                        <input wire:model.live="color" type="color"
                                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Teléfono --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Teléfono</label>
                            <div class="flex gap-2">
                                <select wire:model="phoneCode"
                                    class="w-28 shrink-0 border border-gray-300 rounded-lg px-2 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    @foreach(['+57'=>'🇨🇴 +57','+1'=>'🇺🇸 +1','+52'=>'🇲🇽 +52','+34'=>'🇪🇸 +34','+44'=>'🇬🇧 +44','+55'=>'🇧🇷 +55','+54'=>'🇦🇷 +54','+56'=>'🇨🇱 +56','+51'=>'🇵🇪 +51'] as $c => $l)
                                        <option value="{{ $c }}">{{ $l }}</option>
                                    @endforeach
                                </select>
                                <input wire:model="phoneNumber" type="tel" placeholder="300 123 4567"
                                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                            </div>
                        </div>

                        {{-- Negocio + Sucursal --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Negocio <span class="text-red-500">*</span>
                                </label>
                                <select wire:model.live="clientId"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    <option value="">Selecciona...</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                </select>
                                @error('clientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Sucursal</label>
                                <select wire:model="branchId"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition
                                        {{ !$clientId ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ !$clientId ? 'disabled' : '' }}>
                                    <option value="">Sin sucursal</option>
                                    @if($clientId)
                                        @foreach($this->branchesForSelectedClient as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        {{-- Servicios --}}
                        @if($clientId && $this->servicesForSelectedClient->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Servicios asignados
                                <span class="text-gray-400 font-normal text-xs">({{ count($selectedServiceIds) }} seleccionados)</span>
                            </label>
                            <div class="space-y-1.5 border border-gray-200 rounded-lg p-3 bg-gray-50 max-h-44 overflow-y-auto">
                                @foreach($this->servicesForSelectedClient as $service)
                                    <label class="flex items-center gap-3 text-sm cursor-pointer group">
                                        <input type="checkbox"
                                            wire:model="selectedServiceIds"
                                            value="{{ $service->id }}"
                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 shrink-0">
                                        <span class="flex-1 text-gray-700 group-hover:text-gray-900 transition truncate">{{ $service->name }}</span>
                                        <span class="text-xs text-gray-400 shrink-0">{{ $service->duration_label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="flex gap-3 pt-1">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingId ? 'Guardar cambios' : 'Crear profesional' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar profesional"
        message="¿Estás seguro de que deseas eliminar este profesional? Esta acción no se puede deshacer."
        action="delete"
        label="Sí, eliminar"
    />
</div>
