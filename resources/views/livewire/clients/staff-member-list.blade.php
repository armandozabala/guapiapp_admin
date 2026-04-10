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

    {{-- Branch filter --}}
    @if($branches->count() > 1)
    <div class="mb-4">
        <select wire:model.live="filterBranchId"
            class="border border-gray-200 rounded-xl px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none">
            <option value="">Todas las sucursales</option>
            @foreach($branches as $b)
                <option value="{{ $b->id }}">{{ $b->name }}</option>
            @endforeach
        </select>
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
                    {{-- Avatar: foto o iniciales --}}
                    @if($staff->avatar_path)
                        <img src="{{ asset('uploads/' . $staff->avatar_path) }}"
                             alt="{{ $staff->name }}"
                             class="w-9 h-9 rounded-xl object-cover shrink-0 shadow-sm border border-gray-200">
                    @else
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-white font-bold text-xs shadow-sm"
                             style="background-color: {{ $staff->color }}">
                            {{ $initials ?: '?' }}
                        </div>
                    @endif
                    <div>
                        <span class="font-medium text-sm text-gray-900">{{ $staff->name }}</span>
                        @if($staff->phone)
                            <span class="text-gray-400 text-xs ml-2">{{ $staff->phone }}</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap justify-end">
                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                        {{ $staff->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $staff->active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $staff->active ? 'Activo' : 'Inactivo' }}
                    </span>
                    @if($staff->active && $staff->portal_token)
                    <div x-data class="relative flex items-center gap-1">
                        <a href="{{ route('portal.booking.staff', [$this->client->portal_token, $staff->portal_token]) }}"
                           target="_blank"
                           class="text-xs px-2.5 py-1.5 border border-indigo-200 bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 transition font-medium flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                            Link
                        </a>
                        <button type="button"
                            @click="navigator.clipboard.writeText('{{ route('portal.booking.staff', [$this->client->portal_token, $staff->portal_token]) }}').then(() => { $el.textContent = '¡Copiado!'; setTimeout(() => $el.textContent = 'Copiar', 2000) })"
                            class="text-xs px-2.5 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-600 transition font-medium">
                            Copiar
                        </button>
                    </div>
                    @endif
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
                <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-100">
                    {{-- Avatar preview en header --}}
                    @if($photo)
                        <img src="{{ $photo->temporaryUrl() }}" alt="preview"
                             class="w-10 h-10 rounded-xl object-cover shrink-0 shadow-sm border border-gray-200">
                    @elseif($existingPhoto)
                        <img src="{{ asset('uploads/' . $existingPhoto) }}" alt="foto actual"
                             class="w-10 h-10 rounded-xl object-cover shrink-0 shadow-sm border border-gray-200">
                    @else
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-sm flex-shrink-0 transition-all duration-200"
                             style="background-color: {{ $color }}">
                            {{ $name ? strtoupper(substr(trim($name), 0, 1)) : '?' }}
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900 text-sm leading-tight">
                            {{ $editingId ? 'Editar empleado' : 'Nuevo empleado' }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $editingId ? 'Modificá los datos del empleado' : 'Agrega un miembro al equipo' }}
                        </p>
                    </div>
                    <button wire:click="$set('showForm', false)"
                        class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <form wire:submit="save">
                    <div class="px-5 py-5 space-y-4">

                        {{-- Nombre --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                                Nombre <span class="text-red-400 normal-case font-normal">*</span>
                            </label>
                            <input wire:model.live="name" type="text"
                                placeholder="Ej: Barbero 1, Dr. García, Ana López…"
                                class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition"
                                autofocus>
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Foto de perfil --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                                Foto de perfil <span class="text-gray-400 normal-case font-normal">(opcional)</span>
                            </label>
                            <div x-data
                                 class="flex items-center gap-4">
                                {{-- Preview --}}
                                <div class="shrink-0">
                                    @if($photo)
                                        <img src="{{ $photo->temporaryUrl() }}" alt="preview"
                                             class="w-16 h-16 rounded-xl object-cover border border-gray-200 shadow-sm">
                                    @elseif($existingPhoto)
                                        <img src="{{ asset('uploads/' . $existingPhoto) }}" alt="foto actual"
                                             class="w-16 h-16 rounded-xl object-cover border border-gray-200 shadow-sm">
                                    @else
                                        <div class="w-16 h-16 rounded-xl flex items-center justify-center bg-gray-100 border-2 border-dashed border-gray-200">
                                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                {{-- Acciones --}}
                                <div class="flex flex-col gap-2 flex-1">
                                    <label class="cursor-pointer inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-600 hover:bg-indigo-50 hover:border-indigo-200 hover:text-indigo-600 transition w-fit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ ($photo || $existingPhoto) ? 'Cambiar foto' : 'Subir foto' }}
                                        <input wire:model.live="photo" type="file" accept="image/*" class="hidden">
                                    </label>
                                    @if($photo || $existingPhoto)
                                        <button type="button" wire:click="removePhoto"
                                            class="inline-flex items-center gap-1.5 text-xs text-red-400 hover:text-red-600 transition font-medium w-fit">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Quitar foto
                                        </button>
                                    @endif
                                    @error('photo')
                                        <p class="text-red-500 text-xs">{{ $message }}</p>
                                    @enderror
                                    <p class="text-xs text-gray-400 leading-tight">JPG, PNG, WebP · máx. 2MB</p>
                                </div>
                            </div>
                        </div>

                        {{-- Color --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                                Color en agenda
                            </label>
                            <div class="flex items-center justify-between px-3.5 py-3 bg-gray-50 rounded-xl border border-gray-200">
                                @foreach(['#6366f1','#8b5cf6','#ec4899','#ef4444','#f97316','#f59e0b','#10b981','#14b8a6','#3b82f6','#64748b'] as $preset)
                                    <button type="button"
                                        wire:click="$set('color', '{{ $preset }}')"
                                        class="w-7 h-7 rounded-full transition-all duration-150 hover:scale-110 focus:outline-none flex-shrink-0
                                            {{ $color === $preset ? 'ring-2 ring-offset-2 ring-gray-400 scale-110' : '' }}"
                                        style="background-color: {{ $preset }}">
                                    </button>
                                @endforeach
                                <label class="w-7 h-7 rounded-full border-2 border-dashed border-gray-300 flex items-center justify-center cursor-pointer hover:border-indigo-400 transition flex-shrink-0 relative overflow-hidden" title="Otro color">
                                    <input wire:model.live="color" type="color" class="absolute opacity-0 w-8 h-8 cursor-pointer">
                                    <svg class="w-3 h-3 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </label>
                            </div>
                        </div>

                        {{-- Teléfono --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                                Teléfono <span class="text-gray-400 normal-case font-normal">(opcional)</span>
                            </label>
                            <div class="flex gap-2">
                                {{-- Código de país --}}
                                <select wire:model="phoneCode"
                                    style="width: 120px; flex-shrink: 0;"
                                    class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm text-gray-700 bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition cursor-pointer">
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
                                {{-- Número --}}
                                <input wire:model="phoneNumber" type="tel"
                                    placeholder="300 000 0000"
                                    class="flex-1 min-w-0 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                            </div>
                            @error('phoneNumber')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="flex gap-2.5 px-5 py-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showForm', false)"
                            class="px-4 py-2.5 rounded-xl text-sm font-medium border border-gray-200 text-gray-600 hover:bg-gray-50 transition">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 active:scale-95 transition">
                            {{ $editingId ? 'Guardar cambios' : 'Crear empleado' }}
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
