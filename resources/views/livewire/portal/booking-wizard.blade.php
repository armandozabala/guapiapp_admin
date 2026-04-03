<div>

{{-- ── Progress steps ─────────────────────────────────────── --}}
@if(!$booked)
<div class="px-6 pt-5 pb-4 border-b border-gray-100">
    <div class="flex items-center gap-0">
        {{-- Step 1 --}}
        <div class="flex items-center gap-2 {{ $step >= 1 ? 'text-blue-600' : 'text-gray-400' }}">
            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold
                {{ $step > 1 ? 'bg-blue-600 text-white' : ($step === 1 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500') }}">
                @if($step > 1)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    1
                @endif
            </div>
            <span class="text-xs font-medium hidden sm:inline">Servicio</span>
        </div>
        <div class="flex-1 h-px mx-2 {{ $step > 1 ? 'bg-blue-600' : 'bg-gray-200' }}"></div>
        {{-- Step 2 --}}
        <div class="flex items-center gap-2 {{ $step >= 2 ? 'text-blue-600' : 'text-gray-400' }}">
            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold
                {{ $step > 2 ? 'bg-blue-600 text-white' : ($step === 2 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500') }}">
                @if($step > 2)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    2
                @endif
            </div>
            <span class="text-xs font-medium hidden sm:inline">Fecha y hora</span>
        </div>
        <div class="flex-1 h-px mx-2 {{ $step > 2 ? 'bg-blue-600' : 'bg-gray-200' }}"></div>
        {{-- Step 3 --}}
        <div class="flex items-center gap-2 {{ $step >= 3 ? 'text-blue-600' : 'text-gray-400' }}">
            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold
                {{ $step === 3 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                3
            </div>
            <span class="text-xs font-medium hidden sm:inline">Tus datos</span>
        </div>
    </div>
</div>
@endif

{{-- ── STEP 1: Choose service ──────────────────────────────── --}}
@if(!$booked && $step === 1)
<div class="p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-1">¿Qué servicio necesitás?</h2>
    <p class="text-sm text-gray-500 mb-5">Seleccioná el servicio para ver disponibilidad</p>

    @if($services->isEmpty())
        <div class="text-center py-10 text-gray-400">
            <svg class="w-10 h-10 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm">No hay servicios disponibles por el momento.</p>
        </div>
    @else
        <div class="divide-y divide-gray-100 border border-gray-200 rounded-xl overflow-hidden">
            @foreach($services as $service)
            <button wire:click="selectService({{ $service->id }})"
                class="w-full text-left px-5 py-4 bg-white hover:bg-blue-50 transition-colors group flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900 group-hover:text-blue-700 transition-colors">{{ $service->name }}</p>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="flex items-center gap-1 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $service->duration_minutes }} min
                        </span>
                        @if($service->price)
                        <span class="flex items-center gap-1 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            ${{ number_format($service->price, 0, ',', '.') }}
                        </span>
                        @endif
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
            @endforeach
        </div>
    @endif
</div>
@endif

{{-- ── STEP 2: Choose date/time ────────────────────────────── --}}
@if(!$booked && $step === 2)
<div class="p-6">

    {{-- Selected service summary --}}
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Elegí fecha y hora</h2>
            <div class="flex items-center gap-2 mt-0.5">
                <span class="text-xs text-blue-600 font-medium bg-blue-50 px-2 py-0.5 rounded-full">
                    {{ $selectedService->name }}
                </span>
                <span class="text-xs text-gray-400">{{ $selectedService->duration_minutes }} min</span>
            </div>
        </div>
        <button wire:click="backToStep(1)"
            class="text-xs text-gray-400 hover:text-blue-600 transition-colors flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Cambiar
        </button>
    </div>

    {{-- Week navigation --}}
    <div class="flex items-center justify-between mb-4">
        <span class="text-sm font-medium text-gray-700">
            @php
                $ws = \Carbon\Carbon::parse($weekStart);
                $we = $ws->copy()->addDays(6);
            @endphp
            {{ $ws->isoFormat('D MMM') }} – {{ $we->isoFormat('D MMM YYYY') }}
        </span>
        <div class="flex gap-1">
            <button wire:click="previousWeek"
                class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors text-gray-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button wire:click="nextWeek"
                class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors text-gray-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Day columns (Google Calendar style) --}}
    <div class="grid grid-cols-7 gap-1 mb-2">
        @foreach($weekDays as $day)
        @php
            $dayKey   = $day->format('Y-m-d');
            $slots    = $weekSlots[$dayKey] ?? [];
            $hasSlots = collect($slots)->where('available', true)->isNotEmpty();
        @endphp
        <div class="text-center">
            {{-- Day header --}}
            <div class="mb-2">
                <p class="text-xs font-medium uppercase tracking-wider {{ $day->isToday() ? 'text-blue-600' : 'text-gray-400' }}">
                    {{ $day->isoFormat('ddd') }}
                </p>
                <div class="w-8 h-8 mx-auto mt-1 rounded-full flex items-center justify-center text-sm font-semibold
                    {{ $day->isToday() ? 'bg-blue-600 text-white' : 'text-gray-700' }}">
                    {{ $day->format('j') }}
                </div>
            </div>

            {{-- Time slots --}}
            <div class="space-y-1">
                @forelse(collect($slots)->where('available', true)->take(6) as $slot)
                    <button wire:click="selectSlot('{{ $dayKey }}', '{{ $slot['time'] }}')"
                        class="w-full text-xs py-1.5 rounded-lg font-medium
                               bg-blue-50 text-blue-700 border border-blue-100
                               hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-colors">
                        {{ $slot['time'] }}
                    </button>
                @empty
                    <div class="h-8 flex items-center justify-center">
                        <span class="text-gray-200 text-lg">—</span>
                    </div>
                @endforelse

                @if(collect($slots)->where('available', true)->count() > 6)
                    @php $extra = collect($slots)->where('available', true)->count() - 6; @endphp
                    <p class="text-xs text-gray-400 text-center mt-1">+{{ $extra }}</p>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <p class="text-xs text-gray-400 text-center mt-3">
        Los horarios en gris ya están reservados · Zona horaria local
    </p>
</div>
@endif

{{-- ── STEP 3: Customer data ──────────────────────────────── --}}
@if(!$booked && $step === 3)
<div class="p-6">

    {{-- Booking summary card --}}
    <div class="bg-gray-50 rounded-xl border border-gray-100 p-4 mb-6">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-900 text-sm">{{ $selectedService->name }}</p>
                <p class="text-sm text-gray-500 mt-0.5 capitalize">
                    {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }} · {{ $selectedTime }}
                </p>
                <div class="flex items-center gap-3 mt-1">
                    <span class="text-xs text-gray-400">{{ $selectedService->duration_minutes }} min</span>
                    @if($selectedService->price)
                        <span class="text-xs text-gray-400">·</span>
                        <span class="text-xs font-medium text-gray-600">${{ number_format($selectedService->price, 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>
            <button wire:click="backToStep(2)"
                class="text-xs text-gray-400 hover:text-blue-600 transition-colors shrink-0">
                Cambiar
            </button>
        </div>
    </div>

    <h2 class="text-lg font-semibold text-gray-900 mb-4">Tus datos</h2>

    <div class="space-y-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1.5">Nombre completo</label>
            <input wire:model="customerName" type="text" placeholder="María García"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            @error('customerName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1.5">Teléfono</label>
            <input wire:model="customerPhone" type="tel" placeholder="+57 300 000 0000"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            @error('customerPhone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1.5">Email</label>
            <input wire:model="customerEmail" type="email" placeholder="maria@email.com"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            @error('customerEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-6 flex items-center gap-3">
        <button wire:click="confirm" wire:loading.attr="disabled"
            class="flex-1 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white font-medium
                   py-2.5 rounded-lg transition-colors text-sm">
            <span wire:loading.remove wire:target="confirm">Confirmar reserva</span>
            <span wire:loading wire:target="confirm" class="flex items-center justify-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Reservando...
            </span>
        </button>
        <button wire:click="backToStep(2)"
            class="px-4 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
            Atrás
        </button>
    </div>
</div>
@endif

{{-- ── SUCCESS ─────────────────────────────────────────────── --}}
@if($booked)
<div class="p-10 text-center">
    <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-5 border-2 border-green-100">
        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
    </div>

    <h2 class="text-2xl font-semibold text-gray-900 mb-2">¡Reserva confirmada!</h2>
    <p class="text-gray-500 text-sm mb-6">Te esperamos en la fecha y hora elegida.</p>

    <div class="bg-gray-50 rounded-xl border border-gray-100 p-5 text-left max-w-xs mx-auto">
        <div class="space-y-3">
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span class="text-sm font-medium text-gray-900">{{ $selectedService->name }}</span>
            </div>
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-sm text-gray-700 capitalize">
                    {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }}
                </span>
            </div>
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm text-gray-700">{{ $selectedTime }} · {{ $selectedService->duration_minutes }} min</span>
            </div>
        </div>
    </div>
</div>
@endif

</div>
