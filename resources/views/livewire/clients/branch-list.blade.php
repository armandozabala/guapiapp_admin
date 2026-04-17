<div class="p-3 sm:p-5">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-2 mb-4">
        <div>
            <h3 class="font-semibold text-gray-900 text-sm">Sedes</h3>
            <p class="text-xs text-gray-400 mt-0.5">La sede principal es el negocio registrado. Podés agregar sedes adicionales.</p>
        </div>
        @if(!$showForm || $editingId)
        <button wire:click="openCreate"
            class="flex items-center gap-1.5 text-sm bg-indigo-600 text-white px-3 py-2 rounded-lg hover:bg-indigo-700 transition font-medium shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva sede
        </button>
        @endif
    </div>

    {{-- ── Formulario inline (crear) ── --}}
    @if($showForm && !$editingId)
    <div class="mb-4 border-2 border-indigo-200 bg-indigo-50/40 rounded-xl overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 bg-white border-b border-indigo-100">
            <span class="text-sm font-semibold text-indigo-700">Nueva sucursal</span>
            <button wire:click="$set('showForm', false)" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form wire:submit="save" class="px-4 py-4 space-y-3">
            @include('livewire.clients.branch-form-fields')
            <div class="flex gap-2 pt-1">
                <button type="submit"
                    class="flex-1 bg-indigo-600 text-white py-2.5 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition"
                    wire:loading.attr="disabled" wire:loading.class="opacity-70">
                    <span wire:loading.remove wire:target="save">Crear sucursal</span>
                    <span wire:loading wire:target="save">Guardando...</span>
                </button>
                <button type="button" wire:click="$set('showForm', false)"
                    class="px-4 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- Lista --}}
    <div class="space-y-2">
        @forelse($branches as $branch)
        <div class="bg-white border rounded-xl overflow-hidden
            {{ $editingId === $branch->id ? 'border-indigo-200 ring-1 ring-indigo-200' : 'border-gray-200' }}">

            {{-- Fila de la sucursal --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 px-3 sm:px-4 py-3 {{ !$branch->active ? 'opacity-60' : '' }}">
              <div class="flex items-center gap-3 flex-1 min-w-0">
                <div class="w-8 h-8 rounded-lg {{ $branch->is_main ? 'bg-indigo-100' : 'bg-gray-100' }} flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 {{ $branch->is_main ? 'text-indigo-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-medium text-sm text-gray-900">{{ $branch->name }}</span>
                        @if($branch->is_main)
                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700">Sede principal</span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full
                                {{ $branch->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $branch->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ $branch->active ? 'Activa' : 'Inactiva' }}
                            </span>
                        @endif
                        @php
                            // For sede principal: use client's WA config; for branches: use branch's own WA
                            $waPhoneId = $branch->is_main ? $client->phone_number_id : $branch->phone_number_id;
                            $waActive  = !empty($waPhoneId);
                            $waReq     = $branch->is_main
                                ? $clientWaRequest
                                : ($activeWaRequests[$branch->id] ?? null);
                        @endphp
                        @if($waActive)
                            <span class="inline-flex items-center gap-1 text-xs px-1.5 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">
                                <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                WA activo
                            </span>
                        @elseif($waReq)
                            <span class="inline-flex items-center gap-1 text-xs px-1.5 py-0.5 rounded-full
                                {{ $waReq->status === 'processing' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                <svg class="w-2.5 h-2.5 animate-pulse" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a10 10 0 100 20A10 10 0 0012 2zm1 14.5h-2v-2h2v2zm0-4h-2V7h2v5.5z"/></svg>
                                WA {{ $waReq->status === 'processing' ? 'en proceso' : 'pendiente' }}
                            </span>
                        @endif
                    </div>
                    @if($branch->is_main)
                        <p class="text-xs text-gray-400 mt-0.5">Negocio registrado · siempre activa</p>
                    @elseif($branch->address)
                        <p class="text-xs text-gray-400 truncate mt-0.5">{{ $branch->address }}</p>
                    @endif
                </div>
              </div>

                <div class="flex items-center gap-1 shrink-0 flex-wrap sm:flex-nowrap sm:self-center justify-end">
                    {{-- Botón WhatsApp --}}
                    @if($branch->is_main)
                        {{-- Sede principal: WA viene del cliente, gestión en Ajustes --}}
                        @if($waActive)
                            <span title="WhatsApp configurado en Ajustes del negocio"
                                class="w-7 h-7 flex items-center justify-center rounded-lg border border-green-200 bg-green-50 text-green-600">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </span>
                        @elseif(!$waReq)
                            <a href="{{ route('settings') }}" wire:navigate
                                title="Configurar WhatsApp en Ajustes"
                                class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 hover:text-gray-600 transition">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </a>
                        @endif
                    @else
                        {{-- Sucursales: flujo de solicitud propio --}}
                        @if($waActive)
                        <button wire:click="disconnectWa({{ $branch->id }})"
                            title="Desconectar WhatsApp"
                            class="w-7 h-7 flex items-center justify-center rounded-lg border border-red-200 text-red-500 hover:bg-red-50 transition">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </button>
                        @elseif(!$waReq)
                        <button wire:click="openWaRequest({{ $branch->id }})"
                            title="Solicitar WhatsApp"
                            class="w-7 h-7 flex items-center justify-center rounded-lg border border-green-200 text-green-600 hover:bg-green-50 transition">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </button>
                        @endif
                    @endif

                    {{-- Link reserva --}}
                    @if($branch->portal_token)
                    <a href="{{ route('portal.booking.branch', $branch->portal_token) }}" target="_blank"
                        title="Abrir portal de reservas"
                        class="w-7 h-7 flex items-center justify-center rounded-lg border border-indigo-200 text-indigo-600 hover:bg-indigo-50 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                    @endif

                    <button wire:click="openSchedule({{ $branch->id }})"
                        title="Horario"
                        class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 transition
                            {{ $scheduleOpenFor === $branch->id ? 'bg-amber-50 border-amber-200 text-amber-600' : '' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </button>

                    <button wire:click="openEdit({{ $branch->id }})"
                        title="Editar"
                        class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 transition
                            {{ $editingId === $branch->id ? 'bg-indigo-50 border-indigo-200 text-indigo-600' : '' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </button>

                    @if(!$branch->is_main)
                    <button wire:click="toggleActive({{ $branch->id }})"
                        title="{{ $branch->active ? 'Pausar' : 'Activar' }}"
                        class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 transition">
                        @if($branch->active)
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        @else
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        @endif
                    </button>
                    <button wire:click="askDelete({{ $branch->id }})"
                        title="Eliminar"
                        class="w-7 h-7 flex items-center justify-center rounded-lg border border-red-200 text-red-500 hover:bg-red-50 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                    @endif
                </div>
            </div>

            {{-- ── Formulario inline (editar) ── --}}
            @if($editingId === $branch->id)
            <div class="border-t border-indigo-100 bg-indigo-50/30 px-4 py-4">
                <p class="text-xs font-semibold text-indigo-600 mb-3">Editar sucursal</p>
                <form wire:submit="save" class="space-y-3">
                    @include('livewire.clients.branch-form-fields')
                    <div class="flex gap-2 pt-1">
                        <button type="submit"
                            class="flex-1 bg-indigo-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition"
                            wire:loading.attr="disabled" wire:loading.class="opacity-70">
                            <span wire:loading.remove wire:target="save">Guardar cambios</span>
                            <span wire:loading wire:target="save">Guardando...</span>
                        </button>
                        <button type="button" wire:click="$set('editingId', null)"
                            class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
            @endif

            {{-- Horario inline --}}
            @if($scheduleOpenFor === $branch->id)
            <div class="border-t border-amber-100 bg-amber-50/30 px-4 py-4">
                <p class="text-xs font-semibold text-amber-700 mb-3">Horario de atención</p>
                <div class="space-y-2 mb-3">
                    @foreach($dayNames as $i => $dayName)
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <label class="flex items-center cursor-pointer gap-2 w-24 sm:w-28 shrink-0">
                            <div class="relative">
                                <input type="checkbox" wire:model.live="scheduleDays.{{ $i }}.active" class="sr-only peer">
                                <div class="w-8 h-4 bg-gray-200 rounded-full peer-checked:bg-green-500 transition"></div>
                                <div class="absolute top-0.5 left-0.5 w-3 h-3 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                            </div>
                            <span class="text-sm {{ ($scheduleDays[$i]['active'] ?? false) ? 'text-gray-900 font-medium' : 'text-gray-400' }}">{{ $dayName }}</span>
                        </label>
                        @if($scheduleDays[$i]['active'] ?? false)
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
                <div class="flex gap-2">
                    <button wire:click="saveSchedule"
                        class="flex-1 bg-green-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-green-700 transition">
                        Guardar horario
                    </button>
                    <button type="button" wire:click="openSchedule({{ $branch->id }})"
                        class="px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                </div>
            </div>
            @endif
        </div>
        @empty
        <div class="text-center py-10 border-2 border-dashed border-gray-200 rounded-xl">
            <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-500">Sin sucursales registradas</p>
            <p class="text-xs text-gray-400 mt-1">Agrega la primera sede</p>
        </div>
        @endforelse
    </div>

    {{-- ── Modal solicitar WhatsApp para sucursal ─── --}}
    @if($showWaModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4"
         x-data
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">
        <div class="absolute inset-0 bg-black/50" wire:click="cancelWaRequest"></div>
        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Solicitar WhatsApp</h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        @if($waRequestBranchId)
                            @php $wb = $client->branches->find($waRequestBranchId); @endphp
                            Para: <strong>{{ $wb?->name }}</strong>
                        @endif
                    </p>
                </div>
                <button wire:click="cancelWaRequest" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 text-sm text-blue-700">
                    El equipo de Guapi gestionará la integración con Meta y configurará el número en esta sucursal.
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Número de WhatsApp <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-2">
                        <select wire:model="waRequestCode"
                            class="w-28 shrink-0 border border-gray-300 rounded-lg px-2 py-2.5 text-sm bg-white focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            @foreach(['+57'=>'🇨🇴 +57','+1'=>'🇺🇸 +1','+52'=>'🇲🇽 +52','+34'=>'🇪🇸 +34','+44'=>'🇬🇧 +44','+55'=>'🇧🇷 +55','+54'=>'🇦🇷 +54','+56'=>'🇨🇱 +56','+51'=>'🇵🇪 +51'] as $c => $l)
                                <option value="{{ $c }}">{{ $l }}</option>
                            @endforeach
                        </select>
                        <input wire:model="waRequestNumber" type="tel" placeholder="300 000 0000"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    @error('waRequestCode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    @error('waRequestNumber') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex gap-3">
                    <button wire:click="submitWaRequest"
                        class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg hover:bg-green-700 transition text-sm font-medium"
                        wire:loading.attr="disabled" wire:loading.class="opacity-70">
                        <span wire:loading.remove>Enviar solicitud</span>
                        <span wire:loading>Enviando...</span>
                    </button>
                    <button wire:click="cancelWaRequest"
                        class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar sucursal"
        message="Se eliminarán también los empleados, servicios y citas asociadas. Esta acción no se puede deshacer."
        action="delete"
        label="Sí, eliminar"
    />
</div>
