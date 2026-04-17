<div class="p-3 sm:p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-4 sm:mb-6">
        <div class="min-w-0">
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">Profesionales</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Gestiona el equipo de trabajo</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-3 sm:px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar
        </button>
    </div>

    {{-- Filtros: negocio + sucursal --}}
    @if($clients->count() > 1)
    @php
        $activeClient = $clients->firstWhere('id', $filterClientId);
    @endphp
    <div class="mb-4 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 sm:gap-3">

        {{-- Dropdown Negocio --}}
        <div x-data="{ openNeg: false }" class="relative w-full sm:w-auto">
            <button type="button" @click="openNeg = !openNeg"
                class="w-full sm:w-auto flex items-center gap-2 border rounded-lg px-3 py-2.5 sm:py-2 text-sm font-medium transition
                    {{ $filterClientId ? 'border-indigo-300 bg-indigo-50 text-indigo-800' : 'border-gray-300 bg-white text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-4 h-4 shrink-0 {{ $filterClientId ? 'text-indigo-500' : 'text-gray-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span class="flex-1 text-left truncate">
                    {{ $filterClientId ? ($activeClient?->name ?? 'Negocio') : 'Todos los negocios' }}
                </span>
                <svg class="w-3 h-3 text-gray-400 transition-transform shrink-0" :class="openNeg ? 'rotate-180':''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="openNeg" @click.outside="openNeg = false" x-cloak
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute left-0 top-full mt-1 w-full sm:w-64 bg-white border border-gray-200 rounded-xl shadow-lg z-50 py-1.5 max-h-80 overflow-y-auto">

                <button type="button" wire:click="$set('filterClientId', null)" @click="openNeg = false"
                    class="w-full text-left px-3 py-2.5 text-sm flex items-center gap-2 transition
                        {{ !$filterClientId ? 'bg-gray-50 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="flex-1">Todos los negocios</span>
                    @if(!$filterClientId)
                        <svg class="w-3.5 h-3.5 shrink-0 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>

                @foreach($clients as $client)
                <button type="button" wire:click="$set('filterClientId', {{ $client->id }})" @click="openNeg = false"
                    class="w-full text-left px-3 py-2.5 text-sm flex items-center gap-2 transition
                        {{ (int)$filterClientId === $client->id ? 'bg-indigo-50 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-50' }}">
                    <svg class="w-3.5 h-3.5 shrink-0 {{ (int)$filterClientId === $client->id ? 'text-indigo-500' : 'text-gray-400' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="flex-1 truncate">{{ $client->name }}</span>
                    @if((int)$filterClientId === $client->id)
                        <svg class="w-3.5 h-3.5 shrink-0 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endforeach
            </div>
        </div>

        {{-- Selector de sede/sucursal (solo si hay negocio seleccionado y tiene más de una rama) --}}
        @if($filterClientId && $filterBranches->count() > 1)
        @php
            $mainFilterBranch  = $filterBranches->firstWhere('is_main', true);
            $extraFilterBranches = $filterBranches->where('is_main', false)->values();
        @endphp
        <div x-data="{ openSede: false }" class="relative w-full sm:w-auto">
            <button type="button" @click="openSede = !openSede"
                class="w-full sm:w-auto flex items-center gap-2 border rounded-lg px-3 py-2.5 sm:py-2 text-sm font-medium transition
                    {{ $filterBranchId ? 'border-indigo-300 bg-indigo-50 text-indigo-800' : 'border-gray-300 bg-white text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-4 h-4 shrink-0 {{ $filterBranchId ? 'text-indigo-500' : 'text-gray-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="flex-1 text-left truncate">
                    @if($filterBranchId)
                        @php $activeFB = $filterBranches->firstWhere('id', $filterBranchId); @endphp
                        {{ $activeFB?->is_main ? 'Sede principal' : $activeFB?->name }}
                    @else
                        Todas las sedes
                    @endif
                </span>
                <svg class="w-3 h-3 text-gray-400 transition-transform shrink-0" :class="openSede ? 'rotate-180':''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="openSede" @click.outside="openSede = false" x-cloak
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute left-0 top-full mt-1 w-full sm:w-60 bg-white border border-gray-200 rounded-xl shadow-lg z-50 py-1.5 max-h-80 overflow-y-auto">

                {{-- Todas --}}
                <button type="button" wire:click="$set('filterBranchId', null)" @click="openSede = false"
                    class="w-full text-left px-3 py-2.5 text-sm flex items-center gap-2 transition
                        {{ !$filterBranchId ? 'bg-gray-50 text-gray-900 font-semibold' : 'text-gray-500 hover:bg-gray-50' }}">
                    <span class="flex-1">Todas las sedes</span>
                    @if(!$filterBranchId)
                        <svg class="w-3.5 h-3.5 shrink-0 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>

                {{-- Sede principal --}}
                @if($mainFilterBranch)
                <button type="button" wire:click="$set('filterBranchId', {{ $mainFilterBranch->id }})" @click="openSede = false"
                    class="w-full text-left px-3 py-2.5 text-sm flex items-center gap-2 transition
                        {{ (int)$filterBranchId === $mainFilterBranch->id ? 'bg-indigo-50 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-50' }}">
                    <svg class="w-3.5 h-3.5 shrink-0 {{ (int)$filterBranchId === $mainFilterBranch->id ? 'text-indigo-500' : 'text-gray-400' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="flex-1 truncate">Sede principal</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-indigo-100 text-indigo-600 font-semibold shrink-0">Principal</span>
                    @if((int)$filterBranchId === $mainFilterBranch->id)
                        <svg class="w-3.5 h-3.5 shrink-0 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endif

                {{-- Sucursales adicionales --}}
                @foreach($extraFilterBranches as $fb)
                <button type="button" wire:click="$set('filterBranchId', {{ $fb->id }})" @click="openSede = false"
                    class="w-full text-left px-3 py-2.5 text-sm flex items-center gap-2 transition
                        {{ (int)$filterBranchId === $fb->id ? 'bg-gray-50 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-3.5 h-3.5 shrink-0 {{ (int)$filterBranchId === $fb->id ? 'text-gray-600' : 'text-gray-400' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="flex-1 truncate">{{ $fb->name }}</span>
                    @if((int)$filterBranchId === $fb->id)
                        <svg class="w-3.5 h-3.5 shrink-0 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- Lista --}}
    <div class="space-y-2.5 sm:space-y-3">
        @forelse($professionals as $professional)
            <div class="bg-white border border-gray-200 rounded-xl p-3 sm:p-4 hover:shadow-sm transition">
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
                        <div class="flex items-start gap-2 flex-wrap">
                            <span class="font-semibold text-gray-900 text-sm truncate flex-1 min-w-0">{{ $professional->name }}</span>
                            <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-medium px-2 py-0.5 rounded-full shrink-0
                                {{ $professional->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $professional->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ $professional->active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 truncate">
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

                <div class="mt-3 pt-3 border-t border-gray-100 flex items-center gap-1.5 sm:gap-2 flex-wrap">
                    <button wire:click="openEdit({{ $professional->id }})"
                        class="flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium"
                        title="Editar">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Editar</span>
                    </button>
                    <button wire:click="toggleActive({{ $professional->id }})"
                        class="flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium"
                        title="{{ $professional->active ? 'Desactivar' : 'Activar' }}">
                        @if($professional->active)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="hidden sm:inline">Desactivar</span>
                            <span class="sm:hidden">Pausar</span>
                        @else
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Activar</span>
                        @endif
                    </button>

                    {{-- Link de reserva del profesional --}}
                    @if($professional->portal_token && $professional->client?->portal_token)
                    <a href="{{ route('portal.booking.staff', [$professional->client->portal_token, $professional->portal_token]) }}"
                       target="_blank"
                       class="inline-flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-indigo-200 text-indigo-600 rounded-lg hover:bg-indigo-50 transition font-medium"
                       title="Abrir portal de reservas de este profesional">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Reservar</span>
                    </a>
                    @endif

                    <button wire:click="askDelete({{ $professional->id }})"
                        class="flex items-center justify-center w-8 h-8 sm:w-auto sm:h-auto sm:px-3 sm:py-1.5 sm:gap-1 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium sm:ml-auto text-xs"
                        title="Eliminar">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <span class="hidden sm:inline">Eliminar</span>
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

    {{-- Modal crear/editar con tabs --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data="{ tab: 'perfil' }"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>

            <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header con avatar --}}
                <div class="flex items-center gap-3 sm:gap-4 px-4 sm:px-6 py-4 sm:py-5 border-b shrink-0">
                    {{-- Avatar con overlay de cámara --}}
                    <label class="relative cursor-pointer shrink-0 group">
                        <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full overflow-hidden flex items-center justify-center font-bold text-lg sm:text-2xl text-white ring-2 ring-gray-100 shadow-sm"
                             style="background-color: {{ $color ?: '#6366f1' }}">
                            @if($photo)
                                <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                            @elseif($existingPhoto)
                                <img src="{{ asset('uploads/' . $existingPhoto) }}" class="w-full h-full object-cover">
                            @else
                                {{ $name ? strtoupper(substr($name, 0, 1)) : '?' }}
                            @endif
                        </div>
                        {{-- Overlay de cámara al hacer hover --}}
                        <div class="absolute inset-0 rounded-full bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <input wire:model="photo" type="file" accept="image/*" class="hidden">
                    </label>

                    {{-- Nombre + subtítulo --}}
                    <div class="flex-1 min-w-0">
                        <h2 class="text-sm sm:text-base font-semibold text-gray-900 truncate">
                            {{ $editingId ? 'Editar profesional' : 'Nuevo profesional' }}
                        </h2>
                        <p class="text-xs text-gray-400 mt-0.5 truncate">
                            {{ $name ?: ($editingId ? 'Sin nombre' : 'Agrega un nuevo integrante al equipo') }}
                        </p>
                        <div class="flex items-center gap-3 mt-1">
                            <p class="hidden sm:block text-[10px] text-gray-300">Click en el avatar para cambiar foto · PNG, JPG · máx 2MB</p>
                            @if($existingPhoto || $photo)
                            <button type="button" wire:click="removePhoto"
                                class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-medium text-red-500 hover:text-red-700 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Quitar foto
                            </button>
                            @endif
                        </div>
                    </div>

                    <button wire:click="$set('showForm', false)" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Tabs --}}
                <div class="flex gap-0 px-2 sm:px-6 border-b border-gray-200 shrink-0 overflow-x-auto [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <button type="button" @click="tab = 'perfil'"
                        class="shrink-0 px-3 sm:px-4 py-2.5 text-sm font-medium border-b-2 transition-colors -mb-px"
                        :class="tab === 'perfil' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                        Perfil
                    </button>
                    <button type="button" @click="tab = 'asignacion'"
                        class="shrink-0 px-3 sm:px-4 py-2.5 text-sm font-medium border-b-2 transition-colors -mb-px"
                        :class="tab === 'asignacion' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                        Asignación
                    </button>
                    <button type="button" @click="tab = 'servicios'"
                        class="shrink-0 px-3 sm:px-4 py-2.5 text-sm font-medium border-b-2 transition-colors -mb-px"
                        :class="tab === 'servicios' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                        Servicios
                        @if(count($selectedServiceIds) > 0)
                            <span class="ml-1.5 inline-flex items-center justify-center w-4 h-4 text-[10px] font-bold bg-indigo-100 text-indigo-600 rounded-full">{{ count($selectedServiceIds) }}</span>
                        @endif
                    </button>
                    <button type="button" @click="tab = 'horario'"
                        class="shrink-0 px-3 sm:px-4 py-2.5 text-sm font-medium border-b-2 transition-colors -mb-px"
                        :class="tab === 'horario' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                        Horario
                    </button>
                </div>

                {{-- Form (todos los campos están en el DOM, los tabs solo controlan visibilidad) --}}
                <div class="overflow-y-auto flex-1">
                    <form wire:submit="save" id="prof-form-modal">

                        {{-- ── TAB: Perfil ── --}}
                        <div x-show="tab === 'perfil'" class="px-4 sm:px-6 py-4 sm:py-5 space-y-4">

                            {{-- Nombre --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Nombre <span class="text-red-500">*</span>
                                </label>
                                <input wire:model="name" type="text" placeholder="Ej: María García"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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

                            {{-- Biografía --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Biografía
                                    <span class="text-gray-400 font-normal">(opcional)</span>
                                </label>
                                <textarea wire:model="bio" rows="3"
                                    placeholder="Especialidades, años de experiencia, formación..."
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none"></textarea>
                                <p class="text-xs text-gray-400 mt-1 text-right">{{ strlen($bio) }} / 500</p>
                                @error('bio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
                        </div>

                        {{-- ── TAB: Asignación ── --}}
                        <div x-show="tab === 'asignacion'" class="px-4 sm:px-6 py-4 sm:py-5 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Negocio <span class="text-red-500">*</span>
                                </label>
                                <select wire:model.live="clientId"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    <option value="">Selecciona un negocio</option>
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
                                    <option value="">Sede principal (por defecto)</option>
                                    @if($clientId)
                                        @foreach($this->branchesForSelectedClient as $branch)
                                            <option value="{{ $branch->id }}">
                                                {{ $branch->name }}{{ $branch->is_main ? ' (Principal)' : '' }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if(!$clientId)
                                        Seleccioná primero un negocio
                                    @else
                                        Sin selección → se asigna a la sede principal
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- ── TAB: Servicios ── --}}
                        <div x-show="tab === 'servicios'" class="px-4 sm:px-6 py-4 sm:py-5">
                            @if(!$clientId)
                                <div class="text-center py-10 text-gray-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <p class="text-sm font-medium">Asigná un negocio primero</p>
                                    <p class="text-xs mt-1">Los servicios disponibles dependen del negocio</p>
                                    <button type="button" @click="tab = 'asignacion'"
                                        class="mt-3 text-sm text-indigo-600 hover:text-indigo-700 font-medium transition">
                                        Ir a Asignación →
                                    </button>
                                </div>
                            @elseif($this->servicesForSelectedClient->isEmpty())
                                <div class="text-center py-10 text-gray-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <p class="text-sm font-medium">Sin servicios en este negocio</p>
                                    <p class="text-xs mt-1">Creá servicios en la sección de Servicios</p>
                                </div>
                            @else
                            @php
                                // Build flat list for Alpine + group by category
                                $svcList = $this->servicesForSelectedClient->map(fn($s) => [
                                    'id'        => $s->id,
                                    'name'      => $s->name,
                                    'duration'  => $s->duration_label,
                                    'price'     => $s->price !== null ? '$'.number_format((float)$s->price, 0, ',', '.') : null,
                                    'cat_id'    => $s->service_category_id,
                                    'cat_name'  => $s->category?->name ?? 'Sin categoría',
                                    'cat_emoji' => $s->category?->emoji ?? '',
                                    'cat_color' => $s->category?->color ?? '#94a3b8',
                                ]);
                                $svcGrouped = $this->servicesForSelectedClient
                                    ->groupBy(fn($s) => $s->category?->name ?? 'Sin categoría');
                            @endphp

                            <div x-data="{
                                search: '',
                                selected: @js(array_map('intval', $selectedServiceIds)),
                                services: @js($svcList->values()),
                                get filtered() {
                                    if(!this.search) return this.services;
                                    const q = this.search.toLowerCase();
                                    return this.services.filter(s => s.name.toLowerCase().includes(q));
                                },
                                get groupedFiltered() {
                                    const groups = {};
                                    this.filtered.forEach(s => {
                                        const k = s.cat_name;
                                        if(!groups[k]) groups[k] = { name:k, emoji:s.cat_emoji, color:s.cat_color, items:[] };
                                        groups[k].items.push(s);
                                    });
                                    return Object.values(groups);
                                },
                                isChecked(id) { return this.selected.includes(id); },
                            }">

                                {{-- Header con contador y buscador --}}
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-medium text-gray-700">
                                        Servicios que realiza
                                    </span>
                                    <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full"
                                          x-text="selected.length > 0 ? selected.length + ' seleccionados' : 'Ninguno'">
                                    </span>
                                </div>

                                {{-- Buscador --}}
                                <div class="relative mb-3">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input x-model="search" type="text" placeholder="Buscar servicio..."
                                        class="w-full pl-8 pr-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400 outline-none transition placeholder-gray-400">
                                    <button x-show="search" @click="search=''" type="button"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>

                                {{-- Sin resultados --}}
                                <template x-if="filtered.length === 0">
                                    <p class="text-sm text-gray-400 text-center py-6">Sin resultados para "<span x-text="search"></span>"</p>
                                </template>

                                {{-- Grupos por categoría --}}
                                <div class="space-y-3 max-h-64 overflow-y-auto pr-0.5">
                                    <template x-for="group in groupedFiltered" :key="group.name">
                                        <div>
                                            {{-- Encabezado de categoría --}}
                                            <div class="flex items-center gap-2 mb-1.5 px-1">
                                                <span x-show="group.emoji" x-text="group.emoji" class="text-sm"></span>
                                                <span class="text-xs font-bold uppercase tracking-wide text-gray-500" x-text="group.name"></span>
                                                <div class="flex-1 h-px bg-gray-100"></div>
                                            </div>

                                            {{-- Servicios del grupo --}}
                                            <div class="space-y-1">
                                                <template x-for="svc in group.items" :key="svc.id">
                                                    <label class="flex items-center gap-3 px-3 py-2.5 rounded-xl cursor-pointer border-2 transition-all"
                                                        :class="isChecked(svc.id)
                                                            ? 'border-indigo-400 bg-indigo-50'
                                                            : 'border-gray-100 bg-gray-50 hover:border-indigo-200 hover:bg-white'">

                                                        {{-- Checkbox real para Livewire --}}
                                                        <input type="checkbox"
                                                            wire:model="selectedServiceIds"
                                                            :value="svc.id"
                                                            :checked="isChecked(svc.id)"
                                                            @change="
                                                                const id = parseInt(svc.id);
                                                                if($event.target.checked) {
                                                                    if(!selected.includes(id)) selected.push(id);
                                                                } else {
                                                                    selected = selected.filter(x => x !== id);
                                                                }
                                                            "
                                                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 shrink-0">

                                                        <div class="flex-1 min-w-0">
                                                            <span class="text-sm font-medium truncate block"
                                                                :class="isChecked(svc.id) ? 'text-indigo-700' : 'text-gray-700'"
                                                                x-text="svc.name">
                                                            </span>
                                                        </div>

                                                        <div class="flex items-center gap-1.5 shrink-0">
                                                            <span class="text-xs text-gray-400" x-text="svc.duration"></span>
                                                            <span x-show="svc.price" class="text-xs font-bold text-indigo-500" x-text="svc.price"></span>
                                                        </div>
                                                    </label>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                {{-- Atajos: seleccionar todo / ninguno --}}
                                <div class="flex items-center gap-3 mt-3 pt-3 border-t border-gray-100">
                                    <button type="button"
                                        @click="
                                            services.forEach(s => {
                                                const id = parseInt(s.id);
                                                if(!selected.includes(id)) selected.push(id);
                                            });
                                            $wire.set('selectedServiceIds', services.map(s => String(s.id)));
                                        "
                                        class="text-xs text-indigo-600 hover:text-indigo-800 font-medium transition">
                                        Seleccionar todos
                                    </button>
                                    <span class="text-gray-200">·</span>
                                    <button type="button"
                                        @click="selected = []; $wire.set('selectedServiceIds', []);"
                                        class="text-xs text-gray-500 hover:text-gray-700 font-medium transition">
                                        Limpiar selección
                                    </button>
                                </div>

                            </div>
                            @endif
                        </div>

                    </form>

                    {{-- ── TAB: Horario ── --}}
                    <div x-show="tab === 'horario'" class="px-4 sm:px-6 py-4">
                        <p class="text-xs font-semibold text-green-700 mb-3">Horario de atención</p>
                        <div class="space-y-1.5 mb-4">
                            @foreach([0=>'Domingo',1=>'Lunes',2=>'Martes',3=>'Miércoles',4=>'Jueves',5=>'Viernes',6=>'Sábado'] as $i => $dayName)
                            @php $isActive = $scheduleDays[$i]['active'] ?? false; @endphp
                            {{-- wire:key fuerza re-render completo de la fila cuando cambia el estado --}}
                            <div class="flex flex-wrap items-center gap-2 sm:gap-3" wire:key="prof-sched-{{ $i }}-{{ $isActive ? '1' : '0' }}">
                                <label class="flex items-center cursor-pointer gap-2 w-28 sm:w-32 shrink-0">
                                    <div class="relative">
                                        <input type="checkbox" wire:model.live="scheduleDays.{{ $i }}.active" class="sr-only peer">
                                        <div class="w-8 h-4 bg-gray-200 rounded-full peer-checked:bg-green-500 transition"></div>
                                        <div class="absolute top-0.5 left-0.5 w-3 h-3 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                                    </div>
                                    <span class="text-sm {{ $isActive ? 'text-gray-900 font-medium' : 'text-gray-400' }}">{{ $dayName }}</span>
                                </label>

                                @if($isActive)
                                <div class="flex items-center gap-1.5 text-sm flex-1 sm:flex-initial">
                                    <input wire:model="scheduleDays.{{ $i }}.opens_at" type="time"
                                        class="flex-1 sm:flex-initial border border-gray-200 rounded-lg px-2 py-1 text-sm focus:ring-1 focus:ring-green-500 outline-none bg-white">
                                    <span class="text-gray-400 text-xs">→</span>
                                    <input wire:model="scheduleDays.{{ $i }}.closes_at" type="time"
                                        class="flex-1 sm:flex-initial border border-gray-200 rounded-lg px-2 py-1 text-sm focus:ring-1 focus:ring-green-500 outline-none bg-white">
                                </div>
                                @else
                                    <span class="text-xs text-gray-300 italic">No disponible</span>
                                @endif
                            </div>
                            @endforeach
                        </div>

                        <div class="flex gap-3">
                            <button wire:click="saveSchedule" type="button"
                                class="flex-1 bg-green-600 text-white py-3 rounded-2xl text-sm font-bold hover:bg-green-700 active:scale-[0.98] transition"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove wire:target="saveSchedule">Guardar horario</span>
                                <span wire:loading wire:target="saveSchedule">Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showForm', false)"
                                class="px-5 py-3 border border-gray-200 rounded-2xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Footer (visible en todos los tabs excepto Horario) --}}
                <div x-show="tab !== 'horario'" class="px-4 sm:px-6 py-4 border-t border-gray-100 shrink-0 flex gap-3">
                    <button type="submit" form="prof-form-modal"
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
