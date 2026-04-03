<div>

{{-- ── STEP 1: Choose service ──────────────────────────── --}}
@if(!$booked && $step === 1)
<div>
    <h2 class="text-base font-bold text-gray-900 mb-4">Elige un servicio</h2>

    @if($services->isEmpty())
        <p class="text-gray-500 text-sm">Este negocio no tiene servicios disponibles por el momento.</p>
    @else
        <div class="space-y-3">
            @foreach($services as $service)
            <button wire:click="selectService({{ $service->id }})"
                class="w-full text-left bg-white rounded-2xl p-4 shadow-sm border border-gray-100
                       hover:border-green-400 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-gray-900 group-hover:text-green-700 transition">{{ $service->name }}</p>
                        <p class="text-sm text-gray-500 mt-0.5">
                            <span>⏱ {{ $service->duration_minutes }} min</span>
                            @if($service->price)
                                <span class="mx-2">·</span>
                                <span class="font-semibold text-gray-700">${{ number_format($service->price, 0, ',', '.') }}</span>
                            @endif
                        </p>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-green-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </button>
            @endforeach
        </div>
    @endif
</div>
@endif

{{-- ── STEP 2: Choose date/time ────────────────────────── --}}
@if(!$booked && $step === 2)
<div>
    <button wire:click="backToStep(1)" class="flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800 mb-4 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Volver
    </button>

    <div class="flex items-center justify-between mb-1">
        <h2 class="text-base font-bold text-gray-900">Elige fecha y hora</h2>
        <div class="flex gap-1">
            <button wire:click="previousWeek"
                class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button wire:click="nextWeek"
                class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
    <p class="text-xs text-gray-400 mb-4">{{ $selectedService->name }} · {{ $selectedService->duration_minutes }} min</p>

    <div class="space-y-5">
        @foreach($weekDays as $day)
            @php
                $dayKey   = $day->format('Y-m-d');
                $slots    = $weekSlots[$dayKey] ?? [];
                $hasSlots = collect($slots)->where('available', true)->isNotEmpty();
            @endphp

            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-semibold uppercase tracking-wider
                        {{ $day->isToday() ? 'text-green-600' : 'text-gray-500' }}">
                        {{ $day->isoFormat('ddd D MMM') }}
                    </span>
                    @if(!$hasSlots)
                        <span class="text-xs text-gray-300">Sin disponibilidad</span>
                    @endif
                </div>

                @if($hasSlots)
                <div class="flex flex-wrap gap-2">
                    @foreach($slots as $slot)
                        @if($slot['available'])
                            <button wire:click="selectSlot('{{ $dayKey }}', '{{ $slot['time'] }}')"
                                class="px-3 py-1.5 rounded-xl text-sm font-semibold bg-green-50 text-green-700
                                       border border-green-200 hover:bg-green-500 hover:text-white hover:border-green-500 transition">
                                {{ $slot['time'] }}
                            </button>
                        @else
                            <span class="px-3 py-1.5 rounded-xl text-sm text-gray-300 bg-gray-50 border border-gray-100 line-through">
                                {{ $slot['time'] }}
                            </span>
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- ── STEP 3: Customer data ────────────────────────────── --}}
@if(!$booked && $step === 3)
<div>
    <button wire:click="backToStep(2)" class="flex items-center gap-1 text-sm text-gray-500 hover:text-gray-800 mb-4 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Volver
    </button>

    <h2 class="text-base font-bold text-gray-900 mb-1">Confirmá tu reserva</h2>
    <div class="bg-green-50 border border-green-100 rounded-xl px-4 py-3 mb-5 text-sm">
        <p class="font-semibold text-green-800">{{ $selectedService->name }}</p>
        <p class="text-green-600 mt-0.5">
            {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }}
            · {{ $selectedTime }}
            @if($selectedService->price)
                · ${{ number_format($selectedService->price, 0, ',', '.') }}
            @endif
        </p>
    </div>

    <div class="space-y-3">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Nombre completo *</label>
            <input wire:model="customerName" type="text" placeholder="Tu nombre"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
            @error('customerName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Teléfono *</label>
            <input wire:model="customerPhone" type="tel" placeholder="+57 300 000 0000"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
            @error('customerPhone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Email *</label>
            <input wire:model="customerEmail" type="email" placeholder="tu@email.com"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none">
            @error('customerEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button wire:click="confirm" wire:loading.attr="disabled"
            class="w-full mt-2 bg-green-500 hover:bg-green-600 disabled:opacity-60 text-white font-semibold
                   py-3 rounded-xl transition text-sm">
            <span wire:loading.remove wire:target="confirm">Confirmar reserva</span>
            <span wire:loading wire:target="confirm">Reservando...</span>
        </button>
    </div>
</div>
@endif

{{-- ── SUCCESS ──────────────────────────────────────────── --}}
@if($booked)
<div class="text-center py-8">
    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
    </div>
    <h2 class="text-xl font-bold text-gray-900 mb-2">¡Reserva confirmada!</h2>
    <p class="text-gray-500 text-sm mb-1">{{ $selectedService->name }}</p>
    <p class="text-green-600 font-semibold text-sm">
        {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }} · {{ $selectedTime }}
    </p>
    <p class="text-gray-400 text-xs mt-4">Te esperamos. ¡Hasta pronto!</p>
</div>
@endif

</div>
