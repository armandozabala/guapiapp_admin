<div class="p-4 sm:p-6 space-y-5 overflow-auto h-full">

    {{-- ── Header ──────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-lg font-bold text-gray-900">Panel de Reportes</h1>
            <p class="text-xs text-gray-400 mt-0.5">{{ $periodLabel }} · última actualización: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
        <div class="flex items-center gap-2" x-data="{
            open: false,
            year: new Date().getFullYear(),
            months: ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'],
            selectMonth(m) {
                const pad = String(m + 1).padStart(2, '0');
                const val = this.year + '-' + pad;
                $wire.set('customMonth', val);
                $wire.set('period', 'custom');
                this.open = false;
            }
        }" @click.outside="open = false">
            <label class="text-xs text-gray-500 font-medium">Período:</label>
            <select wire:model.live="period"
                class="border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                <option value="month">Este mes</option>
                <option value="prev_month">Mes anterior</option>
                <option value="3months">Últimos 3 meses</option>
                <option value="year">Este año</option>
                @if($period === 'custom' && $customMonth)
                    <option value="custom">{{ \Carbon\Carbon::createFromFormat('Y-m', $customMonth)->translatedFormat('F Y') }}</option>
                @endif
            </select>

            {{-- Month calendar picker button --}}
            <div class="relative">
                <button type="button" @click="open = !open"
                    title="Elegir mes específico"
                    class="inline-flex items-center gap-1 border border-gray-300 rounded-xl px-2.5 py-2 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </button>

                <div x-show="open" x-cloak
                    class="absolute right-0 mt-2 bg-white rounded-2xl shadow-xl border border-gray-200 p-4 z-50 w-64">

                    {{-- Year nav --}}
                    <div class="flex items-center justify-between mb-3">
                        <button type="button" @click="year--"
                            class="w-7 h-7 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <span class="text-sm font-bold text-gray-800" x-text="year"></span>
                        <button type="button" @click="year++"
                            class="w-7 h-7 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Month grid --}}
                    <div class="grid grid-cols-3 gap-1.5">
                        <template x-for="(name, idx) in months" :key="idx">
                            <button type="button"
                                @click="selectMonth(idx)"
                                :class="$wire.customMonth === year + '-' + String(idx+1).padStart(2,'0') && $wire.period === 'custom'
                                    ? 'bg-indigo-600 text-white'
                                    : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-700'"
                                class="rounded-lg py-1.5 text-xs font-medium transition-colors"
                                x-text="name">
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── KPIs globales ───────────────────────────────────────── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

        <div class="bg-white rounded-2xl border border-gray-200 p-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Citas totales</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($totalCitas) }}</p>
            @if($citasDiff !== null)
                <p class="text-xs mt-1 {{ $citasDiff >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ $citasDiff >= 0 ? '↑' : '↓' }} {{ abs($citasDiff) }}% vs período anterior
                </p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Ingresos</p>
            <p class="text-2xl font-bold text-gray-900">${{ number_format($totalIngresos, 0, ',', '.') }}</p>
            @if($ingresosDiff !== null)
                <p class="text-xs mt-1 {{ $ingresosDiff >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ $ingresosDiff >= 0 ? '↑' : '↓' }} {{ abs($ingresosDiff) }}% vs período anterior
                </p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Confirmadas</p>
            <p class="text-2xl font-bold text-emerald-600">{{ $tasaConfirmacion }}%</p>
            <p class="text-xs text-gray-400 mt-1">de citas del período</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Cancelaciones</p>
            <p class="text-2xl font-bold {{ $tasaCancelacion > 10 ? 'text-red-500' : 'text-gray-900' }}">{{ $tasaCancelacion }}%</p>
            @if($cancelacionDiff !== 0)
                <p class="text-xs mt-1 {{ $cancelacionDiff <= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ $cancelacionDiff > 0 ? '↑' : '↓' }} {{ abs($cancelacionDiff) }}pp vs período anterior
                </p>
            @endif
        </div>

    </div>

    {{-- ── 4 tarjetas de drill-down ────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        {{-- Negocios --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <div class="px-4 pt-4 pb-3 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-bold text-gray-800">Negocios</span>
                </div>
                <a href="{{ route('reports.negocios') }}" wire:navigate
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded-lg transition-colors">
                    Ver detalle
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="p-4">
                <p class="text-xs text-gray-400 mb-3">Top por ingresos — {{ $periodLabel }}</p>
                @forelse($topNegocios as $i => $item)
                    <div class="flex items-center justify-between py-1.5 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="text-xs text-gray-400">{{ ['🥇','🥈','🥉'][$i] ?? '' }}</span>
                            <span class="text-sm text-gray-700 truncate">{{ $item['client']->name }}</span>
                        </div>
                        <div class="text-right shrink-0 ml-2">
                            <p class="text-sm font-bold text-gray-900">${{ number_format($item['ingresos'], 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-400">{{ $item['citas'] }} citas</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Sin datos en este período</p>
                @endforelse
            </div>
        </div>

        {{-- Servicios --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <div class="px-4 pt-4 pb-3 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-pink-100 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-bold text-gray-800">Servicios</span>
                </div>
                <a href="{{ route('reports.servicios') }}" wire:navigate
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-pink-500 hover:bg-pink-600 px-3 py-1.5 rounded-lg transition-colors">
                    Ver detalle
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="p-4">
                <p class="text-xs text-gray-400 mb-3">Más solicitados — {{ $periodLabel }}</p>
                @forelse($topServicios as $item)
                    <div class="mb-3">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700 truncate">{{ $item->service->name }}</span>
                            <span class="text-gray-900 font-semibold ml-2 shrink-0">{{ $item->total }}</span>
                        </div>
                        <div class="bg-gray-100 rounded-full h-1.5">
                            <div class="bg-pink-500 h-1.5 rounded-full"
                                 style="width: {{ $maxServicio > 0 ? round(($item->total / $maxServicio) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Sin datos en este período</p>
                @endforelse
            </div>
        </div>

        {{-- Empleados --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <div class="px-4 pt-4 pb-3 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-orange-100 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-bold text-gray-800">Empleados</span>
                </div>
                <a href="{{ route('reports.empleados') }}" wire:navigate
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-orange-500 hover:bg-orange-600 px-3 py-1.5 rounded-lg transition-colors">
                    Ver detalle
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="p-4">
                <p class="text-xs text-gray-400 mb-3">Ranking por citas — {{ $periodLabel }}</p>
                @forelse($topEmpleados as $i => $item)
                    <div class="flex items-center gap-3 py-1.5 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                             style="background-color: {{ $item->staffMember->color ?? '#6366f1' }}">
                            {{ strtoupper(mb_substr($item->staffMember->name, 0, 1)) }}
                        </div>
                        <span class="text-sm text-gray-700 flex-1 truncate">{{ $item->staffMember->name }}</span>
                        <span class="text-sm font-bold text-orange-600 shrink-0">{{ $item->total }} citas</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Sin datos en este período</p>
                @endforelse
            </div>
        </div>

        {{-- Cobros --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <div class="px-4 pt-4 pb-3 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-bold text-gray-800">Cobros</span>
                </div>
                <a href="{{ route('reports.cobros') }}" wire:navigate
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 rounded-lg transition-colors">
                    Ver detalle
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="p-4 space-y-4">
                {{-- Total + trend --}}
                <div>
                    <p class="text-xs text-gray-400 mb-1">Total cobrado — {{ $periodLabel }}</p>
                    <div class="flex items-end gap-2">
                        <p class="text-2xl font-bold text-gray-900">${{ number_format($totalIngresos, 0, ',', '.') }}</p>
                        @if($ingresosDiff !== null)
                            <span class="mb-0.5 text-xs font-semibold {{ $ingresosDiff >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                {{ $ingresosDiff >= 0 ? '↑' : '↓' }} {{ abs($ingresosDiff) }}%
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Barra de desglose Pagado / Abono --}}
                @php
                    $totalCobros = $totalPagados + $totalAbono;
                    $pctPagado = $totalCobros > 0 ? round(($totalPagados / $totalCobros) * 100) : 0;
                    $pctAbono  = 100 - $pctPagado;
                @endphp
                @if($totalCobros > 0)
                <div>
                    <div class="flex rounded-full overflow-hidden h-2 mb-2">
                        <div class="bg-emerald-500 transition-all" style="width: {{ $pctPagado }}%"></div>
                        <div class="bg-orange-400 transition-all" style="width: {{ $pctAbono }}%"></div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xs text-gray-500">Pagado</span>
                            <span class="text-xs font-bold text-gray-800">${{ number_format($totalPagados, 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400">({{ $cobrosPagados }})</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-orange-400"></span>
                            <span class="text-xs text-gray-500">Abono</span>
                            <span class="text-xs font-bold text-gray-800">${{ number_format($totalAbono, 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400">({{ $cobrosAbono }})</span>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Top negocios por cobros --}}
                @if($topNegocios->where('ingresos', '>', 0)->isNotEmpty())
                <div class="pt-1 border-t border-gray-50">
                    <p class="text-xs text-gray-400 mb-2">Top negocios</p>
                    @php $maxCobro = $topNegocios->max('ingresos') ?: 1; @endphp
                    @foreach($topNegocios->where('ingresos', '>', 0)->take(3) as $item)
                    <div class="mb-2">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-700 truncate max-w-[60%]">{{ $item['client']->name }}</span>
                            <span class="font-bold text-gray-900">${{ number_format($item['ingresos'], 0, ',', '.') }}</span>
                        </div>
                        <div class="bg-gray-100 rounded-full h-1.5">
                            <div class="bg-emerald-500 h-1.5 rounded-full transition-all"
                                 style="width: {{ round(($item['ingresos'] / $maxCobro) * 100) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-xs text-gray-400 text-center py-2">Sin cobros en este período</p>
                @endif
            </div>
        </div>

    </div>

</div>
