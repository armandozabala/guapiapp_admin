<div class="p-4 sm:p-6 space-y-5 overflow-auto h-full">

    {{-- ── Header / Breadcrumb ─────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-1.5 text-sm">
            <a href="{{ route('reports.dashboard') }}" wire:navigate class="text-indigo-600 hover:text-indigo-800 font-medium">Reportes</a>
            <span class="text-gray-400">›</span>
            <span class="text-gray-700 font-semibold">Servicios</span>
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

    {{-- ── Filtros ─────────────────────────────────────────────── --}}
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

            <div class="w-full sm:w-auto sm:ml-auto sm:self-end">
                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Ordenar por</label>
                <div class="flex rounded-xl border border-gray-300 overflow-hidden text-sm">
                    <button wire:click="$set('sortBy', 'citas')"
                        class="flex-1 sm:flex-initial px-4 py-2 transition-colors {{ $sortBy === 'citas' ? 'bg-indigo-600 text-white font-semibold' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        Citas
                    </button>
                    <button wire:click="$set('sortBy', 'ingresos')"
                        class="flex-1 sm:flex-initial px-4 py-2 border-l border-gray-300 transition-colors {{ $sortBy === 'ingresos' ? 'bg-indigo-600 text-white font-semibold' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        Ingresos
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if($services->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
            <p class="text-sm font-semibold text-gray-500">Sin datos de servicios en este período</p>
            <p class="text-xs text-gray-400 mt-1">Selecciona otro período o revisa los filtros</p>
        </div>
    @else

    {{-- ── Alta y Baja demanda ──────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- Alta demanda --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-4">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-2 h-5 bg-emerald-500 rounded-full"></div>
                <p class="text-sm font-bold text-gray-800">Alta demanda</p>
                <span class="text-xs text-gray-400 ml-1">Top 3 del período</span>
            </div>
            @forelse($alta as $item)
                <div class="mb-4">
                    <div class="flex items-start justify-between mb-1.5 gap-2">
                        <span class="text-sm font-medium text-gray-800 leading-tight">{{ $item['service']->name }}</span>
                        <div class="text-right shrink-0">
                            <span class="text-sm font-bold text-gray-900">{{ $item['citas'] }} citas</span>
                            @if($item['diff'] !== null)
                                <span class="ml-1 text-xs font-semibold {{ $item['diff'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                    {{ $item['diff'] >= 0 ? '↑' : '↓' }}{{ abs($item['diff']) }}%
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="bg-gray-100 rounded-full h-2.5">
                        <div class="bg-emerald-500 h-2.5 rounded-full transition-all"
                             style="width: {{ $maxCitas > 0 ? round(($item['citas'] / $maxCitas) * 100) : 0 }}%"></div>
                    </div>
                    <div class="flex items-center justify-between mt-1">
                        <span class="text-xs text-gray-400">{{ $item['staffNames'] ?: '—' }}</span>
                        <span class="text-xs text-gray-500">${{ number_format($item['ingresos'], 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-gray-400">Sin datos</p>
            @endforelse
        </div>

        {{-- Baja demanda --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-4">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-2 h-5 bg-red-400 rounded-full"></div>
                <p class="text-sm font-bold text-gray-800">Baja demanda</p>
                <span class="text-xs text-gray-400 ml-1">Menos reservados</span>
            </div>
            @forelse($baja as $item)
                <div class="mb-4">
                    <div class="flex items-start justify-between mb-1.5 gap-2">
                        <span class="text-sm font-medium text-gray-800 leading-tight">{{ $item['service']->name }}</span>
                        <div class="text-right shrink-0">
                            <span class="text-sm font-bold text-gray-900">{{ $item['citas'] }} citas</span>
                            @if($item['diff'] !== null)
                                <span class="ml-1 text-xs font-semibold {{ $item['diff'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                    {{ $item['diff'] >= 0 ? '↑' : '↓' }}{{ abs($item['diff']) }}%
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="bg-gray-100 rounded-full h-2.5">
                        <div class="bg-red-400 h-2.5 rounded-full transition-all"
                             style="width: {{ $maxCitas > 0 ? round(($item['citas'] / $maxCitas) * 100) : 0 }}%"></div>
                    </div>
                    <div class="flex items-center justify-between mt-1">
                        <span class="text-xs text-gray-400">{{ $item['staffNames'] ?: '—' }}</span>
                        <span class="text-xs text-gray-500">${{ number_format($item['ingresos'], 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-gray-400">Sin datos</p>
            @endforelse
        </div>

    </div>

    {{-- ── Tabla completa de servicios ────────────────────────── --}}
    <div>
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Todos los servicios</p>
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/60">
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Servicio</th>
                            <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Citas</th>
                            <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Ingresos</th>
                            <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Precio unit.</th>
                            <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Duración</th>
                            <th class="text-left px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Empleados</th>
                            <th class="text-right px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Tendencia</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($services as $item)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-5 py-3 font-medium text-gray-800">{{ $item['service']->name }}</td>
                                <td class="px-3 py-3 text-right font-semibold text-gray-900">{{ $item['citas'] }}</td>
                                <td class="px-3 py-3 text-right font-semibold text-gray-900">${{ number_format($item['ingresos'], 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-gray-600">${{ number_format($item['service']->price ?? 0, 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right text-gray-500">
                                    {{ $item['service']->duration ? $item['service']->duration.' min' : '—' }}
                                </td>
                                <td class="px-3 py-3 text-gray-500 text-sm max-w-[160px] truncate">{{ $item['staffNames'] ?: '—' }}</td>
                                <td class="px-3 py-3 text-right">
                                    @if($item['diff'] !== null)
                                        <span class="inline-flex items-center text-xs font-semibold {{ $item['diff'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                            {{ $item['diff'] >= 0 ? '↑' : '↓' }} {{ abs($item['diff']) }}%
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-300">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ── Análisis de horarios ────────────────────────────────── --}}
    <div>
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Análisis de Horarios</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- Días de la semana --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <p class="text-sm font-bold text-gray-800 mb-4">Citas por día de la semana</p>
                @foreach($horariosDow['data'] as $day)
                    @php
                        $barColor = $day['pct'] >= 80 ? '#10b981' : ($day['pct'] >= 40 ? '#818cf8' : '#f87171');
                    @endphp
                    <div class="flex items-center gap-3 mb-2.5">
                        <span class="text-xs text-gray-500 w-20 shrink-0">{{ $day['label'] }}</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                            <div class="h-2.5 rounded-full transition-all"
                                 style="width: {{ $day['pct'] }}%; background-color: {{ $barColor }}"></div>
                        </div>
                        <span class="text-xs font-semibold text-gray-700 w-8 text-right shrink-0">{{ $day['total'] }}</span>
                    </div>
                @endforeach
                @if($horariosDow['max'] > 0)
                    <p class="text-xs text-gray-400 mt-3">
                        Día más activo: <span class="font-medium text-gray-600">{{ collect($horariosDow['data'])->first()['label'] }}</span>
                    </p>
                @endif
            </div>

            {{-- Franjas horarias --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <p class="text-sm font-bold text-gray-800 mb-4">Citas por franja horaria</p>
                @foreach($horariosFranja['data'] as $franja)
                    @php
                        $barColor = $franja['pct'] >= 80 ? '#10b981' : ($franja['pct'] >= 40 ? '#818cf8' : '#f87171');
                    @endphp
                    <div class="flex items-center gap-3 mb-2.5">
                        <span class="text-xs text-gray-500 w-24 shrink-0">{{ $franja['label'] }}</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-2.5">
                            <div class="h-2.5 rounded-full transition-all"
                                 style="width: {{ $franja['pct'] }}%; background-color: {{ $barColor }}"></div>
                        </div>
                        <span class="text-xs font-semibold text-gray-700 w-8 text-right shrink-0">{{ $franja['total'] }}</span>
                    </div>
                @endforeach
                @if($horariosFranja['max'] > 0)
                    <p class="text-xs text-gray-400 mt-3">
                        Franja más activa: <span class="font-medium text-gray-600">{{ collect($horariosFranja['data'])->first()['label'] }}</span>
                    </p>
                @endif
            </div>

        </div>
    </div>

    {{-- ── Insights automáticos ────────────────────────────────── --}}
    @if(count($insights) > 0)
        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Insights automáticos</p>
            <div class="space-y-2">
                @foreach($insights as $insight)
                    @if($insight['type'] === 'warning')
                        <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                            <div class="shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-amber-800">{{ $insight['title'] }}</p>
                                <p class="text-xs text-amber-700 mt-0.5">{{ $insight['body'] }}</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-4">
                            <div class="shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">{{ $insight['title'] }}</p>
                                <p class="text-xs text-blue-700 mt-0.5">{{ $insight['body'] }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    @endif {{-- end @if $services->isEmpty() --}}

</div>
