<div class="p-6 overflow-auto h-full space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">WhatsApp Business</h1>
            <p class="text-sm text-gray-400 mt-0.5">Gestión de números conectados y solicitudes de activación</p>
        </div>
        <div class="flex items-center gap-2">
            @if($pendingCount > 0)
                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 border border-amber-200 text-sm font-semibold px-3 py-1.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    {{ $pendingCount }} pendiente{{ $pendingCount !== 1 ? 's' : '' }}
                </span>
            @endif
            <button wire:click="openAssign"
                class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Asignar número
            </button>
        </div>
    </div>

    {{-- Números activos --}}
    <div>
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Números conectados ({{ $activeNumbers->count() }})</h2>
        @if($activeNumbers->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-gray-200 py-8 text-center">
                <p class="text-sm text-gray-400">Ningún negocio tiene WhatsApp conectado aún</p>
            </div>
        @else
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($activeNumbers as $cn)
                <div class="bg-white rounded-2xl border border-gray-200 p-4 flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.556 4.117 1.526 5.845L.057 23.571l5.894-1.545A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.891 0-3.667-.5-5.2-1.373l-.372-.22-3.498.917.933-3.408-.243-.392A9.953 9.953 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 text-sm leading-tight">{{ $cn->name }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $cn->tenant->name ?? '—' }}</p>
                        <p class="text-xs font-mono text-gray-500 mt-1 truncate" title="{{ $cn->phone_number_id }}">
                            ID: {{ $cn->phone_number_id }}
                        </p>
                    </div>
                    <button wire:click="askDisconnect({{ $cn->id }}, '{{ addslashes($cn->name) }}')"
                        class="p-1.5 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition shrink-0"
                        title="Desconectar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Divider --}}
    <div class="border-t border-gray-100 pt-2">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Solicitudes de activación · {{ $requests->total() }} {{ $requests->total() === 1 ? 'solicitud' : 'solicitudes' }}</h2>
    </div>

    {{-- Filtros --}}
    <div class="flex flex-wrap gap-2">
        @foreach(['' => 'Todas', 'pending' => 'Pendientes', 'processing' => 'En proceso', 'completed' => 'Completadas'] as $val => $label)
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
                                        <button wire:click="askReject({{ $req->id }})"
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

    {{-- Modal: confirmar rechazo --}}
    @if($showConfirmReject)
    <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" wire:click.self="cancelReject">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="px-6 py-5 text-center">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">Rechazar solicitud</h3>
                <p class="text-sm text-gray-500">¿Estás seguro que querés rechazar esta solicitud de WhatsApp? El negocio será notificado.</p>
            </div>
            <div class="flex gap-3 px-6 pb-5">
                <button wire:click="cancelReject"
                    class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition font-medium">
                    Cancelar
                </button>
                <button wire:click="reject"
                    wire:loading.attr="disabled"
                    class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
                    Sí, rechazar
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal: confirmar desconexión --}}
    @if($showConfirmDisconnect)
    <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" wire:click.self="cancelDisconnectClient">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="px-6 py-5 text-center">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-gray-900 mb-1">Desconectar WhatsApp</h3>
                <p class="text-sm text-gray-500">
                    Se borrará el token y el Phone ID de <strong class="text-gray-700">{{ $confirmDisconnectName }}</strong>. El negocio quedará sin WhatsApp activo.
                </p>
            </div>
            <div class="flex gap-3 px-6 pb-5">
                <button wire:click="cancelDisconnectClient"
                    class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition font-medium">
                    Cancelar
                </button>
                <button wire:click="disconnectClient"
                    wire:loading.attr="disabled"
                    class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
                    Sí, desconectar
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal asignación directa --}}
    @if($assigningDirect)
    <div class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4" wire:click.self="cancelAssign">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md z-50">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Asignar número de WhatsApp</h3>
                </div>
                <button wire:click="cancelAssign" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-4">
                <p class="text-sm text-gray-500">Asigná directamente las credenciales de Meta Business a cualquier negocio.</p>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Negocio <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="assignClientId"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition bg-white">
                        <option value="">Seleccioná un negocio...</option>
                        @foreach($allClients as $ac)
                            <option value="{{ $ac->id }}">{{ $ac->name }}</option>
                        @endforeach
                    </select>
                    @error('assignClientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Número de WhatsApp <span class="text-gray-400 font-normal normal-case">(opcional)</span>
                    </label>
                    <div class="flex gap-2">
                        <select wire:model="assignCountryCode"
                            class="w-28 shrink-0 border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition bg-white text-gray-700">
                            <option value="+54">🇦🇷 +54</option>
                            <option value="+591">🇧🇴 +591</option>
                            <option value="+55">🇧🇷 +55</option>
                            <option value="+56">🇨🇱 +56</option>
                            <option value="+57">🇨🇴 +57</option>
                            <option value="+506">🇨🇷 +506</option>
                            <option value="+593">🇪🇨 +593</option>
                            <option value="+52">🇲🇽 +52</option>
                            <option value="+507">🇵🇦 +507</option>
                            <option value="+51">🇵🇪 +51</option>
                            <option value="+1">🇺🇸 +1</option>
                            <option value="+598">🇺🇾 +598</option>
                            <option value="+58">🇻🇪 +58</option>
                            <option value="+34">🇪🇸 +34</option>
                        </select>
                        <input wire:model="assignPhoneNumber" type="tel"
                            placeholder="3001234567"
                            class="flex-1 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Número real del WhatsApp Business (sin código de país).</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Phone Number ID <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="assignPhoneId" type="text"
                        placeholder="Ej: 123456789012345"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition">
                    @error('assignPhoneId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        Access Token <span class="text-red-500">*</span>
                    </label>
                    <textarea wire:model="assignToken" rows="3"
                        placeholder="EAAxxxxxxxxxx..."
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition resize-none"></textarea>
                    @error('assignToken') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 px-6 py-4 border-t border-gray-100">
                <button type="button" wire:click="cancelAssign"
                    class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="button" wire:click="saveAssign"
                    wire:loading.attr="disabled"
                    wire:loading.class="opacity-70"
                    class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-semibold transition">
                    <span wire:loading.remove wire:target="saveAssign">Asignar número</span>
                    <span wire:loading wire:target="saveAssign">Guardando...</span>
                </button>
            </div>
        </div>
    </div>
    @endif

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
