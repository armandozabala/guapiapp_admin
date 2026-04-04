<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Negocios</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona los negocios conectados a WhatsApp</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar negocio
        </button>
    </div>

    {{-- Lista --}}
    <div class="space-y-3">
        @foreach($clients as $client)
            <div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center justify-between hover:shadow-sm transition">
                <div class="flex items-center gap-4">
                    {{-- Icon --}}
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">{{ $client->name }}</div>
                        <div class="text-xs text-gray-400 mt-0.5 font-mono">{{ $client->phone_number_id }}</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    {{-- Status badge --}}
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full
                        {{ $client->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $client->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $client->active ? 'Activo' : 'Pausado' }}
                    </span>

                    {{-- Actions --}}
                    <a href="{{ route('clients.services', $client) }}"
                       class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        Servicios
                    </a>
                    <a href="{{ route('portal.agenda', $client->portal_token) }}"
                       target="_blank"
                       class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-blue-600 transition font-medium">
                        Portal
                    </a>
                    <button wire:click="openEdit({{ $client->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        Editar
                    </button>
                    <button wire:click="toggleActive({{ $client->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        {{ $client->active ? 'Pausar' : 'Activar' }}
                    </button>
                    <button wire:click="askDelete({{ $client->id }})"
                        class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                        Eliminar
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $clients->links() }}</div>

    {{-- ── Slide-over formulario ───────────────────────────── --}}
    @if($showForm)
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-black/30 z-40"
             wire:click="closeForm"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"></div>

        {{-- Panel --}}
        <div class="fixed inset-y-0 right-0 w-full max-w-lg bg-white shadow-2xl z-50 flex flex-col"
             x-data
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b">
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
            <div class="flex-1 overflow-y-auto px-6 py-6">
                <livewire:clients.client-form
                    :client-id="$editingId"
                    :key="'form-'.($editingId ?? 'new')"
                    x-on:client-saved.window="$wire.closeForm()"
                />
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
