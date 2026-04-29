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
    @php $activeBranch = $branches->firstWhere('id', $filterBranchId); @endphp
    <div class="mb-4">
        <div x-data="{ openBr: false }" class="relative w-full sm:w-auto sm:inline-block">
            <button type="button" @click="openBr = !openBr"
                class="w-full sm:w-auto flex items-center gap-2 border rounded-xl px-3 py-2.5 sm:py-2 text-sm font-medium transition
                    {{ $filterBranchId ? 'border-green-300 bg-green-50 text-green-800' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50' }}">
                <svg class="w-4 h-4 shrink-0 {{ $filterBranchId ? 'text-green-500' : 'text-gray-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="flex-1 text-left truncate">
                    {{ $filterBranchId ? ($activeBranch?->name ?? 'Sucursal') : 'Todas las sucursales' }}
                </span>
                <svg class="w-3 h-3 text-gray-400 transition-transform shrink-0" :class="openBr ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="openBr" @click.outside="openBr = false" x-cloak
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute left-0 top-full mt-1 w-full sm:w-60 bg-white border border-gray-200 rounded-xl shadow-lg z-50 py-1.5 max-h-80 overflow-y-auto">

                <button type="button" wire:click="$set('filterBranchId', null)" @click="openBr = false"
                    class="w-full text-left px-3 py-2.5 text-sm flex items-center gap-2 transition
                        {{ !$filterBranchId ? 'bg-gray-50 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="flex-1">Todas las sucursales</span>
                    @if(!$filterBranchId)
                        <svg class="w-3.5 h-3.5 shrink-0 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>

                @foreach($branches as $b)
                <button type="button" wire:click="$set('filterBranchId', {{ $b->id }})" @click="openBr = false"
                    class="w-full text-left px-3 py-2.5 text-sm flex items-center gap-2 transition
                        {{ (int)$filterBranchId === $b->id ? 'bg-green-50 text-green-900 font-semibold' : 'text-gray-700 hover:bg-green-50' }}">
                    <svg class="w-3.5 h-3.5 shrink-0 {{ (int)$filterBranchId === $b->id ? 'text-green-500' : 'text-gray-400' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="flex-1 truncate">{{ $b->name }}</span>
                    @if((int)$filterBranchId === $b->id)
                        <svg class="w-3.5 h-3.5 shrink-0 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endforeach
            </div>
        </div>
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

    {{-- Create form (only when showForm and NOT editing an existing service) --}}
    @if($showForm && !$editingId)
        <form wire:submit="save"
            class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-5 space-y-4">
            <h4 class="text-sm font-semibold text-gray-700">Nuevo servicio</h4>

            <div class="flex gap-3 items-start flex-wrap sm:flex-nowrap">
                <div class="flex-1 min-w-0">
                    <input wire:model="name" type="text" placeholder="Nombre del servicio"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="w-36 shrink-0">
                    <div class="relative">
                        <input wire:model="duration_minutes" type="number" placeholder="30" min="5" max="480"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <span class="absolute right-3 top-2.5 text-xs text-gray-400">min</span>
                    </div>
                    @error('duration_minutes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="w-36 shrink-0">
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-xs text-gray-400">$</span>
                        <input wire:model="price" type="number" placeholder="0.00" min="0" step="0.01"
                            class="w-full border border-gray-300 rounded-lg pl-6 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            @if($clientStaff->isNotEmpty())
            <div class="border-t border-gray-200 pt-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    ¿Quién ofrece este servicio?
                    <span class="normal-case font-normal text-gray-400 ml-1">
                        (dejar vacío = todos los profesionales)
                    </span>
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach($clientStaff as $staff)
                        @php $selected = in_array((string)$staff->id, $selectedStaffIds); @endphp
                        <button type="button"
                            wire:click="toggleStaff({{ $staff->id }})"
                            class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-xs font-medium transition select-none
                                {{ $selected
                                    ? 'bg-green-50 border-green-400 text-green-700'
                                    : 'bg-gray-100 border-gray-200 text-gray-400' }}">
                            @if($staff->color)
                                <span class="w-2 h-2 rounded-full shrink-0"
                                    style="{{ $selected ? 'background-color: ' . $staff->color : 'background-color: #d1d5db' }}"></span>
                            @endif
                            {{ $staff->name }}
                            @if($selected)
                                <svg class="w-3 h-3 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            @else
                                <svg class="w-3 h-3 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="flex gap-2 pt-1">
                <button type="submit"
                    class="bg-green-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700 transition">
                    Guardar
                </button>
                <button type="button" wire:click="$set('showForm', false)"
                    class="border border-gray-300 px-4 py-2.5 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </button>
            </div>
        </form>
    @endif

    <div class="space-y-2">
        @forelse($services as $service)
            {{-- Service row --}}
            <div class="flex items-center justify-between bg-white border rounded-xl px-4 py-3 hover:shadow-sm transition
                {{ $editingId === $service->id ? 'border-blue-300 shadow-sm' : 'border-gray-200' }}">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-medium text-sm text-gray-900">{{ $service->name }}</span>
                            <span class="text-gray-400 text-xs">{{ $service->duration_label }}</span>
                            @if($service->price)
                                <span class="text-gray-500 text-xs font-medium">${{ number_format($service->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        @php
                            $allAssigned = $service->staffMembers->isEmpty()
                                || ($clientStaff->count() > 0 && $service->staffMembers->count() >= $clientStaff->count());
                        @endphp
                        <div class="flex items-center gap-1 mt-1 flex-wrap">
                            @if($allAssigned)
                                <button wire:click="openStaffModal({{ $service->id }})"
                                    class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-indigo-50 border border-dashed border-indigo-300 text-indigo-500 hover:bg-indigo-100 transition cursor-pointer">
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Asignar profesionales
                                </button>
                            @else
                                <button wire:click="openStaffModal({{ $service->id }})"
                                    class="inline-flex items-center gap-1 flex-wrap hover:opacity-75 transition cursor-pointer"
                                    style="background:none;border:none;padding:0;">
                                    @foreach($service->staffMembers as $sm)
                                        <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                            @if($sm->color)
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: {{ $sm->color }}"></span>
                                            @endif
                                            {{ $sm->name }}
                                        </span>
                                    @endforeach
                                    <span class="text-[10px] text-gray-400 hover:text-indigo-500 transition">✎</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                        {{ $service->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $service->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $service->active ? 'Activo' : 'Inactivo' }}
                    </span>
                    <button wire:click="openEdit({{ $service->id }})"
                        class="text-xs px-3 py-1.5 border rounded-lg transition font-medium
                            {{ $editingId === $service->id
                                ? 'border-blue-300 bg-blue-50 text-blue-700'
                                : 'border-gray-200 hover:bg-gray-50 text-gray-700' }}">
                        {{ $editingId === $service->id ? 'Cerrar' : 'Editar' }}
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

            {{-- Inline edit form for this service --}}
            @if($editingId === $service->id)
                <form wire:submit="save"
                    class="bg-blue-50 border border-blue-200 rounded-xl p-4 space-y-4 -mt-1">
                    <h4 class="text-sm font-semibold text-blue-700 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Editando: {{ $service->name }}
                    </h4>

                    <div class="flex gap-3 items-start flex-wrap sm:flex-nowrap">
                        <div class="flex-1 min-w-0">
                            <input wire:model="name" type="text" placeholder="Nombre del servicio"
                                class="w-full border border-blue-200 bg-white rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="w-36 shrink-0">
                            <div class="relative">
                                <input wire:model="duration_minutes" type="number" placeholder="30" min="5" max="480"
                                    class="w-full border border-blue-200 bg-white rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                                <span class="absolute right-3 top-2.5 text-xs text-gray-400">min</span>
                            </div>
                            @error('duration_minutes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="w-36 shrink-0">
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-xs text-gray-400">$</span>
                                <input wire:model="price" type="number" placeholder="0.00" min="0" step="0.01"
                                    class="w-full border border-blue-200 bg-white rounded-lg pl-6 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
                            </div>
                            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    @if($clientStaff->isNotEmpty())
                    <div class="border-t border-blue-200 pt-3">
                        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider mb-2">
                            ¿Quién ofrece este servicio?
                            <span class="normal-case font-normal text-blue-400 ml-1">
                                (dejar vacío = todos los profesionales)
                            </span>
                        </p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($clientStaff as $staff)
                                @php $selected = in_array((string)$staff->id, $selectedStaffIds); @endphp
                                <button type="button"
                                    wire:click="toggleStaff({{ $staff->id }})"
                                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-xs font-medium transition select-none
                                        {{ $selected
                                            ? 'bg-green-50 border-green-400 text-green-700'
                                            : 'bg-gray-100 border-gray-200 text-gray-400' }}">
                                    @if($staff->color)
                                        <span class="w-2 h-2 rounded-full shrink-0"
                                            style="{{ $selected ? 'background-color: ' . $staff->color : 'background-color: #d1d5db' }}"></span>
                                    @endif
                                    {{ $staff->name }}
                                    @if($selected)
                                        <svg class="w-3 h-3 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <svg class="w-3 h-3 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="flex gap-2 pt-1">
                        <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                            Guardar cambios
                        </button>
                        <button type="button" wire:click="openEdit({{ $service->id }})"
                            class="border border-blue-200 px-4 py-2.5 rounded-lg text-sm text-blue-700 hover:bg-blue-100 transition">
                            Cancelar
                        </button>
                    </div>
                </form>
            @endif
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

    {{-- ── Modal: asignar profesionales a servicio ──────────────── --}}
    @if($showStaffModal)
    @php $modalService = $services->firstWhere('id', $staffModalServiceId); @endphp
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40"
         x-data
         @keydown.escape.window="$wire.closeStaffModal()">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md flex flex-col max-h-[90vh]"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Profesionales</h3>
                    <p class="text-xs text-gray-400 mt-0.5 truncate max-w-[260px]">{{ $modalService?->name }}</p>
                </div>
                <button wire:click="closeStaffModal"
                    class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Lista de profesionales --}}
            <div class="overflow-y-auto flex-1 px-6 py-4 space-y-2">
                @forelse($clientStaff as $staff)
                    @php $checked = in_array((string)$staff->id, $staffModalIds); @endphp
                    <label class="flex items-center gap-3 p-3 rounded-xl cursor-pointer border-2 transition-all
                        {{ $checked ? 'border-indigo-300 bg-indigo-50' : 'border-gray-100 hover:border-indigo-200 hover:bg-gray-50' }}">
                        <input type="checkbox"
                            wire:model="staffModalIds"
                            value="{{ $staff->id }}"
                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 shrink-0">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                             style="background-color: {{ $staff->color ?? '#6366f1' }}">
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

            {{-- Nota y footer --}}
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
