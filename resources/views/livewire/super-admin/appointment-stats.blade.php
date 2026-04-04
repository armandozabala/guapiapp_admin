<div class="p-6 max-w-7xl mx-auto space-y-6">

    {{-- ── Header ─────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Trazabilidad de agendas</h1>
            <p class="text-sm text-gray-500 mt-0.5">Actividad de citas por negocio — solo visible para superadmin</p>
        </div>

        {{-- Filtros --}}
        <div class="flex items-center gap-2 flex-wrap">
            {{-- Tenant filter --}}
            <select wire:model.live="tenantId"
                class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="">Todos los tenants</option>
                @foreach($tenants as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>

            {{-- Period filter --}}
            <select wire:model.live="period"
                class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <option value="7">Últimos 7 días</option>
                <option value="30">Últimos 30 días</option>
                <option value="90">Últimos 90 días</option>
                <option value="365">Último año</option>
                <option value="all">Todo el tiempo</option>
            </select>
        </div>
    </div>

    {{-- ── Global KPIs ─────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total citas</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalAll) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Confirmadas</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ number_format($totalConfirmed) }}</p>
            @if($totalAll > 0)
                <p class="text-xs text-gray-400 mt-1">{{ round($totalConfirmed / $totalAll * 100) }}% del total</p>
            @endif
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Canceladas</p>
            <p class="text-3xl font-bold text-red-500 mt-1">{{ number_format($totalCancelled) }}</p>
            @if($totalAll > 0)
                <p class="text-xs text-gray-400 mt-1">{{ round($totalCancelled / $totalAll * 100) }}% del total</p>
            @endif
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendientes</p>
            <p class="text-3xl font-bold text-amber-500 mt-1">{{ number_format($totalPending) }}</p>
        </div>
    </div>

    {{-- ── Monthly bar chart (CSS bars) ──────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <h2 class="text-sm font-semibold text-gray-700 mb-4">Evolución mensual (últimos 6 meses)</h2>
        @php $maxMonth = max(collect($monthly)->pluck('count')->max(), 1); @endphp
        <div class="flex items-end gap-3 h-32">
            @foreach($monthly as $m)
            <div class="flex-1 flex flex-col items-center gap-1">
                <span class="text-xs font-semibold text-gray-600">{{ $m['count'] ?: '' }}</span>
                <div class="w-full rounded-t-lg transition-all duration-500"
                     style="height: {{ max(4, round($m['count'] / $maxMonth * 96)) }}px;
                            background: linear-gradient(180deg, #4a90d9, #1e5199);">
                </div>
                <span class="text-xs text-gray-400 whitespace-nowrap">{{ $m['label'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ── Per-business table ──────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Detalle por negocio</h2>
        </div>

        @if($clients->isEmpty())
            <div class="py-12 text-center text-gray-400">
                <p class="text-sm">Sin datos para el período seleccionado</p>
            </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="text-left px-6 py-3">Negocio</th>
                        <th class="text-left px-4 py-3">Tenant</th>
                        <th class="text-center px-4 py-3">Total</th>
                        <th class="text-center px-4 py-3">Confirmadas</th>
                        <th class="text-center px-4 py-3">Canceladas</th>
                        <th class="text-center px-4 py-3">Pendientes</th>
                        <th class="text-left px-4 py-3">Última cita</th>
                        <th class="text-center px-4 py-3">Actividad</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($clients as $row)
                    @php
                        $pct = $row['total'] > 0 ? round($row['confirmed'] / $row['total'] * 100) : 0;
                        $barColor = $pct >= 70 ? '#22c55e' : ($pct >= 40 ? '#f59e0b' : '#ef4444');
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($row['client']->logo_path)
                                    <img src="{{ Storage::url($row['client']->logo_path) }}"
                                         class="w-8 h-8 rounded-lg object-cover shrink-0">
                                @else
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                                         style="background: linear-gradient(135deg, #4a90d9, #1e5199)">
                                        {{ strtoupper(mb_substr($row['client']->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="font-medium text-gray-900">{{ $row['client']->name }}</p>
                                    @if($row['client']->active)
                                        <span class="text-xs text-green-600 font-medium">Activo</span>
                                    @else
                                        <span class="text-xs text-gray-400">Inactivo</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                {{ $row['client']->tenant?->name ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center font-bold text-gray-900">
                            {{ $row['total'] }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="font-medium text-green-600">{{ $row['confirmed'] }}</span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="font-medium text-red-500">{{ $row['cancelled'] }}</span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="font-medium text-amber-500">{{ $row['pending'] }}</span>
                        </td>
                        <td class="px-4 py-4 text-gray-500 text-xs">
                            {{ $row['last_at'] ? $row['last_at']->isoFormat('D MMM YYYY, H:mm') : '—' }}
                        </td>
                        <td class="px-4 py-4">
                            @if($row['total'] > 0)
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-100 rounded-full h-1.5" style="min-width:60px">
                                    <div class="h-1.5 rounded-full transition-all"
                                         style="width: {{ $pct }}%; background: {{ $barColor }}"></div>
                                </div>
                                <span class="text-xs text-gray-400 w-8 text-right">{{ $pct }}%</span>
                            </div>
                            @else
                                <span class="text-xs text-gray-300">Sin citas</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
