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
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showForm', false)"></div>

            <div class="relative w-full sm:max-w-md bg-white sm:rounded-2xl rounded-t-2xl shadow-2xl flex flex-col max-h-[95vh] sm:max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">

                {{-- Avatar header con color de fondo --}}
                <div class="relative shrink-0 rounded-t-2xl overflow-hidden"
                     style="background: linear-gradient(135deg, {{ $color }}22 0%, {{ $color }}11 100%); border-bottom: 1px solid {{ $color }}33;">
                    <div class="flex items-center gap-4 px-5 pt-5 pb-4">
                        {{-- Avatar grande --}}
                        <label class="cursor-pointer relative group shrink-0">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden flex items-center justify-center font-bold text-2xl text-white shadow-lg ring-2 ring-white"
                                 style="background-color: {{ $color }}">
                                @if($photo)
                                    <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                                @elseif($existingPhoto)
                                    <img src="{{ asset('uploads/' . $existingPhoto) }}" class="w-full h-full object-cover">
                                @else
                                    {{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}
                                @endif
                                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-2xl">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <input wire:model="photo" type="file" accept="image/*" class="hidden">
                        </label>

                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-0.5">
                                {{ $editingId ? 'Editar profesional' : 'Nuevo profesional' }}
                            </p>
                            <p class="text-sm font-bold text-gray-900 truncate">
                                {{ $name ?: 'Sin nombre' }}
                            </p>
                            @if($photo || $existingPhoto)
                            <button type="button" wire:click="removePhoto"
                                class="mt-1 text-xs text-red-500 hover:text-red-700 transition">
                                Quitar foto
                            </button>
                            @else
                            <p class="text-xs text-gray-400 mt-0.5">Click en el avatar para subir foto</p>
                            @endif
                        </div>

                        {{-- Color picker + close --}}
                        <div class="flex items-center gap-2 shrink-0">
                            <label class="cursor-pointer" title="Color del profesional">
                                <div class="w-8 h-8 rounded-lg border-2 border-white shadow ring-1 ring-gray-200"
                                     style="background-color: {{ $color }}"></div>
                                <input wire:model.live="color" type="color" class="sr-only">
                            </label>
                            <button type="button" wire:click="$set('showForm', false)"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/80 hover:bg-white text-gray-500 hover:text-gray-700 transition shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Formulario --}}
                <div class="overflow-y-auto flex-1">
                    <form wire:submit="save" id="prof-form">
                        <div class="px-5 py-4 space-y-4">

                            {{-- Nombre --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                                    Nombre completo <span class="text-red-400 normal-case font-normal">*</span>
                                </label>
                                <input wire:model.live="name" type="text" placeholder="Ej: María García"
                                    autofocus
                                    class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Teléfono --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Teléfono</label>
                                <div class="flex gap-2">
                                    <select wire:model="phoneCode"
                                        class="w-28 shrink-0 border border-gray-200 rounded-xl px-2 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                        @foreach(['+57'=>'🇨🇴 +57','+1'=>'🇺🇸 +1','+52'=>'🇲🇽 +52','+34'=>'🇪🇸 +34','+44'=>'🇬🇧 +44','+55'=>'🇧🇷 +55','+54'=>'🇦🇷 +54','+56'=>'🇨🇱 +56','+51'=>'🇵🇪 +51'] as $c => $l)
                                            <option value="{{ $c }}">{{ $l }}</option>
                                        @endforeach
                                    </select>
                                    <input wire:model="phoneNumber" type="tel" placeholder="300 123 4567"
                                        class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                </div>
                            </div>

                            {{-- Divider --}}
                            <div class="flex items-center gap-3 py-1">
                                <div class="flex-1 h-px bg-gray-100"></div>
                                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Asignación</span>
                                <div class="flex-1 h-px bg-gray-100"></div>
                            </div>

                            {{-- Negocio --}}
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                                    Negocio <span class="text-red-400 normal-case font-normal">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                    <select wire:model.live="clientId"
                                        class="w-full border border-gray-200 rounded-xl pl-9 pr-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition appearance-none">
                                        <option value="">Selecciona un negocio</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('clientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Sucursal --}}
                            @if($clientId)
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Sucursal</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <select wire:model="branchId"
                                        class="w-full border border-gray-200 rounded-xl pl-9 pr-3 py-2.5 text-sm bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition appearance-none">
                                        <option value="">Sin sucursal específica</option>
                                        @foreach($this->branchesForSelectedClient as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @endif

                            {{-- Servicios --}}
                            @if($clientId && $this->servicesForSelectedClient->isNotEmpty())
                            <div>
                                <div class="flex items-center gap-3 py-1 mb-3">
                                    <div class="flex-1 h-px bg-gray-100"></div>
                                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Servicios</span>
                                    <div class="flex-1 h-px bg-gray-100"></div>
                                </div>
                                <div class="grid grid-cols-1 gap-1 max-h-44 overflow-y-auto pr-1">
                                    @foreach($this->servicesForSelectedClient as $service)
                                    @php $checked = in_array((string)$service->id, $selectedServiceIds) @endphp
                                    <label class="flex items-center gap-3 p-2.5 rounded-xl cursor-pointer transition
                                        {{ $checked ? 'bg-indigo-50 border border-indigo-200' : 'bg-gray-50 border border-transparent hover:bg-gray-100' }}">
                                        <input type="checkbox"
                                            wire:model="selectedServiceIds"
                                            value="{{ $service->id }}"
                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 shrink-0">
                                        <span class="text-sm {{ $checked ? 'text-indigo-700 font-medium' : 'text-gray-700' }} flex-1 min-w-0 truncate">
                                            {{ $service->name }}
                                        </span>
                                        <span class="text-xs {{ $checked ? 'text-indigo-500' : 'text-gray-400' }} shrink-0">
                                            {{ $service->duration_label }}
                                        </span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                        </div>
                    </form>
                </div>

                {{-- Footer fijo --}}
                <div class="px-5 py-4 border-t border-gray-100 shrink-0 flex gap-3">
                    <button type="submit" form="prof-form"
                        class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-xl font-semibold text-sm hover:bg-indigo-700 transition shadow-sm"
                        wire:loading.attr="disabled" wire:loading.class="opacity-70">
                        <span wire:loading.remove>{{ $editingId ? 'Guardar cambios' : 'Crear profesional' }}</span>
                        <span wire:loading>Guardando...</span>
                    </button>
                    <button type="button" wire:click="$set('showForm', false)"
                        class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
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
