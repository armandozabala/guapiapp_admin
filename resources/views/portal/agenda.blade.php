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
<body class="min-h-screen" style="background: #e8edf4">

@php
    $isStaffMode = isset($staff);
    $accentColor = $isStaffMode ? $staff->color : '#4f46e5';
@endphp

{{-- ── Header ────────────────────────────────────────────── --}}
<div class="relative overflow-hidden" style="background: linear-gradient(150deg, #312e81 0%, #4338ca 50%, #5b5fce 100%)">

    {{-- Decorative blobs --}}
    <div class="absolute -top-10 -left-10 w-48 h-48 rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(199,210,254,0.18), transparent 70%)"></div>
    <div class="absolute -bottom-8 -right-8 w-40 h-40 rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%)"></div>

    <div class="relative max-w-lg mx-auto px-4 pt-8 pb-5">

        {{-- Identity row --}}
        <div class="flex items-center gap-3 mb-6">
            @if($isStaffMode)
                @php $initials = collect(explode(' ', $staff->name))->take(2)->map(fn($w) => strtoupper(substr($w,0,1)))->implode(''); @endphp
                @if($staff->avatar_path)
                    <img src="{{ asset('uploads/'.$staff->avatar_path) }}"
                         class="w-12 h-12 rounded-2xl object-cover shrink-0"
                         style="box-shadow: 0 0 0 2px rgba(255,255,255,0.25)">
                @else
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-xl shrink-0"
                         style="background-color: {{ $accentColor }}; color:#fff; box-shadow: 0 0 0 2px rgba(255,255,255,0.25)">
                        {{ $initials ?: '?' }}
                    </div>
                @endif
                <div class="min-w-0 flex-1">
                    <h1 class="text-base font-bold leading-tight" style="color:#ffffff">{{ $staff->name }}</h1>
                    <p class="text-xs mt-0.5" style="color:rgba(199,210,254,0.9)">{{ $client->name }}</p>
                </div>
                <span class="shrink-0 inline-flex items-center gap-1.5 text-[10px] font-semibold px-2.5 py-1 rounded-full border"
                      style="background:rgba(255,255,255,0.15); color:#fff; border-color:rgba(255,255,255,0.25)">
                    <span class="pulse-dot w-1.5 h-1.5 rounded-full" style="background:#6ee7b7"></span>
                    Agenda personal
                </span>
            @else
                @if($client->logo_path)
                    <img src="{{ $client->logo_url }}"
                         class="w-12 h-12 rounded-2xl object-cover shrink-0"
                         style="box-shadow: 0 0 0 2px rgba(255,255,255,0.25)">
                @else
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-xl shrink-0"
                         style="background:rgba(255,255,255,0.2); color:#fff; box-shadow: 0 0 0 2px rgba(255,255,255,0.25)">
                        {{ strtoupper(mb_substr($client->name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0 flex-1">
                    <h1 class="text-base font-bold leading-tight" style="color:#ffffff">{{ $client->name }}</h1>
                    <span class="inline-flex items-center gap-1.5 mt-1 text-[10px] font-semibold px-2 py-1 rounded-full border"
                          style="background:rgba(255,255,255,0.15); color:#fff; border-color:rgba(255,255,255,0.25)">
                        <span class="pulse-dot w-1.5 h-1.5 rounded-full" style="background:#6ee7b7"></span>
                        Agenda de citas
                    </span>
                </div>
            @endif
        </div>

        {{-- Date navigation --}}
        <div class="flex items-center justify-between mb-5">
            <a href="?date={{ $prevDate }}"
               class="w-9 h-9 rounded-xl flex items-center justify-center transition"
               style="background:rgba(255,255,255,0.18); border:1px solid rgba(255,255,255,0.25)">
                <svg class="w-4 h-4" style="color:#fff" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="text-center">
                <div class="text-xl font-bold capitalize" style="color:#ffffff">
                    {{ $currentDate->isoFormat('dddd') }}
                </div>
                <div class="text-sm capitalize mt-0.5" style="color:rgba(199,210,254,0.9)">
                    {{ $currentDate->isoFormat('D [de] MMMM YYYY') }}
                </div>
            </div>
            <a href="?date={{ $nextDate }}"
               class="w-9 h-9 rounded-xl flex items-center justify-center transition"
               style="background:rgba(255,255,255,0.18); border:1px solid rgba(255,255,255,0.25)">
                <svg class="w-4 h-4" style="color:#fff" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
               class="flex flex-col items-center py-2.5 rounded-xl transition-all"
               style="{{ $isActive ? 'background:#fff; box-shadow:0 4px 12px rgba(0,0,0,0.15)' : 'background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.2)' }}">
                <span class="text-[10px] font-semibold uppercase tracking-wide"
                      style="color: {{ $isActive ? '#6366f1' : 'rgba(199,210,254,0.85)' }}">
                    {{ $day->isoFormat('ddd') }}
                </span>
                <span class="text-base font-bold mt-0.5 leading-none"
                      style="color: {{ $isActive ? $accentColor : '#ffffff' }}">
                    {{ $day->format('j') }}
                </span>
                @if($isToday && !$isActive)
                    <span class="w-1 h-1 rounded-full mt-1" style="background:#6ee7b7"></span>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</div>

{{-- ── Citas del día ────────────────────────────────────── --}}
<div class="max-w-lg mx-auto px-4 pt-6 pb-6">

    {{-- Resumen --}}
    <div class="mb-5">
        <div class="flex items-center gap-2.5 mb-1">
            <p class="text-xl font-extrabold text-slate-800 leading-tight">
                @if($appointments->count() === 0)
                    Sin citas
                @else
                    {{ $appointments->count() }} {{ $appointments->count() === 1 ? 'cita' : 'citas' }}
                @endif
            </p>
            @if($currentDate->isToday())
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-indigo-600 text-white tracking-wide">Hoy</span>
            @endif
        </div>
        <p class="text-sm text-slate-400 capitalize">{{ $currentDate->isoFormat('dddd D [de] MMMM') }}</p>
    </div>

    @php $palette = ['#4f46e5','#8b5cf6','#0d9488','#f97316','#e11d48','#0ea5e9']; @endphp

    @forelse($appointments as $i => $appt)
    @php
        $dur     = $appt->service?->duration_minutes ?? 0;
        $durText = $dur >= 60 ? floor($dur/60).'h'.($dur%60 ? ' '.($dur%60).'min' : '') : $dur.'min';
        $accentCol = $isStaffMode ? $staff->color : $palette[$i % count($palette)];

        // Status-driven card theme
        $isConfirmed  = $appt->status === 'confirmed';
        $isCancelled  = $appt->status === 'cancelled';

        if ($isConfirmed) {
            $barColor      = '#16a34a';          // green-600
            $cardBg        = '#f0fdf4';           // green-50
            $cardBorder    = '#bbf7d0';           // green-200
            $avatarBg      = '#16a34a';
            $dividerColor  = '#dcfce7';           // green-100
        } elseif ($isCancelled) {
            $barColor      = '#9ca3af';           // gray-400
            $cardBg        = '#f9fafb';
            $cardBorder    = '#e5e7eb';
            $avatarBg      = '#9ca3af';
            $dividerColor  = '#f3f4f6';
        } else {
            // pending
            $barColor      = '#d97706';           // amber-600
            $cardBg        = '#fffbeb';           // amber-50
            $cardBorder    = '#fde68a';           // amber-200
            $avatarBg      = $accentCol;
            $dividerColor  = '#fef3c7';           // amber-100
        }
    @endphp
    <div class="rounded-2xl overflow-hidden mb-4 flex shadow-md"
         style="background-color: {{ $cardBg }}; border: 1px solid {{ $cardBorder }}">
        {{-- Left color bar --}}
        <div class="w-1.5 shrink-0" style="background-color: {{ $barColor }}"></div>

        <div class="flex-1 px-5 py-5">

            {{-- Top row: time + badges --}}
            <div class="flex items-start justify-between gap-3 mb-4">
                {{-- Time block --}}
                <div class="flex items-center gap-2">
                    <span class="text-2xl font-extrabold tabular-nums leading-none"
                          style="color: {{ $isConfirmed ? '#15803d' : ($isCancelled ? '#6b7280' : '#92400e') }}">
                        {{ $appt->scheduled_at->format('g:i a') }}
                    </span>
                    <svg class="w-3.5 h-3.5 shrink-0" style="color: {{ $isConfirmed ? '#86efac' : ($isCancelled ? '#d1d5db' : '#fcd34d') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-sm font-semibold tabular-nums leading-none"
                          style="color: {{ $isConfirmed ? '#4ade80' : ($isCancelled ? '#9ca3af' : '#fbbf24') }}">
                        {{ $appt->ends_at->format('g:i a') }}
                    </span>
                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold"
                          style="background: {{ $isConfirmed ? '#dcfce7' : ($isCancelled ? '#f3f4f6' : '#fef3c7') }};
                                 color: {{ $isConfirmed ? '#15803d' : ($isCancelled ? '#6b7280' : '#92400e') }}">
                        {{ $durText }}
                    </span>
                </div>

                {{-- Status badges --}}
                <div class="shrink-0 flex flex-col items-end gap-1.5">
                    @if($isConfirmed)
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-green-100 text-green-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            Confirmada
                        </span>
                    @elseif($isCancelled)
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                            Cancelada
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 pulse-dot"></span>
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
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full"
                              style="background: {{ $isConfirmed ? '#dcfce7' : ($isCancelled ? '#f3f4f6' : '#fef3c7') }};
                                     color: {{ $isConfirmed ? '#4ade80' : ($isCancelled ? '#9ca3af' : '#fbbf24') }}">
                            Sin pago
                        </span>
                    @endif
                </div>
            </div>

            {{-- Divider --}}
            <div class="border-t mb-3.5" style="border-color: {{ $dividerColor }}"></div>

            {{-- Contact --}}
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold shrink-0"
                     style="background-color: {{ $avatarBg }}">
                    {{ strtoupper(mb_substr($appt->contact->name ?? $appt->contact->phone, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-900 leading-tight">
                        {{ $appt->contact->name ?? 'Cliente' }}
                    </p>
                    @if($appt->contact->name && $appt->contact->phone)
                        <p class="text-xs text-slate-400 mt-0.5">{{ $appt->contact->phone }}</p>
                    @endif
                </div>
            </div>

            {{-- Service --}}
            <div class="flex items-center gap-2 pl-0.5">
                <svg class="w-3.5 h-3.5 shrink-0" style="color: {{ $isConfirmed ? '#86efac' : ($isCancelled ? '#d1d5db' : '#fcd34d') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <span class="text-xs font-medium text-slate-600">{{ $appt->service->name }}</span>
            </div>

            @if($appt->notes)
            <div class="mt-2.5 flex items-start gap-2 pl-0.5">
                <svg class="w-3.5 h-3.5 text-slate-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
                <span class="text-xs text-slate-400 italic leading-relaxed">{{ $appt->notes }}</span>
            </div>
            @endif

        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-slate-200 shadow-md px-6 py-12 text-center">
        <div class="w-16 h-16 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-5">
            <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <p class="font-bold text-slate-700 text-base mb-1">Sin citas para este día</p>
        <p class="text-slate-400 text-sm">Navegá a otro día para ver la agenda</p>
    </div>
    @endforelse

    {{-- Próximas citas --}}
    @if($upcoming->count())
    <div class="mt-6">
        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Próximos días</h2>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-md overflow-hidden divide-y divide-slate-100">
            @foreach($upcoming as $dateKey => $appts)
            @php $upcomingDate = \Carbon\Carbon::parse($dateKey); @endphp
            <div class="px-4 py-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">
                    {{ $upcomingDate->isToday() ? 'Hoy' : ($upcomingDate->isTomorrow() ? 'Mañana' : $upcomingDate->isoFormat('ddd D [de] MMM')) }}
                </p>
                @foreach($appts as $appt)
                <a href="?date={{ $dateKey }}"
                   class="flex items-center gap-3 py-1.5 hover:bg-slate-50 rounded-xl px-2 -mx-2 transition group">
                    <span class="text-sm font-bold tabular-nums shrink-0 text-indigo-600 whitespace-nowrap">
                        {{ $appt->scheduled_at->format('g:i a') }}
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
    <div class="mt-4">
        <a href="{{ $isStaffMode ? route('portal.staff.history', $staff->portal_token) : route('portal.history', $client->portal_token) }}"
           class="flex items-center justify-between w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 shadow-md hover:shadow-lg transition-all group">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-800">Historial de citas</p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isStaffMode ? 'Ver tus citas pasadas y pagos' : 'Ver todas las citas y su estado' }}
                    </p>
                </div>
            </div>
            <div class="w-8 h-8 rounded-xl bg-slate-100 group-hover:bg-indigo-600 flex items-center justify-center shrink-0 transition-colors">
                <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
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
