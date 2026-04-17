<div class="p-3 sm:p-6 overflow-auto h-full">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3 mb-4 sm:mb-6">
        <div class="min-w-0">
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">Negocios</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Gestiona los negocios conectados</p>
        </div>
        @can('manage-clients')
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-indigo-600 text-white px-3 sm:px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium shrink-0">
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
        <div class="bg-white border border-gray-200 rounded-xl mb-2.5 sm:mb-3 hover:shadow-md transition"
             style="border-left: 4px solid {{ $accent }};">

            <div class="p-3 sm:p-4">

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
                    <div class="flex items-start gap-2 flex-wrap">
                        <span class="font-semibold text-gray-900 text-sm truncate flex-1 min-w-0">{{ $client->name }}</span>
                        <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-medium px-2 py-0.5 rounded-full shrink-0
                            {{ $client->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $client->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ $client->active ? 'Activo' : 'Pausado' }}
                        </span>
                    </div>

                    <div class="mt-1 space-y-0.5 text-xs text-gray-500">
                        @if($client->phone_number_id)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3 h-3 shrink-0 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                            </svg>
                            <span class="font-mono text-[11px] truncate">{{ $client->phone_number_id }}</span>
                        </div>
                        @endif
                        @if($client->email)
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3 h-3 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="truncate">{{ $client->email }}</span>
                        </div>
                        @endif
                    </div>

                    @if($client->description)
                        <p class="text-xs text-gray-400 mt-1 line-clamp-2 sm:truncate">{{ $client->description }}</p>
                    @endif
                </div>
            </div>

            {{-- Fila inferior: botones de acción --}}
            <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap mt-3 pt-3 border-t border-gray-100">
                <a href="{{ route('portal.agenda', $client->portal_token) }}" target="_blank"
                   class="inline-flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-blue-200 rounded-lg hover:bg-blue-50 text-blue-600 transition font-medium"
                   title="Abrir portal">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Portal</span>
                </a>

                {{-- Booking link --}}
                @if($client->portal_token)
                <a href="{{ route('portal.booking', $client->portal_token) }}" target="_blank"
                   class="inline-flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-emerald-200 text-emerald-600 rounded-lg hover:bg-emerald-50 transition font-medium"
                   title="Abrir link de reserva">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span class="hidden sm:inline">Link reserva</span>
                    <span class="sm:hidden">Reserva</span>
                </a>
                @endif

                @can('manage-clients')
                <button wire:click="openEdit({{ $client->id }})"
                    class="inline-flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium"
                    title="Editar">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Editar</span>
                </button>
                <button wire:click="toggleActive({{ $client->id }})"
                    class="flex items-center gap-1 text-xs px-2.5 sm:px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium"
                    title="{{ $client->active ? 'Pausar' : 'Activar' }}">
                    @if($client->active)
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Pausar</span>
                    @else
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Activar</span>
                    @endif
                </button>
                <button wire:click="askDelete({{ $client->id }})"
                    class="flex items-center justify-center w-8 h-8 sm:w-auto sm:h-auto sm:px-3 sm:py-1.5 sm:gap-1 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium sm:ml-auto text-xs"
                    title="Eliminar">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <span class="hidden sm:inline">Eliminar</span>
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
                <div class="flex items-center justify-between px-4 sm:px-6 py-4 border-b shrink-0">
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
                <div class="flex border-b shrink-0 px-2 sm:px-6 bg-gray-50 overflow-x-auto [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <button wire:click="setModalTab('info')"
                        class="shrink-0 px-3 sm:px-4 py-3 text-sm font-medium border-b-2 transition-colors
                            {{ $activeModalTab === 'info'
                                ? 'border-indigo-500 text-indigo-600'
                                : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                        Info del negocio
                    </button>
                    <button wire:click="setModalTab('branches')"
                        class="shrink-0 px-3 sm:px-4 py-3 text-sm font-medium border-b-2 transition-colors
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
                        <div class="p-4 sm:p-6">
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
