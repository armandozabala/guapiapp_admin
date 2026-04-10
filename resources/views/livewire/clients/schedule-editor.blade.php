<div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mt-6">

        <h3 class="text-sm font-bold text-gray-900 mb-4">Configuración de reservas online</h3>

        {{-- Booking email --}}
        <div class="mb-5">
            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                Email para notificaciones de nuevas reservas
            </label>
            <input wire:model="bookingEmail" type="email" placeholder="reservas@tunegocio.com"
                class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
            @error('bookingEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Booking advance time --}}
        <div class="mb-5">
            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                Tiempo mínimo de anticipación para reservar
            </label>
            <select wire:model="bookingAdvanceMinutes"
                class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none bg-white">
                <option value="">Sin restricción</option>
                <option value="30">30 minutos</option>
                <option value="60">1 hora</option>
                <option value="120">2 horas</option>
                <option value="180">3 horas</option>
                <option value="240">4 horas</option>
                <option value="360">6 horas</option>
                <option value="480">8 horas</option>
                <option value="720">12 horas</option>
                <option value="1440">24 horas</option>
                <option value="2880">48 horas</option>
            </select>
            <p class="text-xs text-gray-400 mt-1">El cliente no podrá reservar con menos anticipación que la indicada.</p>
        </div>

        {{-- Share link --}}
        <div class="mb-5 flex items-center gap-2">
            <div class="flex-1 bg-gray-50 border border-gray-100 rounded-xl px-3 py-2 text-xs text-gray-500 truncate">
                {{ $portalLink }}
            </div>
            <button type="button"
                x-data
                @click="navigator.clipboard.writeText('{{ $portalLink }}').then(() => { $el.textContent = '¡Copiado!'; setTimeout(() => $el.textContent = 'Copiar link', 2000) })"
                class="shrink-0 px-3 py-2 bg-gray-900 text-white text-xs font-semibold rounded-xl hover:bg-gray-700 transition">
                Copiar link
            </button>
        </div>

        {{-- Weekly schedule --}}
        <div class="mb-5">
            <p class="text-xs font-medium text-gray-600 mb-3">Horario de atención</p>
            <div class="space-y-2">
                @foreach($dayNames as $i => $name)
                <div class="flex items-center gap-3">
                    {{-- Toggle --}}
                    <label class="flex items-center cursor-pointer shrink-0 w-28 gap-2">
                        <div class="relative">
                            <input type="checkbox" wire:model.live="days.{{ $i }}.active" class="sr-only peer">
                            <div class="w-8 h-4 bg-gray-200 rounded-full peer-checked:bg-green-500 transition"></div>
                            <div class="absolute top-0.5 left-0.5 w-3 h-3 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                        </div>
                        <span class="text-sm {{ $days[$i]['active'] ? 'text-gray-900 font-medium' : 'text-gray-400' }}">{{ $name }}</span>
                    </label>

                    @if($days[$i]['active'])
                    <div class="flex items-center gap-1.5 text-sm flex-1">
                        <input wire:model="days.{{ $i }}.opens_at" type="time"
                            class="border border-gray-200 rounded-lg px-2 py-1 text-sm focus:ring-1 focus:ring-green-500 outline-none">
                        <span class="text-gray-400 text-xs">→</span>
                        <input wire:model="days.{{ $i }}.closes_at" type="time"
                            class="border border-gray-200 rounded-lg px-2 py-1 text-sm focus:ring-1 focus:ring-green-500 outline-none">
                    </div>
                    @else
                        <span class="text-xs text-gray-300 italic">No disponible</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Save button --}}
        <div class="flex items-center justify-end">
            <button wire:click="save"
                class="px-5 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold rounded-xl transition">
                Guardar configuración
            </button>
        </div>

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
                Configuración guardada correctamente
            </div>
        @endif
    </div>


</div>
