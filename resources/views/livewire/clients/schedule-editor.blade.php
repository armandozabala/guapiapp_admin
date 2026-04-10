<div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mt-6">

        <h3 class="text-sm font-bold text-gray-900 mb-4">Configuración de reservas online</h3>

        {{-- Branch selector (only if multiple branches) --}}
        @if($branches->count() > 1)
        <div class="flex gap-2 flex-wrap mb-5">
            @foreach($branches as $b)
            <button wire:click="switchBranch({{ $b->id }})"
                class="text-xs font-semibold px-3 py-1.5 rounded-lg border transition
                       {{ $selectedBranchId === $b->id
                           ? 'bg-indigo-600 text-white border-indigo-600'
                           : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                {{ $b->name }}
                @if($b->booking_advance_minutes !== null)
                    <span class="ml-1 opacity-70">·
                        @if($b->booking_advance_minutes >= 1440) {{ $b->booking_advance_minutes / 1440 }}d
                        @elseif($b->booking_advance_minutes >= 60) {{ $b->booking_advance_minutes / 60 }}h
                        @else {{ $b->booking_advance_minutes }}m
                        @endif
                    </span>
                @endif
            </button>
            @endforeach
        </div>
        @endif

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
