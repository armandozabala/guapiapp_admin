<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial — {{ $client->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet"/>
    @vite('resources/css/app.css')
    <style>
        body { font-family: 'Roboto', 'Figtree', sans-serif; background: #f1f3f4; }
        h1,h2,h3 { font-family: 'Google Sans', 'Figtree', sans-serif; }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen">

    {{-- ── Header con total de ganancias ───────────────────── --}}
    <div style="background: linear-gradient(160deg, #4a90d9 0%, #2c6fba 60%, #1e5199 100%)">
        <div class="max-w-lg mx-auto px-4 pt-6 pb-6">

            {{-- Back + title --}}
            <div class="flex items-center gap-3 mb-5">
                <a href="{{ isset($staff) ? route('portal.staff.agenda', $staff->portal_token) : route('portal.agenda', $client->portal_token) }}"
                   class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center transition border border-white/20 shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg font-bold text-white leading-tight">Historial de citas</h1>
                    <p class="text-white/60 text-xs">{{ $client->name }}</p>
                </div>
            </div>

            {{-- Stats row --}}
            <div class="grid grid-cols-2 gap-2 mb-2">
                {{-- Total facturado --}}
                <div class="bg-white/15 border border-white/20 rounded-2xl px-4 py-3">
                    <p class="text-white/60 text-xs font-medium mb-1">Facturado</p>
                    <p class="text-xl font-bold text-white leading-none">${{ number_format($totalCost, 0, ',', '.') }}</p>
                    <p class="text-white/50 text-xs mt-1">costo servicios</p>
                </div>
                {{-- Total cobrado (solo pagos al 100%) --}}
                <div class="bg-white/15 border border-white/20 rounded-2xl px-4 py-3">
                    <p class="text-white/60 text-xs font-medium mb-1">Cobrado</p>
                    <p class="text-xl font-bold text-white leading-none">${{ number_format($totalCollected, 0, ',', '.') }}</p>
                    <p class="text-white/50 text-xs mt-1">pagadas al 100%</p>
                </div>
            </div>
            {{-- Rema --}}
            @if($totalRemainder > 0)
            <div class="bg-white/10 border border-white/15 rounded-2xl px-4 py-3 flex items-center justify-between">
                <div>
                    <p class="text-white/60 text-xs font-medium">Por cobrar</p>
                    <p class="text-white/50 text-xs mt-0.5">diferencia pendiente</p>
                </div>
                <p class="text-2xl font-bold text-white/90">${{ number_format($totalRemainder, 0, ',', '.') }}</p>
            </div>
            @else
            <div class="bg-white/10 border border-white/15 rounded-2xl px-4 py-3 flex items-center justify-between">
                <p class="text-white/60 text-xs font-medium">Todo cobrado</p>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-white/20 text-white">$0</span>
            </div>
            @endif
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-5 space-y-4">

        {{-- ── Filtros ─────────────────────────────────────────── --}}
        @php
            $hasFilter  = $filterMonth !== 'all' || $filterPayment !== 'all';
            $payBg      = ['paid' => '#059669', 'partial' => '#ea580c', 'unpaid' => '#6b7280'];
            $payColor   = $payBg[$filterPayment] ?? null;
        @endphp
        <form method="GET" action="{{ route('portal.history', $client->portal_token) }}" id="filter-form">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 {{ $hasFilter ? '' : 'text-gray-400' }}"
                         @if($hasFilter) style="color:#4a90d9" @endif
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    <span class="text-sm font-semibold text-gray-700">Filtros</span>
                    @if($hasFilter)
                        <span class="text-xs font-bold px-1.5 py-0.5 rounded-full text-white"
                              style="background:#4a90d9">
                            {{ ($filterMonth !== 'all' ? 1 : 0) + ($filterPayment !== 'all' ? 1 : 0) }}
                        </span>
                    @endif
                </div>
                @if($hasFilter)
                    <a href="{{ route('portal.history', $client->portal_token) }}"
                       class="text-xs font-semibold" style="color:#4a90d9">Limpiar</a>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-3 px-4 py-3">
                {{-- Mes --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5 ml-0.5">Mes</label>
                    <div class="relative">
                        <select name="month" onchange="document.getElementById('filter-form').submit()"
                            class="w-full appearance-none rounded-xl border-2 px-3 py-2.5 pr-8 text-sm font-semibold
                                   cursor-pointer transition-all focus:outline-none
                                   {{ $filterMonth !== 'all' ? 'text-white' : 'bg-white border-gray-200 text-gray-700' }}"
                            @if($filterMonth !== 'all') style="background:#4a90d9; border-color:#4a90d9" @endif>
                            <option value="all" {{ $filterMonth === 'all' ? 'selected' : '' }}>Todos</option>
                            @foreach($availableMonths as $ym)
                                <option value="{{ $ym }}" {{ $filterMonth === $ym ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::parse($ym.'-01')->isoFormat('MMM YYYY') }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 pointer-events-none
                                    {{ $filterMonth !== 'all' ? 'text-white/70' : 'text-gray-400' }}"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                {{-- Pago --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1.5 ml-0.5">Pago</label>
                    <div class="relative">
                        <select name="payment" onchange="document.getElementById('filter-form').submit()"
                            class="w-full appearance-none rounded-xl border-2 px-3 py-2.5 pr-8 text-sm font-semibold
                                   cursor-pointer transition-all focus:outline-none
                                   {{ $filterPayment !== 'all' ? 'text-white' : 'bg-white border-gray-200 text-gray-700' }}"
                            @if($payColor) style="background:{{ $payColor }}; border-color:{{ $payColor }}" @endif>
                            <option value="all"     {{ $filterPayment === 'all'     ? 'selected' : '' }}>Todos</option>
                            <option value="paid"    {{ $filterPayment === 'paid'    ? 'selected' : '' }}>Pagadas</option>
                            <option value="partial" {{ $filterPayment === 'partial' ? 'selected' : '' }}>Abono</option>
                            <option value="unpaid"  {{ $filterPayment === 'unpaid'  ? 'selected' : '' }}>Sin pago</option>
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 pointer-events-none
                                    {{ $filterPayment !== 'all' ? 'text-white/70' : 'text-gray-400' }}"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            </div>

            @if($hasFilter)
            <div class="px-4 py-2 border-t flex items-center gap-2" style="border-color:#e5e7eb; background:#f9fafb">
                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background:#4a90d9"></span>
                <span class="text-xs font-medium text-gray-500">
                    {{ $total }} {{ $total === 1 ? 'resultado' : 'resultados' }} encontrados
                </span>
            </div>
            @endif
        </div>
        </form>


        {{-- ── Lista del historial ─────────────────────────────── --}}
        @forelse($history as $monthLabel => $appts)
        @php
            $monthCost      = (float) $appts->sum(fn ($a) => (float) ($a->service->price ?? 0));
            $monthCollected = (float) $appts->sum(fn ($a) => (float) $a->payments->sum('amount'));
            $monthRemainder = max(0, $monthCost - $monthCollected);
        @endphp
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider capitalize">{{ $monthLabel }}</span>
                <div class="flex-1 h-px bg-gray-200"></div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <span class="text-xs text-gray-400">${{ number_format($monthCost, 0, ',', '.') }}</span>
                    @if($monthCollected > 0)
                        <span class="text-gray-300 text-xs">·</span>
                        <span class="text-xs font-semibold" style="color:#2c6fba">${{ number_format($monthCollected, 0, ',', '.') }} cobrado</span>
                    @endif
                    @if($monthRemainder > 0)
                        <span class="text-gray-300 text-xs">·</span>
                        <span class="text-xs font-semibold text-orange-500">${{ number_format($monthRemainder, 0, ',', '.') }} pendiente</span>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm overflow-hidden divide-y divide-gray-100 border border-gray-100">
                @foreach($appts as $appt)
                @php
                    $payStatus = $appt->payment_status;
                    $totalPaid = $appt->payments->sum('amount');
                @endphp
                <div class="px-4 py-3 flex items-center gap-3">

                    {{-- Date block --}}
                    <div class="w-10 shrink-0 text-center">
                        <div class="text-xs font-bold text-gray-400 uppercase leading-none">
                            {{ $appt->scheduled_at->isoFormat('MMM') }}
                        </div>
                        <div class="text-lg font-bold text-gray-700 leading-tight">
                            {{ $appt->scheduled_at->format('j') }}
                        </div>
                    </div>

                    <div class="w-px h-10 bg-gray-200 shrink-0"></div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-1.5 mb-0.5">
                            <span class="text-sm font-semibold text-gray-800 tabular-nums">
                                {{ $appt->scheduled_at->format('H:i') }}
                            </span>
                            <span class="text-gray-300 text-xs">·</span>
                            <span class="text-sm text-gray-600 truncate">{{ $appt->contact->name ?? 'Cliente' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-sm text-gray-500 truncate">{{ $appt->service->name }}</span>
                            @if($appt->service->price)
                                <span class="text-xs text-gray-400 shrink-0">${{ number_format((float)$appt->service->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Badge de pago --}}
                    <div class="shrink-0">
                        @if($payStatus === 'paid')
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600">
                                Pagado · ${{ number_format($totalPaid, 0, ',', '.') }}
                            </span>
                        @elseif($payStatus === 'partial')
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-orange-50 text-orange-500">
                                Abono · ${{ number_format($totalPaid, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-400">Sin pago</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl shadow-sm p-10 text-center border border-gray-100">
            <svg class="w-10 h-10 mx-auto mb-3 opacity-30 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-sm font-semibold text-gray-600">Sin resultados</p>
            <p class="text-xs text-gray-400 mt-1">Cambiá los filtros para ver más citas</p>
        </div>
        @endforelse

        {{-- Footer --}}
        <div class="pt-2 pb-6 text-center">
            <div class="inline-flex items-center gap-2 text-xs text-gray-400">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Vista de solo lectura · {{ $client->name }}
            </div>
        </div>
    </div>

</body>
</html>
