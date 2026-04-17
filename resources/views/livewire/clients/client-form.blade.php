<div>
    <form wire:submit="save" class="space-y-4">

        {{-- ── Logo upload ─────────────────────────────────────── --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Logo del negocio</label>
            <div class="flex items-center gap-3">
                {{-- Preview --}}
                <div class="w-14 h-14 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden shrink-0">
                    @if ($logo)
                        <img src="{{ $logo->temporaryUrl() }}" class="w-full h-full object-cover">
                    @elseif ($existingLogo)
                        <img src="{{ asset('uploads/' . $existingLogo) }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    @endif
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <label class="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg px-3 py-2 hover:bg-gray-50 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            {{ $existingLogo || $logo ? 'Cambiar imagen' : 'Subir imagen' }}
                            <input wire:model="logo" type="file" accept="image/*" class="hidden">
                        </label>
                        @if($existingLogo || $logo)
                        <button type="button" wire:click="removeLogo"
                            class="inline-flex items-center gap-1.5 text-sm font-medium text-red-500 border border-red-200 rounded-lg px-3 py-2 hover:bg-red-50 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Quitar logo
                        </button>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG · máx 2MB</p>
                    @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- ── Información básica ───────────────────────────────── --}}
        <div class="space-y-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Información del negocio</p>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nombre <span class="text-red-500">*</span>
                </label>
                <input wire:model="name" type="text"
                    placeholder="Ej: Barbería Don Luis"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Email de notificaciones
                    <span class="text-gray-400 font-normal">(opcional)</span>
                </label>
                <input wire:model="email" type="email"
                    placeholder="citas@minegocio.com"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                <p class="text-xs text-gray-400 mt-1">Para enviar confirmaciones de citas</p>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Descripción
                    <span class="text-gray-400 font-normal">(opcional)</span>
                </label>
                <textarea wire:model="description" rows="3"
                    placeholder="Descripción del negocio, servicios, horarios..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-y"></textarea>
                <p class="text-xs text-gray-400 mt-1 text-right">
                    {{ strlen($description ?? '') }} / 2000
                </p>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Dirección
                    <span class="text-gray-400 font-normal">(opcional)</span>
                </label>
                <input wire:model="address" type="text"
                    placeholder="Calle 123 #45-67, Ciudad"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- ── Color del negocio ───────────────────────────────── --}}
        <div class="pt-2 border-t border-gray-100">
            <label class="block text-sm font-medium text-gray-700 mb-2">Color identificador</label>
            <p class="text-xs text-gray-400 mb-3">Se muestra en la bandeja de mensajes para diferenciar negocios.</p>
            <div class="flex flex-wrap items-center gap-2">
                @foreach([
                    '#6366f1', '#3b82f6', '#0d9488', '#10b981',
                    '#f97316', '#e11d48', '#8b5cf6', '#ec4899',
                    '#64748b', '#0ea5e9',
                ] as $swatch)
                <button type="button"
                    wire:click="$set('color', '{{ $swatch }}')"
                    class="w-8 h-8 rounded-full border-2 transition-all"
                    style="background-color: {{ $swatch }}; border-color: {{ $color === $swatch ? '#1e293b' : 'transparent' }}; box-shadow: {{ $color === $swatch ? '0 0 0 2px white, 0 0 0 4px '.$swatch : 'none' }};"
                    title="{{ $swatch }}">
                </button>
                @endforeach

                {{-- Color personalizado --}}
                <label class="relative w-8 h-8 rounded-full overflow-hidden border-2 border-dashed border-gray-300 hover:border-gray-400 cursor-pointer transition-all"
                       title="Color personalizado"
                       style="{{ !in_array($color, ['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9']) ? 'background-color:'.$color.'; border-color:#1e293b; box-shadow: 0 0 0 2px white, 0 0 0 4px '.$color : '' }}">
                    <input type="color"
                           wire:model.live="color"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    @if(in_array($color, ['#6366f1','#3b82f6','#0d9488','#10b981','#f97316','#e11d48','#8b5cf6','#ec4899','#64748b','#0ea5e9']))
                    <svg class="w-4 h-4 text-gray-400 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                    </svg>
                    @endif
                </label>
            </div>
        </div>

        {{-- ── Otros ────────────────────────────────────────────── --}}
        <div class="space-y-3 pt-2 border-t border-gray-100">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Google Calendar ID
                    <span class="text-gray-400 font-normal">(opcional)</span>
                </label>
                <input wire:model="google_calendar_id" type="text"
                    placeholder="nombre@group.calendar.google.com"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
            </div>
        </div>

        {{-- ── Acciones ──────────────────────────────────────────── --}}
        <div class="flex gap-3 pt-1">
            <button type="submit"
                class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 transition text-sm font-medium"
                wire:loading.attr="disabled"
                wire:loading.class="opacity-70 cursor-not-allowed">
                <span wire:loading.remove>{{ $clientId ? 'Guardar cambios' : 'Crear negocio' }}</span>
                <span wire:loading>Guardando...</span>
            </button>
            <button type="button" wire:click="$dispatch('client-cancelled')"
                class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm font-medium text-gray-700">
                Cancelar
            </button>
        </div>
    </form>
</div>
