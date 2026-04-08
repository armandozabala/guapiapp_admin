<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda — {{ isset($staff) ? $staff->name.' · '.$client->name : $client->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet"/>
    @vite('resources/css/app.css')
    <style>
        body { font-family: 'Roboto', 'Figtree', sans-serif; background: #f1f3f4; }
        h1,h2,h3 { font-family: 'Google Sans', 'Figtree', sans-serif; }
    </style>
</head>
<body class="min-h-screen">

    @php
        $isStaffMode  = isset($staff);
        $headerColor1 = $isStaffMode ? $staff->color : '#4a90d9';
        // Darken the staff color for gradient end
        $headerColor2 = $isStaffMode ? $staff->color : '#1e5199';
    @endphp

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div style="background: linear-gradient(160deg, {{ $headerColor1 }}ee 0%, {{ $headerColor2 }}cc 100%)">
        <div class="max-w-lg mx-auto px-4 pt-8 pb-6 relative overflow-hidden">

            {{-- Logo / Avatar + nombre --}}
            <div class="flex items-center gap-3 mb-6 relative">
                @if($isStaffMode)
                    {{-- Staff avatar with initials --}}
                    @php
                        $initials = collect(explode(' ', $staff->name))
                            ->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                    @endphp
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-xl shadow-lg border-2 border-white/30 shrink-0"
                         style="background: rgba(255,255,255,0.25)">
                        <span class="text-white">{{ $initials ?: '?' }}</span>
                    </div>
                @elseif($client->logo_path)
                    <img src="{{ $client->logo_url }}"
                         class="w-12 h-12 rounded-2xl object-cover shadow-lg border-2 border-white/25 shrink-0"
                         alt="{{ $client->name }}">
                @else
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-xl shadow-lg border-2 border-white/25 bg-white/20 text-white shrink-0">
                        {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    @if($isStaffMode)
                        <h1 class="text-lg font-bold text-white leading-tight">{{ $staff->name }}</h1>
                        <span class="inline-flex items-center gap-1 text-xs font-medium text-white/80 mt-0.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            {{ $client->name }}
                        </span>
                    @else
                        <h1 class="text-lg font-bold text-white leading-tight">{{ $client->name }}</h1>
                        <span class="inline-flex items-center gap-1 text-xs font-medium text-white/75 mt-0.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Agenda de citas
                        </span>
                    @endif
                </div>
            </div>

            {{-- Navegación fecha --}}
            <div class="flex items-center justify-between mb-4 relative">
                <a href="?date={{ $prevDate }}"
                   class="w-9 h-9 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center transition border border-white/20">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="text-center">
                    <div class="text-xl font-bold text-white capitalize">
                        {{ $currentDate->isoFormat('dddd') }}
                    </div>
                    <div class="text-white/70 text-sm capitalize">
                        {{ $currentDate->isoFormat('D [de] MMMM YYYY') }}
                    </div>
                </div>
                <a href="?date={{ $nextDate }}"
                   class="w-9 h-9 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center transition border border-white/20">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            {{-- Badge staff mode / business mode --}}
            @if($isStaffMode)
                <div class="flex items-center justify-center mb-3">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-white/20 text-white/90 border border-white/25">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Agenda personal
                    </span>
                </div>
            @endif

            {{-- Strip semanal --}}
            <div class="grid grid-cols-7 gap-1 relative">
                @foreach($weekDays as $day)
                    @php
                        $isActive = $day->format('Y-m-d') === $currentDate->format('Y-m-d');
                        $isToday  = $day->isToday();
                    @endphp
                    <a href="?date={{ $day->format('Y-m-d') }}"
                       class="flex flex-col items-center py-2 rounded-xl transition
                           {{ $isActive
                               ? 'bg-white shadow-lg'
                               : 'bg-white/10 text-white/80 hover:bg-white/20 border border-white/10' }}"
                       @if($isActive) style="color: {{ $headerColor1 }}" @endif>
                        <span class="text-xs font-semibold uppercase tracking-wide">
                            {{ $day->isoFormat('ddd') }}
                        </span>
                        <span class="text-base font-bold mt-0.5 leading-none">
                            {{ $day->format('j') }}
                        </span>
                        @if($isToday && !$isActive)
                            <span class="w-1 h-1 rounded-full bg-white/60 mt-1"></span>
                        @endif
                    </a>
                @endforeach
            </div>

        </div>
    </div>

    {{-- ── Citas del día ─────────────────────────────────────── --}}
    <div class="max-w-lg mx-auto px-4 py-5">

        {{-- Resumen --}}
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-gray-700">
                {{ $appointments->count() === 0 ? 'Sin citas' : $appointments->count().' '.($appointments->count() === 1 ? 'cita' : 'citas') }}
            </h2>
            @if($currentDate->isToday())
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full"
                      style="background:#4a90d915; color:#1e5199">Hoy</span>
            @endif
        </div>

        @php
            $palette = ['#4a90d9','#8b5cf6','#0d9488','#f97316','#e11d48','#6366f1'];
        @endphp

        @forelse($appointments as $i => $appt)
            @php
                $dur     = $appt->service?->duration_minutes ?? 0;
                $durText = $dur >= 60
                    ? floor($dur/60).'h'.($dur%60 ? ' '.($dur%60).'min' : '')
                    : $dur.'min';
                // In staff mode use the staff color; in business mode rotate palette
                $color   = $isStaffMode ? $staff->color : $palette[$i % count($palette)];
            @endphp
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-3 flex border border-gray-100">
                {{-- Color bar --}}
                <div class="w-1.5 shrink-0" style="background-color: {{ $color }}"></div>

                <div class="flex-1 px-4 py-4">
                    <div class="flex items-start justify-between gap-3">

                        {{-- Info principal --}}
                        <div class="flex-1 min-w-0">
                            {{-- Hora --}}
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-lg font-bold text-gray-900">
                                    {{ $appt->scheduled_at->format('H:i') }}
                                </span>
                                <span class="text-gray-300 text-sm">→</span>
                                <span class="text-sm font-semibold text-gray-400">
                                    {{ $appt->ends_at->format('H:i') }}
                                </span>
                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold"
                                      style="background-color: {{ $color }}18; color: {{ $color }}">
                                    {{ $durText }}
                                </span>
                            </div>

                            {{-- Contacto --}}
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                                     style="background-color: {{ $color }}">
                                    {{ strtoupper(mb_substr($appt->contact->name ?? $appt->contact->phone, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900 leading-tight">
                                        {{ $appt->contact->name ?? 'Cliente' }}
                                    </div>
                                    @if($appt->contact->name && $appt->contact->phone)
                                        <div class="text-xs text-gray-400">{{ $appt->contact->phone }}</div>
                                    @endif
                                </div>
                            </div>

                            {{-- Servicio --}}
                            <div class="flex items-center gap-1.5 mt-2">
                                <svg class="w-3.5 h-3.5 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <span class="text-xs text-gray-500 font-medium">{{ $appt->service->name }}</span>
                            </div>

                            {{-- Notas --}}
                            @if($appt->notes)
                                <div class="mt-2 flex items-start gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                    </svg>
                                    <span class="text-xs text-gray-400 italic">{{ $appt->notes }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Badges --}}
                        <div class="shrink-0 flex flex-col items-end gap-1.5">
                            {{-- Status --}}
                            @if($appt->status === 'confirmed')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full"
                                      style="background:#4a90d915; color:#1e5199">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background:#4a90d9"></span>
                                    Confirmada
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Pendiente
                                </span>
                            @endif

                            {{-- Payment --}}
                            @php
                                $payStatus  = $appt->payment_status;
                                $totalPaid  = $appt->payments->sum('amount');
                                $amountFmt  = '$'.number_format($totalPaid, 0, ',', '.');
                            @endphp
                            @if($payStatus === 'paid')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Pagado · {{ $amountFmt }}
                                </span>
                            @elseif($payStatus === 'partial')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-orange-50 text-orange-600">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Abono · {{ $amountFmt }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-400">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Sin pago
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-sm p-10 text-center border border-gray-100">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4"
                     style="background:#4a90d910">
                    <svg class="w-8 h-8" style="color:#4a90d9; opacity:.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="font-semibold text-sm text-gray-700">Sin citas para este día</p>
                <p class="text-gray-400 text-xs mt-1">Navega a otro día para ver la agenda</p>
            </div>
        @endforelse

        {{-- ── Próximas citas ─────────────────────────────── --}}
        @if($upcoming->count())
            <div class="mt-6">
                <h2 class="text-sm font-bold text-gray-700 mb-3">Próximos días</h2>
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden divide-y divide-gray-100 border border-gray-100">
                    @foreach($upcoming as $dateKey => $appts)
                        @php $upcomingDate = \Carbon\Carbon::parse($dateKey); @endphp
                        <div class="px-4 py-3">
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 capitalize">
                                {{ $upcomingDate->isToday() ? 'Hoy' : ($upcomingDate->isTomorrow() ? 'Mañana' : $upcomingDate->isoFormat('ddd D [de] MMM')) }}
                            </div>
                            @foreach($appts as $appt)
                                <a href="?date={{ $dateKey }}"
                                   class="flex items-center gap-3 py-1.5 hover:bg-blue-50/50 rounded-lg px-1 -mx-1 transition">
                                    <span class="text-sm font-bold tabular-nums shrink-0 w-10" style="color:#4a90d9">
                                        {{ $appt->scheduled_at->format('H:i') }}
                                    </span>
                                    <div class="flex-1 min-w-0">
                                        <span class="text-sm font-medium text-gray-800 truncate block">
                                            {{ $appt->contact->name ?? 'Cliente' }}
                                        </span>
                                        <span class="text-xs text-gray-400 truncate block">{{ $appt->service->name }}</span>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── Link al historial ─────────────────────────────── --}}
        <div class="mt-6">
            <a href="{{ $isStaffMode ? route('portal.staff.history', $staff->portal_token) : route('portal.history', $client->portal_token) }}"
               class="flex items-center justify-between w-full bg-white border border-gray-200 rounded-2xl px-4 py-3.5 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:#4a90d915">
                        <svg class="w-4.5 h-4.5" style="color:#4a90d9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-800">Historial de citas</div>
                        <div class="text-xs text-gray-400">
                            {{ $isStaffMode ? 'Ver tus citas pasadas y pagos' : 'Ver todas las citas pasadas y su estado' }}
                        </div>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Footer --}}
        <div class="mt-8 text-center">
            <div class="inline-flex items-center gap-2 text-xs text-gray-400">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Vista de solo lectura · {{ $isStaffMode ? $staff->name.' · '.$client->name : $client->name }}
            </div>
        </div>
    </div>

</body>
</html>
