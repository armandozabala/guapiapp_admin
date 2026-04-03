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
    <div class="flex items-center gap-3">
        <button wire:click="save"
            class="px-5 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold rounded-xl transition">
            Guardar configuración
        </button>
        @if($saved)
            <span class="text-xs text-green-600 font-medium" x-data x-init="setTimeout(() => $el.remove(), 3000)">
                ✓ Guardado
            </span>
        @endif
    </div>
</div>
