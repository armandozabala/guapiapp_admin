<div class="p-4 sm:p-6 space-y-5 overflow-auto h-full">

    {{-- ── HEADER ──────────────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-1">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Base de Clientes</h1>
            <p class="text-sm text-gray-500 mt-0.5">Historial de clientes registrados a través de reservas</p>
        </div>
        <button wire:click="exportCsv"
                wire:loading.attr="disabled"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm transition-colors disabled:opacity-50">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            <span wire:loading.remove wire:target="exportCsv">Exportar CSV</span>
            <span wire:loading wire:target="exportCsv">Generando...</span>
        </button>
    </div>

    {{-- ── STATS RÁPIDAS ───────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Total de clientes</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['activos']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Activos (últimos 30 días)</div>
            @if($stats['total'] > 0)
                <div class="text-xs text-blue-600 font-semibold mt-1">{{ round($stats['activos'] / $stats['total'] * 100) }}% del total</div>
            @endif
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['frecuentes']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Clientes frecuentes (5+ citas)</div>
            @if($stats['total'] > 0)
                <div class="text-xs text-green-600 font-semibold mt-1">{{ round($stats['frecuentes'] / $stats['total'] * 100) }}% del total</div>
            @endif
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['inactivos']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">Inactivos (+60 días sin visita)</div>
            @if($stats['inactivos'] > 0)
                <div class="text-xs text-amber-600 font-semibold mt-1">Requieren seguimiento</div>
            @endif
        </div>
    </div>

    {{-- ── BARRA DE FILTROS (una sola fila) ───────────────────────────────── --}}
    <div class="bg-white border border-gray-200 rounded-xl px-4 py-3">
        <div class="flex items-center gap-2 flex-wrap">

            {{-- Búsqueda --}}
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search"
                       type="text"
                       placeholder="Buscar..."
                       class="pl-8 pr-3 py-1.5 text-sm border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none w-40 transition">
            </div>

            <div class="w-px h-5 bg-gray-200 shrink-0"></div>

            {{-- Servicio --}}
            <select wire:model.live="filterService"
                    class="text-sm border rounded-lg py-1.5 pl-2.5 pr-7 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none {{ $filterService ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-gray-300' }}">
                <option value="">Servicio</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                @endforeach
            </select>

            {{-- Profesional --}}
            <select wire:model.live="filterStaff"
                    class="text-sm border rounded-lg py-1.5 pl-2.5 pr-7 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none {{ $filterStaff ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-gray-300' }}">
                <option value="">Profesional</option>
                @foreach($staffMembers as $staff)
                    <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                @endforeach
            </select>

            {{-- Negocio --}}
            <select wire:model.live="filterBranch"
                    class="text-sm border rounded-lg py-1.5 pl-2.5 pr-7 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none {{ $filterBranch ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-gray-300' }}">
                <option value="">Negocio</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                @endforeach
            </select>

            {{-- Estado --}}
            <select wire:model.live="filterStatus"
                    class="text-sm border rounded-lg py-1.5 pl-2.5 pr-7 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none {{ $filterStatus ? 'border-indigo-400 text-indigo-700 bg-indigo-50' : 'border-gray-300' }}">
                <option value="">Estado</option>
                <option value="nuevo">Nuevo</option>
                <option value="regular">Regular</option>
                <option value="frecuente">Frecuente</option>
                <option value="inactivo">Inactivo</option>
            </select>

            <div class="w-px h-5 bg-gray-200 shrink-0"></div>

            {{-- Fechas --}}
            <input wire:model.live="filterDateFrom" type="date"
                   class="text-sm border rounded-lg py-1.5 px-2.5 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none {{ $filterDateFrom ? 'border-indigo-400 bg-indigo-50' : 'border-gray-300' }}">
            <span class="text-xs text-gray-400 shrink-0">—</span>
            <input wire:model.live="filterDateTo" type="date"
                   class="text-sm border rounded-lg py-1.5 px-2.5 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none {{ $filterDateTo ? 'border-indigo-400 bg-indigo-50' : 'border-gray-300' }}">

            {{-- Limpiar + contador --}}
            @if($search || $filterService || $filterStaff || $filterBranch || $filterDateFrom || $filterDateTo || $filterStatus)
                <button wire:click="resetFilters"
                        class="inline-flex items-center gap-1 text-xs text-indigo-600 hover:text-indigo-800 font-medium border border-indigo-200 hover:border-indigo-400 rounded-lg px-2.5 py-1.5 transition shrink-0">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Limpiar
                </button>
            @endif

            <span class="ml-auto text-xs text-gray-400 shrink-0">
                {{ $customers->total() }} {{ $customers->total() === 1 ? 'cliente' : 'clientes' }}
            </span>
        </div>
    </div>

    {{-- ── TABLA ────────────────────────────────────────────────────────── --}}
    <div class="bg-white border border-gray-200 rounded-xl">
        <div class="overflow-x-auto rounded-xl">
            <table class="w-full min-w-[900px] text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox"
                                   wire:model.live="selectAll"
                                   class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                        </th>
                        {{-- Nombre --}}
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortBy('name')"
                                    class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700">
                                Cliente
                                @if($sortBy === 'name')
                                    <svg class="w-3 h-3 {{ $sortDir === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Teléfono</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Servicios</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Profesional</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Negocio</th>
                        {{-- Total reservas --}}
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortBy('total_reservas')"
                                    class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700">
                                Reservas
                                @if($sortBy === 'total_reservas')
                                    <svg class="w-3 h-3 {{ $sortDir === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        {{-- Última visita --}}
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortBy('last_appointment')"
                                    class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700">
                                Última visita
                                @if($sortBy === 'last_appointment')
                                    <svg class="w-3 h-3 {{ $sortDir === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        {{-- Primera visita --}}
                        <th class="px-4 py-3 text-left">
                            <button wire:click="sortBy('primera_visita')"
                                    class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wide hover:text-gray-700">
                                Primera visita
                                @if($sortBy === 'primera_visita')
                                    <svg class="w-3 h-3 {{ $sortDir === 'asc' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                    </svg>
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $contact)
                        @php
                            // Avatar color determinista basado en el id
                            $colors = ['bg-indigo-500','bg-violet-500','bg-pink-500','bg-rose-500','bg-orange-500','bg-amber-500','bg-emerald-500','bg-teal-500','bg-cyan-500','bg-sky-500'];
                            $avatarColor = $colors[$contact->id % count($colors)];
                            $initial = strtoupper(substr($contact->name ?? $contact->phone, 0, 1));

                            // Servicios únicos del contacto
                            $contactServices = $contact->appointments
                                ->pluck('service.name')
                                ->filter()
                                ->unique()
                                ->values();

                            // Profesional más frecuente
                            $topStaff = $contact->appointments
                                ->whereNotNull('staff_member_id')
                                ->groupBy('staff_member_id')
                                ->sortByDesc(fn($g) => $g->count())
                                ->first()
                                ?->first()
                                ?->staffMember
                                ?->name;

                            // Negocio más frecuente
                            $topBranch = $contact->appointments
                                ->whereNotNull('branch_id')
                                ->groupBy('branch_id')
                                ->sortByDesc(fn($g) => $g->count())
                                ->first()
                                ?->first()
                                ?->branch
                                ?->name;

                            // Última visita
                            $lastAppt = $contact->appointments_max_scheduled_at
                                ? \Carbon\Carbon::parse($contact->appointments_max_scheduled_at)
                                : null;
                            $isInactive = $lastAppt && $lastAppt->lt(now()->subDays(60));

                            // Estado
                            $status = $resolveStatus($contact);
                            $statusClasses = match($status) {
                                'Frecuente' => 'bg-green-100 text-green-700',
                                'Regular'   => 'bg-indigo-100 text-indigo-700',
                                'Nuevo'     => 'bg-violet-100 text-violet-700',
                                default     => 'bg-gray-100 text-gray-500',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition-colors {{ in_array($contact->id, $selectedContacts) ? 'bg-indigo-50/60' : '' }}">
                            <td class="px-4 py-3">
                                <input type="checkbox"
                                       wire:click="toggleContact({{ $contact->id }})"
                                       @checked(in_array($contact->id, $selectedContacts))
                                       class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                            </td>
                            {{-- Cliente --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 {{ $avatarColor }} rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">
                                        {{ $initial }}
                                    </div>
                                    <span class="font-medium text-gray-900">
                                        {{ $contact->name ?? '(sin nombre)' }}
                                    </span>
                                </div>
                            </td>
                            {{-- Teléfono --}}
                            <td class="px-4 py-3">
                                <a href="{{ route('inbox') }}?phone={{ urlencode($contact->phone) }}"
                                   class="flex items-center gap-1.5 text-gray-600 hover:text-green-600 transition-colors text-xs">
                                    <svg class="w-3.5 h-3.5 text-green-500 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.558 4.14 1.535 5.878L0 24l6.304-1.511A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.978 0-3.82-.527-5.406-1.443l-.386-.23-4.002.958.99-3.903-.253-.4A9.962 9.962 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                                    </svg>
                                    {{ $contact->phone }}
                                </a>
                            </td>
                            {{-- Email --}}
                            <td class="px-4 py-3 text-xs text-gray-500">
                                {{ $contact->email ?? '—' }}
                            </td>
                            {{-- Servicios --}}
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($contactServices->take(2) as $svcName)
                                        <span class="inline-block px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full text-xs">
                                            {{ $svcName }}
                                        </span>
                                    @endforeach
                                    @if($contactServices->count() > 2)
                                        <span class="inline-block px-2 py-0.5 bg-indigo-100 text-indigo-600 rounded-full text-xs font-medium">
                                            +{{ $contactServices->count() - 2 }}
                                        </span>
                                    @endif
                                    @if($contactServices->isEmpty())
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </div>
                            </td>
                            {{-- Profesional --}}
                            <td class="px-4 py-3 text-xs text-gray-600">
                                {{ $topStaff ?? '—' }}
                            </td>
                            {{-- Negocio --}}
                            <td class="px-4 py-3 text-xs text-gray-600">
                                {{ $topBranch ?? '—' }}
                            </td>
                            {{-- Reservas --}}
                            <td class="px-4 py-3">
                                <span class="font-semibold {{ $contact->appointments_count > 0 ? 'text-indigo-600' : 'text-gray-400' }}">
                                    {{ $contact->appointments_count }}
                                </span>
                            </td>
                            {{-- Última visita --}}
                            <td class="px-4 py-3 text-xs {{ $isInactive ? 'text-red-500' : 'text-gray-600' }}">
                                {{ $lastAppt ? $lastAppt->diffForHumans() : '—' }}
                            </td>
                            {{-- Primera visita --}}
                            <td class="px-4 py-3 text-xs text-gray-400">
                                @if($contact->appointments_min_scheduled_at)
                                    {{ \Carbon\Carbon::parse($contact->appointments_min_scheduled_at)->format('M Y') }}
                                @else
                                    —
                                @endif
                            </td>
                            {{-- Estado --}}
                            <td class="px-4 py-3">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="px-4 py-16 text-center">
                                <div class="flex flex-col items-center gap-2 text-gray-400">
                                    <svg class="w-10 h-10 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <p class="text-sm font-medium">No se encontraron clientes</p>
                                    @if($search || $filterService || $filterStaff || $filterBranch || $filterDateFrom || $filterDateTo || $filterStatus)
                                        <p class="text-xs">Probá ajustando los filtros</p>
                                    @else
                                        <p class="text-xs">Los clientes aparecerán aquí cuando se registren reservas</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginación --}}
        <div class="px-4 py-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">

            {{-- Izquierda: info + selector por página --}}
            <div class="flex items-center gap-3">
                <p class="text-xs text-gray-500">
                    @if($customers->total() > 0)
                        Mostrando {{ $customers->firstItem() }}–{{ $customers->lastItem() }} de {{ number_format($customers->total()) }} clientes
                    @else
                        Sin resultados
                    @endif
                </p>
                <div class="flex items-center gap-1.5">
                    <span class="text-xs text-gray-400">Ver</span>
                    <select wire:model.live="perPage"
                            class="text-xs border border-gray-200 rounded-lg py-1 pl-2 pr-6 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                    </select>
                    <span class="text-xs text-gray-400">por página</span>
                </div>
            </div>

            @if($customers->hasPages())
                <div class="flex items-center gap-1">
                    {{-- Anterior --}}
                    @if($customers->onFirstPage())
                        <span class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">
                            ‹ Anterior
                        </span>
                    @else
                        <button wire:click="previousPage" wire:loading.attr="disabled"
                                class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:text-indigo-600 transition">
                            ‹ Anterior
                        </button>
                    @endif

                    {{-- Páginas --}}
                    @foreach($customers->getUrlRange(max(1, $customers->currentPage() - 2), min($customers->lastPage(), $customers->currentPage() + 2)) as $page => $url)
                        @if($page == $customers->currentPage())
                            <span class="inline-flex items-center justify-center w-8 h-7 text-xs font-semibold text-white bg-indigo-600 border border-indigo-600 rounded-lg">
                                {{ $page }}
                            </span>
                        @else
                            <button wire:click="gotoPage({{ $page }})" wire:loading.attr="disabled"
                                    class="inline-flex items-center justify-center w-8 h-7 text-xs font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:text-indigo-600 transition">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach

                    {{-- Siguiente --}}
                    @if($customers->hasMorePages())
                        <button wire:click="nextPage" wire:loading.attr="disabled"
                                class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:text-indigo-600 transition">
                            Siguiente ›
                        </button>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">
                            Siguiente ›
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- ── MODAL ENVÍO MASIVO ───────────────────────────────────────────────── --}}
    @if($showBulkModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/50" wire:click="closeBulkModal"></div>

            {{-- Dialog --}}
            <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">

                {{-- Header --}}
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 shrink-0">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Envío masivo por WhatsApp</h2>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ count($selectedContacts) }} {{ count($selectedContacts) === 1 ? 'destinatario' : 'destinatarios' }} seleccionados
                        </p>
                    </div>
                    <button wire:click="closeBulkModal"
                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:text-gray-600 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Indicador de pasos (solo en paso 1 y 2) --}}
                @if($bulkStep < 3)
                    <div class="flex items-center px-5 py-3 bg-gray-50 border-b border-gray-100 shrink-0">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold
                                {{ $bulkStep === 1 ? 'bg-indigo-600 text-white' : 'bg-green-100 text-green-600' }}">
                                {{ $bulkStep > 1 ? '✓' : '1' }}
                            </div>
                            <span class="text-xs font-medium {{ $bulkStep === 1 ? 'text-indigo-600' : 'text-green-600' }}">
                                Redactar mensaje
                            </span>
                        </div>
                        <div class="flex-1 h-px bg-gray-200 mx-3"></div>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold
                                {{ $bulkStep === 2 ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-400' }}">
                                2
                            </div>
                            <span class="text-xs font-medium {{ $bulkStep === 2 ? 'text-indigo-600' : 'text-gray-400' }}">
                                Confirmar envío
                            </span>
                        </div>
                    </div>
                @endif

                {{-- Cuerpo scrolleable --}}
                <div class="overflow-y-auto flex-1 px-5 py-4">

                    {{-- ── PASO 1: Redactar ── --}}
                    @if($bulkStep === 1)
                        @php
                            $metaTemplates = array_filter($bulkTemplates, fn($t) => !empty($t['meta_template']));
                            $freeTemplates = array_filter($bulkTemplates, fn($t) =>  empty($t['meta_template']));
                        @endphp

                        {{-- Templates Meta oficiales --}}
                        <div class="mb-4">
                            <div class="flex items-center gap-2 mb-2.5">
                                <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold"
                                     style="background:#1877F2; color:#fff; letter-spacing:0.01em;">
                                    <svg style="width:12px;height:12px;fill:white;flex-shrink:0" viewBox="0 0 24 24">
                                        <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm.75 13.5h-1.5v-5.25h1.5V15.5zm0-6.75h-1.5V7.25h1.5v1.5z"/>
                                    </svg>
                                    Templates oficiales Meta
                                </div>
                                <span class="text-[10px] text-gray-400">Funcionan con contactos nuevos</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach($metaTemplates as $key => $tpl)
                                    @php $isSelected = $selectedTemplate === $key; @endphp
                                    <button wire:click="selectTemplate('{{ $key }}')"
                                            class="relative text-left rounded-xl p-3 border-2 transition-all"
                                            style="{{ $isSelected
                                                ? 'border-color:#1877F2; background:#eff6ff; box-shadow:0 0 0 3px rgba(24,119,242,0.15);'
                                                : 'border-color:#bfdbfe; background:white;' }}">
                                        {{-- Badge Meta azul --}}
                                        <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full mb-2"
                                             style="background:#1877F2;">
                                            <svg style="width:9px;height:9px;fill:white;flex-shrink:0" viewBox="0 0 24 24">
                                                <path d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span style="font-size:9px; font-weight:800; color:white; line-height:1; letter-spacing:0.02em;">META</span>
                                        </div>
                                        {{-- Checkmark cuando seleccionado --}}
                                        @if($isSelected)
                                            <div class="absolute top-2 right-2 w-4 h-4 rounded-full flex items-center justify-center" style="background:#1877F2;">
                                                <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="text-base leading-none mb-1.5">{{ $tpl['emoji'] }}</div>
                                        <div class="text-xs font-bold text-gray-800 leading-tight">{{ $tpl['title'] }}</div>
                                        <div class="text-[10px] text-gray-400 mt-0.5 leading-tight">{{ $tpl['desc'] }}</div>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Divider --}}
                        <div class="flex items-center gap-2 mb-3">
                            <div class="flex-1 h-px bg-gray-100"></div>
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Mensajes de texto</span>
                            <div class="flex-1 h-px bg-gray-100"></div>
                        </div>

                        {{-- Templates texto libre --}}
                        <div class="grid grid-cols-2 gap-2 mb-4">
                            @foreach($freeTemplates as $key => $tpl)
                                @php $isSelected = $selectedTemplate === $key; @endphp
                                <button wire:click="selectTemplate('{{ $key }}')"
                                        class="relative text-left border-2 rounded-xl p-3 transition-all
                                            {{ $isSelected
                                                ? 'border-indigo-500 bg-indigo-50 shadow-sm'
                                                : 'border-gray-100 bg-gray-50 hover:border-indigo-200 hover:bg-white' }}">
                                    @if($isSelected)
                                        <div class="absolute top-2 right-2 w-4 h-4 rounded-full bg-indigo-500 flex items-center justify-center">
                                            <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="text-base leading-none mb-1.5">{{ $tpl['emoji'] }}</div>
                                    <div class="text-xs font-bold text-gray-800 leading-tight">{{ $tpl['title'] }}</div>
                                    <div class="text-[10px] text-gray-400 mt-0.5 leading-tight">{{ $tpl['desc'] }}</div>
                                </button>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between mb-1.5">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Mensaje</p>
                            <span class="text-xs text-gray-400">{{ strlen($bulkMessage) }} / 4096</span>
                        </div>
                        <textarea wire:model.live.debounce.300ms="bulkMessage"
                                  rows="4"
                                  placeholder="Escribí o editá el mensaje aquí..."
                                  class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm text-gray-800 resize-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"></textarea>
                        @error('bulkMessage')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    @endif

                    {{-- ── PASO 2: Confirmar ── --}}
                    @if($bulkStep === 2)
                        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-3.5 mb-4">
                            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wide mb-1.5">Mensaje a enviar</p>
                            <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-wrap">{{ $bulkMessage }}</p>
                        </div>

                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">
                            Destinatarios ({{ count($selectedContacts) }})
                        </p>
                        <div class="border border-gray-200 rounded-xl overflow-y-auto mb-4 max-h-44">
                            @foreach($selectedContactsData as $sc)
                                <div class="flex items-center gap-2.5 px-3 py-2 border-b border-gray-100 last:border-b-0">
                                    @php
                                        $colors = ['bg-indigo-500','bg-violet-500','bg-pink-500','bg-rose-500','bg-orange-500','bg-amber-500','bg-emerald-500','bg-teal-500','bg-cyan-500','bg-sky-500'];
                                        $sc_color = $colors[$sc->id % count($colors)];
                                    @endphp
                                    <div class="w-6 h-6 {{ $sc_color }} rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">
                                        {{ strtoupper(substr($sc->name ?? $sc->phone, 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-gray-800 font-medium flex-1 truncate">{{ $sc->name ?? '(sin nombre)' }}</span>
                                    <span class="text-xs text-gray-400">{{ $sc->phone }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                            <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-2.694-.833-3.464 0L3.35 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            Los mensajes se enviarán inmediatamente por WhatsApp. Esta acción no se puede deshacer.
                        </div>
                    @endif

                    {{-- ── PASO 3: Resultado ── --}}
                    @if($bulkStep === 3)
                        <div class="flex flex-col items-center text-center py-6 gap-3">
                            @if(count($sendErrors) === 0)
                                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <p class="text-base font-bold text-gray-900">¡Mensajes enviados!</p>
                                <p class="text-sm text-gray-500">
                                    Se enviaron {{ $sendingTotal }} mensaje{{ $sendingTotal !== 1 ? 's' : '' }} correctamente.
                                </p>
                            @else
                                <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center">
                                    <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-2.694-.833-3.464 0L3.35 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                </div>
                                <p class="text-base font-bold text-gray-900">Envío completado con errores</p>
                                <p class="text-sm text-gray-500">
                                    Se enviaron {{ $sendingTotal - count($sendErrors) }} de {{ $sendingTotal }} mensajes.
                                </p>
                                <div class="w-full text-left mt-2">
                                    <p class="text-xs font-semibold text-red-600 mb-1.5">No se pudo enviar a:</p>
                                    <ul class="text-xs text-gray-600 space-y-0.5">
                                        @foreach($sendErrors as $errName)
                                            <li class="flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 bg-red-400 rounded-full shrink-0"></span>
                                                {{ $errName }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif

                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-between px-5 py-3.5 border-t border-gray-100 shrink-0">
                    @if($bulkStep === 1)
                        <button wire:click="closeBulkModal"
                                class="text-sm text-gray-500 hover:text-gray-700 font-medium border border-gray-200 rounded-lg px-4 py-2 hover:bg-gray-50 transition">
                            Cancelar
                        </button>
                        <button wire:click="nextStep"
                                @disabled(strlen($bulkMessage) === 0)
                                class="flex items-center gap-1.5 text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2 transition disabled:opacity-40 disabled:cursor-not-allowed">
                            Siguiente
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    @elseif($bulkStep === 2)
                        <button wire:click="prevStep"
                                class="flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 font-medium border border-gray-200 rounded-lg px-4 py-2 hover:bg-gray-50 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Volver a editar
                        </button>
                        <button wire:click="sendBulk"
                                wire:loading.attr="disabled"
                                class="flex items-center gap-2 text-sm font-semibold bg-green-600 hover:bg-green-700 text-white rounded-xl px-5 py-2 transition disabled:opacity-60">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" wire:loading.remove wire:target="sendBulk">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.558 4.14 1.535 5.878L0 24l6.304-1.511A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.978 0-3.82-.527-5.406-1.443l-.386-.23-4.002.958.99-3.903-.253-.4A9.962 9.962 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                            </svg>
                            <span wire:loading.remove wire:target="sendBulk">
                                Confirmar y enviar {{ count($selectedContacts) }} {{ count($selectedContacts) === 1 ? 'mensaje' : 'mensajes' }}
                            </span>
                            <span wire:loading wire:target="sendBulk">Enviando...</span>
                        </button>
                    @else
                        <div></div>
                        <button wire:click="closeBulkModalAndClear"
                                class="text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2 transition">
                            Cerrar
                        </button>
                    @endif
                </div>

            </div>
        </div>
    @endif

    {{-- ── BARRA FLOTANTE DE SELECCIÓN ─────────────────────────────────── --}}
    @if(count($selectedContacts) > 0)
        <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-40"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-4">
            <div class="flex items-center gap-3 bg-gray-900 text-white rounded-2xl px-5 py-3 shadow-2xl shadow-black/40 border border-gray-700">
                <svg class="w-4 h-4 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="text-sm font-semibold">
                    <span class="text-indigo-400">{{ count($selectedContacts) }}</span>
                    {{ count($selectedContacts) === 1 ? 'cliente seleccionado' : 'clientes seleccionados' }}
                </span>
                <button wire:click="clearSelection"
                        class="text-xs text-gray-400 hover:text-white border border-gray-600 hover:border-gray-400 rounded-lg px-3 py-1.5 transition">
                    Deseleccionar todo
                </button>
                <button wire:click="openBulkModal"
                        class="flex items-center gap-1.5 text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl px-4 py-1.5 transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.558 4.14 1.535 5.878L0 24l6.304-1.511A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.978 0-3.82-.527-5.406-1.443l-.386-.23-4.002.958.99-3.903-.253-.4A9.962 9.962 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                    </svg>
                    Enviar mensaje
                </button>
            </div>
        </div>
    @endif
</div>
