<div>
    {{-- Toast --}}
    @if($saved)
        <div
            x-data
            x-init="setTimeout(() => $wire.set('saved', false), 3000)"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            style="position:fixed;top:24px;right:24px;z-index:9999;background:#16a34a;color:#fff;padding:12px 18px;border-radius:12px;font-size:14px;font-weight:500;display:flex;align-items:center;gap:8px;box-shadow:0 8px 24px rgba(0,0,0,0.15);"
        >
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            Guardado correctamente
        </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </span>
            <div>
                <h3 class="font-semibold text-gray-900 text-sm leading-tight">Sucursales</h3>
                <p class="text-xs text-gray-400">Gestiona las sedes del negocio</p>
            </div>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-1.5 text-sm bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 active:scale-95 transition font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva sucursal
        </button>
    </div>

    {{-- List --}}
    <div class="space-y-3">
        @forelse($branches as $branch)
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            {{-- Branch row --}}
            <div class="flex items-center justify-between px-4 py-3 hover:bg-gray-50/50 transition {{ !$branch->active ? 'opacity-60' : '' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg {{ $branch->is_main ? 'bg-blue-100' : 'bg-gray-100' }} flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 {{ $branch->is_main ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-sm text-gray-900">{{ $branch->name }}</span>
                            @if($branch->is_main)
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full bg-blue-100 text-blue-600">Principal</span>
                            @endif
                            @if($branch->phone_number_id)
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 ml-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    WA
                                </span>
                            @endif
                        </div>
                        @if($branch->address)
                            <p class="text-xs text-gray-400 truncate">{{ $branch->address }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap justify-end shrink-0 ml-3">
                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                        {{ $branch->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $branch->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $branch->active ? 'Activa' : 'Inactiva' }}
                    </span>

                    {{-- Booking link copy --}}
                    @if($branch->portal_token)
                    <button type="button" x-data
                        @click="navigator.clipboard.writeText('{{ route('portal.booking.branch', $branch->portal_token) }}').then(() => { $el.innerHTML = '<svg class=\'w-3 h-3\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M5 13l4 4L19 7\'/></svg> ¡Copiado!'; setTimeout(() => $el.innerHTML = '<svg class=\'w-3 h-3\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1\'/></svg> Link de reserva', 2000) })"
                        class="flex items-center gap-1.5 text-xs px-2.5 py-1.5 border border-indigo-200 bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 transition font-medium">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        Link de reserva
                    </button>
                    @endif

                    <button wire:click="openSchedule({{ $branch->id }})"
                        class="text-xs px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Horario
                    </button>
                    <button wire:click="openEdit({{ $branch->id }})"
                        class="text-xs px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        Editar
                    </button>
                    @if(!$branch->is_main)
                    <button wire:click="toggleActive({{ $branch->id }})"
                        class="text-xs px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        {{ $branch->active ? 'Pausar' : 'Activar' }}
                    </button>
                    <button wire:click="askDelete({{ $branch->id }})"
                        class="text-xs px-2.5 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                        Eliminar
                    </button>
                    @endif
                </div>
            </div>

            {{-- Inline schedule editor --}}
            @if($scheduleOpenFor === $branch->id)
            <div class="border-t border-gray-100 bg-gray-50 px-5 py-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Horario de atención — {{ $branch->name }}</p>
                <div class="space-y-2 mb-4">
                    @foreach($dayNames as $i => $dayName)
                    <div class="flex items-center gap-3">
                        <label class="flex items-center cursor-pointer shrink-0 w-28 gap-2">
                            <div class="relative">
                                <input type="checkbox" wire:model.live="scheduleDays.{{ $i }}.active" class="sr-only peer">
                                <div class="w-8 h-4 bg-gray-200 rounded-full peer-checked:bg-green-500 transition"></div>
                                <div class="absolute top-0.5 left-0.5 w-3 h-3 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                            </div>
                            <span class="text-sm {{ ($scheduleDays[$i]['active'] ?? false) ? 'text-gray-900 font-medium' : 'text-gray-400' }}">{{ $dayName }}</span>
                        </label>

                        @if($scheduleDays[$i]['active'] ?? false)
                        <div class="flex items-center gap-1.5 text-sm">
                            <input wire:model="scheduleDays.{{ $i }}.opens_at" type="time"
                                class="border border-gray-200 rounded-lg px-2 py-1 text-sm focus:ring-1 focus:ring-green-500 outline-none bg-white">
                            <span class="text-gray-400 text-xs">→</span>
                            <input wire:model="scheduleDays.{{ $i }}.closes_at" type="time"
                                class="border border-gray-200 rounded-lg px-2 py-1 text-sm focus:ring-1 focus:ring-green-500 outline-none bg-white">
                        </div>
                        @else
                            <span class="text-xs text-gray-300 italic">No disponible</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button wire:click="openSchedule({{ $branch->id }})"
                        class="px-4 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-white transition">
                        Cancelar
                    </button>
                    <button wire:click="saveSchedule"
                        class="px-4 py-1.5 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold rounded-lg transition">
                        Guardar horario
                    </button>
                </div>
            </div>
            @endif
        </div>
        @empty
        <div class="text-center py-12 border-2 border-dashed border-gray-200 rounded-xl">
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-500">Sin sucursales registradas</p>
            <p class="text-xs text-gray-400 mt-1">Agrega la primera sede del negocio</p>
        </div>
        @endforelse
    </div>

    {{-- ── MODAL CREAR / EDITAR ──────────────────────────────── --}}
    @if($showForm)
    <div
        x-data
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        @keydown.escape.window="$wire.set('showForm', false)"
    >
        <div class="absolute inset-0 bg-black/40" wire:click="$set('showForm', false)"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md z-10 overflow-hidden"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
        >
            {{-- Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div>
                    <h3 class="font-semibold text-gray-900 text-sm">
                        {{ $editingId ? 'Editar sucursal' : 'Nueva sucursal' }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $editingId ? 'Modificá los datos de la sede' : 'Registra una nueva sede' }}
                    </p>
                </div>
                <button wire:click="$set('showForm', false)"
                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <form wire:submit="save">
                <div class="px-5 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                            Nombre <span class="text-red-400 normal-case font-normal">*</span>
                        </label>
                        <input wire:model="name" type="text"
                            placeholder="Ej: Sede Norte, Sucursal Centro…"
                            class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 focus:bg-white focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none transition"
                            autofocus>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                            Dirección <span class="text-gray-400 normal-case font-normal">(opcional)</span>
                        </label>
                        <input wire:model="address" type="text"
                            placeholder="Calle 123 #45-67, Bogotá"
                            class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 focus:bg-white focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none transition">
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                            Teléfono <span class="text-gray-400 normal-case font-normal">(opcional)</span>
                        </label>
                        <div class="flex gap-2">
                            <select wire:model="phoneCode"
                                style="width: 120px; flex-shrink: 0;"
                                class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm text-gray-700 bg-gray-50 focus:bg-white focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none transition cursor-pointer">
                                <option value="+57">🇨🇴 +57</option>
                                <option value="+1">🇺🇸 +1</option>
                                <option value="+52">🇲🇽 +52</option>
                                <option value="+54">🇦🇷 +54</option>
                                <option value="+55">🇧🇷 +55</option>
                                <option value="+56">🇨🇱 +56</option>
                                <option value="+51">🇵🇪 +51</option>
                                <option value="+58">🇻🇪 +58</option>
                                <option value="+593">🇪🇨 +593</option>
                                <option value="+591">🇧🇴 +591</option>
                                <option value="+595">🇵🇾 +595</option>
                                <option value="+598">🇺🇾 +598</option>
                                <option value="+502">🇬🇹 +502</option>
                                <option value="+503">🇸🇻 +503</option>
                                <option value="+504">🇭🇳 +504</option>
                                <option value="+505">🇳🇮 +505</option>
                                <option value="+506">🇨🇷 +506</option>
                                <option value="+507">🇵🇦 +507</option>
                                <option value="+53">🇨🇺 +53</option>
                                <option value="+34">🇪🇸 +34</option>
                                <option value="+44">🇬🇧 +44</option>
                                <option value="+49">🇩🇪 +49</option>
                                <option value="+33">🇫🇷 +33</option>
                                <option value="+39">🇮🇹 +39</option>
                            </select>
                            <input wire:model="phoneNumber" type="tel"
                                placeholder="300 000 0000"
                                class="flex-1 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 focus:bg-white focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none transition">
                        </div>
                        @error('phoneNumber') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- WhatsApp --}}
                    <div class="pt-3 mt-3 border-t border-gray-100">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">WhatsApp (opcional)</p>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Phone Number ID</label>
                                <input wire:model="waPhoneNumberId" type="text" placeholder="123456789012345"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                                @error('waPhoneNumberId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Access Token</label>
                                <input wire:model="waAccessToken" type="password" placeholder="EAAxxxxx..."
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                                @error('waAccessToken') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex gap-2.5 px-5 py-4 border-t border-gray-100">
                    <button type="button" wire:click="$set('showForm', false)"
                        class="px-4 py-2.5 rounded-xl text-sm font-medium border border-gray-200 text-gray-600 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="flex-1 bg-blue-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 active:scale-95 transition">
                        {{ $editingId ? 'Guardar cambios' : 'Crear sucursal' }}
                    </button>
                </div>
            </form>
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
