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
            {{ $savedMessage }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-lg bg-indigo-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </span>
            <div>
                <h3 class="font-semibold text-gray-900 text-sm leading-tight">Equipo de trabajo</h3>
                <p class="text-xs text-gray-400">Cada empleado gestiona su propia agenda</p>
            </div>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-1.5 text-sm bg-indigo-600 text-white px-3 py-2 rounded-lg hover:bg-indigo-700 active:scale-95 transition font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Agregar empleado
        </button>
    </div>

    {{-- List --}}
    <div class="space-y-2">
        @forelse($staffMembers as $staff)
            @php
                $initials = collect(explode(' ', $staff->name))
                    ->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
            @endphp
            <div class="flex items-center justify-between bg-white border border-gray-200 rounded-xl px-4 py-3 hover:shadow-sm transition {{ !$staff->active ? 'opacity-60' : '' }}">
                <div class="flex items-center gap-3">
                    {{-- Avatar con iniciales --}}
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-white font-bold text-xs shadow-sm"
                         style="background-color: {{ $staff->color }}">
                        {{ $initials ?: '?' }}
                    </div>
                    <div>
                        <span class="font-medium text-sm text-gray-900">{{ $staff->name }}</span>
                        @if($staff->phone)
                            <span class="text-gray-400 text-xs ml-2">{{ $staff->phone }}</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                        {{ $staff->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $staff->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $staff->active ? 'Activo' : 'Inactivo' }}
                    </span>
                    <button wire:click="openEdit({{ $staff->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        Editar
                    </button>
                    <button wire:click="toggleActive({{ $staff->id }})"
                        class="text-xs px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition font-medium">
                        {{ $staff->active ? 'Pausar' : 'Activar' }}
                    </button>
                    <button wire:click="askDelete({{ $staff->id }})"
                        class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                        Eliminar
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-12 border-2 border-dashed border-gray-200 rounded-xl">
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-500">Sin empleados registrados</p>
                <p class="text-xs text-gray-400 mt-1">Agrega tu equipo para gestionar múltiples agendas</p>
            </div>
        @endforelse
    </div>

    {{-- ── MODAL CREAR / EDITAR ─────────────────────────────── --}}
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
                <div class="flex items-center gap-3 px-5 py-3.5 border-b border-gray-100 bg-gray-50/80">
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center text-white font-bold text-sm shadow-sm flex-shrink-0 transition-all duration-200"
                         style="background-color: {{ $color }}">
                        {{ $name ? strtoupper(substr(trim($name), 0, 1)) : '?' }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900 text-sm leading-tight">
                            {{ $editingId ? 'Editar empleado' : 'Nuevo empleado' }}
                        </h3>
                        <p class="text-xs text-gray-400 leading-tight mt-0.5">
                            {{ $editingId ? 'Modificá los datos del empleado' : 'Completá los datos del equipo' }}
                        </p>
                    </div>
                    <button wire:click="$set('showForm', false)"
                        class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-200 text-gray-400 hover:text-gray-600 transition flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <form wire:submit="save">
                    <div class="px-5 py-4 space-y-3.5">

                        {{-- Nombre --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Nombre <span class="text-red-400 normal-case">*</span>
                            </label>
                            <input wire:model.live="name" type="text"
                                placeholder="Ej: Barbero 1, Dr. García, Ana López…"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition"
                                autofocus>
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Color --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Color en agenda
                            </label>
                            <div class="flex items-center gap-2 flex-wrap px-3 py-2.5 bg-gray-50 rounded-lg border border-gray-200">
                                @foreach(['#6366f1','#8b5cf6','#ec4899','#ef4444','#f97316','#f59e0b','#10b981','#14b8a6','#3b82f6','#64748b'] as $preset)
                                    <button type="button"
                                        wire:click="$set('color', '{{ $preset }}')"
                                        class="w-6 h-6 rounded-full transition-all duration-150 hover:scale-110 focus:outline-none flex-shrink-0
                                            {{ $color === $preset ? 'ring-2 ring-offset-2 ring-gray-500 scale-110' : '' }}"
                                        style="background-color: {{ $preset }}">
                                    </button>
                                @endforeach
                                <label class="w-6 h-6 rounded-full border-2 border-dashed border-gray-300 flex items-center justify-center cursor-pointer hover:border-indigo-400 transition flex-shrink-0 relative overflow-hidden" title="Otro color">
                                    <input wire:model.live="color" type="color" class="absolute opacity-0 w-7 h-7 cursor-pointer">
                                    <svg class="w-2.5 h-2.5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </label>
                            </div>
                        </div>

                        {{-- Teléfono --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Teléfono <span class="text-gray-400 normal-case font-normal">(opcional)</span>
                            </label>
                            <div class="grid grid-cols-5 gap-2">
                                {{-- Código de país (2/5) --}}
                                <div class="col-span-2 relative">
                                    <select wire:model="phoneCode"
                                        class="w-full appearance-none border border-gray-200 rounded-lg pl-3 pr-7 py-2 text-sm text-gray-700 bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition cursor-pointer">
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
                                    <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-3 h-3 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                {{-- Número (3/5) --}}
                                <div class="col-span-3">
                                    <input wire:model="phoneNumber" type="tel"
                                        placeholder="300 000 0000"
                                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                </div>
                            </div>
                            @error('phoneNumber')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="flex gap-2 px-5 py-3.5 border-t border-gray-100 bg-gray-50/50">
                        <button type="submit"
                            class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 active:scale-95 transition">
                            {{ $editingId ? 'Guardar cambios' : 'Crear empleado' }}
                        </button>
                        <button type="button" wire:click="$set('showForm', false)"
                            class="px-4 py-2 rounded-lg text-sm font-medium border border-gray-200 text-gray-600 hover:bg-gray-50 transition">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Eliminar empleado"
        message="Las citas asignadas quedarán sin empleado. Esta acción no se puede deshacer."
        action="delete"
        label="Sí, eliminar"
    />
</div>
