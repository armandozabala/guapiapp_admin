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

                        {{-- Foto de perfil --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto de perfil</label>
                            <div class="flex items-center gap-3">
                                {{-- Preview circular --}}
                                <div class="w-14 h-14 rounded-full border-2 border-dashed border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden shrink-0 font-bold text-xl text-white"
                                     style="{{ ($photo || $existingPhoto) ? '' : 'background-color: '.($color ?: '#6366f1').';' }}">
                                    @if($photo)
                                        <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                                    @elseif($existingPhoto)
                                        <img src="{{ asset('uploads/' . $existingPhoto) }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-white text-xl font-bold">
                                            {{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}
                                        </span>
                                    @endif
                                </div>

                                <div>
                                    <label class="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg px-3 py-2 hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        {{ $existingPhoto ? 'Cambiar foto' : 'Subir foto' }}
                                        <input wire:model="photo" type="file" accept="image/*" class="hidden">
                                    </label>
                                    <p class="text-xs text-gray-400 mt-1">PNG, JPG · máx 2MB</p>
                                    @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Nombre --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="name" type="text" placeholder="Ej: María García"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Color identificador --}}
                        <div class="pt-1 border-t border-gray-100">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Color identificador</label>
                            <div class="flex flex-wrap items-center gap-2">
                                @foreach(['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9'] as $swatch)
                                <button type="button"
                                    wire:click="$set('color', '{{ $swatch }}')"
                                    class="w-7 h-7 rounded-full border-2 transition-all"
                                    style="background-color: {{ $swatch }}; border-color: {{ $color === $swatch ? '#1e293b' : 'transparent' }}; box-shadow: {{ $color === $swatch ? '0 0 0 2px white, 0 0 0 4px '.$swatch : 'none' }};">
                                </button>
                                @endforeach
                                {{-- Color personalizado --}}
                                <label class="relative w-7 h-7 rounded-full overflow-hidden border-2 border-dashed border-gray-300 hover:border-gray-400 cursor-pointer transition-all"
                                       style="{{ !in_array($color, ['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9']) ? 'background-color:'.$color.'; border-color:#1e293b; box-shadow: 0 0 0 2px white, 0 0 0 4px '.$color : '' }}">
                                    <input type="color" wire:model.live="color" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    @if(in_array($color, ['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9']))
                                    <svg class="w-3.5 h-3.5 text-gray-400 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                    </svg>
                                    @endif
                                </label>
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
