<div class="p-4 sm:p-6 space-y-5 overflow-auto h-full">

    {{-- ── Header ──────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('reports.dashboard') }}" wire:navigate
               class="w-8 h-8 rounded-xl border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg font-bold text-gray-900">Cobros</h1>
                <p class="text-xs text-gray-400 mt-0.5">Pagos registrados por cita</p>
            </div>
        </div>
    </div>

    {{-- ── Filters ─────────────────────────────────────────── --}}

    {{-- Desktop: todo en una fila con summary a la derecha (original) --}}
    <div class="hidden md:flex flex-wrap items-end gap-4">

        {{-- Mode toggle --}}
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">Ver por</label>
            <div class="flex rounded-xl border border-gray-300 overflow-hidden text-sm">
                <button wire:click="$set('filterMode', 'day')"
                    class="px-4 py-2 transition font-medium
                        {{ $filterMode === 'day' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                    Día
                </button>
                <button wire:click="$set('filterMode', 'month')"
                    class="px-4 py-2 transition font-medium border-l border-gray-300
                        {{ $filterMode === 'month' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                    Mes
                </button>
            </div>
        </div>

        {{-- Date / Month picker --}}
        @if($filterMode === 'day')
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">Día</label>
            <input type="date" wire:model.live="filterDate"
                class="border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>
        @else
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">Mes</label>
            <input type="month" wire:model.live="filterMonth"
                class="border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>
        @endif

        {{-- Business filter --}}
        <div class="min-w-48">
            <label class="block text-xs font-semibold text-gray-500 mb-1.5">Negocio</label>
            <div class="relative">
                <select wire:model.live="filterClientId"
                    class="w-full appearance-none border border-gray-300 rounded-xl px-3 py-2 pr-8
                           text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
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

        {{-- Summary chips (ml-auto, pegados a la derecha) --}}
        <div class="flex items-center gap-3 ml-auto">
            <div class="text-right">
                <p class="text-xs text-gray-400 capitalize">{{ $periodLabel }}</p>
                <p class="text-xl font-bold text-gray-900">${{ number_format($grandTotal, 0, ',', '.') }}</p>
            </div>
            <div class="w-px h-10 bg-gray-200"></div>
            <div class="text-right">
                <p class="text-xs text-gray-400">Citas pagadas</p>
                <p class="text-xl font-bold text-gray-900">{{ $grandCount }}</p>
            </div>
        </div>
    </div>

    {{-- Mobile: filtros apilados + summary como card --}}
    <div class="md:hidden space-y-3">
        <div class="flex flex-wrap items-end gap-3">
            {{-- Mode toggle --}}
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Ver por</label>
                <div class="flex rounded-xl border border-gray-300 overflow-hidden text-sm">
                    <button wire:click="$set('filterMode', 'day')"
                        class="px-4 py-2 transition font-medium
                            {{ $filterMode === 'day' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        Día
                    </button>
                    <button wire:click="$set('filterMode', 'month')"
                        class="px-4 py-2 transition font-medium border-l border-gray-300
                            {{ $filterMode === 'month' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                        Mes
                    </button>
                </div>
            </div>
            {{-- Date picker --}}
            @if($filterMode === 'day')
            <div class="flex-1 min-w-[130px]">
                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Día</label>
                <input type="date" wire:model.live="filterDate"
                    class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            @else
            <div class="flex-1 min-w-[130px]">
                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Mes</label>
                <input type="month" wire:model.live="filterMonth"
                    class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-700
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            @endif
            {{-- Negocio --}}
            <div class="w-full">
                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Negocio</label>
                <div class="relative">
                    <select wire:model.live="filterClientId"
                        class="w-full appearance-none border border-gray-300 rounded-xl px-3 py-2 pr-8
                               text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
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
        </div>
        {{-- Summary card --}}
        <div class="flex items-center gap-4 bg-white border border-gray-200 rounded-xl px-4 py-3">
            <div>
                <p class="text-xs text-gray-400 capitalize">{{ $periodLabel }}</p>
                <p class="text-lg font-bold text-gray-900">${{ number_format($grandTotal, 0, ',', '.') }}</p>
            </div>
            <div class="w-px h-8 bg-gray-200"></div>
            <div>
                <p class="text-xs text-gray-400">Citas pagadas</p>
                <p class="text-lg font-bold text-gray-900">{{ $grandCount }}</p>
            </div>
        </div>
    </div>

    {{-- ── Empty state ─────────────────────────────────────── --}}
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

    {{-- ── Per-client groups ───────────────────────────────── --}}
    @foreach($byClient as $group)
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">

        {{-- Client header --}}
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 bg-gray-50/60">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                    <span class="text-blue-700 text-xs font-bold">
                        {{ strtoupper(mb_substr($group['client']->name, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800">{{ $group['client']->name }}</p>
                    <p class="text-xs text-gray-400">{{ $group['count'] }} {{ $group['count'] === 1 ? 'cita cobrada' : 'citas cobradas' }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">Total del período</p>
                <p class="text-lg font-bold text-gray-900">${{ number_format($group['total'], 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Mobile: cards --}}
        <div class="md:hidden divide-y divide-gray-100">
            @foreach($group['rows'] as $row)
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
                        {{ $row['appt']->scheduled_at->format('d/m/Y') }}
                        <span class="ml-1">{{ $row['appt']->scheduled_at->format('H:i') }}</span>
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
            <div class="px-4 py-3 bg-gray-50 flex justify-between items-center">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wide">Total cobrado</span>
                <span class="text-sm font-bold text-gray-900">${{ number_format($group['total'], 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Desktop: table --}}
        <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left px-5 py-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Fecha</th>
                    <th class="text-left px-3 py-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Cliente</th>
                    <th class="text-left px-3 py-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Servicio</th>
                    @if($group['hasStaff'])
                    <th class="text-left px-3 py-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Empleado</th>
                    @endif
                    <th class="text-left px-3 py-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Estado</th>
                    <th class="text-right px-5 py-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Cobrado</th>
                    <th class="text-right px-5 py-2.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Acumulado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($group['rows'] as $row)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-5 py-3 text-sm text-gray-700 tabular-nums whitespace-nowrap">
                        {{ $row['appt']->scheduled_at->format('d/m/Y') }}
                        <span class="text-gray-400 text-xs ml-1">{{ $row['appt']->scheduled_at->format('H:i') }}</span>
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
                            <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Pagado
                            </span>
                        @elseif($row['status'] === 'partial')
                            <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-orange-50 text-orange-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-orange-400"></span>Abono
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-sm font-bold text-gray-900 text-right tabular-nums">
                        ${{ number_format($row['paid'], 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3 text-sm text-blue-600 font-semibold text-right tabular-nums">
                        ${{ number_format($row['cumulative'], 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-gray-200 bg-gray-50/80">
                    <td colspan="{{ $group['hasStaff'] ? 5 : 4 }}" class="px-5 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Total cobrado — {{ $group['client']->name }}
                    </td>
                    <td class="px-5 py-3 text-base font-bold text-gray-900 text-right tabular-nums">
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
