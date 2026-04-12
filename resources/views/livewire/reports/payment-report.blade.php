<div class="p-4 sm:p-6 space-y-5 overflow-auto h-full">

    {{-- ── Header / Breadcrumb ─────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-1.5 text-sm">
            <a href="{{ route('reports.dashboard') }}" wire:navigate class="text-indigo-600 hover:text-indigo-800 font-medium">Reportes</a>
            <span class="text-gray-400">›</span>
            <span class="text-gray-700 font-semibold">Cobros</span>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <select wire:model.live="period"
                class="border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="today">Hoy</option>
                <option value="month">Este mes</option>
                <option value="prev_month">Mes anterior</option>
                <option value="3months">Últimos 3 meses</option>
                <option value="year">Este año</option>
                <option value="custom">Fecha específica</option>
            </select>
            @if($period === 'custom')
            <input type="date" wire:model.live="filterDate"
                class="border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-indigo-500 outline-none">
            @endif
        </div>
    </div>

    {{-- ── 3 Summary Cards ─────────────────────────────────────── --}}
    @php
        $pctFinal = $grandTotal > 0 ? round(($totalFinal / $grandTotal) * 100) : 0;
        $pctAbono = 100 - $pctFinal;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        {{-- Card 1: Total cobrado + desglose --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-col gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Total cobrado</p>
                    <p class="text-2xl font-bold text-gray-900 leading-tight">${{ number_format($grandTotal, 0, ',', '.') }}</p>
                </div>
            </div>
            @if($grandTotal > 0)
            <div>
                <div class="flex rounded-full overflow-hidden h-2 mb-2">
                    <div class="bg-emerald-500 transition-all" style="width: {{ $pctFinal }}%"></div>
                    <div class="bg-orange-400 transition-all" style="width: {{ $pctAbono }}%"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-500">
                    <span class="flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="font-semibold text-emerald-600">${{ number_format($totalFinal, 0, ',', '.') }}</span>
                        <span class="text-gray-400">pagado ({{ $pctFinal }}%)</span>
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-orange-400 shrink-0"></span>
                        <span class="font-semibold text-orange-500">${{ number_format($totalAbono, 0, ',', '.') }}</span>
                        <span class="text-gray-400">abono</span>
                    </span>
                </div>
            </div>
            @else
                <p class="text-xs text-gray-400 capitalize">{{ $periodLabel }}</p>
            @endif
        </div>

        {{-- Card 2: Citas cobradas + conteo + promedio --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-col gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Citas cobradas</p>
                    <p class="text-2xl font-bold text-gray-900 leading-tight">{{ $grandCount }}</p>
                </div>
            </div>
            <div class="flex justify-between text-xs border-t border-gray-100 pt-2.5">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="text-gray-700 font-semibold">{{ $countPagados }}</span>
                    <span class="text-gray-400">pagadas</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-orange-400 shrink-0"></span>
                    <span class="text-gray-700 font-semibold">{{ $countAbonos }}</span>
                    <span class="text-gray-400">abonos</span>
                </div>
                <div class="flex items-center gap-1.5 text-gray-400">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="font-semibold text-gray-700">${{ number_format($avgPerAppt, 0, ',', '.') }}</span>
                    <span>prom.</span>
                </div>
            </div>
        </div>

        {{-- Card 3: Top contactos --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-col gap-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Top clientes</p>
            @forelse($topContactos->take(3) as $item)
            <div>
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-5 h-5 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                            <span class="text-indigo-700 text-xs font-bold leading-none">
                                {{ strtoupper(mb_substr($item['contact']->name ?? $item['contact']->phone, 0, 1)) }}
                            </span>
                        </div>
                        <span class="text-xs text-gray-700 truncate font-medium">
                            {{ $item['contact']->name ?? $item['contact']->phone }}
                        </span>
                    </div>
                    <span class="text-xs font-bold text-gray-900 shrink-0 ml-2">
                        ${{ number_format($item['total'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="bg-gray-100 rounded-full h-1">
                    <div class="bg-indigo-400 h-1 rounded-full transition-all"
                         style="width: {{ $maxContacto > 0 ? round(($item['total'] / $maxContacto) * 100) : 0 }}%"></div>
                </div>
            </div>
            @empty
                <p class="text-xs text-gray-400 text-center py-4">Sin datos en este período</p>
            @endforelse
        </div>

    </div>

    {{-- ── Filtros ─────────────────────────────────────────────── --}}
    <div class="bg-gray-50 rounded-2xl border border-gray-200 p-4">
        <div class="flex flex-wrap gap-4 items-end">

            {{-- Negocio --}}
            @if(!auth()->user()->isSuperAdmin() && $clients->count() <= 1)
                {{-- Solo un negocio: no mostrar selector --}}
            @else
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Negocio</label>
                    <div class="relative">
                        <select wire:model.live="clientId"
                            class="appearance-none border border-gray-300 rounded-xl px-3 py-2 pr-8 text-sm text-gray-700
                                   focus:ring-2 focus:ring-indigo-500 outline-none min-w-44">
                            <option value="">Todos los negocios</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            @endif

            {{-- Sucursal (visible cuando hay un negocio seleccionado con sucursales) --}}
            @if($clientId && $branches->count() > 0)
                <div class="flex items-center self-end pb-2.5 text-gray-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Sucursal</label>
                    <div class="relative">
                        <select wire:model.live="branchId"
                            class="appearance-none border border-gray-300 rounded-xl px-3 py-2 pr-8 text-sm text-gray-700
                                   focus:ring-2 focus:ring-indigo-500 outline-none min-w-44">
                            <option value="">Todas las sucursales</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            @endif

            {{-- Estado de pago --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Estado</label>
                <div class="flex rounded-xl border border-gray-300 overflow-hidden text-sm">
                    <button wire:click="$set('filterStatus', '')"
                        class="px-4 py-2 transition-colors font-medium
                            {{ $filterStatus === '' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        Todos
                    </button>
                    <button wire:click="$set('filterStatus', 'paid')"
                        class="px-4 py-2 border-l border-gray-300 transition-colors font-medium
                            {{ $filterStatus === 'paid' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        Pagado
                    </button>
                    <button wire:click="$set('filterStatus', 'partial')"
                        class="px-4 py-2 border-l border-gray-300 transition-colors font-medium
                            {{ $filterStatus === 'partial' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        Abono
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- ── Empty state ─────────────────────────────────────────── --}}
    @if($byClient->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 py-16 text-center">
            <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm font-semibold text-gray-500">Sin cobros registrados</p>
            <p class="text-xs text-gray-400 mt-1">No hay citas con pago en este período</p>
        </div>
    @endif

    {{-- ── Per-client groups ───────────────────────────────────── --}}
    @foreach($byClient as $group)
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">

        {{-- Client header --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-gray-50/60">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center shrink-0">
                    <span class="text-indigo-700 text-sm font-bold">
                        {{ strtoupper(mb_substr($group['client']->name, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800">{{ $group['client']->name }}</p>
                    <p class="text-xs text-gray-400">
                        {{ $group['count'] }} {{ $group['count'] === 1 ? 'cita cobrada' : 'citas cobradas' }}
                    </p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400 mb-0.5">Total del período</p>
                <p class="text-xl font-bold text-emerald-600">${{ number_format($group['total'], 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Mobile: cards --}}
        <div class="md:hidden divide-y divide-gray-100">
            @foreach($group['byBranch'] as $branchGroup)
                @if($group['hasBranches'])
                <div class="px-4 py-2 bg-indigo-50/70 flex items-center justify-between">
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide">
                        {{ $branchGroup['branch']?->name ?? 'Sin sucursal' }}
                    </span>
                    <span class="text-xs text-indigo-400">
                        {{ $branchGroup['count'] }} {{ $branchGroup['count'] === 1 ? 'cita' : 'citas' }}
                    </span>
                </div>
                @endif
                @foreach($branchGroup['rows'] as $row)
                <div class="px-4 py-3 flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-medium text-gray-800 truncate">
                                {{ $row['appt']->contact->name ?? $row['appt']->contact->phone }}
                            </span>
                            @if($row['status'] === 'paid')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Pagado
                                </span>
                            @elseif($row['status'] === 'partial')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-orange-50 text-orange-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-orange-400"></span>Abono
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $row['appt']->scheduled_at->locale('es')->isoFormat('D MMM') }}
                            <span class="ml-1">{{ $row['appt']->scheduled_at->format('g:i A') }}</span>
                            · {{ $row['appt']->service->name }}
                            @if($group['hasStaff'] && $row['appt']->staffMember)
                                · <span class="font-medium text-gray-500">{{ $row['appt']->staffMember->name }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-bold text-gray-900">${{ number_format($row['paid'], 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
                @if($group['hasBranches'])
                <div class="px-4 py-2 bg-gray-50 flex justify-between items-center">
                    <span class="text-xs font-semibold text-gray-400">
                        Subtotal · {{ $branchGroup['branch']?->name ?? 'Sin sucursal' }}
                    </span>
                    <span class="text-sm font-bold text-emerald-600">${{ number_format($branchGroup['total'], 0, ',', '.') }}</span>
                </div>
                @endif
            @endforeach
            <div class="px-4 py-3 bg-gray-50 flex justify-between items-center border-t border-gray-200">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wide">Total cobrado</span>
                <span class="text-sm font-bold text-emerald-600">${{ number_format($group['total'], 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Desktop: table --}}
        <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/60">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Fecha</th>
                    <th class="text-left px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Cliente</th>
                    <th class="text-left px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Servicio</th>
                    @if($group['hasStaff'])
                    <th class="text-left px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Empleado</th>
                    @endif
                    <th class="text-left px-3 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Estado</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Cobrado</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Acumulado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($group['byBranch'] as $branchGroup)
                    {{-- Branch sub-header row --}}
                    @if($group['hasBranches'])
                    <tr class="bg-indigo-50/60 border-t border-indigo-100">
                        <td colspan="{{ $group['hasStaff'] ? 7 : 6 }}" class="px-5 py-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wide flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $branchGroup['branch']?->name ?? 'Sin sucursal' }}
                                </span>
                                <span class="text-xs text-indigo-400 font-medium">
                                    {{ $branchGroup['count'] }} {{ $branchGroup['count'] === 1 ? 'cita' : 'citas' }}
                                </span>
                            </div>
                        </td>
                    </tr>
                    @endif
                    {{-- Data rows for this branch --}}
                    @foreach($branchGroup['rows'] as $row)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3 text-sm text-gray-700 tabular-nums whitespace-nowrap">
                            {{ $row['appt']->scheduled_at->locale('es')->isoFormat('D MMM YYYY') }}
                            <span class="text-gray-400 text-xs ml-1">{{ $row['appt']->scheduled_at->format('g:i A') }}</span>
                        </td>
                        <td class="px-3 py-3 text-sm font-medium text-gray-800 max-w-[120px] truncate">
                            {{ $row['appt']->contact->name ?? $row['appt']->contact->phone }}
                        </td>
                        <td class="px-3 py-3 text-sm text-gray-500 max-w-[140px] truncate">
                            {{ $row['appt']->service->name }}
                        </td>
                        @if($group['hasStaff'])
                        <td class="px-3 py-3">
                            @if($row['appt']->staffMember)
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full shrink-0"
                                          style="background-color: {{ $row['appt']->staffMember->color }}"></span>
                                    <span class="text-sm text-gray-600 truncate max-w-[100px]">
                                        {{ $row['appt']->staffMember->name }}
                                    </span>
                                </div>
                            @else
                                <span class="text-xs text-gray-300">—</span>
                            @endif
                        </td>
                        @endif
                        <td class="px-3 py-3">
                            @if($row['status'] === 'paid')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Pagado
                                </span>
                            @elseif($row['status'] === 'partial')
                                <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-orange-50 text-orange-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-orange-400"></span>Abono
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-sm font-bold text-gray-900 text-right tabular-nums">
                            ${{ number_format($row['paid'], 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3 text-sm text-indigo-600 font-semibold text-right tabular-nums">
                            ${{ number_format($row['cumulative'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                    {{-- Branch subtotal row --}}
                    @if($group['hasBranches'])
                    <tr class="bg-gray-50 border-t border-gray-100">
                        <td colspan="{{ $group['hasStaff'] ? 5 : 4 }}"
                            class="px-5 py-2 text-xs font-semibold text-gray-400">
                            Subtotal — {{ $branchGroup['branch']?->name ?? 'Sin sucursal' }}
                        </td>
                        <td class="px-5 py-2 text-sm font-bold text-emerald-600 text-right tabular-nums">
                            ${{ number_format($branchGroup['total'], 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-gray-200 bg-gray-50/80">
                    <td colspan="{{ $group['hasStaff'] ? 5 : 4 }}"
                        class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Total — {{ $group['client']->name }}
                    </td>
                    <td class="px-5 py-3 text-base font-bold text-emerald-600 text-right tabular-nums">
                        ${{ number_format($group['total'], 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        </div>

    </div>
    @endforeach

</div>
