<div class="p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Negocios</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestiona los negocios conectados</p>
        </div>
        @can('manage-clients')
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar
        </button>
        @endcan
    </div>

    {{-- Lista --}}
    @forelse($clients as $client)
        @php $accent = $client->color ?? '#e2e8f0'; @endphp
        <div class="bg-white border border-gray-200 rounded-xl mb-3 hover:shadow-md transition"
             style="border-left: 4px solid {{ $accent }};">

            <div class="p-4">

            {{-- Fila superior: avatar + info --}}
            <div class="flex items-start gap-3">

                {{-- Logo / Avatar con color del negocio como fondo si no hay logo --}}
                <div class="w-11 h-11 rounded-xl overflow-hidden shrink-0 flex items-center justify-center border border-white/50"
                     style="{{ $client->logo_path ? '' : 'background-color: '.$accent.'22;' }}">
                    @if($client->logo_path)
                        <img src="{{ $client->logo_url }}"
                             alt="{{ $client->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             style="color: {{ $accent }}">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-semibold text-gray-900 text-sm">{{ $client->name }}</span>
                        <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                            {{ $client->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $client->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ $client->active ? 'Activo' : 'Pausado' }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2 mt-1 text-xs text-gray-400 flex-wrap">
                        <span class="font-mono truncate max-w-[140px] sm:max-w-none">{{ $client->phone_number_id }}</span>
                        @if($client->email)
                            <span class="hidden sm:flex items-center gap-1">
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="truncate">{{ $client->email }}</span>
                            </span>
                        @endif
                    </div>

                    @if($client->description)
                        <p class="text-xs text-gray-400 mt-1 truncate">{{ $client->description }}</p>
                    @endif
                </div>
            </div>

            {{-- Fila inferior: botones de acción --}}
            <div class="flex items-center gap-2 flex-wrap mt-3 pt-3 border-t border-gray-100">
                <a href="{{ route('portal.agenda', $client->portal_token) }}" target="_blank"
                   class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-blue-200 rounded-lg hover:bg-blue-50 text-blue-600 transition font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Portal
                </a>

                {{-- Share booking link --}}
                <div x-data="{ copied_{{ $client->id }}: false }">
                    <button
                        @click="navigator.clipboard.writeText('{{ route('portal.booking', $client->portal_token) }}').then(() => { copied_{{ $client->id }} = true; setTimeout(() => copied_{{ $client->id }} = false, 2000) })"
                        class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border rounded-lg transition font-medium"
                        :class="copied_{{ $client->id }} ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50'">
                        <template x-if="!copied_{{ $client->id }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                        </template>
                        <template x-if="copied_{{ $client->id }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </template>
                        <span x-text="copied_{{ $client->id }} ? 'Copiado' : 'Link reserva'"></span>
                    </button>
                </div>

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
                    class="inline-flex items-center gap-1 text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium ml-auto">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Eliminar
                </button>
                @endcan
            </div>

            </div>{{-- /relative p-4 --}}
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
            <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <h2 class="text-base font-semibold text-gray-900">
                        {{ $editingId ? 'Editar negocio' : 'Nuevo negocio' }}
                    </h2>
                    <button wire:click="closeForm"
                        class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Tabs (only when editing) --}}
                @if($editingId)
                <div class="flex border-b shrink-0 px-6 bg-gray-50">
                    <button wire:click="setModalTab('info')"
                        class="px-4 py-3 text-sm font-medium border-b-2 transition-colors
                            {{ $activeModalTab === 'info'
                                ? 'border-indigo-500 text-indigo-600'
                                : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                        Info del negocio
                    </button>
                    <button wire:click="setModalTab('branches')"
                        class="px-4 py-3 text-sm font-medium border-b-2 transition-colors
                            {{ $activeModalTab === 'branches'
                                ? 'border-indigo-500 text-indigo-600'
                                : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                        Sucursales
                    </button>
                </div>
                @endif

                {{-- Tab content --}}
                <div class="overflow-y-auto flex-1">
                    @if($activeModalTab === 'info')
                        <div class="p-6">
                            <livewire:clients.client-form :clientId="$editingId" :key="'client-form-'.($editingId ?? 'new')" />
                        </div>
                    @elseif($activeModalTab === 'branches' && $editingId)
                        @php $client = \App\Models\Client::find($editingId) @endphp
                        @if($client)
                            <livewire:clients.branch-list :client="$client" :key="'branch-list-'.$editingId" />
                        @endif
                    @endif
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
