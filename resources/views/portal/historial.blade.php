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
    @php $grandTotal = $earningsByService->sum('total'); @endphp
    <div style="background: linear-gradient(160deg, #4a90d9 0%, #2c6fba 60%, #1e5199 100%)">
        <div class="max-w-lg mx-auto px-4 pt-6 pb-6">

            {{-- Back + title --}}
            <div class="flex items-center gap-3 mb-5">
                <a href="{{ route('portal.agenda', $client->portal_token) }}"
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
            <div class="grid grid-cols-2 gap-3">
                {{-- Total ganancias --}}
                <div class="bg-white/15 border border-white/20 rounded-2xl px-4 py-3.5">
                    <p class="text-white/60 text-xs font-medium mb-1">Total recibido</p>
                    <p class="text-2xl font-bold text-white leading-none">${{ number_format($grandTotal, 0, ',', '.') }}</p>
                    <p class="text-white/50 text-xs mt-1">en pagos confirmados</p>
                </div>
                {{-- Total citas --}}
                <div class="bg-white/15 border border-white/20 rounded-2xl px-4 py-3.5">
                    <p class="text-white/60 text-xs font-medium mb-1">Citas pasadas</p>
                    <p class="text-2xl font-bold text-white leading-none">{{ $total }}</p>
                    <p class="text-white/50 text-xs mt-1">
                        {{ $filterStatus !== 'all' || $filterPayment !== 'all' ? 'con filtro activo' : 'en el historial' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-lg mx-auto px-4 py-5 space-y-4">

        {{-- ── Filtros ─────────────────────────────────────────── --}}
        @php
            $payMeta = [
                'all'     => ['label' => 'Todos',      'dot' => '#9ca3af'],
                'paid'    => ['label' => 'Pagadas',    'dot' => '#059669'],
                'partial' => ['label' => 'Con abono',  'dot' => '#ea580c'],
                'unpaid'  => ['label' => 'Sin pago',   'dot' => '#d1d5db'],
            ];
            $statusMeta = [
                'all'       => ['label' => 'Todas',        'dot' => '#9ca3af'],
                'confirmed' => ['label' => 'Confirmadas',  'dot' => '#4a90d9'],
                'cancelled' => ['label' => 'Canceladas',   'dot' => '#ef4444'],
                'pending'   => ['label' => 'Pendientes',   'dot' => '#f59e0b'],
            ];
            $hasFilter = $filterStatus !== 'all' || $filterPayment !== 'all';
        @endphp

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 {{ $hasFilter ? '' : 'text-gray-400' }}"
                         @if($hasFilter) style="color:#4a90d9" @endif
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                    <span class="text-sm font-semibold text-gray-700">Filtrar</span>
                </div>
                @if($hasFilter)
                    <a href="{{ route('portal.history', $client->portal_token) }}"
                       class="text-xs font-semibold px-3 py-1 rounded-full"
                       style="background:#4a90d915; color:#1e5199">
                        Limpiar todo
                    </a>
                @endif
            </div>

            {{-- Estado --}}
            <div class="px-4 pt-3 pb-1">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Estado</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($statusMeta as $val => $meta)
                    @php $isActive = $filterStatus === $val; @endphp
                    <a href="{{ route('portal.history', ['token' => $client->portal_token, 'status' => $val, 'payment' => $filterPayment]) }}"
                       class="flex items-center gap-2.5 px-3.5 py-3 rounded-xl border-2 transition-all"
                       style="{{ $isActive
                           ? 'background:#4a90d9; border-color:#4a90d9'
                           : 'background:#f9fafb; border-color:#e5e7eb' }}">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0"
                              style="background: {{ $isActive ? 'rgba(255,255,255,0.8)' : $meta['dot'] }}"></span>
                        <span class="text-sm font-semibold {{ $isActive ? 'text-white' : 'text-gray-600' }}">
                            {{ $meta['label'] }}
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="mx-4 my-3 border-t border-dashed border-gray-100"></div>

            {{-- Pago --}}
            <div class="px-4 pb-4">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Pago</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($payMeta as $val => $meta)
                    @php $isActive = $filterPayment === $val; @endphp
                    <a href="{{ route('portal.history', ['token' => $client->portal_token, 'status' => $filterStatus, 'payment' => $val]) }}"
                       class="flex items-center gap-2.5 px-3.5 py-3 rounded-xl border-2 transition-all"
                       style="{{ $isActive
                           ? 'background:'.($meta['dot'] === '#d1d5db' ? '#6b7280' : $meta['dot']).'; border-color:'.($meta['dot'] === '#d1d5db' ? '#6b7280' : $meta['dot'])
                           : 'background:#f9fafb; border-color:#e5e7eb' }}">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0"
                              style="background: {{ $isActive ? 'rgba(255,255,255,0.8)' : $meta['dot'] }}"></span>
                        <span class="text-sm font-semibold {{ $isActive ? 'text-white' : 'text-gray-600' }}">
                            {{ $meta['label'] }}
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Results bar --}}
            @if($hasFilter)
            <div class="px-4 py-2.5 border-t flex items-center gap-2" style="border-color:#4a90d920; background:#4a90d908">
                <svg class="w-3.5 h-3.5 shrink-0" style="color:#4a90d9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <span class="text-xs font-semibold" style="color:#1e5199">
                    {{ $total }} {{ $total === 1 ? 'resultado' : 'resultados' }} encontrados
                </span>
            </div>
            @endif
        </div>

        {{-- ── Ganancias por servicio ──────────────────────────── --}}
        @if($earningsByService->count())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 pt-4 pb-3 flex items-center justify-between border-b border-gray-100">
                <h2 class="text-sm font-bold text-gray-700">Ganancias por servicio</h2>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full"
                      style="background:#4a90d915; color:#1e5199">
                    ${{ number_format($grandTotal, 0, ',', '.') }} total
                </span>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($earningsByService as $serviceName => $data)
                @php $pct = $grandTotal > 0 ? ($data['total'] / $grandTotal * 100) : 0; @endphp
                <div class="px-4 py-3.5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-semibold text-gray-800">{{ $serviceName }}</span>
                        <div class="text-right">
                            <span class="text-sm font-bold text-gray-900">${{ number_format($data['total'], 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400 ml-1.5">{{ $data['count'] }} {{ $data['count'] === 1 ? 'cita' : 'citas' }}</span>
                        </div>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all"
                             style="width: {{ round($pct) }}%; background: linear-gradient(90deg, #4a90d9, #2c6fba)"></div>
                    </div>
                    <p class="text-right text-xs text-gray-400 mt-1">{{ round($pct) }}% del total</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ── Lista del historial ─────────────────────────────── --}}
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
