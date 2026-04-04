<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Negocios</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona los negocios conectados a WhatsApp</p>
        </div>
        @can('manage-clients')
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar negocio
        </button>
        @endcan
    </div>

    {{-- Lista --}}
    @forelse($clients as $client)
        <div class="bg-white border border-gray-200 rounded-xl p-4 mb-3 hover:shadow-sm transition">
            <div class="flex items-center gap-4">

                {{-- Logo / Avatar --}}
                <div class="w-12 h-12 rounded-xl overflow-hidden shrink-0 bg-green-50 flex items-center justify-center border border-gray-100">
                    @if($client->logo_path)
                        <img src="{{ asset('storage/' . $client->logo_path) }}"
                             alt="{{ $client->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-semibold text-gray-900">{{ $client->name }}</span>
                        <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                            {{ $client->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $client->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ $client->active ? 'Activo' : 'Pausado' }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3 mt-1 text-xs text-gray-400 flex-wrap">
                        <span class="font-mono">{{ $client->phone_number_id }}</span>
                        @if($client->email)
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                {{ $client->email }}
                            </span>
                        @endif
                        @if($client->address)
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $client->address }}
                            </span>
                        @endif
                    </div>

                    @if($client->description)
                        <p class="text-xs text-gray-400 mt-1 truncate max-w-md">{{ $client->description }}</p>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 shrink-0 flex-wrap justify-end">
                    <a href="{{ route('clients.services', $client) }}"
                       class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Servicios
                    </a>
                    <a href="{{ route('portal.agenda', $client->portal_token) }}" target="_blank"
                       class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-blue-200 rounded-lg hover:bg-blue-50 text-blue-600 transition font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Portal
                    </a>
                    @can('manage-clients')
                    <button wire:click="openEdit({{ $client->id }})"
                        class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Editar
                    </button>
                    <button wire:click="toggleActive({{ $client->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        {{ $client->active ? 'Pausar' : 'Activar' }}
                    </button>
                    <button wire:click="askDelete({{ $client->id }})"
                        class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Eliminar
                    </button>
                    @endcan
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-16 text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <p class="text-sm font-medium">No hay negocios todavía</p>
            <p class="text-xs mt-1">Agrega tu primer negocio para comenzar</p>
        </div>
    @endforelse

    <div class="mt-4">{{ $clients->links() }}</div>

    {{-- ── Modal formulario ───────────────────────────────── --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">

            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/40" wire:click="closeForm"></div>

            {{-- Dialog --}}
            <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ $editingId ? 'Editar negocio' : 'Nuevo negocio' }}
                        </h2>
                        <p class="text-sm text-gray-500 mt-0.5">
                            {{ $editingId ? 'Modifica los datos del negocio' : 'Conecta un nuevo negocio de WhatsApp' }}
                        </p>
                    </div>
                    <button wire:click="closeForm"
                        class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Form content --}}
                <div class="overflow-y-auto px-6 py-6">
                    <livewire:clients.client-form
                        :client-id="$editingId"
                        :key="'form-'.($editingId ?? 'new')"
                    />
                </div>
            </div>
        </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar negocio"
        message="¿Estás seguro de que deseas eliminar este negocio? Se perderán todas las conversaciones y datos asociados."
        action="delete"
        label="Sí, eliminar"
    />
</div>
