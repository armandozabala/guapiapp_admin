<div class="p-4 sm:p-6 space-y-5 overflow-auto h-full">

    {{-- ── Header / Breadcrumb ─────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-1.5 text-sm">
            <a href="{{ route('reports.dashboard') }}" wire:navigate class="text-indigo-600 hover:text-indigo-800 font-medium">Reportes</a>
            <span class="text-gray-400">›</span>
            @if($selectedClient)
                <button wire:click="$set('clientId', null)" class="text-indigo-600 hover:text-indigo-800 font-medium">Negocios</button>
                <span class="text-gray-400">›</span>
                @if($staffId)
                    <button wire:click="$set('staffId', null)" class="text-indigo-600 hover:text-indigo-800 font-medium">{{ $selectedClient->name }}</button>
                    <span class="text-gray-400">›</span>
                    <span class="text-gray-700 font-semibold">{{ $staffMembers->firstWhere('id', $staffId)?->name ?? 'Empleado' }}</span>
                @else
                    <span class="text-gray-700 font-semibold">{{ $selectedClient->name }}</span>
                @endif
            @else
                <span class="text-gray-700 font-semibold">Negocios</span>
            @endif
        </div>
        <div class="w-full sm:w-auto flex items-center gap-2 flex-wrap">
            <select wire:model.live="period"
                class="w-full sm:w-auto border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="month">Este mes</option>
                <option value="prev_month">Mes anterior</option>
                <option value="3months">Últimos 3 meses</option>
                <option value="year">Este año</option>
            </select>
        </div>
    </div>

    {{-- ── Filtros en cascada ──────────────────────────────────── --}}
    <div class="bg-gray-50 rounded-2xl border border-gray-200 p-3 sm:p-4">
        <div class="flex flex-col sm:flex-row sm:flex-wrap gap-3 sm:gap-4">
            @if(!auth()->user()->isSuperAdmin() && $clients->count() <= 1)
                {{-- Solo un negocio: no mostrar selector --}}
            @else
                <div class="w-full sm:w-auto">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Negocio</label>
                    <select wire:model.live="clientId"
                        class="w-full sm:w-auto sm:min-w-40 border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Todos los negocios</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($clientId && $branches->count() > 0)
                <div class="hidden sm:flex items-center gap-2 self-end pb-0.5 text-gray-300">›</div>
                <div class="w-full sm:w-auto">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Sucursal</label>
                    <select wire:model.live="branchId"
                        class="w-full sm:w-auto sm:min-w-40 border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Todas las sucursales</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($clientId && $staffMembers->count() > 0)
                <div class="hidden sm:flex items-center gap-2 self-end pb-0.5 text-gray-300">›</div>
                <div class="w-full sm:w-auto">
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Empleado</label>
                    <select wire:model.live="staffId"
                        class="w-full sm:w-auto sm:min-w-40 border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">Todos los empleados</option>
                        @foreach($staffMembers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════ --}}
    {{-- VISTA: EMPLEADO INDIVIDUAL                                --}}
    {{-- ══════════════════════════════════════════════════════════ --}}
    @if(isset($staffData))
        @php $staff = $staffData['staff']; @endphp

        {{-- KPIs del empleado --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-4 flex flex-wrap items-center gap-4">
            <div class="w-12 h-12 rounded-full flex items-center justify-center text-white text-lg font-bold shrink-0"
                 style="background-color: {{ $staff->color ?? '#6366f1' }}">
                {{ strtoupper(mb_substr($staff->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-base font-bold text-gray-900">{{ $staff->name }}</p>
                <p class="text-xs text-gray-400">{{ $selectedClient?->name }} · {{ $staff->branch?->name ?? 'Sin sucursal' }}</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 ml-auto">
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Citas</p>
                    <p class="text-lg font-bold text-gray-900">{{ $staffData['citas'] }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Confirmadas</p>
                    <p class="text-lg font-bold text-emerald-600">{{ $staffData['confirmed'] }}%</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Ingresos</p>
                    <p class="text-lg font-bold text-gray-900">${{ number_format($staffData['ingresos'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Canceladas</p>
                    <p class="text-lg font-bold {{ $staffData['cancelled'] > 10 ? 'text-red-500' : 'text-gray-900' }}">{{ $staffData['cancelled'] }}%</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Servicios del empleado --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <p class="text-sm font-bold text-gray-800 mb-3">Sus servicios este período</p>
                @forelse($staffData['services'] as $item)
                    <div class="mb-3">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700">{{ $item->service->name }}</span>
                            <span class="font-semibold text-orange-600">{{ $item->total }} citas</span>
                        </div>
                        <div class="bg-gray-100 rounded-full h-2">
                            <div class="bg-orange-400 h-2 rounded-full"
                                 style="width: {{ $staffData['services']->max('total') > 0 ? round(($item->total / $staffData['services']->max('total')) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400">Sin servicios registrados</p>
                @endforelse
            </div>

            {{-- Distribución por día --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <p class="text-sm font-bold text-gray-800 mb-3">Citas por día de la semana</p>
                @php
                    $days = [2 => 'Lun', 3 => 'Mar', 4 => 'Mié', 5 => 'Jue', 6 => 'Vie', 7 => 'Sáb', 1 => 'Dom'];
                    $maxDow = collect($staffData['dow'])->max() ?: 1;
                @endphp
                @foreach($days as $num => $label)
                    @php
                        $count = $staffData['dow'][$num] ?? 0;
                        $pct   = $maxDow > 0 ? round(($count / $maxDow) * 100) : 0;
                        $color = $count === 0 ? '#e5e7eb' : ($count === $maxDow ? '#f97316' : '#818cf8');
                    @endphp
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="text-xs text-gray-400 w-7 shrink-0">{{ $label }}</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full" style="width: {{ $pct }}%; background-color: {{ $color }}"></div>
                        </div>
                        <span class="text-xs font-semibold text-gray-600 w-6 text-right shrink-0">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

    {{-- ══════════════════════════════════════════════════════════ --}}
    {{-- VISTA: DETALLE DE NEGOCIO CON SUCURSALES                  --}}
    {{-- ══════════════════════════════════════════════════════════ --}}
    @elseif(isset($clientData))
        @php
            $clientColor    = $selectedClient->color ?? '#6366f1';
            $maxEmpCitas    = $clientData['employees']->max('citas') ?: 1;
            $maxBranchCitas = $clientData['branches']->max('citas') ?: 1;
        @endphp

        {{-- ── Hero del negocio ──────────────────────────────── --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            {{-- Banda de color superior --}}
            <div class="h-2 w-full" style="background-color: {{ $clientColor }}"></div>
            <div class="p-5">
                <div class="flex flex-wrap items-center gap-4 mb-5">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shrink-0 shadow-sm"
                         style="background-color: {{ $clientColor }}">
                        {{ strtoupper(mb_substr($selectedClient->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-lg font-bold text-gray-900 truncate">{{ $selectedClient->name }}</h2>
                        <div class="flex items-center gap-3 mt-0.5 flex-wrap">
                            <span class="text-xs text-gray-400">{{ $clientData['branches']->count() }} sucursal(es)</span>
                            <span class="text-gray-200">·</span>
                            <span class="text-xs text-gray-400">{{ $clientData['employees']->count() }} empleado(s)</span>
                            @if($clientData['citasDiff'] !== null)
                                <span class="text-gray-200">·</span>
                                <span class="text-xs font-semibold {{ $clientData['citasDiff'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                    {{ $clientData['citasDiff'] >= 0 ? '↑' : '↓' }} {{ abs($clientData['citasDiff']) }}% vs período anterior
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- KPIs en fila --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="rounded-xl p-3 border border-gray-100 bg-gray-50">
                        <p class="text-xs text-gray-400 mb-1">Citas totales</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($clientData['citas']) }}</p>
                        <div class="mt-2 bg-gray-200 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full" style="width: 100%; background-color: {{ $clientColor }}"></div>
                        </div>
                    </div>
                    <div class="rounded-xl p-3 border border-gray-100 bg-gray-50">
                        <p class="text-xs text-gray-400 mb-1">Ingresos</p>
                        <p class="text-2xl font-bold text-gray-900">${{ number_format($clientData['ingresos'], 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-1">cobrados</p>
                    </div>
                    <div class="rounded-xl p-3 border border-emerald-100 bg-emerald-50">
                        <p class="text-xs text-emerald-600 mb-1">Tasa confirmación</p>
                        <p class="text-2xl font-bold text-emerald-700">{{ $clientData['confirmed'] }}%</p>
                        <div class="mt-2 bg-emerald-100 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full bg-emerald-500" style="width: {{ $clientData['confirmed'] }}%"></div>
                        </div>
                    </div>
                    <div class="rounded-xl p-3 border border-amber-100 bg-amber-50">
                        <p class="text-xs text-amber-600 mb-1">Cobro pendiente</p>
                        <p class="text-2xl font-bold text-amber-700">${{ number_format($clientData['pendientes'], 0, ',', '.') }}</p>
                        <p class="text-xs text-amber-500 mt-1">por recuperar</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Gráficos ───────────────────────────────────────── --}}
        @if($clientData['citas'] > 0)
        @php
            $donutConfirmed = round($clientData['confirmed'] * $clientData['citas'] / 100);
            $donutCancelled = round($clientData['cancelled'] * $clientData['citas'] / 100);
            $donutPending   = max(0, $clientData['citas'] - $donutConfirmed - $donutCancelled);
            $branchNames    = $clientData['branches']->map(fn($b) => $b['branch']->name)->values()->toArray();
            $branchCitas    = $clientData['branches']->pluck('citas')->values()->toArray();
            $branchIngresos = $clientData['branches']->map(fn($b) => round($b['ingresos']))->values()->toArray();
            $chartKey       = 'c'.$clientId.'p'.$period;
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <p class="text-sm font-bold text-gray-800 mb-0.5">Estado de citas</p>
                <p class="text-xs text-gray-400 mb-2">Distribución del período</p>
                <div id="chart-donut-{{ $chartKey }}"></div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <p class="text-sm font-bold text-gray-800 mb-0.5">Citas e ingresos por sucursal</p>
                <p class="text-xs text-gray-400 mb-2">Comparativa del período</p>
                <div id="chart-branches-{{ $chartKey }}"></div>
            </div>
        </div>
        <script>
            (function() {
                var donutEl    = document.getElementById('chart-donut-{{ $chartKey }}');
                var branchesEl = document.getElementById('chart-branches-{{ $chartKey }}');
                if (!window.ApexCharts) return;

                if (donutEl) {
                    new ApexCharts(donutEl, {
                        series: [{{ $donutConfirmed }}, {{ $donutPending }}, {{ $donutCancelled }}],
                        labels: ['Confirmadas', 'Pendientes', 'Canceladas'],
                        chart: { type: 'donut', height: 260, fontFamily: 'inherit' },
                        colors: ['#10b981', '#818cf8', '#f87171'],
                        legend: { position: 'bottom', fontSize: '12px', fontWeight: 500 },
                        dataLabels: { enabled: true, formatter: function(v) { return Math.round(v) + '%'; } },
                        plotOptions: { pie: { donut: { size: '62%', labels: { show: true, total: { show: true, label: 'Total', fontSize: '13px', fontWeight: 700, formatter: function(w) { return w.globals.seriesTotals.reduce(function(a,b){return a+b;},0) + ' citas'; } } } } } },
                        stroke: { show: false },
                        tooltip: { y: { formatter: function(v) { return v + ' citas'; } } }
                    }).render();
                }

                if (branchesEl) {
                    @if(count($branchCitas) > 0)
                    new ApexCharts(branchesEl, {
                        series: [
                            { name: 'Citas', data: {!! json_encode($branchCitas) !!} },
                            { name: 'Ingresos $', data: {!! json_encode($branchIngresos) !!} }
                        ],
                        chart: { type: 'bar', height: 260, toolbar: { show: false }, fontFamily: 'inherit' },
                        plotOptions: { bar: { borderRadius: 5, columnWidth: '55%' } },
                        colors: ['{{ $clientColor }}', '#10b981'],
                        xaxis: { categories: {!! json_encode($branchNames) !!}, labels: { style: { fontSize: '11px' } } },
                        yaxis: [
                            { labels: { style: { fontSize: '11px' } } },
                            { opposite: true, labels: { formatter: function(v) { return '$'+v.toLocaleString(); }, style: { fontSize: '11px' } } }
                        ],
                        grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
                        dataLabels: { enabled: false },
                        legend: { position: 'top', fontSize: '12px', fontWeight: 500 },
                        tooltip: { shared: true, intersect: false, y: [
                            { formatter: function(v) { return v + ' citas'; } },
                            { formatter: function(v) { return '$'+v.toLocaleString(); } }
                        ]}
                    }).render();
                    @else
                    branchesEl.innerHTML = '<p style="text-align:center;color:#9ca3af;font-size:12px;padding:40px 0">Sin datos de sucursales</p>';
                    @endif
                }
            })();
        </script>
        @endif

        {{-- ── Sucursales ─────────────────────────────────────── --}}
        @if($clientData['branches']->count() > 0)
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Sucursales</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($clientData['branches'] as $branch)
                @php
                    $bPct      = $maxBranchCitas > 0 ? round($branch['citas'] / $maxBranchCitas * 100) : 0;
                    $bPending  = max(0, 100 - $branch['confirmed'] - $branch['cancelled']);
                @endphp
                <div class="bg-white rounded-2xl overflow-hidden border {{ $branch['alert'] ? 'border-red-200' : 'border-gray-100' }} shadow-sm">

                    {{-- Header con color de negocio --}}
                    <div class="px-4 py-3 flex items-center justify-between" style="background-color: {{ $clientColor }}15">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-900 truncate">{{ $branch['branch']->name }}</p>
                            @if($branch['branch']->address)
                                <p class="text-xs text-gray-500 truncate">{{ $branch['branch']->address }}</p>
                            @endif
                        </div>
                        @if($branch['branch']->is_main)
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full shrink-0 ml-2 text-white" style="background-color: {{ $clientColor }}">Principal</span>
                        @elseif($branch['alert'])
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full shrink-0 ml-2 bg-red-100 text-red-600">⚠ Alta cancel.</span>
                        @endif
                    </div>

                    <div class="p-4 space-y-4">

                        {{-- Métricas citas + ingresos --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Citas</p>
                                <p class="text-2xl font-extrabold text-gray-900">{{ $branch['citas'] }}</p>
                                {{-- Barra relativa al negocio --}}
                                <div class="mt-1.5 bg-gray-100 rounded-full h-1">
                                    <div class="h-1 rounded-full transition-all" style="width: {{ $bPct }}%; background-color: {{ $clientColor }}"></div>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-400 mb-0.5">Ingresos</p>
                                <p class="text-xl font-bold text-gray-900">${{ number_format($branch['ingresos'], 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-400 mt-1">👤 {{ $branch['staffCount'] }} empl.</p>
                            </div>
                        </div>

                        {{-- Barra apilada: confirmadas / pendientes / canceladas --}}
                        <div>
                            <div class="flex rounded-full overflow-hidden h-2.5 mb-2">
                                @if($branch['confirmed'] > 0)
                                    <div class="bg-emerald-500 h-full transition-all" style="width: {{ $branch['confirmed'] }}%"></div>
                                @endif
                                @if($bPending > 0)
                                    <div class="bg-indigo-300 h-full transition-all" style="width: {{ $bPending }}%"></div>
                                @endif
                                @if($branch['cancelled'] > 0)
                                    <div class="{{ $branch['alert'] ? 'bg-red-500' : 'bg-gray-300' }} h-full transition-all" style="width: {{ $branch['cancelled'] }}%"></div>
                                @endif
                            </div>
                            <div class="flex items-center gap-3 text-xs">
                                <span class="flex items-center gap-1 text-emerald-600 font-semibold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span>
                                    {{ $branch['confirmed'] }}% conf.
                                </span>
                                <span class="flex items-center gap-1 text-gray-400">
                                    <span class="w-2 h-2 rounded-full bg-indigo-300 inline-block"></span>
                                    {{ $bPending }}% pend.
                                </span>
                                <span class="flex items-center gap-1 font-semibold {{ $branch['alert'] ? 'text-red-500' : 'text-gray-400' }}">
                                    <span class="w-2 h-2 rounded-full {{ $branch['alert'] ? 'bg-red-500' : 'bg-gray-300' }} inline-block"></span>
                                    {{ $branch['cancelled'] }}% canc.
                                </span>
                            </div>
                        </div>

                        {{-- Servicio top --}}
                        @if($branch['topService'])
                            <div class="flex items-center gap-1.5 text-xs text-gray-500 bg-gray-50 rounded-xl px-3 py-2">
                                <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                                <span class="truncate">Top: <span class="font-medium text-gray-700">{{ $branch['topService'] }}</span></span>
                            </div>
                        @endif

                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ── Empleados ──────────────────────────────────────── --}}
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">
                Empleados — {{ $branchId ? ($selectedBranch?->name ?? '') : 'Todas las sucursales' }}
            </p>
            @if($clientData['employees']->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-200 py-10 text-center">
                    <p class="text-sm text-gray-400">Sin empleados con citas en este período</p>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-50">
                    @foreach($clientData['employees'] as $i => $row)
                    @php
                        $barPct   = $maxEmpCitas > 0 ? round($row['citas'] / $maxEmpCitas * 100) : 0;
                        $empColor = $row['staff']->color ?? '#6366f1';
                    @endphp
                    <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50/60 transition-colors">
                        {{-- Posición --}}
                        <span class="text-xs font-bold text-gray-300 w-4 shrink-0 text-center">{{ $i + 1 }}</span>

                        {{-- Avatar --}}
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold shrink-0"
                             style="background-color: {{ $empColor }}">
                            {{ strtoupper(mb_substr($row['staff']->name, 0, 1)) }}
                        </div>

                        {{-- Nombre + barra + sucursal --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-semibold text-gray-800 truncate">{{ $row['staff']->name }}</span>
                                <div class="flex items-center gap-3 shrink-0 ml-3">
                                    <span class="text-sm font-bold text-gray-900">{{ $row['citas'] }} <span class="text-xs font-normal text-gray-400">citas</span></span>
                                    <span class="text-sm font-bold text-gray-900 hidden sm:block">${{ number_format($row['ingresos'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full transition-all" style="width: {{ $barPct }}%; background-color: {{ $empColor }}"></div>
                                </div>
                                @if($row['staff']->branch)
                                    <span class="text-xs text-gray-400 shrink-0 hidden sm:block">{{ $row['staff']->branch->name }}</span>
                                @endif
                            </div>
                            @if($row['topService'])
                                <p class="text-xs text-gray-400 mt-0.5 truncate">✂️ {{ $row['topService'] }}</p>
                            @endif
                        </div>

                        {{-- Badges --}}
                        <div class="flex items-center gap-1.5 shrink-0 hidden md:flex">
                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">{{ $row['confirmed'] }}%</span>
                            @if($row['cancelled'] > 10)
                                <span class="text-xs font-semibold text-red-500 bg-red-50 px-2 py-0.5 rounded-full">{{ $row['cancelled'] }}%</span>
                            @endif
                        </div>

                        {{-- Acción --}}
                        <button wire:click="$set('staffId', {{ $row['staff']->id }})"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-lg px-2.5 py-1.5 transition-colors shrink-0">
                            Ver
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

    {{-- ══════════════════════════════════════════════════════════ --}}
    {{-- VISTA: TABLA DE TODOS LOS NEGOCIOS                        --}}
    {{-- ══════════════════════════════════════════════════════════ --}}
    @else

        @if(isset($rows) && $rows->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
                <p class="text-sm font-semibold text-gray-500">Sin datos en este período</p>
            </div>
        @elseif(isset($rows))

            {{-- Gráficos comparativos --}}
            @php
                $chartNames    = $rows->map(fn($r) => $r['client']->name)->values()->toArray();
                $chartColors   = $rows->map(fn($r) => $r['client']->color ?? '#6366f1')->values()->toArray();
                $chartCitas    = $rows->pluck('citas')->values()->toArray();
                $chartIngresos = $rows->map(fn($r) => round($r['ingresos']))->values()->toArray();
                $allChartKey   = 'all-'.$period;
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl border border-gray-200 p-4">
                    <p class="text-sm font-bold text-gray-800 mb-1">Citas por negocio</p>
                    <p class="text-xs text-gray-400 mb-3">Total del período</p>
                    <div id="chart-citas-{{ $allChartKey }}"></div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-200 p-4">
                    <p class="text-sm font-bold text-gray-800 mb-1">Ingresos por negocio</p>
                    <p class="text-xs text-gray-400 mb-3">Total del período</p>
                    <div id="chart-ingresos-{{ $allChartKey }}"></div>
                </div>
            </div>
            <script>
                (function() {
                    var elCitas    = document.getElementById('chart-citas-{{ $allChartKey }}');
                    var elIngresos = document.getElementById('chart-ingresos-{{ $allChartKey }}');
                    if (!elCitas || !window.ApexCharts) return;

                    var names    = {!! json_encode($chartNames) !!};
                    var colors   = {!! json_encode($chartColors) !!};
                    var citas    = {!! json_encode($chartCitas) !!};
                    var ingresos = {!! json_encode($chartIngresos) !!};

                    var commonBar = {
                        chart: { type: 'bar', height: 240, toolbar: { show: false }, fontFamily: 'inherit' },
                        plotOptions: { bar: { borderRadius: 6, columnWidth: '55%', distributed: true } },
                        colors: colors,
                        legend: { show: false },
                        xaxis: { categories: names, labels: { style: { fontSize: '11px' }, rotate: -30 } },
                        grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
                        dataLabels: { enabled: false }
                    };

                    new ApexCharts(elCitas, Object.assign({}, commonBar, {
                        series: [{ name: 'Citas', data: citas }],
                        yaxis: { labels: { style: { fontSize: '11px' } } },
                        tooltip: { y: { formatter: function(v) { return v + ' citas'; } } }
                    })).render();

                    new ApexCharts(elIngresos, Object.assign({}, commonBar, {
                        series: [{ name: 'Ingresos', data: ingresos }],
                        yaxis: { labels: { formatter: function(v) { return '$' + v.toLocaleString(); }, style: { fontSize: '11px' } } },
                        tooltip: { y: { formatter: function(v) { return '$' + v.toLocaleString(); } } }
                    })).render();
                })();
            </script>

            {{-- Tabla --}}
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50/60">
                                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Negocio</th>
                                <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Citas</th>
                                <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider hidden sm:table-cell">Confirmadas</th>
                                <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider hidden sm:table-cell">Canceladas</th>
                                <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Ingresos</th>
                                <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider hidden md:table-cell">Cobro pend.</th>
                                <th class="px-3 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($rows as $row)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $row['client']->color ?? '#6366f1' }}"></div>
                                            <span class="font-medium text-gray-800">{{ $row['client']->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-right font-semibold text-gray-900">
                                        {{ $row['citas'] }}
                                        @if($row['citasDiff'] !== null)
                                            <span class="text-xs ml-1 {{ $row['citasDiff'] >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                                                {{ $row['citasDiff'] >= 0 ? '↑' : '↓' }}{{ abs($row['citasDiff']) }}%
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-right font-semibold text-emerald-600 hidden sm:table-cell">{{ $row['confirmed'] }}%</td>
                                    <td class="px-3 py-3 text-right font-semibold hidden sm:table-cell {{ $row['cancelled'] > 10 ? 'text-red-500' : 'text-gray-600' }}">{{ $row['cancelled'] }}%</td>
                                    <td class="px-3 py-3 text-right font-bold text-gray-900">${{ number_format($row['ingresos'], 0, ',', '.') }}</td>
                                    <td class="px-3 py-3 text-right font-medium hidden md:table-cell {{ $row['pendientes'] > 0 ? 'text-amber-500' : 'text-gray-400' }}">${{ number_format($row['pendientes'], 0, ',', '.') }}</td>
                                    <td class="px-3 py-3 text-right">
                                        <button wire:click="$set('clientId', {{ $row['client']->id }})"
                                            class="inline-flex items-center gap-1 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg px-3 py-1.5 transition-colors whitespace-nowrap">
                                            Ver detalles
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-gray-200 bg-gray-50/80">
                                <td class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Total</td>
                                <td class="px-3 py-3 text-right font-bold text-gray-900">{{ $totals['citas'] }}</td>
                                <td colspan="2" class="hidden sm:table-cell"></td>
                                <td class="px-3 py-3 text-right font-bold text-gray-900">${{ number_format($totals['ingresos'], 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right font-bold text-amber-500 hidden md:table-cell">${{ number_format($totals['pendientes'], 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endif

    @endif

</div>
