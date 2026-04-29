<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

    <div class="flex items-center gap-3 p-5 border-b border-gray-100">
        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <h2 class="font-semibold text-gray-900">Notificaciones por email</h2>
            <p class="text-xs text-gray-500 mt-0.5">
                El correo configurado recibirá las reservas y cancelaciones de clientes.<br>
                Si no configurás uno, se usan los correos de los administradores.
            </p>
        </div>
    </div>

    <div class="p-5 space-y-4">
        @forelse($clients as $client)
            @php $hasEmail = !empty($client->booking_email); @endphp
            <div x-data="{ editing: {{ $hasEmail ? 'false' : 'true' }} }">
                @if(count($clients) > 1)
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                        {{ $client->name }}
                    </p>
                @endif

                {{-- Estado: email ya configurado --}}
                <div x-show="!editing" class="flex items-center gap-2">
                    <div class="flex-1 flex items-center gap-2 border border-gray-200 rounded-xl px-3.5 py-2.5 bg-gray-50">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-sm text-gray-700 truncate">{{ $client->booking_email }}</span>
                    </div>
                    <button type="button" @click="editing = true"
                        class="px-4 py-2.5 border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-sm font-semibold transition shrink-0 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Editar
                    </button>
                </div>

                {{-- Estado: editando --}}
                <div x-show="editing" class="flex gap-2">
                    <input wire:model="emails.{{ $client->id }}"
                        type="email"
                        placeholder="notificaciones@minegocio.com"
                        class="flex-1 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                    <button wire:click="save({{ $client->id }})"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-70"
                        wire:target="save({{ $client->id }})"
                        @click="editing = false"
                        class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition shrink-0">
                        <span wire:loading.remove wire:target="save({{ $client->id }})">Guardar</span>
                        <span wire:loading wire:target="save({{ $client->id }})">Guardando...</span>
                    </button>
                    @if($hasEmail)
                    <button type="button" @click="editing = false"
                        class="px-3 py-2.5 border border-gray-200 hover:bg-gray-50 text-gray-500 rounded-xl text-sm transition shrink-0">
                        Cancelar
                    </button>
                    @endif
                </div>

                @error("emails.$client->id")
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-4">No hay negocios activos</p>
        @endforelse
    </div>

</div>
