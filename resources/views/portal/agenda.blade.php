<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda — {{ isset($staff) ? $staff->name.' · '.$client->name : $client->name }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    @vite('resources/css/app.css')
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.4} }
        .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen bg-slate-50">

@php
    $isStaffMode = isset($staff);
    $accentColor = $isStaffMode ? $staff->color : '#4f46e5';
@endphp

{{-- ── Header ────────────────────────────────────────────── --}}
<div class="bg-slate-900">
    <div class="max-w-lg mx-auto px-4 pt-7 pb-5">

        {{-- Identity row --}}
        <div class="flex items-center gap-3 mb-6">
            @if($isStaffMode)
                @php $initials = collect(explode(' ', $staff->name))->take(2)->map(fn($w) => strtoupper(substr($w,0,1)))->implode(''); @endphp
                @if($staff->avatar_path)
                    <img src="{{ asset('uploads/'.$staff->avatar_path) }}"
                         class="w-12 h-12 rounded-2xl object-cover border-2 border-white/10 shrink-0">
                @else
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-xl text-white border-2 border-white/10 shrink-0"
                         style="background-color: {{ $accentColor }}">
                        {{ $initials ?: '?' }}
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="text-base font-bold text-white leading-tight">{{ $staff->name }}</h1>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $client->name }}</p>
                </div>
            @else
                @if($client->logo_path)
                    <img src="{{ $client->logo_url }}"
                         class="w-12 h-12 rounded-2xl object-cover border-2 border-white/10 shrink-0">
                @else
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-xl text-white border-2 border-white/10 shrink-0 bg-indigo-600">
                        {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="text-base font-bold text-white leading-tight">{{ $client->name }}</h1>
                    <span class="inline-flex items-center gap-1.5 mt-1 text-[10px] font-semibold px-2.5 py-1 rounded-full bg-white/10 text-slate-300 border border-white/10">
                        <span class="pulse-dot w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Agenda de citas
                    </span>
                </div>
            @endif

            @if($isStaffMode)
            <span class="ml-auto shrink-0 inline-flex items-center gap-1.5 text-[10px] font-semibold px-2.5 py-1 rounded-full bg-white/10 text-slate-300 border border-white/10">
                <span class="pulse-dot w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                Agenda personal
            </span>
            @endif
        </div>

        {{-- Date navigation --}}
        <div class="flex items-center justify-between mb-5">
            <a href="?date={{ $prevDate }}"
               class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center transition border border-white/10">
                <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="text-center">
                <div class="text-xl font-bold text-white capitalize">
                    {{ $currentDate->isoFormat('dddd') }}
                </div>
                <div class="text-slate-400 text-sm capitalize mt-0.5">
                    {{ $currentDate->isoFormat('D [de] MMMM YYYY') }}
                </div>
            </div>
            <a href="?date={{ $nextDate }}"
               class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center transition border border-white/10">
                <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Week strip --}}
        <div class="grid grid-cols-7 gap-1">
            @foreach($weekDays as $day)
            @php
                $isActive = $day->format('Y-m-d') === $currentDate->format('Y-m-d');
                $isToday  = $day->isToday();
            @endphp
            <a href="?date={{ $day->format('Y-m-d') }}"
               class="flex flex-col items-center py-2.5 rounded-xl transition-all
                   {{ $isActive ? 'bg-white shadow-md' : 'bg-white/10 hover:bg-white/20 border border-white/10' }}">
                <span class="text-[10px] font-semibold uppercase tracking-wide
                    {{ $isActive ? 'text-slate-400' : 'text-slate-500' }}">
                    {{ $day->isoFormat('ddd') }}
                </span>
                <span class="text-base font-bold mt-0.5 leading-none
                    {{ $isActive ? 'text-slate-900' : 'text-slate-300' }}"
                    @if($isActive) style="color: {{ $accentColor }}" @endif>
                    {{ $day->format('j') }}
                </span>
                @if($isToday && !$isActive)
                    <span class="w-1 h-1 rounded-full bg-emerald-400 mt-1"></span>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</div>

{{-- ── Citas del día ────────────────────────────────────── --}}
<div class="max-w-lg mx-auto px-4 py-5">

    {{-- Resumen --}}
    <div class="flex items-center justify-between mb-4">
        <p class="text-sm font-bold text-slate-700">
            @if($appointments->count() === 0)
                Sin citas hoy
            @else
                {{ $appointments->count() }} {{ $appointments->count() === 1 ? 'cita' : 'citas' }}
            @endif
        </p>
        @if($currentDate->isToday())
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-600">Hoy</span>
        @endif
    </div>

    @php $palette = ['#4f46e5','#8b5cf6','#0d9488','#f97316','#e11d48','#0ea5e9']; @endphp

    @forelse($appointments as $i => $appt)
    @php
        $dur     = $appt->service?->duration_minutes ?? 0;
        $durText = $dur >= 60 ? floor($dur/60).'h'.($dur%60 ? ' '.($dur%60).'min' : '') : $dur.'min';
        $color   = $isStaffMode ? $staff->color : $palette[$i % count($palette)];
    @endphp
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-3 flex">
        {{-- Left color bar --}}
        <div class="w-1 shrink-0 rounded-l-2xl" style="background-color: {{ $color }}"></div>

        <div class="flex-1 px-4 py-4">
            <div class="flex items-start justify-between gap-3">

                {{-- Main info --}}
                <div class="flex-1 min-w-0">
                    {{-- Time --}}
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-xl font-bold text-slate-900 tabular-nums">
                            {{ $appt->scheduled_at->format('H:i') }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="text-sm font-semibold text-slate-400 tabular-nums">
                            {{ $appt->ends_at->format('H:i') }}
                        </span>
                        <span class="text-xs px-2 py-0.5 rounded-full font-semibold ml-1"
                              style="background-color: {{ $color }}15; color: {{ $color }}">
                            {{ $durText }}
                        </span>
                    </div>

                    {{-- Contact --}}
                    <div class="flex items-center gap-2.5 mb-2.5">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                             style="background-color: {{ $color }}">
                            {{ strtoupper(mb_substr($appt->contact->name ?? $appt->contact->phone, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900 leading-tight">
                                {{ $appt->contact->name ?? 'Cliente' }}
                            </p>
                            @if($appt->contact->name && $appt->contact->phone)
                                <p class="text-xs text-slate-400">{{ $appt->contact->phone }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Service --}}
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span class="text-xs text-slate-500 font-medium">{{ $appt->service->name }}</span>
                    </div>

                    @if($appt->notes)
                    <div class="mt-2 flex items-start gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        <span class="text-xs text-slate-400 italic">{{ $appt->notes }}</span>
                    </div>
                    @endif
                </div>

                {{-- Status badges --}}
                <div class="shrink-0 flex flex-col items-end gap-1.5">
                    @if($appt->status === 'confirmed')
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                            Confirmada
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            Pendiente
                        </span>
                    @endif

                    @php
                        $payStatus = $appt->payment_status;
                        $totalPaid = $appt->payments->sum('amount');
                        $amountFmt = '$'.number_format($totalPaid, 0, ',', '.');
                    @endphp
                    @if($payStatus === 'paid')
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $amountFmt }}
                        </span>
                    @elseif($payStatus === 'partial')
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-orange-50 text-orange-500">
                            Abono · {{ $amountFmt }}
                        </span>
                    @else
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-slate-100 text-slate-400">
                            Sin pago
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm py-14 text-center">
        <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <p class="font-semibold text-slate-600 text-sm">Sin citas para este día</p>
        <p class="text-slate-400 text-xs mt-1">Navegá a otro día para ver la agenda</p>
    </div>
    @endforelse

    {{-- Próximas citas --}}
    @if($upcoming->count())
    <div class="mt-6">
        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Próximos días</h2>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden divide-y divide-slate-50">
            @foreach($upcoming as $dateKey => $appts)
            @php $upcomingDate = \Carbon\Carbon::parse($dateKey); @endphp
            <div class="px-4 py-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 capitalize">
                    {{ $upcomingDate->isToday() ? 'Hoy' : ($upcomingDate->isTomorrow() ? 'Mañana' : $upcomingDate->isoFormat('ddd D [de] MMM')) }}
                </p>
                @foreach($appts as $appt)
                <a href="?date={{ $dateKey }}"
                   class="flex items-center gap-3 py-1.5 hover:bg-slate-50 rounded-xl px-2 -mx-2 transition group">
                    <span class="text-sm font-bold tabular-nums shrink-0 text-indigo-600 w-10">
                        {{ $appt->scheduled_at->format('H:i') }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800 truncate">{{ $appt->contact->name ?? 'Cliente' }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $appt->service->name }}</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-200 group-hover:text-indigo-400 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Link al historial --}}
    <div class="mt-5">
        <a href="{{ $isStaffMode ? route('portal.staff.history', $staff->portal_token) : route('portal.history', $client->portal_token) }}"
           class="flex items-center justify-between w-full bg-white border border-slate-100 rounded-2xl px-4 py-3.5 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Historial de citas</p>
                    <p class="text-xs text-slate-400">
                        {{ $isStaffMode ? 'Ver tus citas pasadas y pagos' : 'Ver todas las citas y su estado' }}
                    </p>
                </div>
            </div>
            <svg class="w-4 h-4 text-slate-200 group-hover:text-indigo-500 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- Footer --}}
    <div class="mt-8 mb-4 text-center">
        <p class="text-xs text-slate-400">
            Vista de solo lectura · <span class="font-medium">{{ $isStaffMode ? $staff->name.' · '.$client->name : $client->name }}</span>
        </p>
        <p class="text-xs text-slate-500 mt-1">Powered by <span class="font-medium">Guapi</span></p>
    </div>
</div>

</body>
</html>
