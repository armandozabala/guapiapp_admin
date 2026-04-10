<div>
@php \Carbon\Carbon::setLocale('es'); @endphp

{{-- ────────────────────────────────────────────────────────────────
     Shared PHP: compute step display helpers (used across all steps)
──────────────────────────────────────────────────────────────────── --}}
@php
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
    $stepLabels = $showStaffStep
        ? ['Servicio', 'Profesional', 'Fecha', 'Datos']
        : ['Servicio', 'Fecha', 'Datos'];
@endphp

{{-- ════════════════════════════════════════════════════════════════
     STEP 0 — Branch selection
════════════════════════════════════════════════════════════════════ --}}
@if(!$booked && $step === 0)
<div>
    {{-- Dark header --}}
    <div style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); padding: 32px 24px 28px;">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center shrink-0"
                 style="background: rgba(99,102,241,0.2)">
                <svg class="w-5 h-5" style="color:#a5b4fc" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest" style="color:#6366f1">Seleccioná la sede</p>
            </div>
        </div>
        <h2 class="text-xl font-bold text-white mb-1">¿En qué sede querés reservar?</h2>
        <p class="text-sm" style="color:#94a3b8">Elegí la sede más conveniente para vos</p>
    </div>

    {{-- Branch cards --}}
    <div class="bg-slate-50 p-5 space-y-3">
        @foreach($branches as $branchOption)
        <button wire:click="selectBranch({{ $branchOption->id }})"
            class="w-full text-left rounded-2xl bg-white border-2 border-slate-100 hover:border-indigo-300 hover:shadow-lg transition-all group flex items-center justify-between"
            style="padding: 14px 16px;">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-slate-900 group-hover:text-indigo-700 transition-colors">{{ $branchOption->name }}</p>
                    @if($branchOption->address)
                        <p class="text-xs text-slate-400 mt-0.5">{{ $branchOption->address }}</p>
                    @endif
                </div>
            </div>
            <svg class="w-4 h-4 text-slate-300 group-hover:text-indigo-500 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        @endforeach
    </div>
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════
     STEPS 1–4: shared dark step header
════════════════════════════════════════════════════════════════════ --}}
@if(!$booked && $step > 0)
<div style="background: #0f172a; padding: 20px 20px 0;">

    {{-- Step number + back --}}
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
            @if($step > 1)
            <button wire:click="backToStep({{ $step - 1 }})"
                class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors"
                style="background: rgba(255,255,255,0.08)"
                onmouseover="this.style.background='rgba(255,255,255,0.15)'"
                onmouseout="this.style.background='rgba(255,255,255,0.08)'">
                <svg class="w-3.5 h-3.5" style="color:#94a3b8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            @endif
            <span class="text-xs font-semibold" style="color:#6366f1">
                Paso {{ $displayStep }} de {{ $totalSteps }}
            </span>
        </div>
        {{-- Context chips: selected service / staff --}}
        @if($step >= 2 && isset($selectedService))
        <div class="flex items-center gap-1.5">
            <span class="text-xs font-medium px-2.5 py-1 rounded-full"
                  style="background: rgba(99,102,241,0.15); color: #a5b4fc; border: 1px solid rgba(99,102,241,0.25)">
                {{ $selectedService->name }}
            </span>
        </div>
        @endif
    </div>

    {{-- Step title --}}
    <h2 class="text-lg font-bold text-white mb-4">
        @if($step === 1) ¿Qué servicio necesitás?
        @elseif($step === 2) ¿Con quién preferís?
        @elseif($step === 3) ¿Cuándo querés venir?
        @elseif($step === 4) Completá tus datos
        @endif
    </h2>

    {{-- Progress bar --}}
    <div class="flex gap-1">
        @foreach($stepLabels as $i => $label)
        @php $pn = $i + 1; @endphp
        <div class="flex-1">
            <div class="h-0.5 rounded-full {{ $displayStep > $pn ? 'bg-indigo-500' : ($displayStep === $pn ? 'bg-indigo-400' : '') }}"
                 style="{{ $displayStep <= $pn && $displayStep !== $pn ? 'background: rgba(255,255,255,0.12)' : '' }}
                        {{ $displayStep === $pn ? '' : '' }}"></div>
        </div>
        @endforeach
    </div>
    {{-- Step label below bar --}}
    <div class="flex mt-1.5 mb-4">
        @foreach($stepLabels as $i => $label)
        @php $pn = $i + 1; @endphp
        <div class="flex-1">
            <span class="text-[9px] font-semibold uppercase tracking-wider
                {{ $displayStep === $pn ? 'text-indigo-400' : '' }}"
                  style="{{ $displayStep !== $pn ? 'color: rgba(255,255,255,0.2)' : '' }}">
                {{ $label }}
            </span>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════
     STEP 1 — Service selection
════════════════════════════════════════════════════════════════════ --}}
@if(!$booked && $step === 1)
<div class="bg-slate-50 p-5">
    @if($services->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 py-14 text-center">
            <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-slate-500">Sin servicios disponibles</p>
        </div>
    @else
        <div class="space-y-2.5">
            @foreach($services as $service)
            <button wire:click="selectService({{ $service->id }})"
                class="w-full text-left rounded-2xl bg-white border-2 border-slate-100 hover:border-indigo-300 hover:shadow-md transition-all group"
                style="padding: 14px 16px;">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-slate-900 group-hover:text-indigo-700 transition-colors">{{ $service->name }}</p>
                        @if($service->description)
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $service->description }}</p>
                        @endif
                        <div class="flex items-center gap-2 mt-2 flex-wrap">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $service->duration_minutes }} min
                            </span>
                            @if($service->price)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600">
                                ${{ number_format($service->price, 0, ',', '.') }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 bg-slate-100 group-hover:bg-indigo-500 transition-colors">
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </button>
            @endforeach
        </div>
    @endif
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════
     STEP 2 — Staff selection
════════════════════════════════════════════════════════════════════ --}}
@if(!$booked && $step === 2)
<div class="bg-slate-50 p-5">
    <div class="space-y-2.5">

        {{-- No preference --}}
        <button wire:click="selectStaff(null)"
            class="w-full text-left rounded-2xl bg-white border-2 border-slate-100 hover:border-indigo-300 hover:shadow-md transition-all group flex items-center justify-between"
            style="padding: 14px 16px;">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-slate-900 group-hover:text-indigo-700 transition-colors">Sin preferencia</p>
                    <p class="text-xs text-slate-400 mt-0.5">Cualquier profesional disponible</p>
                </div>
            </div>
            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 bg-slate-100 group-hover:bg-indigo-500 transition-colors">
                <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </button>

        @foreach($staffMembers as $staff)
        <button wire:click="selectStaff({{ $staff->id }})"
            class="w-full text-left rounded-2xl bg-white border-2 border-slate-100 hover:border-indigo-300 hover:shadow-md transition-all group flex items-center justify-between"
            style="padding: 14px 16px;">
            <div class="flex items-center gap-3">
                @if($staff->avatar_path)
                    <img src="{{ asset('uploads/' . $staff->avatar_path) }}"
                         alt="{{ $staff->name }}"
                         class="w-10 h-10 rounded-full object-cover shrink-0 border-2 border-slate-100">
                @else
                    @php $initials = collect(explode(' ', $staff->name))->take(2)->map(fn($w) => strtoupper(substr($w,0,1)))->implode(''); @endphp
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm text-white shrink-0"
                         style="background-color: {{ $staff->color ?? '#4f46e5' }}">
                        {{ $initials ?: '?' }}
                    </div>
                @endif
                <div>
                    <p class="font-semibold text-slate-900 group-hover:text-indigo-700 transition-colors">{{ $staff->name }}</p>
                    @if($staff->phone)
                        <p class="text-xs text-slate-400 mt-0.5">{{ $staff->phone }}</p>
                    @endif
                </div>
            </div>
            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 bg-slate-100 group-hover:bg-indigo-500 transition-colors">
                <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </button>
        @endforeach
    </div>
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════
     STEP 3 — Date / time selection
════════════════════════════════════════════════════════════════════ --}}
@if(!$booked && $step === 3)
<div class="bg-slate-50 p-5">

    {{-- Selected staff chip (if any) --}}
    @if($selectedStaffId && !$staffLocked)
        @php $selectedStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
        @if($selectedStaff)
        <div class="flex items-center gap-2 mb-4">
            @if($selectedStaff->avatar_path)
                <img src="{{ asset('uploads/' . $selectedStaff->avatar_path) }}" class="w-5 h-5 rounded-full object-cover">
            @else
                <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[9px] font-bold"
                      style="background-color: {{ $selectedStaff->color ?? '#4f46e5' }}">
                    {{ strtoupper(substr($selectedStaff->name, 0, 1)) }}
                </span>
            @endif
            <span class="text-xs font-semibold text-slate-600">{{ $selectedStaff->name }}</span>
            <button wire:click="backToStep(2)" class="text-xs text-indigo-500 hover:text-indigo-700 ml-1">Cambiar</button>
        </div>
        @endif
    @endif

    {{-- Week navigator --}}
    @php $selectedDay = \Carbon\Carbon::parse($windowDay); @endphp
    <div class="bg-white rounded-2xl border-2 border-slate-100 overflow-hidden mb-4">

        {{-- Header --}}
        <div class="flex items-center justify-between px-4 py-3" style="background:#f8fafc; border-bottom: 1px solid #f1f5f9;">
            <button wire:click="previousWeek"
                class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 flex items-center justify-center transition-all">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <div class="text-center">
                <div class="text-sm font-bold text-slate-900 capitalize">
                    {{ $selectedDay->isoFormat('MMMM YYYY') }}
                </div>
                <div class="text-xs text-slate-400 capitalize">
                    {{ $selectedDay->isoFormat('dddd D') }}
                </div>
            </div>
            <button wire:click="nextWeek"
                class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 flex items-center justify-center transition-all">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        {{-- 7-day strip --}}
        <div class="grid grid-cols-7 gap-1 p-3">
            @foreach($weekDays as $day)
            @php
                $dKey        = $day->format('Y-m-d');
                $isPast      = $day->copy()->endOfDay()->isPast();
                $hasSchedule = $weekActivity[$dKey] ?? false;
                $isSelected  = $dKey === $windowDay;
                $isDisabled  = $isPast || !$hasSchedule;
            @endphp
            <button wire:click="selectWindowDay('{{ $dKey }}')"
                @disabled($isDisabled)
                class="relative flex flex-col items-center py-2.5 rounded-xl transition-all
                    {{ $isSelected
                        ? 'bg-indigo-600 shadow-lg shadow-indigo-200'
                        : ($isDisabled
                            ? 'opacity-30 cursor-not-allowed bg-slate-50'
                            : 'bg-slate-50 hover:bg-indigo-50') }}">
                <span class="text-[9px] font-bold uppercase tracking-wide
                    {{ $isSelected ? 'text-indigo-200' : 'text-slate-400' }}">
                    {{ $day->isoFormat('ddd') }}
                </span>
                <span class="text-sm font-bold mt-0.5 leading-none
                    {{ $isSelected ? 'text-white' : 'text-slate-700' }}">
                    {{ $day->format('j') }}
                </span>
                @if(!$isSelected && !$isPast && $hasSchedule)
                <span class="absolute bottom-1 w-1 h-1 rounded-full bg-indigo-400"></span>
                @endif
            </button>
            @endforeach
        </div>
    </div>

    {{-- Time slots --}}
    @php
        $dayKey   = $windowDays->first()->format('Y-m-d');
        $daySlots = collect($windowSlots[$dayKey] ?? []);
        $available = $daySlots->where('available', true);
        $amSlots  = $available->filter(fn($s) => (int) explode(':', $s['time'])[0] < 12)->sortBy('time')->values();
        $pmSlots  = $available->filter(fn($s) => (int) explode(':', $s['time'])[0] >= 12)->sortBy('time')->values();
    @endphp

    @if($available->isEmpty())
        <div class="bg-white border-2 border-slate-100 rounded-2xl py-10 text-center">
            <svg class="w-8 h-8 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm font-semibold text-slate-400">Sin disponibilidad este día</p>
            <p class="text-xs text-slate-300 mt-1">Probá con otro día</p>
        </div>
    @else
        <div class="space-y-4">
            @if($amSlots->isNotEmpty())
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2.5">Mañana</p>
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                    @foreach($amSlots as $slot)
                    @php
                        [$sh, $sm] = explode(':', $slot['time']);
                        $sh = (int) $sh; $h12 = $sh % 12 ?: 12;
                        $slotLabel = $h12.':'.str_pad($sm, 2, '0', STR_PAD_LEFT).' AM';
                    @endphp
                    <button wire:click="selectSlot('{{ $dayKey }}', '{{ $slot['time'] }}')"
                        class="py-2.5 px-2 rounded-xl text-sm font-semibold text-center border-2 transition-all active:scale-95
                               bg-white border-indigo-100 text-indigo-600
                               hover:bg-indigo-600 hover:text-white hover:border-indigo-600 hover:shadow-md">
                        {{ $slotLabel }}
                    </button>
                    @endforeach
                </div>
            </div>
            @endif

            @if($pmSlots->isNotEmpty())
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2.5">Tarde</p>
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                    @foreach($pmSlots as $slot)
                    @php
                        [$sh, $sm] = explode(':', $slot['time']);
                        $sh = (int) $sh; $h12 = $sh % 12 ?: 12;
                        $slotLabel = $h12.':'.str_pad($sm, 2, '0', STR_PAD_LEFT).' PM';
                    @endphp
                    <button wire:click="selectSlot('{{ $dayKey }}', '{{ $slot['time'] }}')"
                        class="py-2.5 px-2 rounded-xl text-sm font-semibold text-center border-2 transition-all active:scale-95
                               bg-white border-indigo-100 text-indigo-600
                               hover:bg-indigo-600 hover:text-white hover:border-indigo-600 hover:shadow-md">
                        {{ $slotLabel }}
                    </button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    @endif

    <p class="text-xs text-slate-400 text-center mt-5">Zona horaria local · Hora de Colombia</p>
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════
     STEP 4 — Customer data
════════════════════════════════════════════════════════════════════ --}}
@if(!$booked && $step === 4)
<div class="bg-white p-5 sm:p-6">

    {{-- Booking summary pill --}}
    <div class="rounded-2xl p-4 mb-6" style="background:#f0f4ff; border: 1px solid #c7d2fe;">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-slate-900 text-sm">{{ $selectedService->name }}</p>
                <p class="text-sm text-slate-600 mt-0.5 capitalize">
                    {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }}
                </p>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    <span class="text-sm font-bold text-indigo-600">{{ $selectedTime }}</span>
                    <span class="text-slate-300 text-xs">·</span>
                    <span class="text-xs text-slate-500">{{ $selectedService->duration_minutes }} min</span>
                    @if($selectedService->price)
                        <span class="text-slate-300 text-xs">·</span>
                        <span class="text-xs font-bold text-indigo-600">${{ number_format($selectedService->price, 0, ',', '.') }}</span>
                    @endif
                    @if($selectedStaffId)
                        @php $ctxStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
                        @if($ctxStaff)
                            <span class="text-slate-300 text-xs">·</span>
                            <span class="flex items-center gap-1 text-xs text-slate-600">
                                <span class="w-2 h-2 rounded-full" style="background-color: {{ $ctxStaff->color ?? '#4f46e5' }}"></span>
                                {{ $ctxStaff->name }}
                            </span>
                        @endif
                    @endif
                </div>
            </div>
            <button wire:click="backToStep(3)" class="text-xs font-semibold text-indigo-500 hover:text-indigo-700 shrink-0">
                Cambiar
            </button>
        </div>
    </div>

    <div class="space-y-4">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nombre completo</label>
            <input wire:model="customerName" type="text" placeholder="María García"
                class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400
                       focus:border-indigo-400 focus:outline-none transition-colors">
            @error('customerName') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Teléfono</label>
            <div class="flex gap-2">
                <select wire:model="customerPhoneCode"
                    class="border-2 border-slate-200 rounded-xl px-3 py-3 text-sm bg-white text-slate-900
                           focus:border-indigo-400 focus:outline-none transition-colors w-28 shrink-0">
                    <option value="+54">🇦🇷 +54</option>
                    <option value="+591">🇧🇴 +591</option>
                    <option value="+55">🇧🇷 +55</option>
                    <option value="+56">🇨🇱 +56</option>
                    <option value="+57">🇨🇴 +57</option>
                    <option value="+506">🇨🇷 +506</option>
                    <option value="+593">🇪🇨 +593</option>
                    <option value="+503">🇸🇻 +503</option>
                    <option value="+502">🇬🇹 +502</option>
                    <option value="+504">🇭🇳 +504</option>
                    <option value="+52">🇲🇽 +52</option>
                    <option value="+505">🇳🇮 +505</option>
                    <option value="+507">🇵🇦 +507</option>
                    <option value="+595">🇵🇾 +595</option>
                    <option value="+51">🇵🇪 +51</option>
                    <option value="+598">🇺🇾 +598</option>
                    <option value="+58">🇻🇪 +58</option>
                    <option value="+34">🇪🇸 +34</option>
                    <option value="+1">🇺🇸 +1</option>
                </select>
                <input wire:model="customerPhone" type="tel" placeholder="300 000 0000"
                    class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400
                           focus:border-indigo-400 focus:outline-none transition-colors">
            </div>
            @error('customerPhone') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
            <input wire:model="customerEmail" type="email" placeholder="maria@email.com"
                class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400
                       focus:border-indigo-400 focus:outline-none transition-colors">
            @error('customerEmail') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-6 space-y-2.5">
        <button wire:click="confirm" wire:loading.attr="disabled"
            class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white font-bold
                   py-3.5 rounded-xl transition-all text-sm"
            style="box-shadow: 0 4px 20px rgba(99,102,241,0.4)">
            <span wire:loading.remove wire:target="confirm">Confirmar reserva →</span>
            <span wire:loading wire:target="confirm" class="flex items-center justify-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Reservando...
            </span>
        </button>
    </div>

</div>
@endif

{{-- ════════════════════════════════════════════════════════════════
     SUCCESS
════════════════════════════════════════════════════════════════════ --}}
@if($booked)
<div>
    {{-- Green header --}}
    <div style="background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); padding: 40px 24px 32px; text-align: center;">
        <div class="w-16 h-16 rounded-full mx-auto mb-5 flex items-center justify-center"
             style="background: rgba(52,211,153,0.25)">
            <svg class="w-8 h-8" style="color:#34d399" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h2 class="text-xl font-extrabold text-white mb-1">¡Reserva recibida!</h2>
        <p class="text-sm" style="color:#6ee7b7">Te enviamos la confirmación por email</p>
    </div>

    {{-- Summary --}}
    <div class="bg-white p-5 sm:p-6">
        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4 mb-5 space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-sm font-bold text-slate-900">{{ $selectedService->name }}</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-sm text-slate-700 capitalize">
                    {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }}
                </span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-sm text-slate-700">{{ $selectedTime }} · {{ $selectedService->duration_minutes }} min</span>
            </div>
            @if($selectedStaffId)
                @php $bookedStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
                @if($bookedStaff)
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <span class="text-sm text-slate-700 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $bookedStaff->color ?? '#4f46e5' }}"></span>
                        {{ $bookedStaff->name }}
                    </span>
                </div>
                @endif
            @endif
        </div>

        <button wire:click="startOver"
            class="w-full flex items-center justify-center gap-2 py-3 rounded-xl border-2 border-slate-200 text-sm font-semibold text-slate-700
                   hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva reserva
        </button>
    </div>
</div>
@endif

</div>
