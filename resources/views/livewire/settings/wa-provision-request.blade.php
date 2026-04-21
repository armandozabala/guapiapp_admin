<div class="space-y-2">

    @forelse($clients as $client)
        @php
            $req   = $requests->get($client->id);
            $ready = !empty($client->phone_number_id) && !empty($client->wa_access_token);
            $active = $req && $req->isActive();
        @endphp

        <div class="rounded-xl border transition-all
            {{ $ready ? 'border-green-200 bg-green-50' : ($active ? 'border-amber-200 bg-amber-50' : 'border-gray-200 bg-gray-50') }}">

            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 px-3 sm:px-4 py-3">

              <div class="flex items-start gap-3 flex-1 min-w-0">
                {{-- Avatar --}}
                <div class="w-9 h-9 rounded-lg flex items-center justify-center text-white text-sm font-bold shrink-0
                    {{ $ready ? 'bg-green-500' : ($active ? 'bg-amber-400' : 'bg-gray-400') }}">
                    {{ strtoupper(substr($client->name, 0, 1)) }}
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-sm font-semibold text-gray-900 truncate">{{ $client->name }}</span>
                        @if($ready)
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700 shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                Activo
                            </span>
                        @elseif($active)
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full shrink-0
                                {{ $req->status === 'processing' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                <span class="w-1.5 h-1.5 rounded-full animate-pulse
                                    {{ $req->status === 'processing' ? 'bg-blue-500' : 'bg-amber-500' }}"></span>
                                {{ $req->statusLabel() }}
                            </span>
                        @endif
                    </div>
                    <div class="mt-1 space-y-0.5">
                        @if($ready)
                            @if($req?->requested_phone)
                            <div class="flex items-center gap-1.5 text-xs text-gray-600">
                                <svg class="w-3 h-3 shrink-0 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20 15.5c-1.25 0-2.45-.2-3.57-.57a1 1 0 00-1.02.24l-2.2 2.2a15.074 15.074 0 01-6.59-6.58l2.2-2.21a1 1 0 00.25-1.02A11.36 11.36 0 018.5 4a1 1 0 00-1-1H4a1 1 0 00-1 1 17 17 0 0017 17 1 1 0 001-1v-3.5a1 1 0 00-1-1z"/>
                                </svg>
                                <span class="font-medium truncate">{{ $req->requested_phone }}</span>
                            </div>
                            @endif
                            <div class="flex items-center gap-1.5 text-xs text-gray-500">
                                <span class="text-[10px] font-semibold uppercase tracking-wide text-gray-400 shrink-0">ID</span>
                                <span class="font-mono truncate text-[11px]">{{ $client->phone_number_id }}</span>
                            </div>
                        @elseif($active)
                            @if($req?->requested_phone)
                            <div class="flex items-center gap-1.5 text-xs text-gray-600">
                                <svg class="w-3 h-3 shrink-0 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20 15.5c-1.25 0-2.45-.2-3.57-.57a1 1 0 00-1.02.24l-2.2 2.2a15.074 15.074 0 01-6.59-6.58l2.2-2.21a1 1 0 00.25-1.02A11.36 11.36 0 018.5 4a1 1 0 00-1-1H4a1 1 0 00-1 1 17 17 0 0017 17 1 1 0 001-1v-3.5a1 1 0 00-1-1z"/>
                                </svg>
                                <span class="font-medium truncate">{{ $req->requested_phone }}</span>
                            </div>
                            @endif
                        @else
                            <span class="text-xs text-gray-400">Sin WhatsApp configurado</span>
                        @endif
                    </div>
                </div>
              </div>

                {{-- Acciones --}}
                <div class="flex items-center gap-1.5 shrink-0 sm:self-center justify-end">
                    @if($active && $req)
                        <button wire:click="askCancelRequest({{ $req->id }})"
                            class="flex items-center justify-center w-8 h-8 text-gray-400 hover:text-red-600 hover:bg-red-50 border border-gray-200 rounded-lg transition"
                            title="Cancelar solicitud">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    @endif
                    @if($ready)
                        <button wire:click="openEdit({{ $client->id }})"
                            class="flex items-center justify-center w-8 h-8 text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 border border-gray-200 rounded-lg transition"
                            title="Editar credenciales">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button wire:click="confirmDisconnect({{ $client->id }}, '{{ addslashes($client->name) }}')"
                            class="flex items-center justify-center w-8 h-8 text-gray-500 hover:text-red-600 hover:bg-red-50 border border-red-200 rounded-lg transition"
                            title="Desconectar WhatsApp">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    @elseif(!$active)
                        <button wire:click="openRequest({{ $client->id }})"
                            class="flex-1 sm:flex-initial text-xs px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition">
                            Solicitar número
                        </button>
                        <button wire:click="openEdit({{ $client->id }})"
                            class="flex items-center justify-center w-8 h-8 text-gray-500 hover:text-gray-700 hover:bg-gray-100 border border-gray-200 rounded-lg transition"
                            title="Ingresar credenciales manualmente">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-400 text-center py-4">No hay negocios activos</p>
    @endforelse

    {{-- ── Modal: Solicitar número ──────────────────────────────── --}}
    @if($showRequestModal)
        <div class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4" wire:click.self="cancelRequest">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm z-50"
                x-data x-init="$el.querySelector('input')?.focus()">

                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-gray-900">Solicitar número de WhatsApp</h3>
                    </div>
                    <button wire:click="cancelRequest" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="px-6 py-5 space-y-4">
                    <p class="text-sm text-gray-500">Ingresá el número que querés usar. El equipo de Guapi lo registrará con Meta y te avisará cuando esté listo.</p>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                            Número de teléfono <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <div class="w-28 shrink-0">
                                <select wire:model="requestCountryCode"
                                    class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition bg-white text-gray-700">
                                    <option value="+54">🇦🇷 +54</option>
                                    <option value="+591">🇧🇴 +591</option>
                                    <option value="+55">🇧🇷 +55</option>
                                    <option value="+56">🇨🇱 +56</option>
                                    <option value="+57">🇨🇴 +57</option>
                                    <option value="+506">🇨🇷 +506</option>
                                    <option value="+593">🇪🇨 +593</option>
                                    <option value="+503">🇸🇻 +503</option>
                                    <option value="+502">🇬🇹 +502</option>
                                    <option value="+504">🇭🇳 +504</option>
                                    <option value="+52">🇲🇽 +52</option>
                                    <option value="+505">🇳🇮 +505</option>
                                    <option value="+507">🇵🇦 +507</option>
                                    <option value="+595">🇵🇾 +595</option>
                                    <option value="+51">🇵🇪 +51</option>
                                    <option value="+1">🇺🇸 +1</option>
                                    <option value="+598">🇺🇾 +598</option>
                                    <option value="+58">🇻🇪 +58</option>
                                    <option value="+34">🇪🇸 +34</option>
                                </select>
                                @error('requestCountryCode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="flex-1">
                                <input wire:model="requestPhoneNumber" type="tel"
                                    placeholder="3001234567"
                                    class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                                @error('requestPhoneNumber') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1.5">Ingresá el número sin el código de país.</p>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-700">
                        ⚠️ Este número <strong>no debe estar usando WhatsApp Personal</strong> actualmente, o deberá migrarse a WhatsApp Business.
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 px-6 py-4 border-t border-gray-100">
                    <button wire:click="cancelRequest"
                        class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                    <button wire:click="submitRequest"
                        wire:loading.attr="disabled" wire:loading.class="opacity-70"
                        class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition">
                        <span wire:loading.remove wire:target="submitRequest">Enviar solicitud</span>
                        <span wire:loading wire:target="submitRequest">Enviando...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal: Cancelar solicitud ─────────────────────────────── --}}
    @if($showCancelModal)
        <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" wire:click.self="closeCancelModal">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
                <div class="px-6 py-5 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-900 mb-1">Cancelar solicitud</h3>
                    <p class="text-sm text-gray-500">La solicitud se eliminará del historial. Podrás enviar una nueva cuando quieras.</p>
                </div>
                <div class="flex gap-3 px-6 pb-5">
                    <button wire:click="closeCancelModal"
                        class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition font-medium">
                        Mantener
                    </button>
                    <button wire:click="deleteRequest"
                        wire:loading.attr="disabled"
                        class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
                        Sí, cancelar
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal: Editar credenciales ───────────────────────────── --}}
    @if($showEditModal)
        <div class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4" wire:click.self="cancelEdit">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md z-50">

                <div class="flex items-center justify-between px-4 sm:px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.558 4.121 1.533 5.851L.057 23.786a.5.5 0 00.616.637l6.059-1.527A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.907 0-3.698-.51-5.24-1.397l-.373-.222-3.865.974.947-3.77-.239-.386A9.94 9.94 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-gray-900 truncate">Credenciales de WhatsApp</h3>
                    </div>
                    <button wire:click="cancelEdit" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="px-4 sm:px-6 py-4 sm:py-5 space-y-4">
                    @php $editReq = $requests->get($editClientId); @endphp
                    @if($editReq?->requested_phone)
                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-green-50 border border-green-100">
                        <svg class="w-4 h-4 shrink-0 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 15.5c-1.25 0-2.45-.2-3.57-.57a1 1 0 00-1.02.24l-2.2 2.2a15.074 15.074 0 01-6.59-6.58l2.2-2.21a1 1 0 00.25-1.02A11.36 11.36 0 018.5 4a1 1 0 00-1-1H4a1 1 0 00-1 1 17 17 0 0017 17 1 1 0 001-1v-3.5a1 1 0 00-1-1z"/>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-green-700">Número registrado</p>
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $editReq->requested_phone }}</p>
                        </div>
                    </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                            Phone Number ID <span class="text-red-500">*</span>
                        </label>
                        <input wire:model="phone_number_id" type="text"
                            placeholder="Ej: 123456789012345"
                            class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition">
                        <p class="text-xs text-gray-400 mt-1">Meta Business → WhatsApp → Configuración de API</p>
                        @error('phone_number_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                            Access Token <span class="text-red-500">*</span>
                        </label>
                        <textarea wire:model="wa_access_token" rows="3"
                            placeholder="EAAxxxxxxxxxx..."
                            class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition resize-none"></textarea>
                        <p class="text-xs text-gray-400 mt-1">Token temporal (24h) o permanente desde System User</p>
                        @error('wa_access_token') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                            Email para notificaciones <span class="text-gray-400 font-normal normal-case">(opcional)</span>
                        </label>
                        <input wire:model="booking_email" type="email"
                            placeholder="citas@minegocio.com"
                            class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition">
                        @error('booking_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 px-4 sm:px-6 py-4 border-t border-gray-100">
                    <button wire:click="cancelEdit"
                        class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                    <button wire:click="saveEdit"
                        wire:loading.attr="disabled" wire:loading.class="opacity-70"
                        class="flex-1 sm:flex-initial px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-semibold transition">
                        <span wire:loading.remove wire:target="saveEdit">Guardar</span>
                        <span wire:loading wire:target="saveEdit">Guardando...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal: Confirmar desconexión ─────────────────────────── --}}
    @if($showDisconnectModal)
        <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" wire:click.self="cancelDisconnect">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
                <div class="px-6 py-5 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-900 mb-1">Desconectar WhatsApp</h3>
                    <p class="text-sm text-gray-500">
                        Se borrará el token y el Phone ID de
                        <strong class="text-gray-700">{{ $disconnectClientName }}</strong>.
                        El negocio quedará sin WhatsApp activo.
                    </p>
                </div>
                <div class="flex gap-3 px-6 pb-5">
                    <button wire:click="cancelDisconnect"
                        class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition font-medium">
                        Cancelar
                    </button>
                    <button wire:click="disconnect"
                        class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold transition">
                        Sí, desconectar
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
