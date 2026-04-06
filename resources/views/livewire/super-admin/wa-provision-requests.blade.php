<div class="p-6 overflow-auto h-full space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Solicitudes de WhatsApp</h1>
            <p class="text-sm text-gray-400 mt-0.5">Activaciones de números de WhatsApp Business · {{ $requests->total() }} {{ $requests->total() === 1 ? 'solicitud' : 'solicitudes' }}</p>
        </div>
        @if($pendingCount > 0)
            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 border border-amber-200 text-sm font-semibold px-3 py-1.5 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                {{ $pendingCount }} pendiente{{ $pendingCount !== 1 ? 's' : '' }}
            </span>
        @endif
    </div>

    {{-- Filtros --}}
    <div class="flex flex-wrap gap-2">
        @foreach(['' => 'Todas', 'pending' => 'Pendientes', 'processing' => 'En proceso', 'completed' => 'Completadas', 'rejected' => 'Rechazadas'] as $val => $label)
            <button wire:click="$set('filterStatus', '{{ $val }}')"
                class="text-xs px-3 py-1.5 rounded-full font-medium border transition
                    {{ $filterStatus === $val
                        ? 'bg-gray-900 text-white border-gray-900'
                        : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Tabla --}}
    @if($requests->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
            <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-sm font-semibold text-gray-500">Sin solicitudes{{ $filterStatus ? ' con este estado' : '' }}</p>
            <p class="text-xs text-gray-400 mt-1">Cuando un admin solicite un número aparecerá aquí</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/60">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Negocio</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider hidden md:table-cell">Número solicitado</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider hidden lg:table-cell">Solicitado por</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider hidden md:table-cell">Fecha</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($requests as $req)
                        @php
                            $statusStyles = [
                                'pending'    => 'bg-amber-50 text-amber-700',
                                'processing' => 'bg-blue-50 text-blue-700',
                                'completed'  => 'bg-emerald-50 text-emerald-700',
                                'rejected'   => 'bg-red-50 text-red-600',
                            ];
                            $dotStyles = [
                                'pending'    => 'bg-amber-500',
                                'processing' => 'bg-blue-500',
                                'completed'  => 'bg-emerald-500',
                                'rejected'   => 'bg-red-400',
                            ];
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                                        <span class="text-green-700 text-sm font-bold">
                                            {{ strtoupper(mb_substr($req->client->name ?? '?', 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $req->client->name ?? '—' }}</p>
                                        <p class="text-xs text-gray-400">{{ $req->tenant->name ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 hidden md:table-cell">
                                <span class="font-mono text-sm text-gray-700 font-medium">{{ $req->requested_phone }}</span>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500 hidden lg:table-cell">
                                {{ $req->requestedBy->name ?? '—' }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500 hidden md:table-cell">
                                {{ $req->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $statusStyles[$req->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotStyles[$req->status] ?? 'bg-gray-400' }}"></span>
                                    {{ $req->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    @if($req->status === 'pending')
                                        <button wire:click="markProcessing({{ $req->id }})"
                                            class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                            title="Marcar en proceso">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                        </button>
                                    @endif
                                    @if(in_array($req->status, ['pending', 'processing']))
                                        <button wire:click="openComplete({{ $req->id }})"
                                            class="p-1.5 text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition"
                                            title="Completar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </button>
                                        <button wire:click="reject({{ $req->id }})"
                                            wire:confirm="¿Rechazar esta solicitud?"
                                            class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                            title="Rechazar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    @endif
                                    @if($req->superadmin_notes)
                                        <span class="text-xs text-gray-400 italic ml-1 hidden lg:inline">{{ $req->superadmin_notes }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{ $requests->links() }}

    {{-- Modal completar --}}
    @if($completingId)
    <div class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4" wire:click.self="cancelComplete">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md z-50">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Completar activación</h3>
                </div>
                <button wire:click="cancelComplete" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4">
                <p class="text-sm text-gray-500">Ingresá las credenciales obtenidas de Meta Business tras registrar el número.</p>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Phone Number ID <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="phone_number_id" type="text"
                        placeholder="Ej: 123456789012345"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition">
                    @error('phone_number_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Access Token <span class="text-red-500">*</span>
                    </label>
                    <textarea wire:model="wa_access_token" rows="3"
                        placeholder="EAAxxxxxxxxxx..."
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition resize-none"></textarea>
                    @error('wa_access_token') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Notas internas <span class="text-gray-400 font-normal normal-case">(opcional)</span>
                    </label>
                    <input wire:model="superadmin_notes" type="text"
                        placeholder="Ej: WABA 123 — System User permanente"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 px-6 py-4 border-t border-gray-100">
                <button type="button" wire:click="cancelComplete"
                    class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="button" wire:click="complete"
                    wire:loading.attr="disabled"
                    wire:loading.class="opacity-70"
                    class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition">
                    <span wire:loading.remove wire:target="complete">Activar y notificar</span>
                    <span wire:loading wire:target="complete">Guardando...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

</div>
