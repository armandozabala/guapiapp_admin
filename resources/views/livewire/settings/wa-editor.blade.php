<div class="space-y-2"
    x-data="{ confirmOpen: false, confirmId: null, confirmName: '' }"
    @keydown.escape.window="confirmOpen = false">

    @foreach($clients as $client)
        @php
            $hasToken   = !empty($client->wa_access_token);
            $hasPhoneId = !empty($client->phone_number_id);
            $ready      = $hasToken && $hasPhoneId;
            $editing    = $editingId === $client->id;
        @endphp

        <div class="rounded-xl border transition-all {{ $editing ? 'border-indigo-300 bg-indigo-50/40' : ($ready ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50') }}">

            {{-- Fila resumen --}}
            <div class="flex items-center gap-3 px-4 py-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center text-white text-sm font-bold shrink-0
                    {{ $ready ? 'bg-green-500' : 'bg-gray-400' }}">
                    {{ strtoupper(substr($client->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-gray-900 truncate">{{ $client->name }}</div>
                    <div class="flex flex-wrap items-center gap-2 mt-0.5">
                        <span class="text-xs flex items-center gap-1 {{ $hasPhoneId ? 'text-green-600' : 'text-gray-400' }}">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $hasPhoneId ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/>
                            </svg>
                            Phone ID
                        </span>
                        <span class="text-xs flex items-center gap-1 {{ $hasToken ? 'text-green-600' : 'text-gray-400' }}">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $hasToken ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/>
                            </svg>
                            Token
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="text-xs font-semibold px-2 py-1 rounded-full
                        {{ $ready ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $ready ? 'Listo' : 'Incompleto' }}
                    </span>
                    @if($editing)
                        <button wire:click="cancel"
                            class="text-xs px-2.5 py-1.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-600 transition font-medium">
                            Cancelar
                        </button>
                    @else
                        <button wire:click="openEdit({{ $client->id }})"
                            class="text-xs px-2.5 py-1.5 border border-indigo-200 rounded-lg hover:bg-indigo-50 text-indigo-600 transition font-medium">
                            Editar
                        </button>
                        @if($ready || $hasToken || $hasPhoneId)
                            <button
                                @click="confirmId = {{ $client->id }}; confirmName = '{{ addslashes($client->name) }}'; confirmOpen = true"
                                class="text-xs px-2.5 py-1.5 border border-red-200 rounded-lg hover:bg-red-50 text-red-600 transition font-medium">
                                Desconectar
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            {{-- Formulario inline --}}
            @if($editing)
                <div class="px-4 pb-4 border-t border-indigo-100 pt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Phone Number ID <span class="text-red-500">*</span>
                        </label>
                        <input wire:model="phone_number_id" type="text"
                            placeholder="Ej: 123456789012345"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white">
                        <p class="text-xs text-gray-400 mt-1">Meta Business → WhatsApp → Configuración de API</p>
                        @error('phone_number_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Access Token (Meta) <span class="text-red-500">*</span>
                        </label>
                        <textarea wire:model="wa_access_token" rows="2"
                            placeholder="EAAxxxxxxxxxx..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none bg-white"></textarea>
                        <p class="text-xs text-gray-400 mt-1">Token temporal (24h) o permanente desde System User</p>
                        @error('wa_access_token') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Email para notificaciones de citas
                            <span class="text-gray-400 font-normal">(opcional)</span>
                        </label>
                        <input wire:model="booking_email" type="email"
                            placeholder="citas@minegocio.com"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white">
                        @error('booking_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-2 pt-1">
                        <button wire:click="save"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-70"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                            <span wire:loading.remove wire:target="save">Guardar cambios</span>
                            <span wire:loading wire:target="save">Guardando...</span>
                        </button>
                        <button wire:click="cancel"
                            class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition">
                            Cancelar
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endforeach

    @if($clients->isEmpty())
        <p class="text-sm text-gray-400 text-center py-4">No hay negocios activos</p>
    @endif

    {{-- Modal confirmación desconectar --}}
    <div x-show="confirmOpen"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/40" @click="confirmOpen = false"></div>

        {{-- Dialog --}}
        <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl p-6"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95">

            {{-- Icono --}}
            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>

            <h3 class="text-base font-semibold text-gray-900 text-center mb-1">Desconectar WhatsApp</h3>
            <p class="text-sm text-gray-500 text-center mb-6">
                Se borrará el token y el Phone ID de <span class="font-semibold text-gray-700" x-text="confirmName"></span>.
                El negocio quedará inactivo en WhatsApp.
            </p>

            <div class="flex gap-3">
                <button @click="confirmOpen = false"
                    class="flex-1 px-4 py-2.5 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button
                    @click="$wire.disconnect(confirmId); confirmOpen = false"
                    class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-medium transition">
                    Sí, desconectar
                </button>
            </div>
        </div>
    </div>
</div>
