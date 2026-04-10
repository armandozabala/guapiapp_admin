<div>

{{-- ── STEP 0: Choose branch ────────────────────────────────── --}}
@if(!$booked && $step === 0)
<div class="p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-1">¿En qué sucursal querés reservar?</h2>
    <p class="text-sm text-gray-500 mb-5">Elegí la sede más conveniente para vos</p>

    <div class="divide-y divide-gray-100 border border-gray-200 rounded-xl overflow-hidden">
        @foreach($branches as $branchOption)
        <button wire:click="selectBranch({{ $branchOption->id }})"
            class="w-full text-left px-5 py-4 bg-white hover:bg-blue-50 transition-colors group flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900 group-hover:text-blue-700 transition-colors">{{ $branchOption->name }}</p>
                    @if($branchOption->address)
                        <p class="text-xs text-gray-400 mt-0.5">{{ $branchOption->address }}</p>
                    @endif
                </div>
            </div>
            <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        @endforeach
    </div>
</div>
@endif

{{-- ── Progress steps ─────────────────────────────────────── --}}
@if(!$booked && $step > 0)
<div class="px-5 pt-4 pb-3 border-b border-gray-100">
    @php
        // staffLocked: step 2 is skipped, always 3 display steps
        $showStaffStep = $hasStaff && !$staffLocked;
        $totalSteps    = $showStaffStep ? 4 : 3;

        if ($showStaffStep) {
            $displayStep = $step;
        } else {
            $displayStep = match(true) {
                $step <= 1 => 1,
                $step <= 3 => 2,
                default    => 3,
            };
        }
    @endphp
    <div class="flex items-center gap-0">
        {{-- Step 1: Servicio --}}
        <div class="flex items-center gap-2 {{ $displayStep >= 1 ? 'text-blue-600' : 'text-gray-400' }}">
            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold
                {{ $displayStep > 1 ? 'bg-blue-600 text-white' : ($displayStep === 1 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500') }}">
                @if($displayStep > 1)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    1
                @endif
            </div>
            <span class="text-xs font-medium hidden sm:inline">Servicio</span>
        </div>
        <div class="flex-1 h-px mx-2 {{ $displayStep > 1 ? 'bg-blue-600' : 'bg-gray-200' }}"></div>

        @if($showStaffStep)
        {{-- Step 2: Empleado (solo si no está bloqueado) --}}
        <div class="flex items-center gap-2 {{ $displayStep >= 2 ? 'text-blue-600' : 'text-gray-400' }}">
            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold
                {{ $displayStep > 2 ? 'bg-blue-600 text-white' : ($displayStep === 2 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500') }}">
                @if($displayStep > 2)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    2
                @endif
            </div>
            <span class="text-xs font-medium hidden sm:inline">Empleado</span>
        </div>
        <div class="flex-1 h-px mx-2 {{ $displayStep > 2 ? 'bg-blue-600' : 'bg-gray-200' }}"></div>
        @endif

        {{-- Step: Fecha y hora --}}
        @php $dtDisplayNum = $showStaffStep ? 3 : 2; @endphp
        <div class="flex items-center gap-2 {{ $displayStep >= $dtDisplayNum ? 'text-blue-600' : 'text-gray-400' }}">
            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold
                {{ $displayStep > $dtDisplayNum ? 'bg-blue-600 text-white' : ($displayStep === $dtDisplayNum ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500') }}">
                @if($displayStep > $dtDisplayNum)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    {{ $dtDisplayNum }}
                @endif
            </div>
            <span class="text-xs font-medium hidden sm:inline">Fecha y hora</span>
        </div>
        <div class="flex-1 h-px mx-2 {{ $displayStep > $dtDisplayNum ? 'bg-blue-600' : 'bg-gray-200' }}"></div>

        {{-- Step: Tus datos --}}
        @php $dataDisplayNum = $showStaffStep ? 4 : 3; @endphp
        <div class="flex items-center gap-2 {{ $displayStep >= $dataDisplayNum ? 'text-blue-600' : 'text-gray-400' }}">
            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold
                {{ $displayStep === $dataDisplayNum ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                {{ $dataDisplayNum }}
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

{{-- ── STEP 2: Choose staff member (only if client has staff) ── --}}
@if(!$booked && $step === 2)
<div class="p-6">
    {{-- Service bar --}}
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-medium rounded-full border border-blue-100">
                {{ $selectedService->name }}
            </span>
            <span class="text-xs text-gray-400">· {{ $selectedService->duration_minutes }} min</span>
        </div>
        <button wire:click="backToStep(1)"
            class="text-xs text-gray-400 hover:text-blue-600 transition-colors flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Cambiar
        </button>
    </div>

    <h2 class="text-lg font-semibold text-gray-900 mb-1">¿Con quién preferís?</h2>
    <p class="text-sm text-gray-500 mb-5">Elegí un profesional o dejalo sin preferencia</p>

    <div class="divide-y divide-gray-100 border border-gray-200 rounded-xl overflow-hidden">
        {{-- Sin preferencia --}}
        <button wire:click="selectStaff(null)"
            class="w-full text-left px-5 py-4 bg-white hover:bg-blue-50 transition-colors group flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-900 group-hover:text-blue-700 transition-colors">Sin preferencia</p>
                    <p class="text-xs text-gray-400 mt-0.5">Cualquier profesional disponible</p>
                </div>
            </div>
            <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        @foreach($staffMembers as $staff)
        <button wire:click="selectStaff({{ $staff->id }})"
            class="w-full text-left px-5 py-4 bg-white hover:bg-blue-50 transition-colors group flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0"
                     style="background-color: {{ $staff->color }}20">
                    <div class="w-3.5 h-3.5 rounded-full" style="background-color: {{ $staff->color }}"></div>
                </div>
                <div>
                    <p class="font-medium text-gray-900 group-hover:text-blue-700 transition-colors">{{ $staff->name }}</p>
                    @if($staff->phone)
                        <p class="text-xs text-gray-400 mt-0.5">{{ $staff->phone }}</p>
                    @endif
                </div>
            </div>
            <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        @endforeach
    </div>
</div>
@endif

{{-- ── STEP 3: Choose date/time ────────────────────────────── --}}
@if(!$booked && $step === 3)
<div class="p-5">

    {{-- Service bar --}}
    <div class="flex items-center justify-between mb-4 gap-2">
        <div class="flex items-center gap-2 flex-wrap min-w-0">
            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-medium rounded-full border border-blue-100 shrink-0">
                {{ $selectedService->name }}
            </span>
            <span class="text-xs text-gray-400 shrink-0">{{ $selectedService->duration_minutes }} min</span>
            @if($selectedStaffId && !$staffLocked)
                @php $selectedStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
                @if($selectedStaff)
                    <span class="flex items-center gap-1.5 px-2 py-1 text-xs font-semibold rounded-full border border-gray-200 text-gray-700 bg-gray-50 shrink-0">
                        @if($selectedStaff->avatar_path)
                            <img src="{{ asset('uploads/' . $selectedStaff->avatar_path) }}"
                                 class="w-4 h-4 rounded-full object-cover shrink-0">
                        @else
                            <span class="w-4 h-4 rounded-full shrink-0 flex items-center justify-center text-white text-[9px] font-bold"
                                  style="background-color: {{ $selectedStaff->color }}">
                                {{ strtoupper(substr($selectedStaff->name, 0, 1)) }}
                            </span>
                        @endif
                        {{ $selectedStaff->name }}
                    </span>
                @endif
            @endif
        </div>
        <button wire:click="backToStep({{ $staffLocked ? 1 : ($showStaffStep ? 2 : 1) }})"
            class="text-xs text-gray-400 hover:text-blue-600 transition-colors flex items-center gap-1 shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Cambiar
        </button>
    </div>

    {{-- ── Day navigation carousel ─────────────────────────── --}}
    @php $selectedDay = \Carbon\Carbon::parse($windowDay); @endphp
    <div class="mb-4 rounded-2xl overflow-hidden bg-white border border-gray-200">

        {{-- Top: current day label + arrows --}}
        <div class="flex items-center justify-between px-4 pt-4 pb-3">
            <button wire:click="previousWeek"
                class="w-9 h-9 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <div class="text-center">
                <div class="text-base font-bold text-gray-900 capitalize">
                    {{ $selectedDay->isoFormat('dddd') }}
                </div>
                <div class="text-gray-400 text-xs capitalize">
                    {{ $selectedDay->isoFormat('D [de] MMMM YYYY') }}
                </div>
            </div>

            <button wire:click="nextWeek"
                class="w-9 h-9 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        {{-- Week strip: 7 day chips --}}
        <div class="grid grid-cols-7 gap-1 px-3 pb-4">
            @foreach($weekDays as $day)
            @php
                $dKey       = $day->format('Y-m-d');
                $isPast     = $day->copy()->endOfDay()->isPast();
                $isSelected = $dKey === $windowDay;
            @endphp
            <button wire:click="selectWindowDay('{{ $dKey }}')"
                @disabled($isPast)
                class="flex flex-col items-center py-2.5 rounded-xl transition
                    {{ $isSelected
                        ? 'bg-blue-600'
                        : ($isPast ? 'opacity-30 cursor-not-allowed bg-gray-50' : 'bg-gray-100 hover:bg-gray-200') }}">
                <span class="text-xs font-semibold uppercase tracking-wide
                    {{ $isSelected ? 'text-blue-100' : 'text-gray-400' }}">
                    {{ $day->isoFormat('ddd') }}
                </span>
                <span class="text-base font-bold mt-0.5 leading-none
                    {{ $isSelected ? 'text-white' : 'text-gray-700' }}">
                    {{ $day->format('j') }}
                </span>
            </button>
            @endforeach
        </div>
    </div>

    {{-- ── Time slots — Google Calendar timeline ──────────────── --}}
    @php
        $dayKey    = $windowDays->first()->format('Y-m-d');
        $daySlots  = collect($windowSlots[$dayKey] ?? []);
        $available = $daySlots->where('available', true);

        // Group available slots by hour for the timeline rows
        $byHour = $available->groupBy(fn($s) => (int) explode(':', $s['time'])[0]);
        // Determine hour range to render
        $hours  = $byHour->keys()->sort()->values();
    @endphp

    @if($daySlots->isEmpty() || $available->isEmpty())
        <div class="bg-white border border-gray-200 rounded-xl py-10 text-center">
            <svg class="w-8 h-8 mx-auto mb-2 opacity-30 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm font-medium text-gray-400">Sin disponibilidad</p>
            <p class="text-xs text-gray-300 mt-1">Seleccioná otro día</p>
        </div>
    @else
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden divide-y divide-gray-100">
            @foreach($hours as $hour)
            @php
                $label    = $hour < 12 ? $hour.' AM' : ($hour === 12 ? '12 PM' : ($hour - 12).' PM');
                $rowSlots = $byHour->get($hour, collect())->sortBy('time')->values();
            @endphp
            <div class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50/50 transition-colors">
                {{-- Hour label --}}
                <span class="text-xs font-medium text-gray-400 w-10 shrink-0 pt-2 text-right tabular-nums">
                    {{ $label }}
                </span>

                {{-- Slot pills for this hour --}}
                <div class="flex flex-wrap gap-2 flex-1">
                    @foreach($rowSlots as $slot)
                        @php
                            [$sh, $sm] = explode(':', $slot['time']);
                            $sh = (int) $sh;
                            $suffix = $sh < 12 ? 'AM' : 'PM';
                            $h12 = $sh % 12 ?: 12;
                            $slotLabel = $h12.':'.str_pad($sm, 2, '0', STR_PAD_LEFT).' '.$suffix;
                        @endphp
                        <button wire:click="selectSlot('{{ $dayKey }}', '{{ $slot['time'] }}')"
                            class="px-4 py-2 rounded-xl text-sm font-semibold
                                   bg-blue-50 text-blue-700 border border-blue-100
                                   hover:bg-blue-600 hover:text-white hover:border-blue-600
                                   active:scale-95 transition-all">
                            {{ $slotLabel }}
                        </button>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    @endif

    <p class="text-xs text-gray-400 text-center mt-3">Zona horaria local</p>
</div>
@endif

{{-- ── STEP 4: Customer data ──────────────────────────────── --}}
@if(!$booked && $step === 4)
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
                    @if($selectedStaffId)
                        @php $selectedStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
                        @if($selectedStaff)
                            <span class="text-xs text-gray-400">·</span>
                            <span class="flex items-center gap-1 text-xs font-medium text-gray-600">
                                <span class="w-2 h-2 rounded-full" style="background-color: {{ $selectedStaff->color }}"></span>
                                {{ $selectedStaff->name }}
                            </span>
                        @endif
                    @endif
                </div>
            </div>
            <button wire:click="backToStep(3)"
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
            <div class="flex gap-2">
                <select wire:model="customerPhoneCode"
                    class="border border-gray-300 rounded-lg px-2 py-2.5 text-sm bg-white
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition w-28 shrink-0">
                    <option value="+54">+54</option>
                    <option value="+591">+591</option>
                    <option value="+55">+55</option>
                    <option value="+56">+56</option>
                    <option value="+57" selected>+57</option>
                    <option value="+506">+506</option>
                    <option value="+593">+593</option>
                    <option value="+503">+503</option>
                    <option value="+502">+502</option>
                    <option value="+504">+504</option>
                    <option value="+52">+52</option>
                    <option value="+505">+505</option>
                    <option value="+507">+507</option>
                    <option value="+595">+595</option>
                    <option value="+51">+51</option>
                    <option value="+1787">+1787</option>
                    <option value="+1809">+1809</option>
                    <option value="+598">+598</option>
                    <option value="+58">+58</option>
                    <option value="+34">+34</option>
                    <option value="+1">+1</option>
                </select>
                <input wire:model="customerPhone" type="tel" placeholder="300 000 0000"
                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>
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
        <button wire:click="backToStep(3)"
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

    <div class="bg-gray-50 rounded-xl border border-gray-100 p-5 text-left max-w-xs mx-auto mb-6">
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
            @if($selectedStaffId)
                @php $bookedStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
                @if($bookedStaff)
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="text-sm text-gray-700 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $bookedStaff->color }}"></span>
                        {{ $bookedStaff->name }}
                    </span>
                </div>
                @endif
            @endif
        </div>
    </div>

    <button wire:click="startOver"
        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-600
               hover:bg-gray-50 hover:border-gray-300 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 4v16m8-8H4"/>
        </svg>
        Nueva reserva
    </button>
</div>
@endif

</div>
