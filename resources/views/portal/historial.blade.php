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
    </style>
</head>
<body class="min-h-screen">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div style="background: linear-gradient(160deg, #4a90d9 0%, #2c6fba 60%, #1e5199 100%)">
        <div class="max-w-lg mx-auto px-4 pt-6 pb-5">
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('portal.agenda', $client->portal_token) }}"
                   class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center transition border border-white/20 shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg font-bold text-white leading-tight">Historial de citas</h1>
                    <p class="text-white/70 text-xs">{{ $client->name }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-5 space-y-5">

        {{-- ── Earnings summary by service ──────────────────── --}}
        @if($earningsByService->count())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 pt-4 pb-2 flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-700">Ganancias por servicio</h2>
                <span class="text-xs text-gray-400">pagos recibidos</span>
            </div>
            @php $grandTotal = $earningsByService->sum('total'); @endphp
            <div class="divide-y divide-gray-100">
                @foreach($earningsByService as $serviceName => $data)
                @php $pct = $grandTotal > 0 ? ($data['total'] / $grandTotal * 100) : 0; @endphp
                <div class="px-4 py-3">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm font-medium text-gray-800">{{ $serviceName }}</span>
                        <div class="text-right">
                            <span class="text-sm font-bold text-gray-900">${{ number_format($data['total'], 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400 ml-1">· {{ $data['count'] }} {{ $data['count'] === 1 ? 'cita' : 'citas' }}</span>
                        </div>
                    </div>
                    <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full" style="width: {{ round($pct) }}%; background: #4a90d9"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between bg-gray-50/60">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total recibido</span>
                <span class="text-base font-bold text-gray-900">${{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endif

        {{-- ── Filters ────────────────────────────────────────── --}}
        <div class="space-y-2">

            {{-- Status filter --}}
            <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none">
                @foreach(['all' => 'Todas', 'confirmed' => 'Confirmadas', 'cancelled' => 'Canceladas', 'pending' => 'Pendientes'] as $val => $label)
                <a href="{{ route('portal.history', ['token' => $client->portal_token, 'status' => $val, 'payment' => $filterPayment]) }}"
                   class="shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition
                       {{ $filterStatus === $val
                           ? 'text-white'
                           : 'bg-white border border-gray-200 text-gray-500 hover:border-blue-300' }}"
                   @if($filterStatus === $val) style="background:#4a90d9" @endif>
                    {{ $label }}
                </a>
                @endforeach
            </div>

            {{-- Payment filter --}}
            <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none">
                @foreach(['all' => 'Todos los pagos', 'paid' => 'Pagadas', 'partial' => 'Con abono', 'unpaid' => 'Sin pago'] as $val => $label)
                <a href="{{ route('portal.history', ['token' => $client->portal_token, 'status' => $filterStatus, 'payment' => $val]) }}"
                   class="shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold transition
                       {{ $filterPayment === $val
                           ? 'bg-gray-800 text-white'
                           : 'bg-white border border-gray-200 text-gray-500 hover:border-gray-400' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- ── Results count ─────────────────────────────────── --}}
        <p class="text-xs text-gray-400">
            {{ $total }} {{ $total === 1 ? 'cita encontrada' : 'citas encontradas' }}
        </p>

        {{-- ── History list ──────────────────────────────────── --}}
        @forelse($history as $monthLabel => $appts)
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider capitalize">{{ $monthLabel }}</span>
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-xs text-gray-400">{{ $appts->count() }} {{ $appts->count() === 1 ? 'cita' : 'citas' }}</span>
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
                        <div class="text-sm text-gray-500 truncate">{{ $appt->service->name }}</div>
                    </div>

                    {{-- Badges --}}
                    <div class="shrink-0 flex flex-col items-end gap-1">
                        @if($appt->status === 'cancelled')
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-red-50 text-red-500">Cancelada</span>
                        @elseif($appt->status === 'confirmed')
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-600">Confirmada</span>
                        @else
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-600">Pendiente</span>
                        @endif

                        @if($payStatus === 'paid')
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600">
                                Pagado · ${{ number_format($totalPaid, 0, ',', '.') }}
                            </span>
                        @elseif($payStatus === 'partial')
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-orange-50 text-orange-500">
                                Abono · ${{ number_format($totalPaid, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-400">Sin pago</span>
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
        <div class="mt-4 text-center">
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
