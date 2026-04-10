<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial — {{ isset($staff) ? $staff->name.' · '.$client->name : $client->name }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    @vite('resources/css/app.css')
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen" style="background: #e8edf4">

@php
    $isStaffMode  = isset($staff);
    $accentColor  = $isStaffMode ? $staff->color : '#4f46e5';
    $historyRoute = $isStaffMode
        ? route('portal.staff.history', $staff->portal_token)
        : route('portal.history', $client->portal_token);
@endphp

{{-- ── Header ────────────────────────────────────────────── --}}
<div class="relative overflow-hidden" style="background: linear-gradient(150deg, #4f46e5 0%, #6366f1 45%, #818cf8 75%, #a5b4fc 100%)">

    {{-- Decorative blobs --}}
    <div class="absolute -top-10 -left-10 w-48 h-48 rounded-full opacity-20 pointer-events-none"
         style="background: radial-gradient(circle, #c7d2fe, transparent 70%)"></div>
    <div class="absolute -bottom-8 -right-8 w-40 h-40 rounded-full opacity-15 pointer-events-none"
         style="background: radial-gradient(circle, #e0e7ff, transparent 70%)"></div>

    <div class="relative max-w-lg mx-auto px-4 pt-8 pb-6">

        {{-- Back + identity --}}
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ isset($staff) ? route('portal.staff.agenda', $staff->portal_token) : route('portal.agenda', $client->portal_token) }}"
               class="w-9 h-9 rounded-xl bg-white/20 hover:bg-white/30 flex items-center justify-center transition border border-white/25 shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base font-bold text-white leading-tight">Historial de citas</h1>
                <p class="text-xs text-indigo-200 mt-0.5 truncate">
                    {{ $isStaffMode ? $staff->name.' · '.$client->name : $client->name }}
                </p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-2 mb-2">
            <div class="rounded-2xl px-4 py-3 border border-white/25" style="background: rgba(255,255,255,0.15)">
                <p class="text-xs text-indigo-200 font-medium mb-1">Facturado</p>
                <p class="text-xl font-bold text-white leading-none">${{ number_format($totalCost, 0, ',', '.') }}</p>
                <p class="text-xs text-indigo-300 mt-1">costo servicios</p>
            </div>
            <div class="rounded-2xl px-4 py-3 border border-white/25" style="background: rgba(255,255,255,0.15)">
                <p class="text-xs text-indigo-200 font-medium mb-1">Cobrado</p>
                <p class="text-xl font-bold text-white leading-none">${{ number_format($totalCollected, 0, ',', '.') }}</p>
                <p class="text-xs text-indigo-300 mt-1">pagadas al 100%</p>
            </div>
        </div>

        @if($totalRemainder > 0)
        <div class="rounded-2xl px-4 py-3 flex items-center justify-between border border-orange-300/30" style="background: rgba(251,146,60,0.15)">
            <div>
                <p class="text-xs font-semibold text-orange-200">Por cobrar</p>
                <p class="text-xs text-indigo-300 mt-0.5">diferencia pendiente</p>
            </div>
            <p class="text-2xl font-bold text-orange-200">${{ number_format($totalRemainder, 0, ',', '.') }}</p>
        </div>
        @else
        <div class="rounded-2xl px-4 py-3 flex items-center justify-between border border-emerald-300/30" style="background: rgba(52,211,153,0.15)">
            <p class="text-xs font-semibold text-emerald-200">Todo al día</p>
            <span class="inline-flex items-center gap-1 text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-400/20 text-emerald-200">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                $0 pendiente
            </span>
        </div>
        @endif
    </div>
</div>

<div class="max-w-lg mx-auto px-4 py-5 space-y-4">

    {{-- Filtros --}}
    @php
        $hasFilter = $filterPayment !== 'all';
        $payColors = ['paid' => '#059669', 'partial' => '#ea580c', 'unpaid' => '#6b7280'];
        $payColor  = $payColors[$filterPayment] ?? null;
    @endphp
    <form method="GET" action="{{ $historyRoute }}" id="filter-form">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-50">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 {{ $hasFilter ? 'text-indigo-500' : 'text-slate-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                <span class="text-sm font-semibold text-slate-700">Filtros</span>
                @if($hasFilter)
                    <span class="text-[10px] font-bold w-4 h-4 rounded-full bg-indigo-600 text-white flex items-center justify-center">1</span>
                @endif
            </div>
            @if($hasFilter)
                <a href="{{ $historyRoute }}?month={{ now()->format('Y-m') }}"
                   class="text-xs font-semibold text-indigo-500 hover:text-indigo-700 transition">Limpiar</a>
            @endif
        </div>
        <div class="grid grid-cols-2 gap-3 px-4 py-3">
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1.5">Mes</label>
                <input type="month" name="month"
                    value="{{ $filterMonth !== 'all' ? $filterMonth : now()->format('Y-m') }}"
                    onchange="document.getElementById('filter-form').submit()"
                    class="w-full border-2 border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-700
                           bg-white focus:border-indigo-400 outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-1.5">Estado de pago</label>
                <div class="relative">
                    <select name="payment" onchange="document.getElementById('filter-form').submit()"
                        class="w-full appearance-none rounded-xl border-2 px-3 py-2.5 pr-8 text-sm font-semibold
                               cursor-pointer transition-all focus:outline-none
                               {{ $filterPayment !== 'all' ? 'text-white' : 'border-slate-200 bg-white text-slate-700' }}"
                        @if($payColor) style="background:{{ $payColor }}; border-color:{{ $payColor }}" @endif>
                        <option value="all"     {{ $filterPayment === 'all'     ? 'selected' : '' }}>Todos</option>
                        <option value="paid"    {{ $filterPayment === 'paid'    ? 'selected' : '' }}>Pagadas</option>
                        <option value="partial" {{ $filterPayment === 'partial' ? 'selected' : '' }}>Con abono</option>
                        <option value="unpaid"  {{ $filterPayment === 'unpaid'  ? 'selected' : '' }}>Sin pago</option>
                    </select>
                    <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 pointer-events-none
                                {{ $filterPayment !== 'all' ? 'text-white/70' : 'text-slate-400' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>
        </div>
        @if($hasFilter)
        <div class="px-4 py-2.5 border-t border-slate-50 bg-slate-50/50 flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
            <span class="text-xs font-medium text-slate-500">
                {{ $total }} {{ $total === 1 ? 'resultado' : 'resultados' }}
            </span>
        </div>
        @endif
    </div>
    </form>

    {{-- Historia por mes --}}
    @forelse($history as $monthLabel => $appts)
    @php
        $monthCost      = (float) $appts->sum(fn($a) => (float)($a->service->price ?? 0));
        $monthCollected = (float) $appts->sum(fn($a) => (float)$a->payments->sum('amount'));
        $monthRemainder = max(0, $monthCost - $monthCollected);
    @endphp
    <div>
        {{-- Month header --}}
        <div class="flex items-center gap-2 mb-2">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest capitalize">{{ $monthLabel }}</span>
            <div class="flex-1 h-px bg-slate-100"></div>
            <div class="flex items-center gap-2 shrink-0 text-xs">
                <span class="text-slate-400">${{ number_format($monthCost, 0, ',', '.') }}</span>
                @if($monthCollected > 0)
                    <span class="text-slate-300">·</span>
                    <span class="font-semibold text-emerald-600">${{ number_format($monthCollected, 0, ',', '.') }}</span>
                @endif
                @if($monthRemainder > 0)
                    <span class="text-slate-300">·</span>
                    <span class="font-semibold text-orange-500">${{ number_format($monthRemainder, 0, ',', '.') }} pend.</span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden divide-y divide-slate-50">
            @foreach($appts as $appt)
            @php
                $payStatus = $appt->payment_status;
                $totalPaid = $appt->payments->sum('amount');
            @endphp
            <div class="px-4 py-3.5 flex items-center gap-3">
                {{-- Date --}}
                <div class="w-11 shrink-0 text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase leading-none">
                        {{ $appt->scheduled_at->isoFormat('MMM') }}
                    </p>
                    <p class="text-lg font-bold text-slate-700 leading-tight">
                        {{ $appt->scheduled_at->format('j') }}
                    </p>
                </div>

                <div class="w-px h-10 bg-slate-100 shrink-0"></div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5 mb-0.5">
                        <span class="text-sm font-bold text-slate-800 tabular-nums">
                            {{ $appt->scheduled_at->format('H:i') }}
                        </span>
                        <span class="text-slate-300 text-xs">·</span>
                        <span class="text-sm text-slate-600 truncate">{{ $appt->contact->name ?? 'Cliente' }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-slate-400 truncate">{{ $appt->service->name }}</span>
                        @if($appt->service->price)
                            <span class="text-xs text-slate-300 shrink-0">·</span>
                            <span class="text-xs text-slate-400 shrink-0">${{ number_format((float)$appt->service->price, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>

                {{-- Payment badge --}}
                <div class="shrink-0">
                    @if($payStatus === 'paid')
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600">
                            ${{ number_format($totalPaid, 0, ',', '.') }}
                        </span>
                    @elseif($payStatus === 'partial')
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-orange-50 text-orange-500">
                            Abono · ${{ number_format($totalPaid, 0, ',', '.') }}
                        </span>
                    @else
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-slate-100 text-slate-400">Sin pago</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm py-14 text-center">
        <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <p class="text-sm font-semibold text-slate-600">Sin resultados</p>
        <p class="text-xs text-slate-400 mt-1">Cambiá los filtros para ver más citas</p>
    </div>
    @endforelse

    {{-- Footer --}}
    <div class="pt-2 pb-6 text-center">
        <p class="text-xs text-slate-400">
            Vista de solo lectura · <span class="font-medium">{{ $isStaffMode ? $staff->name.' · '.$client->name : $client->name }}</span>
        </p>
        <p class="text-xs text-slate-500 mt-1">Powered by <span class="font-medium">Guapi</span></p>
    </div>
</div>

</body>
</html>
