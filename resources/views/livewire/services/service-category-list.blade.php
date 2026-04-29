<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Servicios</h1>
            <p class="text-sm text-gray-500 mt-0.5">Catálogo de servicios por categoría</p>
        </div>
        <button wire:click="openCreateCategory"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva categoría
        </button>
    </div>

    {{-- Filtros: negocio + sucursal --}}
    @php $activeClient = $clients->firstWhere('id', $filterClientId); @endphp
    <div class="mb-5 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 sm:gap-3">

        {{-- Selector de negocio (solo si hay más de uno) --}}
        @if($clients->count() > 1)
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
                <svg class="w-3 h-3 text-gray-400 transition-transform shrink-0" :class="openNeg ? 'rotate-180' : ''"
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
        @endif

        {{-- Selector de sucursal (aparece cuando hay negocio y tiene más de una sede) --}}
        @if($filterClientId && $filterBranches->count() > 1)
        @php
            $mainFB  = $filterBranches->firstWhere('is_main', true);
            $extraFB = $filterBranches->where('is_main', false)->values();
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
                <svg class="w-3 h-3 text-gray-400 transition-transform shrink-0" :class="openSede ? 'rotate-180' : ''"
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
                        <svg class="w-3.5 h-3.5 text-indigo-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>

                {{-- Sede principal --}}
                @if($mainFB)
                <button type="button" wire:click="$set('filterBranchId', {{ $mainFB->id }})" @click="openSede = false"
                    class="w-full text-left px-3 py-2.5 text-sm flex items-center gap-2 transition
                        {{ (int)$filterBranchId === $mainFB->id ? 'bg-indigo-50 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-50' }}">
                    <svg class="w-3.5 h-3.5 shrink-0 {{ (int)$filterBranchId === $mainFB->id ? 'text-indigo-500' : 'text-gray-400' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="flex-1 truncate">Sede principal</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-indigo-100 text-indigo-600 font-bold shrink-0">Principal</span>
                    @if((int)$filterBranchId === $mainFB->id)
                        <svg class="w-3.5 h-3.5 text-indigo-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endif

                {{-- Sucursales adicionales --}}
                @foreach($extraFB as $fb)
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
                        <svg class="w-3.5 h-3.5 text-gray-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Indicador: cuántos servicios hay para esta sede --}}
        @if($filterBranchId)
        @php $totalFiltered = $categories->sum(fn($c) => $c->services->count()) + $uncategorized->count(); @endphp
        <span class="text-xs text-gray-400 font-medium">
            {{ $totalFiltered }} {{ $totalFiltered === 1 ? 'servicio' : 'servicios' }} en esta sede
        </span>
        @endif
    </div>

    {{-- Acordeón de categorías --}}
    <div class="space-y-3">

        @forelse($categories as $category)
        @php
            $isOpen      = in_array($category->id, $openCategories);
            $svcCount    = $category->services->count();
            $hasNoSvcs   = $svcCount === 0 && $filterBranchId; // vacía por el filtro de sede
        @endphp
        <div class="border border-gray-200 rounded-xl overflow-hidden {{ $hasNoSvcs ? 'opacity-60' : '' }}">

            {{-- Category header --}}
            <div class="flex items-center gap-3 px-3 sm:px-4 py-3 bg-white cursor-pointer hover:bg-gray-50 transition"
                 wire:click="toggleCategory({{ $category->id }})">
                @if($category->emoji)
                    <span class="text-xl shrink-0">{{ $category->emoji }}</span>
                @else
                    <div class="w-5 h-5 rounded-full shrink-0" style="background-color: {{ $category->color }}"></div>
                @endif
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-semibold text-gray-900 text-sm truncate">{{ $category->name }}</span>
                        @if(! $filterClientId)
                            <span class="text-[10px] font-medium px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500 shrink-0">
                                {{ $category->client?->name }}
                            </span>
                        @endif
                    </div>
                    @if($hasNoSvcs)
                        <div class="text-xs text-amber-500 italic mt-0.5">Sin servicios en esta sede</div>
                    @else
                        <div class="text-xs text-gray-400 mt-0.5">{{ $svcCount }} {{ $svcCount === 1 ? 'servicio' : 'servicios' }}</div>
                    @endif
                </div>
                <div class="flex items-center gap-1 shrink-0" wire:click.stop>
                    <button wire:click="openEditCategory({{ $category->id }})"
                        class="flex items-center gap-1 text-xs px-2 sm:px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-white text-gray-600 transition"
                        title="Editar">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span class="hidden sm:inline">Editar</span>
                    </button>
                    <button wire:click="askDeleteCategory({{ $category->id }})"
                        class="flex items-center gap-1 text-xs px-2 sm:px-2.5 py-1.5 border border-red-200 text-red-500 rounded-lg hover:bg-red-50 transition"
                        title="Eliminar">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <span class="hidden sm:inline">Eliminar</span>
                    </button>
                    <svg class="w-4 h-4 text-gray-400 ml-0.5 sm:ml-1 transition-transform duration-200 shrink-0 {{ $isOpen ? 'rotate-180' : '' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            {{-- Services list (expanded) --}}
            @if($isOpen)
            <div class="border-t border-gray-100">
                @forelse($category->services as $service)
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 px-4 sm:px-5 py-3 bg-white border-b border-gray-50 last:border-b-0 hover:bg-gray-50 transition">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start gap-2">
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-800 truncate">{{ $service->name }}</div>
                            </div>
                            <span class="sm:hidden text-[10px] shrink-0 px-2 py-0.5 rounded-full {{ $service->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $service->active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap mt-1">
                            <span class="text-xs text-gray-400">{{ $service->duration_label }}</span>
                            @if($service->price !== null)
                                <span class="text-xs font-semibold text-indigo-600">${{ number_format((float)$service->price, 0, ',', '.') }}</span>
                            @endif
                            {{-- Badge de sede: solo cuando no hay filtro activo (para identificar de qué sede es) --}}
                            @if(!$filterBranchId)
                                @if($service->branch)
                                    <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-100 font-medium"
                                          title="Solo disponible en {{ $service->branch->name }}">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                                        </svg>
                                        {{ $service->branch->name }}
                                    </span>
                                @else
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-50 text-gray-400 border border-gray-100">
                                        Todas las sedes
                                    </span>
                                @endif
                            @endif
                            @if($service->staffMembers->isNotEmpty())
                                <button wire:click="openStaffModal({{ $service->id }})"
                                    class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 font-medium hover:bg-blue-100 transition"
                                    title="{{ $service->staffMembers->pluck('name')->join(', ') }}">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $service->staffMembers->count() }} {{ $service->staffMembers->count() === 1 ? 'profesional' : 'profesionales' }} ✎
                                </button>
                            @else
                                <button wire:click="openStaffModal({{ $service->id }})"
                                    class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-indigo-50 border border-dashed border-indigo-300 text-indigo-500 font-medium hover:bg-indigo-100 transition">
                                    <svg class="w-2.5 h-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Asignar profesionales
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="hidden sm:inline-flex text-xs px-2 py-0.5 rounded-full {{ $service->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $service->active ? 'Activo' : 'Inactivo' }}
                        </span>
                        <button wire:click="openEditService({{ $service->id }})"
                            class="flex items-center gap-1 text-xs px-2 sm:px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-white text-gray-600 transition shrink-0"
                            title="Editar">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span class="hidden sm:inline">Editar</span>
                        </button>
                        <button wire:click="askDeleteService({{ $service->id }})"
                            class="flex items-center justify-center w-8 h-8 sm:w-auto sm:h-auto sm:px-2.5 sm:py-1.5 border border-red-200 text-red-500 rounded-lg hover:bg-red-50 transition shrink-0"
                            title="Eliminar">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
                @empty
                <div class="px-4 sm:px-5 py-4 text-xs text-gray-400 text-center">
                    @if($filterBranchId)
                        No hay servicios para esta sede en esta categoría
                    @else
                        No hay servicios en esta categoría todavía
                    @endif
                </div>
                @endforelse

                <div class="px-4 sm:px-5 py-3 bg-gray-50 border-t border-gray-100">
                    <button wire:click="openCreateService({{ $category->id }})"
                        class="flex items-center gap-1.5 text-sm text-indigo-600 hover:text-indigo-700 font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Nuevo servicio{{ $filterBranchId ? ' en esta sede' : '' }}
                    </button>
                </div>
            </div>
            @endif
        </div>
        @empty
        <div class="text-center py-16 text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
            <p class="text-sm font-medium">No hay categorías todavía</p>
            <p class="text-xs mt-1">Crea tu primera categoría para organizar los servicios</p>
        </div>
        @endforelse

        {{-- Servicios sin categoría --}}
        @if($uncategorized->isNotEmpty())
        @php $uncatOpen = in_array(-1, $openCategories); @endphp
        <div class="border border-dashed border-gray-300 rounded-xl overflow-hidden">
            <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 cursor-pointer hover:bg-gray-100 transition"
                 wire:click="toggleCategory(-1)">
                <span class="text-xl shrink-0">📋</span>
                <div class="flex-1">
                    <span class="font-semibold text-gray-600 text-sm">Sin categoría</span>
                    <span class="text-xs text-gray-400 ml-2">{{ $uncategorized->count() }} servicio(s)</span>
                </div>
                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 {{ $uncatOpen ? 'rotate-180' : '' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
            @if($uncatOpen)
            <div class="border-t border-gray-100">
                @foreach($uncategorized as $service)
                <div class="flex items-center gap-3 px-5 py-3 bg-white border-b border-gray-50 last:border-b-0 hover:bg-gray-50 transition">
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800">{{ $service->name }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $service->duration_label }}</div>
                    </div>
                    <button wire:click="openEditService({{ $service->id }})"
                        class="text-xs px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-white text-gray-600 transition">
                        Editar
                    </button>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif
    </div>

    {{-- ── Modal: Category form ─────────────────────────────── --}}
    @if($showCategoryForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showCategoryForm', false)"></div>
            <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <h2 class="text-base font-semibold text-gray-900">
                        {{ $editingCategoryId ? 'Editar categoría' : 'Nueva categoría' }}
                    </h2>
                    <button wire:click="$set('showCategoryForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="overflow-y-auto px-6 py-5">
                    <form wire:submit="saveCategory" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Negocio <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="categoryClientId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Selecciona un negocio</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('categoryClientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="categoryName" type="text" placeholder="Ej: Cortes de cabello"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('categoryName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        {{-- Ícono de la categoría --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Ícono
                                <span class="text-gray-400 font-normal">(opcional)</span>
                            </label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['✂️','💇','💈','💅','💆','🧖','💄','🪒','🧴','💋','🪞','🛁','🧼','🫧','🪮','🌸','🌺','🌿','💎','✨'] as $e)
                                <button type="button" wire:click="$set('categoryEmoji', '{{ $categoryEmoji === $e ? '' : $e }}')"
                                    class="w-9 h-9 flex items-center justify-center rounded-lg text-lg border-2 transition-all
                                        {{ $categoryEmoji === $e ? 'border-indigo-400 bg-indigo-50 shadow-sm' : 'border-gray-100 bg-gray-50 hover:border-gray-200 hover:bg-white' }}">
                                    {{ $e }}
                                </button>
                                @endforeach
                                @if($categoryEmoji)
                                <button type="button" wire:click="$set('categoryEmoji', '')"
                                    class="w-9 h-9 flex items-center justify-center rounded-lg text-xs border-2 border-dashed border-gray-300 text-gray-400 hover:border-red-300 hover:text-red-400 transition-all">
                                    ✕
                                </button>
                                @endif
                            </div>
                        </div>

                        {{-- Color identificador --}}
                        <div class="pt-1 border-t border-gray-100">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Color identificador</label>
                            <div class="flex flex-wrap items-center gap-2">
                                @foreach(['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9'] as $swatch)
                                <button type="button"
                                    wire:click="$set('categoryColor', '{{ $swatch }}')"
                                    class="w-7 h-7 rounded-full border-2 transition-all"
                                    style="background-color: {{ $swatch }}; border-color: {{ $categoryColor === $swatch ? '#1e293b' : 'transparent' }}; box-shadow: {{ $categoryColor === $swatch ? '0 0 0 2px white, 0 0 0 4px '.$swatch : 'none' }};">
                                </button>
                                @endforeach
                                {{-- Color personalizado --}}
                                <label class="relative w-7 h-7 rounded-full overflow-hidden border-2 border-dashed border-gray-300 hover:border-gray-400 cursor-pointer transition-all"
                                       style="{{ !in_array($categoryColor, ['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9']) ? 'background-color:'.$categoryColor.'; border-color:#1e293b; box-shadow: 0 0 0 2px white, 0 0 0 4px '.$categoryColor : '' }}">
                                    <input type="color" wire:model.live="categoryColor" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    @if(in_array($categoryColor, ['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9']))
                                    <svg class="w-3.5 h-3.5 text-gray-400 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                    </svg>
                                    @endif
                                </label>
                            </div>
                        </div>
                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingCategoryId ? 'Guardar' : 'Crear categoría' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showCategoryForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal: Service form ──────────────────────────────── --}}
    @if($showServiceForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="absolute inset-0 bg-black/40" wire:click="$set('showServiceForm', false)"></div>
            <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <h2 class="text-base font-semibold text-gray-900">
                        {{ $editingServiceId ? 'Editar servicio' : 'Nuevo servicio' }}
                    </h2>
                    <button wire:click="$set('showServiceForm', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="overflow-y-auto px-6 py-5">
                    <form wire:submit="saveService" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="serviceName" type="text" placeholder="Ej: Corte dama"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            @error('serviceName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Duración (min) <span class="text-red-500">*</span>
                                </label>
                                <input wire:model="serviceDuration" type="number" min="5" max="480" placeholder="60"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                                @error('serviceDuration') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Precio</label>
                                <input wire:model="servicePrice" type="number" step="0.01" min="0" placeholder="35000"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Negocio <span class="text-red-500">*</span>
                            </label>
                            <select wire:model.live="serviceClientId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Selecciona un negocio</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('serviceClientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        @if($serviceClientId && $this->clientCategories->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Categoría</label>
                            <select wire:model="serviceCategoryId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Sin categoría</option>
                                @foreach($this->clientCategories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->emoji }} {{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        @if($serviceClientId && $this->clientBranches->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Sucursal</label>
                            <select wire:model="serviceBranchId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 bg-white">
                                <option value="">Todas las sucursales</option>
                                @foreach($this->clientBranches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        {{-- Nota informativa: asignación de profesionales gestionada desde Profesionales --}}
                        <div class="flex items-start gap-2.5 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                            <svg class="w-4 h-4 text-blue-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-xs text-blue-600 leading-relaxed">
                                La asignación de profesionales a este servicio se gestiona desde la sección
                                <strong>Profesionales</strong>, en el perfil de cada uno.
                            </p>
                        </div>
                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove>{{ $editingServiceId ? 'Guardar' : 'Crear servicio' }}</span>
                                <span wire:loading>Guardando...</span>
                            </button>
                            <button type="button" wire:click="$set('showServiceForm', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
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
        title="{{ $confirmType === 'category' ? 'Eliminar categoría' : 'Eliminar servicio' }}"
        message="{{ $confirmType === 'category' ? 'Se eliminará la categoría y sus servicios quedarán sin categoría. ¿Continuar?' : '¿Estás seguro de que deseas eliminar este servicio?' }}"
        action="confirmDelete"
        label="Sí, eliminar"
    />

    {{-- ── Modal: asignar profesionales a servicio ──────────────── --}}
    @if($showStaffModal)
    @php $modalService = \App\Models\Service::find($staffModalServiceId); @endphp
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40"
         x-data
         @keydown.escape.window="$wire.closeStaffModal()"
         @click.self="$wire.closeStaffModal()">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md flex flex-col max-h-[90vh]"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Profesionales</h3>
                    <p class="text-xs text-gray-400 mt-0.5 truncate max-w-[260px]">{{ $modalService?->name ?? '—' }}</p>
                </div>
                <button wire:click="closeStaffModal"
                    class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="overflow-y-auto flex-1 px-6 py-4 space-y-2">
                @forelse($clientStaff as $staff)
                    @php $checked = in_array((string)$staff->id, $staffModalIds); @endphp
                    <label class="flex items-center gap-3 p-3 rounded-xl cursor-pointer border-2 transition-all
                        {{ $checked ? 'border-indigo-300 bg-indigo-50' : 'border-gray-100 hover:border-indigo-200 hover:bg-gray-50' }}">
                        <input type="checkbox"
                            wire:model.live="staffModalIds"
                            value="{{ $staff->id }}"
                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 shrink-0">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                             style="background-color: {{ $staff->color ?: '#6366f1' }}">
                            @if($staff->avatar_path)
                                <img src="{{ asset('uploads/' . $staff->avatar_path) }}" class="w-full h-full rounded-full object-cover">
                            @else
                                {{ strtoupper(mb_substr($staff->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="text-sm font-medium text-gray-800">{{ $staff->name }}</span>
                    </label>
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">No hay profesionales activos en este negocio.</p>
                @endforelse
            </div>

            <div class="px-6 pb-4 pt-2 border-t border-gray-100">
                <p class="text-xs text-gray-400 mb-4">Sin selección = cualquier profesional puede realizar este servicio.</p>
                <div class="flex gap-3">
                    <button wire:click="saveStaffModal"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-70"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition">
                        <span wire:loading.remove wire:target="saveStaffModal">Guardar</span>
                        <span wire:loading wire:target="saveStaffModal">Guardando...</span>
                    </button>
                    <button wire:click="closeStaffModal"
                        class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
