<div>
    <form wire:submit="save" class="space-y-6">

        {{-- ── Logo upload ─────────────────────────────────────── --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Logo del negocio</label>
            <div class="flex items-center gap-4">
                {{-- Preview --}}
                <div class="w-16 h-16 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden shrink-0">
                    @if ($logo)
                        <img src="{{ $logo->temporaryUrl() }}" class="w-full h-full object-cover">
                    @elseif ($existingLogo)
                        <img src="{{ asset('storage/' . $existingLogo) }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    @endif
                </div>

                <div class="flex-1">
                    <label class="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg px-3 py-2 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Subir imagen
                        <input wire:model="logo" type="file" accept="image/*" class="hidden">
                    </label>
                    <p class="text-xs text-gray-400 mt-1.5">PNG, JPG hasta 2MB</p>
                    @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- ── Información básica ───────────────────────────────── --}}
        <div class="space-y-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Información del negocio</p>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nombre <span class="text-red-500">*</span>
                </label>
                <input wire:model="name" type="text"
                    placeholder="Ej: Barbería Don Luis"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Email de notificaciones
                    <span class="text-gray-400 font-normal">(opcional)</span>
                </label>
                <input wire:model="email" type="email"
                    placeholder="citas@minegocio.com"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                <p class="text-xs text-gray-400 mt-1">Se usará para enviar confirmaciones de citas</p>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Descripción
                    <span class="text-gray-400 font-normal">(opcional)</span>
                </label>
                <textarea wire:model="description" rows="5"
                    placeholder="Descripción del negocio, servicios que ofrece, horarios, etc."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent transition resize-y"></textarea>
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
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- ── Configuración WhatsApp ───────────────────────────── --}}
        <div class="space-y-4 pt-2 border-t border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider pt-2">Configuración WhatsApp</p>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Phone Number ID <span class="text-red-500">*</span>
                </label>
                <input wire:model="phone_number_id" type="text"
                    placeholder="Ej: 123456789012345"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                <p class="text-xs text-gray-400 mt-1">Meta Business → WhatsApp → Configuración</p>
                @error('phone_number_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Access Token (Meta) <span class="text-red-500">*</span>
                </label>
                <textarea wire:model="wa_access_token" rows="3"
                    placeholder="EAAxxxxxxxxxx..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-green-500 focus:border-transparent transition resize-none"></textarea>
                @error('wa_access_token') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Google Calendar ID
                    <span class="text-gray-400 font-normal">(opcional)</span>
                </label>
                <input wire:model="google_calendar_id" type="text"
                    placeholder="nombre@group.calendar.google.com"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
            </div>
        </div>

        {{-- ── Acciones ──────────────────────────────────────────── --}}
        <div class="flex gap-3 pt-2">
            <button type="submit"
                class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg hover:bg-green-700 transition text-sm font-medium"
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
