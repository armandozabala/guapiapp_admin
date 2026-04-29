@php
    \Carbon\Carbon::setLocale('es');
    // Dynamic hour range based on configured schedule
    $activeSchedules = collect($scheduleByDow)->filter(fn($s) => $s && $s->active);
    if ($activeSchedules->isNotEmpty()) {
        $minOpen  = $activeSchedules->min(fn($s) => (int) explode(':', $s->opens_at)[0]);
        $maxClose = $activeSchedules->max(fn($s) => (int) explode(':', $s->closes_at)[0]);
        $hourStart = max(0, $minOpen);
        $hourEnd   = min(24, $maxClose + 1); // +1 so the last slot (e.g. 20:00–21:00) is visible
    } else {
        $hourStart = 8;
        $hourEnd   = 21;  // default: show until 9pm
    }
    $hours        = range($hourStart, $hourEnd - 1);
    $pxPerHour    = $zoomLevel;
    $totalHeight  = count($hours) * $pxPerHour;

    // Helper: get schedule for a given day (uses $scheduleByDow passed from PHP)
    $getDaySchedule = function(\Carbon\Carbon $day) use ($scheduleByDow) {
        $dow = (int) $day->format('w'); // 0=Sunday
        return $scheduleByDow[$dow] ?? null;
    };

    // Helper: is a given hour inside the business schedule for a day?
    $isHourInSchedule = function(\Carbon\Carbon $day, int $hour) use ($getDaySchedule) {
        $schedule = $getDaySchedule($day);
        if (!$schedule || !$schedule->active) return false;
        [$oh] = explode(':', $schedule->opens_at);
        [$ch] = explode(':', $schedule->closes_at);
        return $hour >= (int)$oh && $hour < (int)$ch;
    };

    $palettes = [
        '#1a73e8', // blue
        '#0f9d58', // green
        '#f4511e', // red-orange
        '#8e24aa', // purple
        '#e67c73', // pink
        '#f6bf26', // yellow (text dark)
        '#33b679', // teal
        '#039be5', // light blue
    ];
    $clientColor = [];
    $i = 0;
    foreach ($clients as $c) {
        $clientColor[$c->id] = $c->color ?: $palettes[$i % count($palettes)];
        $i++;
    }

    $date = \Carbon\Carbon::parse($currentDate);

    if ($view === 'week') {
        $days = collect(range(0, 6))->map(fn($d) => $date->copy()->startOfWeek()->addDays($d));
    } elseif ($view === '2days') {
        $days = collect(range(0, 1))->map(fn($d) => $date->copy()->addDays($d));
    } elseif ($view === '3days') {
        $days = collect(range(0, 2))->map(fn($d) => $date->copy()->addDays($d));
    } elseif ($view === '4days') {
        $days = collect(range(0, 3))->map(fn($d) => $date->copy()->addDays($d));
    } else {
        $days = collect([$date->copy()]);
    }

    // Group appointments by day key
    $byDay = [];
    foreach ($appointments as $appt) {
        $key = $appt->scheduled_at->format('Y-m-d');
        $byDay[$key][] = $appt;
    }

    // Current time
    $now        = now();
    $nowTop     = ($now->hour - $hourStart) * $pxPerHour + ($now->minute / 60 * $pxPerHour);
    $todayKey   = $now->format('Y-m-d');

    // Compute px top/height for an appointment
    $apptTop = function ($appt) use ($hourStart, $pxPerHour) {
        $h = (int) $appt->scheduled_at->format('H') - $hourStart;
        $m = (int) $appt->scheduled_at->format('i');
        return max(0, $h * $pxPerHour + ($m / 60 * $pxPerHour));
    };

    $apptHeight = function ($appt) use ($pxPerHour) {
        $dur = $appt->service?->duration_minutes ?? 30;
        return max(28, $dur / 60 * $pxPerHour);
    };

    // Slot interval
    $slotMins   = $slotInterval ?? 60;
    $slotsPerHr = max(1, intdiv(60, $slotMins));
    $pxPerSlot  = $pxPerHour / $slotsPerHr;

    // Staff view: empresa seleccionada + tiene empleados → columnas por empleado (1 día)
    $isStaffView = $filterClientId && $staffMembers->isNotEmpty() && !$filterStaffId;
    $viewLabels  = ['day' => 'Día', '2days' => '2 días', '3days' => '3 días', '4days' => '4 días', 'week' => 'Semana', 'month' => 'Mes'];

    // Group appointments by staff_member_id (0 = sin asignar)
    // Only include appointments for the current $date to avoid cross-day bleed in week/multi-day queries
    $byStaff = [];
    if ($isStaffView) {
        $staffDateKey = $date->format('Y-m-d');
        foreach ($appointments as $appt) {
            if ($appt->scheduled_at->format('Y-m-d') !== $staffDateKey) continue;
            $sid = $appt->staff_member_id ?? 0;
            $byStaff[$sid][] = $appt;
        }
    }
    $hasUnassigned = !empty($byStaff[0]);

    // Collision layout: returns [appt_id => ['col' => n, 'totalCols' => n], ...]
    // Appointments that overlap get split into side-by-side columns.
    $computeColumnLayout = function (array $appts): array {
        if (empty($appts)) return [];

        usort($appts, fn($a, $b) => $a->scheduled_at->timestamp <=> $b->scheduled_at->timestamp);

        $colEnds    = []; // colEnds[i] = end-timestamp of last appt placed in column i
        $apptCol    = []; // appt->id => assigned column index
        $clusterIds = []; // appt->id => col, for the current cluster
        $clusterEnd = 0;  // max end-timestamp in current cluster

        $finalizeCluster = function () use (&$colEnds, &$clusterIds, &$apptCol) {
            $totalCols = count($colEnds);
            foreach ($clusterIds as $id => $col) {
                $apptCol[$id] = ['col' => $col, 'totalCols' => $totalCols];
            }
        };

        foreach ($appts as $appt) {
            $start = $appt->scheduled_at->timestamp;
            $end   = $appt->ends_at ? $appt->ends_at->timestamp : $start + 1800;

            if ($start >= $clusterEnd && !empty($clusterIds)) {
                $finalizeCluster();
                $colEnds    = [];
                $clusterIds = [];
            }

            $placed = false;
            foreach ($colEnds as $i => $colEnd) {
                if ($start >= $colEnd) {
                    $colEnds[$i]          = $end;
                    $clusterIds[$appt->id] = $i;
                    $placed = true;
                    break;
                }
            }
            if (!$placed) {
                $colEnds[]             = $end;
                $clusterIds[$appt->id] = count($colEnds) - 1;
            }

            $clusterEnd = max($clusterEnd, $end);
        }

        if (!empty($clusterIds)) {
            $finalizeCluster();
        }

        return $apptCol;
    };
@endphp

<div class="flex h-full bg-gray-50 overflow-hidden"
     x-data="{ sidebarOpen: JSON.parse(localStorage.getItem('calSidebar') ?? 'true') }"
     x-init="$watch('sidebarOpen', v => localStorage.setItem('calSidebar', JSON.stringify(v)))">

    {{-- ── Side Panel ──────────────────────────────────────── --}}
    @php
        $pmDate   = \Carbon\Carbon::parse($panelMonth . '-01');
        $pmStart  = $pmDate->copy()->startOfWeek();
        $pmEnd    = $pmDate->copy()->endOfMonth()->endOfWeek();
        $pmCursor = $pmStart->copy();
        $pmWeeks  = [];
        while ($pmCursor->lte($pmEnd)) {
            $w = [];
            for ($i = 0; $i < 7; $i++) { $w[] = $pmCursor->copy(); $pmCursor->addDay(); }
            $pmWeeks[] = $w;
        }
        $pmDayNames = ['L','M','X','J','V','S','D'];
    @endphp
    <aside class="shrink-0 bg-white border-r border-gray-100 flex flex-col overflow-hidden transition-all duration-200 hidden sm:flex"
           :class="sidebarOpen ? 'w-56' : 'w-0'">

        {{-- Sidebar header --}}
        <div class="px-4 pt-4 pb-2 shrink-0 flex items-center justify-between">
            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Calendario</span>
            <button @click="sidebarOpen = false"
                class="w-5 h-5 flex items-center justify-center rounded-md text-gray-300 hover:text-gray-500 hover:bg-gray-100 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        {{-- Mini Calendar --}}
        <div class="px-3 pb-3 shrink-0">
            {{-- Month nav --}}
            <div class="flex items-center justify-between mb-2">
                <button wire:click="panelPrevMonth"
                    class="w-6 h-6 flex items-center justify-center rounded-md hover:bg-gray-100 text-gray-400 hover:text-gray-700 transition">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <span class="text-xs font-bold text-gray-700 capitalize">
                    {{ $pmDate->locale('es')->isoFormat('MMMM YYYY') }}
                </span>
                <button wire:click="panelNextMonth"
                    class="w-6 h-6 flex items-center justify-center rounded-md hover:bg-gray-100 text-gray-400 hover:text-gray-700 transition">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
            {{-- Day headers --}}
            <div class="grid grid-cols-7 mb-1">
                @foreach($pmDayNames as $dn)
                    <div class="text-center text-[9px] font-bold text-gray-300 py-0.5">{{ $dn }}</div>
                @endforeach
            </div>
            {{-- Days grid --}}
            @foreach($pmWeeks as $pmWeek)
                <div class="grid grid-cols-7">
                    @foreach($pmWeek as $pmDay)
                        @php
                            $pmKey        = $pmDay->format('Y-m-d');
                            $pmInMonth    = $pmDay->month === $pmDate->month;
                            $pmIsToday    = $pmDay->isToday();
                            $pmIsSelected = $pmKey === $currentDate;
                            $pmHasAppts   = isset($panelApptDays[$pmKey]);
                        @endphp
                        <div class="flex items-center justify-center">
                            <button wire:click="goToDate('{{ $pmKey }}')"
                                class="w-6 h-6 flex items-center justify-center rounded-full text-[10px] transition leading-none
                                    {{ !$pmInMonth ? 'text-gray-200' : '' }}
                                    {{ $pmIsSelected && $pmInMonth ? 'bg-gray-900 text-white font-bold' : '' }}
                                    {{ $pmIsToday && !$pmIsSelected ? 'bg-green-100 text-green-700 font-bold ring-1 ring-green-400' : '' }}
                                    {{ $pmInMonth && !$pmIsSelected && !$pmIsToday ? 'text-gray-600 hover:bg-gray-100 font-medium' : '' }}">
                                {{ $pmDay->format('j') }}
                            </button>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        {{-- Divisor --}}
        <div class="mx-4 border-t border-gray-100"></div>

        {{-- Selector de negocio --}}
        <div x-data="{ openNeg: false }" class="px-3 pt-3 pb-2 relative">
            <span class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2 px-1">Negocio</span>
            <button @click="openNeg = !openNeg"
                class="w-full flex items-center gap-2 border rounded-lg px-2.5 py-2 text-xs font-medium transition
                    {{ $filterClientId ? 'border-green-300 bg-green-50 text-green-800' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50' }}">
                @if($filterClientId)
                    @php $activeSideClient = $clients->firstWhere('id', $filterClientId); @endphp
                    <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $clientColor[$filterClientId] ?? '#6366f1' }}"></span>
                    <span class="truncate flex-1 text-left">{{ $activeSideClient?->name ?? 'Negocio' }}</span>
                @else
                    <span class="w-2 h-2 rounded-full shrink-0 bg-gray-300"></span>
                    <span class="flex-1 text-left text-gray-500">Selecciona un negocio</span>
                @endif
                <svg class="w-3 h-3 text-gray-400 shrink-0 transition-transform" :class="openNeg ? 'rotate-180':''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openNeg" @click.outside="openNeg = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute left-3 right-3 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 py-1.5">
                <button wire:click="selectClient(null)" @click="openNeg = false"
                    class="w-full text-left px-3 py-2 text-xs flex items-center gap-2 transition
                        {{ !$filterClientId ? 'bg-gray-50 text-gray-900 font-semibold' : 'text-gray-500 hover:bg-gray-50' }}">
                    <span class="w-2 h-2 rounded-full shrink-0 bg-gray-300"></span>
                    <span class="truncate flex-1">Todos los negocios</span>
                    @if(!$filterClientId)
                        <svg class="w-3 h-3 shrink-0 ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @foreach($clients as $client)
                <button wire:click="selectClient({{ $client->id }})" @click="openNeg = false"
                    class="w-full text-left px-3 py-2 text-xs flex items-center gap-2 transition
                        {{ (int)$filterClientId === $client->id ? 'bg-gray-50 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $clientColor[$client->id] ?? '#6366f1' }}"></span>
                    <span class="truncate flex-1">{{ $client->name }}</span>
                    @if((int)$filterClientId === $client->id)
                        <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endforeach
            </div>
        </div>

        {{-- Selector de sede (aparece cuando hay un negocio seleccionado) --}}
        @if($filterClientId && $branches->isNotEmpty())
        @php
            $mainBranch    = $branches->firstWhere('is_main', true);
            $extraBranches = $branches->where('is_main', false)->values();
        @endphp
        <div x-data="{ openBranch: false }" class="px-3 pb-4 relative">
            <span class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2 px-1">Sede</span>
            <button @click="openBranch = !openBranch"
                class="w-full flex items-center gap-2 border rounded-lg px-2.5 py-2 text-xs font-medium transition
                    {{ $filterBranchId ? 'border-indigo-300 bg-indigo-50 text-indigo-800' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50' }}">
                @if($filterBranchId)
                    @php $activeBranch = $branches->firstWhere('id', $filterBranchId); @endphp
                    <span class="truncate flex-1 text-left">
                        {{ $activeBranch?->is_main ? 'Sede principal' : $activeBranch?->name }}
                    </span>
                @else
                    <span class="flex-1 text-left text-gray-500">Todas las sedes</span>
                @endif
                <svg class="w-3 h-3 text-gray-400 shrink-0 transition-transform" :class="openBranch ? 'rotate-180':''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="openBranch" @click.outside="openBranch = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute left-3 right-3 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 py-1.5 overflow-hidden">

                {{-- Todas las sedes de este negocio --}}
                <button wire:click="$set('filterBranchId', null)" @click="openBranch = false"
                    class="w-full text-left px-3 py-2 text-xs flex items-center gap-2 transition
                        {{ !$filterBranchId ? 'bg-gray-50 text-gray-900 font-semibold' : 'text-gray-500 hover:bg-gray-50' }}">
                    <span class="flex-1 truncate">Todas las sedes</span>
                    @if(!$filterBranchId)
                        <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>

                {{-- Sede principal (siempre primera) --}}
                @if($mainBranch)
                <button wire:click="$set('filterBranchId', {{ $mainBranch->id }})" @click="openBranch = false"
                    class="w-full text-left px-3 py-2 text-xs flex items-center gap-2 transition
                        {{ (int)$filterBranchId === $mainBranch->id ? 'bg-indigo-50 text-indigo-900 font-semibold' : 'text-gray-700 hover:bg-indigo-50' }}">
                    <svg class="w-3.5 h-3.5 shrink-0 {{ (int)$filterBranchId === $mainBranch->id ? 'text-indigo-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="flex-1 truncate">Sede principal</span>
                    <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-indigo-100 text-indigo-600 font-semibold shrink-0">Principal</span>
                    @if((int)$filterBranchId === $mainBranch->id)
                        <svg class="w-3 h-3 text-indigo-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endif

                {{-- Sucursales adicionales --}}
                @foreach($extraBranches as $branch)
                <button wire:click="$set('filterBranchId', {{ $branch->id }})" @click="openBranch = false"
                    class="w-full text-left px-3 py-2 text-xs flex items-center gap-2 transition
                        {{ (int)$filterBranchId === $branch->id ? 'bg-gray-50 text-gray-900 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-3.5 h-3.5 shrink-0 {{ (int)$filterBranchId === $branch->id ? 'text-gray-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="flex-1 truncate">{{ $branch->name }}</span>
                    @if((int)$filterBranchId === $branch->id)
                        <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </button>
                @endforeach
            </div>
        </div>
        @endif

        @if($filterClientId)
        <div class="px-3 pb-4">
            <span class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2 px-1">Anticipación mínima</span>
            <select wire:model.live="calAdvanceMinutes"
                class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-xs text-gray-700 bg-white focus:border-blue-400 focus:ring-1 focus:ring-blue-100 outline-none transition cursor-pointer">
                <option value="">Sin restricción</option>
                <option value="30">30 minutos</option>
                <option value="60">1 hora</option>
                <option value="120">2 horas</option>
                <option value="180">3 horas</option>
                <option value="240">4 horas</option>
                <option value="360">6 horas</option>
                <option value="480">8 horas</option>
                <option value="720">12 horas</option>
                <option value="1440">24 horas</option>
                <option value="2880">48 horas</option>
            </select>
            <button wire:click="saveAdvanceMinutes"
                class="mt-2 w-full py-1.5 text-xs font-semibold rounded-lg transition
                    {{ $advanceSaved ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $advanceSaved ? '¡Guardado!' : 'Guardar' }}
            </button>
        </div>
        @endif
    </aside>

    {{-- ── Main area ────────────────────────────────────────── --}}
    <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

    {{-- ── Top bar ───────────────────────────────────────────── --}}
    <div class="bg-white border-b shrink-0 shadow-sm">

        {{-- Mobile: 2 filas -- Desktop: 1 fila --}}

        {{-- Fila única en desktop / Fila 1 en mobile: título + acciones --}}
        <div class="flex items-center gap-3 px-4 pt-3 pb-2 sm:pb-3 sm:pt-4">

            {{-- Toggle sidebar (desktop, only show when closed) --}}
            <button @click="sidebarOpen = true"
                x-show="!sidebarOpen"
                class="hidden sm:flex p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition shrink-0"
                title="Mostrar panel">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Título --}}
            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                <div class="w-8 h-8 sm:w-9 sm:h-9 bg-green-500 rounded-xl flex items-center justify-center shadow-sm shrink-0 sm:hidden">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h1 class="text-base font-bold text-gray-900 leading-tight">Agenda</h1>
                    <p class="text-xs text-gray-400 leading-none truncate sm:hidden">
                        {{ $appointments->count() }} {{ $appointments->count() === 1 ? 'cita' : 'citas' }}
                        · <span class="capitalize">{{ $dateLabel }}</span>
                    </p>
                </div>
            </div>

            {{-- Controles desktop (ocultos en mobile) --}}
            <div class="hidden sm:flex items-center gap-2">
                {{-- Nav fecha --}}
                <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden bg-white">
                    <button wire:click="previous" class="p-2 hover:bg-gray-50 transition text-gray-500 hover:text-gray-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button wire:click="goToday" class="px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition border-x border-gray-200">Hoy</button>
                    <button wire:click="next" class="p-2 hover:bg-gray-50 transition text-gray-500 hover:text-gray-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>

                {{-- Intervalo de tiempo --}}
                <div x-data="{ openInterval: false }" class="relative">
                    <button @click="openInterval = !openInterval"
                        class="flex items-center gap-1.5 border border-gray-200 rounded-lg px-2.5 py-2 text-xs font-semibold text-gray-600 bg-white hover:bg-gray-50 transition">
                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $slotInterval }}m
                        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openInterval" @click.outside="openInterval = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-50 py-1 min-w-[90px]">
                        @foreach([5, 10, 15, 20, 30, 40, 45, 60] as $min)
                            <button wire:click="$set('slotInterval', {{ $min }})" @click="openInterval = false"
                                class="w-full px-3 py-1.5 text-left text-xs hover:bg-gray-50 transition
                                    {{ $slotInterval == $min ? 'font-bold text-green-600 bg-green-50' : 'text-gray-700' }}">
                                {{ $min }} min
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Configuración de vista --}}
                <div x-data="{ openSettings: false }" class="relative">
                    <button @click="openSettings = !openSettings"
                        @class([
                            'p-2 border rounded-lg transition flex items-center justify-center',
                            $zoomLevel !== 60
                                ? 'border-indigo-300 bg-indigo-50 text-indigo-600'
                                : 'border-gray-200 bg-white text-gray-500 hover:text-gray-700 hover:bg-gray-50'
                        ])
                        title="Configuración de vista">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>

                    <div x-show="openSettings" @click.outside="openSettings = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-lg z-50 overflow-hidden min-w-[160px]">
                        <p class="px-4 pt-3 pb-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">Altura de celdas</p>
                        <div class="flex items-center gap-2 px-4 py-3">
                            <button wire:click="zoomOut"
                                @class(['w-9 h-9 flex items-center justify-center rounded-lg text-lg font-bold transition border', $zoomLevel <= 60 ? 'text-gray-300 border-gray-100 cursor-not-allowed' : 'text-gray-600 border-gray-200 hover:bg-gray-50'])
                                {{ $zoomLevel <= 60 ? 'disabled' : '' }}>−</button>
                            <span class="flex-1 text-sm font-semibold text-gray-700 tabular-nums text-center">{{ $zoomLevel }}px</span>
                            <button wire:click="zoomIn"
                                @class(['w-9 h-9 flex items-center justify-center rounded-lg text-lg font-bold transition border', $zoomLevel >= 320 ? 'text-gray-300 border-gray-100 cursor-not-allowed' : 'text-gray-600 border-gray-200 hover:bg-gray-50'])
                                {{ $zoomLevel >= 320 ? 'disabled' : '' }}>+</button>
                        </div>
                    </div>
                </div>

                {{-- Chip: profesional seleccionado (solo cuando filterStaffId está activo) --}}
                @if($filterStaffId && $filterClientId)
                @php
                    $chipStaff = $staffMembers->firstWhere('id', $filterStaffId);
                @endphp
                @if($chipStaff)
                <div class="flex items-center gap-1.5 border border-indigo-200 bg-indigo-50 rounded-lg px-2 py-1.5 shrink-0">
                    @if($chipStaff->avatar_path)
                        <img src="{{ asset('uploads/' . $chipStaff->avatar_path) }}"
                             class="w-5 h-5 rounded-full object-cover shrink-0">
                    @else
                        <div class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[9px] font-bold shrink-0"
                             style="background-color: {{ $chipStaff->color }}">
                            {{ strtoupper(mb_substr($chipStaff->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="text-xs font-semibold text-indigo-700 max-w-[90px] truncate">{{ $chipStaff->name }}</span>
                    @if($staffMembers->count() > 1)
                    <button wire:click="clearStaffWeek"
                        class="text-indigo-400 hover:text-indigo-700 transition ml-0.5"
                        title="Volver a todos los profesionales"
                        aria-label="Volver a todos los profesionales">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    @endif
                </div>
                @endif
                @endif
                {{-- Vista dropdown desktop (oculto en staff view) --}}
                @if(!$isStaffView)
                <div x-data="{ openView: false }" class="relative">
                    <button @click="openView = !openView"
                        class="flex items-center gap-1.5 border border-gray-200 rounded-lg px-2.5 py-2 text-xs font-semibold text-gray-700 bg-white hover:bg-gray-50 transition min-w-[90px] justify-between">
                        <span>{{ $viewLabels[$view] ?? 'Vista' }}</span>
                        <svg class="w-3 h-3 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openView" @click.outside="openView = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 py-1.5 min-w-[120px]">
                        @foreach($viewLabels as $val => $label)
                            <button wire:click="$set('view','{{ $val }}')" @click="openView = false"
                                class="w-full text-left px-3.5 py-2 text-xs font-medium transition flex items-center gap-2
                                    {{ $view === $val ? 'text-gray-900 bg-gray-50 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                                @if($view === $val)
                                    <svg class="w-3 h-3 text-gray-700 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <span class="w-3 shrink-0"></span>
                                @endif
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Botones de acción --}}
            <div class="flex items-center gap-1.5 shrink-0">
                <button wire:click="openCreate"
                    class="flex items-center gap-1.5 bg-green-500 hover:bg-green-600 text-white px-2.5 py-2 rounded-lg text-sm font-semibold transition shadow-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="hidden sm:inline">Nueva cita</span>
                </button>
                @if($filterClientId)
                @php
                    // Calcular URL del portal según sede o negocio seleccionado
                    $calBookingUrl = null;
                    if ($filterBranchId) {
                        $calBranch = $branches->firstWhere('id', $filterBranchId);
                        if ($calBranch?->portal_token) {
                            $calBookingUrl = route('portal.booking.branch', $calBranch->portal_token);
                        }
                    } else {
                        $calClient = $clients->firstWhere('id', $filterClientId);
                        if ($calClient?->portal_token) {
                            $calBookingUrl = route('portal.booking', $calClient->portal_token);
                        }
                    }
                @endphp
                @if($calBookingUrl)
                <a href="{{ $calBookingUrl }}" target="_blank"
                    title="{{ $filterBranchId ? 'Abrir portal de reservas de esta sede' : 'Abrir portal de reservas del negocio' }}"
                    class="flex items-center gap-1.5 border border-indigo-200 text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-2.5 py-2 rounded-lg text-sm font-medium transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span class="hidden sm:inline">Reservas</span>
                </a>
                @endif
                <button wire:click="openBlock"
                    class="flex items-center gap-1.5 bg-red-500 hover:bg-red-600 text-white px-2.5 py-2 rounded-lg text-sm font-semibold transition shadow-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <span class="hidden sm:inline">Bloquear</span>
                </button>
                @if(!$isStaffView)
                <button wire:click="openShare"
                    class="flex items-center gap-1.5 border border-gray-200 text-gray-600 px-2.5 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    <span class="hidden sm:inline">Compartir</span>
                </button>
                @endif
                @endif
            </div>
        </div>

        {{-- Fila 2 mobile: controles de navegación y filtro --}}
        <div class="flex items-center gap-2 px-4 pb-3 sm:hidden">
            {{-- Nav fecha --}}
            <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden bg-white shrink-0">
                <button wire:click="previous" class="p-2 hover:bg-gray-50 transition text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button wire:click="goToday" class="px-2.5 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition border-x border-gray-200">Hoy</button>
                <button wire:click="next" class="p-2 hover:bg-gray-50 transition text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>

            {{-- Filtro negocio --}}
            <div class="relative flex-1 min-w-0">
                <select wire:model.live="filterClientId"
                    class="w-full appearance-none border border-gray-200 rounded-lg pl-3 pr-7 py-2 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">Todos los negocios</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                    @endforeach
                </select>
                <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            {{-- Filtro sucursal (solo si hay más de una) --}}
            @if($filterClientId && $branches->count() > 1)
            <div class="relative flex-1 min-w-0">
                <select wire:model.live="filterBranchId"
                    class="w-full appearance-none border border-blue-200 rounded-lg pl-3 pr-7 py-2 text-sm text-gray-700 bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todas las sucursales</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
                <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-blue-400 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
            @endif

            {{-- Intervalo mobile --}}
            <div x-data="{ openInterval: false }" class="relative shrink-0">
                <button @click="openInterval = !openInterval"
                    class="flex items-center gap-1 border border-gray-200 rounded-lg px-2 py-2 text-xs font-semibold text-gray-600 bg-white hover:bg-gray-50">
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $slotInterval }}m
                </button>
                <div x-show="openInterval" @click.outside="openInterval = false"
                     class="absolute right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-50 py-1 min-w-[80px]">
                    @foreach([5, 10, 15, 20, 30, 40, 45, 60] as $min)
                        <button wire:click="$set('slotInterval', {{ $min }})" @click="openInterval = false"
                            class="w-full px-3 py-1.5 text-left text-xs hover:bg-gray-50 {{ $slotInterval == $min ? 'font-bold text-green-600' : 'text-gray-700' }}">
                            {{ $min }}m
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Vista dropdown mobile (oculto en staff view) --}}
            @if(!$isStaffView)
            <div x-data="{ openView: false }" class="relative shrink-0">
                <button @click="openView = !openView"
                    class="flex items-center gap-1.5 border border-gray-200 rounded-lg px-2.5 py-2 text-xs font-semibold text-gray-700 bg-white hover:bg-gray-50 transition">
                    <span>{{ $viewLabels[$view] ?? 'Vista' }}</span>
                    <svg class="w-3 h-3 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openView" @click.outside="openView = false"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="absolute right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 py-1.5 min-w-[120px]">
                    @foreach($viewLabels as $val => $label)
                        <button wire:click="$set('view','{{ $val }}')" @click="openView = false"
                            class="w-full text-left px-3.5 py-2 text-xs font-medium transition flex items-center gap-2
                                {{ $view === $val ? 'text-gray-900 bg-gray-50 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                            @if($view === $val)
                                <svg class="w-3 h-3 text-gray-700 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <span class="w-3 shrink-0"></span>
                            @endif
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Fila 3 mobile: filtro empleado (solo si hay staff) --}}
        @if($filterClientId && $staffMembers->isNotEmpty())
        <div class="flex items-center gap-2 px-4 pb-3 sm:hidden">
            <div class="relative flex-1 min-w-0">
                <select wire:model.live="filterStaffId"
                    class="w-full appearance-none border border-indigo-200 rounded-lg pl-3 pr-7 py-2 text-sm text-gray-700 bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Todos los empleados</option>
                    @foreach($staffMembers as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                    @endforeach
                </select>
                <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-indigo-400 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>
        @endif

        {{-- Staff view: header columnas por empleado → se renderiza dentro del scroll container (ver más abajo) --}}

        {{-- Day headers (week / multi-days view) --}}
        @if(!$isStaffView && in_array($view, ['week', '4days', '3days', '2days']))
        <div class="flex border-t border-gray-100">
            <div class="w-16 shrink-0 border-r border-gray-100"></div>
            @foreach($days as $day)
                @php
                    $isToday      = $day->isToday();
                    $isWeekend    = $day->isWeekend();
                    $dayApptCount = count($byDay[$day->format('Y-m-d')] ?? []);
                    $hdrSchedule  = $getDaySchedule($day);
                    $hdrInactive  = $filterClientId && (!$hdrSchedule || !$hdrSchedule->active);
                @endphp
                <div class="flex-1 text-center py-2.5 border-r border-gray-100 last:border-r-0 {{ $loop->index >= 2 ? 'hidden sm:block' : '' }}
                    {{ $hdrInactive ? 'bg-gray-100/70' : ($isToday ? 'bg-green-50' : ($isWeekend ? 'bg-gray-50/50' : '')) }}">
                    <div class="text-xs font-medium capitalize
                        {{ $hdrInactive ? 'text-gray-300' : ($isToday ? 'text-green-600' : 'text-gray-500') }}">
                        {{ $day->isoFormat('dddd') }}
                    </div>
                    <div class="mt-0.5 text-sm font-bold
                        {{ $hdrInactive ? 'text-gray-300' : ($isToday ? 'text-green-600' : ($isWeekend ? 'text-gray-400' : 'text-gray-700')) }}">
                        {{ $day->format('j') }}/{{ $day->format('m') }}
                    </div>
                    @if($dayApptCount > 0 || $isToday)
                    <div class="mt-1 flex justify-center">
                        <span class="w-1.5 h-1.5 rounded-full {{ $isToday ? 'bg-green-400' : 'bg-gray-300' }}"></span>
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
        @endif

        {{-- Day header (day view, sin staff) --}}
        @if(!$isStaffView && $view === 'day')
        @php $dayView = \Carbon\Carbon::parse($currentDate); @endphp
        <div class="border-t border-gray-100 px-4 py-2 flex items-center gap-2">
            <span class="text-sm font-bold {{ $dayView->isToday() ? 'text-green-600' : 'text-gray-700' }} capitalize">
                {{ $dayView->isoFormat('dddd') }} {{ $dayView->format('j/m') }}
            </span>
            @if($dayView->isToday())
                <span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full">Hoy</span>
            @endif
        </div>
        @endif
    </div>

    {{-- ── Estado vacío: sin negocio seleccionado ─────────────── --}}
    @if(! $filterClientId)
    <div class="flex-1 flex flex-col items-center justify-center gap-4 bg-gray-50/50 px-6 text-center">
        <div class="w-16 h-16 rounded-2xl bg-white border border-gray-200 shadow-sm flex items-center justify-center">
            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-700">Seleccioná un negocio</p>
            <p class="text-xs text-gray-400 mt-1">Elegí un negocio del filtro para ver su calendario</p>
        </div>
    </div>

    {{-- ── Modal: seleccionar negocio ──────────────────────────── --}}
    @if($showSelectBusinessModal)
    <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
         x-data
         @keydown.escape.window="$wire.set('showSelectBusinessModal', false)">
        <div class="bg-white rounded-2xl shadow-xl max-w-sm w-full p-6 flex flex-col items-center gap-4"
             @click.outside="$wire.set('showSelectBusinessModal', false)">
            <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            <div class="text-center">
                <h3 class="text-base font-bold text-gray-800">Seleccioná un negocio</h3>
                <p class="text-sm text-gray-500 mt-1">Tenés que elegir un negocio antes de agendar una cita.</p>
            </div>
            <button wire:click="$set('showSelectBusinessModal', false)"
                class="w-full bg-gray-900 hover:bg-gray-700 text-white text-sm font-semibold py-2.5 rounded-xl transition">
                Entendido
            </button>
        </div>
    </div>
    @endif

    @else

    {{-- ── Vista mensual ──────────────────────────────────────── --}}
    @if($view === 'month')
    @php
        $date       = \Carbon\Carbon::parse($currentDate);
        $monthStart = $date->copy()->startOfMonth();
        $monthEnd   = $date->copy()->endOfMonth();
        $gridStart  = $monthStart->copy()->startOfWeek();
        $gridEnd    = $monthEnd->copy()->endOfWeek();
        $weeks      = [];
        $cursor     = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $week[] = $cursor->copy();
                $cursor->addDay();
            }
            $weeks[] = $week;
        }
        $dayNames = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
    @endphp
    <div class="flex-1 overflow-auto flex flex-col bg-white">
        {{-- Day names header --}}
        <div class="grid grid-cols-7 border-b bg-gray-50 shrink-0">
            @foreach($dayNames as $idx => $dn)
                <div class="py-2.5 text-center text-xs font-bold uppercase tracking-widest border-r last:border-r-0
                    {{ $idx >= 5 ? 'text-gray-400' : 'text-gray-500' }}">
                    {{ $dn }}
                </div>
            @endforeach
        </div>
        {{-- Weeks grid --}}
        <div class="flex-1 grid" style="grid-template-rows: repeat({{ count($weeks) }}, 1fr);">
            @foreach($weeks as $week)
                <div class="grid grid-cols-7 border-b last:border-b-0">
                    @foreach($week as $day)
                        @php
                            $dayKey    = $day->format('Y-m-d');
                            $inMonth   = $day->month === $date->month;
                            $isToday   = $day->isToday();
                            $isWeekend = $day->isWeekend();
                            $dayAppts  = $byDay[$dayKey] ?? [];
                        @endphp
                        <div class="border-r last:border-r-0 p-1 sm:p-1.5 min-h-[72px] sm:min-h-[110px] relative
                            {{ $isToday ? 'bg-green-50/60' : (!$inMonth ? 'bg-gray-50/80' : ($isWeekend ? 'bg-gray-50/40' : 'bg-white')) }}">
                            {{-- Day number --}}
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="w-7 h-7 flex items-center justify-center text-xs rounded-full font-semibold
                                    {{ $isToday
                                        ? 'bg-green-500 text-white shadow-sm'
                                        : ($inMonth ? ($isWeekend ? 'text-gray-400' : 'text-gray-700') : 'text-gray-300') }}">
                                    {{ $day->format('j') }}
                                </span>
                                @if($inMonth && count($dayAppts) > 0)
                                    <span class="text-xs text-gray-400">{{ count($dayAppts) }}</span>
                                @endif
                                @if(count($blocksByDay[$dayKey] ?? []) > 0)
                                    <div class="w-2 h-2 rounded-full bg-gray-400 inline-block ml-1" title="Horario bloqueado"></div>
                                @endif
                            </div>
                            {{-- Appointments --}}
                            @foreach(array_slice($dayAppts, 0, 3) as $appt)
                                @php
                                    $mColorKey = $appt->attendance ?? $appt->status;
                                    $mColor = match($mColorKey) {
                                        'attended'  => '#2563eb',
                                        'no_show'   => '#7c3aed',
                                        'confirmed' => '#16a34a',
                                        'pending'   => '#d97706',
                                        default     => '#9ca3af',
                                    };
                                    $mBgColor = match($mColorKey) {
                                        'attended'  => '#dbeafe',
                                        'no_show'   => '#ede9fe',
                                        'confirmed' => '#dcfce7',
                                        'pending'   => '#fef3c7',
                                        default     => '#f3f4f6',
                                    };
                                    $mLabel = $appt->attendance
                                        ? ($appt->attendance === 'attended' ? 'Asistió' : 'No asistió')
                                        : match($appt->status) {
                                            'pending'   => 'Pendiente',
                                            'confirmed' => 'Confirmada',
                                            default     => '',
                                        };
                                @endphp
                                <div class="relative flex items-center group/mappt rounded-md mb-1 overflow-hidden
                                            {{ $appt->isPending() ? 'border border-dashed border-amber-300' : '' }}
                                            {{ $appt->isCancelled() ? 'opacity-50' : '' }}"
                                     style="background-color: {{ $mBgColor }};">
                                    <div class="w-1 self-stretch shrink-0 rounded-l-md"
                                         style="background-color: {{ $mColor }}"></div>
                                    <span class="truncate flex-1 text-xs px-1 py-0.5 cursor-pointer font-medium leading-tight"
                                          style="color: {{ $mColor }}"
                                          wire:click="openEdit({{ $appt->id }})">
                                        <span class="font-bold">{{ $appt->scheduled_at->format('g:i a') }}</span>
                                        <span class="hidden sm:inline"> {{ $appt->contact->name ?? $appt->contact->phone }}</span>
                                        @if($appt->staffMember)
                                            <span class="hidden sm:inline ml-1 items-center gap-0.5 inline-flex">
                                                <span class="w-1.5 h-1.5 rounded-full"
                                                      style="background-color: {{ $appt->staffMember->color }}"></span>
                                                <span class="text-[9px]" style="opacity:0.75">{{ $appt->staffMember->name }}</span>
                                            </span>
                                        @else
                                            <span class="hidden sm:inline ml-1 text-[9px] font-semibold text-amber-600" title="Sin empleado asignado">⚠</span>
                                        @endif
                                        @if($mLabel)
                                            <span class="hidden sm:inline ml-1 text-[9px] font-semibold px-1 py-0.5 rounded"
                                                  style="background-color:{{ $mBgColor }}; color:{{ $mColor }}; filter:brightness(0.9)">{{ $mLabel }}</span>
                                        @endif
                                    </span>
                                    @php $ps = $appt->payment_status; @endphp
                                    <span class="shrink-0 w-2 h-2 rounded-full mr-1 self-center
                                        {{ $ps === 'paid' ? 'bg-green-500' : ($ps === 'partial' ? 'bg-yellow-400' : 'bg-red-400') }}">
                                    </span>
                                    <button wire:click.stop="askCancel({{ $appt->id }})"
                                        class="shrink-0 pr-1 opacity-0 group-hover/mappt:opacity-100 transition-opacity">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:{{ $color }}">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                            @if(count($dayAppts) > 3)
                                <div class="text-xs text-gray-400 px-1.5 font-medium">+{{ count($dayAppts) - 3 }} más</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    @elseif($isStaffView)

    {{-- ── Vista staff: columnas por empleado (1 día) ─────────── --}}
    @php
        $staffDay       = \Carbon\Carbon::parse($currentDate);
        $staffDayKey    = $staffDay->format('Y-m-d');
        $staffIsToday   = $staffDay->isToday();
        $staffSchedule  = $getDaySchedule($staffDay);
        $staffInactive  = !$staffSchedule || !$staffSchedule->active;

        // Overlay ranges for business hours
        $sOverlayBefore = null;
        $sOverlayAfter  = null;
        if (!$staffInactive && $staffSchedule) {
            $sOpens  = (int) $staffSchedule->opens_at;
            $sCloses = (int) $staffSchedule->closes_at;
            if ($sOpens > $hourStart)  $sOverlayBefore = ($sOpens - $hourStart) * $pxPerHour;
            if ($sCloses < $hourEnd) {
                $sOverlayAfter = ['top' => ($sCloses - $hourStart) * $pxPerHour, 'height' => ($hourEnd - $sCloses) * $pxPerHour];
            }
        }
    @endphp
    <div class="flex-1 overflow-auto bg-white">
        @php
            $staffColCount  = $staffMembers->count() + ($hasUnassigned ? 1 : 0);
            $minColWidth    = 140;
            $activeClient   = $clients->firstWhere('id', $filterClientId);
            $staffDayHdr    = \Carbon\Carbon::parse($currentDate);
        @endphp
        <div class="flex flex-col min-h-full" style="min-width: {{ 64 + $staffColCount * $minColWidth }}px">

            {{-- Sticky headers (date + staff columns) --}}
            <div class="sticky top-0 z-[35] bg-white shadow-sm shrink-0">
                {{-- Fecha del día --}}
                <div class="flex border-t border-gray-100">
                    <div class="w-16 shrink-0 border-r border-gray-100 bg-white"></div>
                    <div class="flex-1 py-2 px-3 flex items-center gap-2 {{ $staffDayHdr->isToday() ? 'bg-green-50' : 'bg-gray-50/60' }}">
                        <span class="text-sm font-bold {{ $staffDayHdr->isToday() ? 'text-green-700' : 'text-gray-700' }} capitalize">
                            {{ $staffDayHdr->isoFormat('dddd') }} {{ $staffDayHdr->format('j/m') }}
                        </span>
                        @if($staffDayHdr->isToday())
                            <span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full">Hoy</span>
                        @endif
                    </div>
                </div>
                {{-- Columnas por empleado --}}
                <div class="flex border-t border-gray-100 bg-gray-50/40">
                    <div class="w-16 shrink-0 border-r border-gray-100 bg-white"></div>
                    @foreach($staffMembers as $staff)
                    @php
                        $sc = count($byStaff[$staff->id] ?? []);
                        $staffBookingUrl = ($activeClient?->portal_token && $staff->portal_token)
                            ? route('portal.booking.staff', [$activeClient->portal_token, $staff->portal_token])
                            : null;
                    @endphp
                    <div class="shrink-0 w-[calc((100vw-4rem)/2)] sm:w-auto sm:shrink sm:flex-1 border-r border-gray-100 last:border-r-0 py-3 flex flex-col items-center gap-1.5"
                         style="min-width: {{ $minColWidth }}px">
                        @if($staff->avatar_path)
                            <img src="{{ asset('uploads/' . $staff->avatar_path) }}"
                                 alt="{{ $staff->name }}"
                                 class="w-10 h-10 rounded-full object-cover ring-2 ring-white shadow-sm shrink-0">
                        @else
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold ring-2 ring-white shadow-sm shrink-0"
                                 style="background-color: {{ $staff->color }}">
                                {{ strtoupper(mb_substr($staff->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="text-xs font-semibold text-gray-800 truncate px-2 max-w-full leading-tight text-center">{{ $staff->name }}</span>
                        <span class="text-[10px] font-medium {{ $sc > 0 ? 'text-indigo-500' : 'text-gray-300' }} leading-none">
                            {{ $sc > 0 ? $sc . ' ' . ($sc === 1 ? 'cita' : 'citas') : 'libre' }}
                        </span>
                        @if($staffMembers->count() > 1)
                        <button wire:click="selectStaffWeek({{ $staff->id }})"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-50 cursor-wait"
                            wire:target="selectStaffWeek({{ $staff->id }})"
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500 hover:bg-indigo-50 hover:text-indigo-600 transition mt-0.5"
                            title="Ver semana de {{ $staff->name }}">
                            <span wire:loading.remove wire:target="selectStaffWeek({{ $staff->id }})">
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </span>
                            <span wire:loading wire:target="selectStaffWeek({{ $staff->id }})">
                                <svg class="w-3 h-3 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </span>
                            Semana
                        </button>
                        @endif
                        @if($staffBookingUrl)
                        <button wire:click="openShareForStaff({{ $staff->id }})"
                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-500 hover:bg-indigo-50 hover:text-indigo-600 transition mt-0.5"
                            title="Compartir link de reserva">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                            Compartir
                        </button>
                        @endif
                    </div>
                    @endforeach
                    @if($hasUnassigned)
                    @php $sc = count($byStaff[0]); @endphp
                    <div class="shrink-0 w-[calc((100vw-4rem)/2)] sm:w-auto sm:shrink sm:flex-1 border-r border-gray-100 last:border-r-0 py-3 flex flex-col items-center gap-1.5"
                         style="min-width: {{ $minColWidth }}px">
                        <div class="w-10 h-10 rounded-full bg-gray-200 ring-2 ring-white shadow-sm flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-gray-400 truncate px-2 leading-tight text-center">Sin asignar</span>
                        <span class="text-[10px] font-medium {{ $sc > 0 ? 'text-amber-500' : 'text-gray-300' }} leading-none">
                            {{ $sc > 0 ? $sc . ' ' . ($sc === 1 ? 'cita' : 'citas') : 'libre' }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Body: hour labels + columnas --}}
            <div class="flex flex-1">

            {{-- Hour labels --}}
            <div class="w-16 shrink-0 bg-white border-r border-gray-100 z-[33] sticky left-0">
                <div class="h-3"></div>
                @foreach($hours as $h)
                    @for($s = 0; $s < $slotsPerHr; $s++)
                        @php $sMin = $s * $slotMins; @endphp
                        <div class="relative" style="height: {{ $pxPerSlot }}px">
                            @php
                                $h12   = $h % 12 ?: 12;
                                $ampm  = $h < 12 ? 'am' : 'pm';
                            @endphp
                            <span class="absolute -top-2.5 right-3 select-none tabular-nums
                                {{ $s === 0 ? 'text-xs text-gray-500 font-semibold' : 'text-[10px] text-gray-300 font-normal' }}">
                                @if($sMin === 0){{ $h12 }}<span class="{{ $s === 0 ? 'text-[9px]' : 'text-[8px]' }} font-normal">{{ $ampm }}</span>@else{{ $h12 }}:{{ str_pad($sMin, 2, '0', STR_PAD_LEFT) }}@endif
                            </span>
                        </div>
                    @endfor
                @endforeach
            </div>

            {{-- Staff columns --}}
            @foreach($staffMembers as $staff)
                @php
                    $sAppts    = collect($byStaff[$staff->id] ?? []);
                    $sLayout   = $computeColumnLayout($sAppts->all());
                @endphp
                <div class="shrink-0 w-[calc((100vw-4rem)/2)] sm:w-auto sm:shrink sm:flex-1 border-r border-gray-100 last:border-r-0 relative {{ $staffIsToday ? 'bg-green-50/20' : 'bg-white' }}"
                     style="min-height: {{ $totalHeight + 12 }}px; min-width: {{ $minColWidth }}px">

                    <div class="h-3"></div>

                    {{-- Slots --}}
                    @foreach($hours as $h)
                        @php $sWorking = !$staffInactive && $isHourInSchedule($staffDay, $h); @endphp
                        @for($s = 0; $s < $slotsPerHr; $s++)
                            @php
                                $sMin       = $s * $slotMins;
                                $sTime      = str_pad($h, 2, '0', STR_PAD_LEFT) . ':' . str_pad($sMin, 2, '0', STR_PAD_LEFT);
                                $sIsFirst   = $s === 0;
                                $sH12       = $h % 12 ?: 12;
                                $sAmpm      = $h < 12 ? 'am' : 'pm';
                                $sTimeLabel = $sH12 . ':' . str_pad($sMin, 2, '0', STR_PAD_LEFT) . $sAmpm;
                            @endphp
                            @if($sWorking)
                                <div class="{{ $sIsFirst ? 'border-t border-gray-100' : 'border-t border-dashed border-gray-100/60' }} group cursor-pointer hover:bg-green-50/60 transition-colors relative"
                                     style="height: {{ $pxPerSlot }}px"
                                     wire:click="openCreate('{{ $staffDayKey }}', '{{ $sTime }}', {{ $staff->id }})">
                                    <div class="hidden group-hover:flex items-center gap-1 pl-2 h-full text-xs text-green-500 font-medium pointer-events-none">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        {{ $sTimeLabel }}
                                    </div>
                                </div>
                            @else
                                <div class="{{ $sIsFirst ? 'border-t border-gray-100' : 'border-t border-dashed border-gray-100/60' }}"
                                     style="height: {{ $pxPerSlot }}px"></div>
                            @endif
                        @endfor
                    @endforeach

                    {{-- Business hour overlays --}}
                    @if($staffInactive)
                        <div class="absolute inset-0 top-3 z-10 pointer-events-none flex flex-col items-center justify-center gap-2"
                             style="background: repeating-linear-gradient(45deg,rgba(156,163,175,0.12),rgba(156,163,175,0.12) 6px,rgba(243,244,246,0.6) 6px,rgba(243,244,246,0.6) 12px)">
                            <span class="text-xs font-medium text-gray-300 tracking-wide uppercase">No laborable</span>
                        </div>
                    @endif
                    @if($sOverlayBefore)
                        <div class="absolute left-0 right-0 z-10 pointer-events-none"
                             style="top: 12px; height: {{ $sOverlayBefore }}px; background: repeating-linear-gradient(45deg,rgba(156,163,175,0.10),rgba(156,163,175,0.10) 5px,rgba(243,244,246,0.55) 5px,rgba(243,244,246,0.55) 10px)"></div>
                    @endif
                    @if($sOverlayAfter)
                        <div class="absolute left-0 right-0 z-10 pointer-events-none"
                             style="top: {{ $sOverlayAfter['top'] + 12 }}px; height: {{ $sOverlayAfter['height'] }}px; background: repeating-linear-gradient(45deg,rgba(156,163,175,0.10),rgba(156,163,175,0.10) 5px,rgba(243,244,246,0.55) 5px,rgba(243,244,246,0.55) 10px)"></div>
                    @endif

                    {{-- Current time line --}}
                    @if($staffIsToday && $nowTop >= 0 && $nowTop <= $totalHeight)
                        <div class="absolute left-0 right-0 flex items-center z-20 pointer-events-none" style="top: {{ $nowTop + 12 }}px">
                            <div class="w-2 h-2 bg-green-500 rounded-full -ml-1 shrink-0 shadow-sm"></div>
                            <div class="flex-1 border-t border-green-500"></div>
                        </div>
                    @endif

                    {{-- Appointments --}}
                    @foreach($sAppts as $appt)
                        @php
                            $top      = $apptTop($appt);
                            $height   = $apptHeight($appt);
                            $layout   = $sLayout[$appt->id] ?? ['col' => 0, 'totalCols' => 1];
                            $colPct   = round($layout['col'] / $layout['totalCols'] * 100, 4);
                            $widthPct = round(100 / $layout['totalCols'], 4);
                        @endphp
                        @include('livewire.calendar._appt-block', ['appt' => $appt, 'top' => $top, 'height' => $height, 'colPct' => $colPct, 'widthPct' => $widthPct])
                    @endforeach

                    {{-- Agenda blocks (solo los del staff actual, o los sin asignar) --}}
                    @foreach(collect($blocksByDay[$staffDayKey] ?? [])->filter(fn($b) => !$b->staff_member_id || $b->staff_member_id == $staff->id) as $block)
                        @php
                            if ($block->all_day) { $blockTop = 0; $blockHeight = $totalHeight; }
                            else {
                                $bSH = (int) $block->starts_at->format('H'); $bSM = (int) $block->starts_at->format('i');
                                $bEH = (int) $block->ends_at->format('H');   $bEM = (int) $block->ends_at->format('i');
                                $blockTop    = max(0, ($bSH - $hourStart) * $pxPerHour + ($bSM / 60 * $pxPerHour));
                                $blockEndPx  = min($totalHeight, ($bEH - $hourStart) * $pxPerHour + ($bEM / 60 * $pxPerHour));
                                $blockHeight = max(20, $blockEndPx - $blockTop);
                            }
                        @endphp
                        <div class="absolute left-0 right-0 z-30 border-l-4 border-gray-500 cursor-pointer hover:brightness-95 transition-colors"
                             style="top: {{ $blockTop + 12 }}px; height: {{ $blockHeight }}px; background-color: #cbd5e1;"
                             wire:click="askDeleteBlock({{ $block->id }})">
                            <div class="px-2 pt-1 overflow-hidden">
                                <span class="text-xs font-bold text-gray-700 uppercase tracking-wide">Bloqueado</span>
                                <span class="block text-xs text-gray-700 truncate">{{ $block->reason }}</span>
                            </div>
                        </div>
                    @endforeach

                </div>
            @endforeach

            {{-- Columna sin asignar --}}
            @if($hasUnassigned)
                @php
                    $sAppts  = collect($byStaff[0]);
                    $sLayout = $computeColumnLayout($sAppts->all());
                @endphp
                <div class="shrink-0 w-[calc((100vw-4rem)/2)] sm:w-auto sm:shrink sm:flex-1 border-r border-gray-100 last:border-r-0 relative bg-gray-50/30"
                     style="min-height: {{ $totalHeight + 12 }}px; min-width: {{ $minColWidth }}px">
                    <div class="h-3"></div>
                    @foreach($hours as $h)
                        @for($s = 0; $s < $slotsPerHr; $s++)
                            @php $sIsFirst = $s === 0; @endphp
                            <div class="{{ $sIsFirst ? 'border-t border-gray-100' : 'border-t border-dashed border-gray-100/60' }}"
                                 style="height: {{ $pxPerSlot }}px"></div>
                        @endfor
                    @endforeach
                    @foreach($sAppts as $appt)
                        @php
                            $top      = $apptTop($appt);
                            $height   = $apptHeight($appt);
                            $layout   = $sLayout[$appt->id] ?? ['col' => 0, 'totalCols' => 1];
                            $colPct   = round($layout['col'] / $layout['totalCols'] * 100, 4);
                            $widthPct = round(100 / $layout['totalCols'], 4);
                        @endphp
                        @include('livewire.calendar._appt-block', ['appt' => $appt, 'top' => $top, 'height' => $height, 'colPct' => $colPct, 'widthPct' => $widthPct])
                    @endforeach
                </div>
            @endif

            </div> {{-- close body row --}}
        </div>
    </div>

    @else

    {{-- ── Time grid ──────────────────────────────────────────── --}}
    <div class="flex-1 overflow-auto bg-white">
        <div class="flex min-h-full min-w-[320px] sm:min-w-[480px]">

            {{-- Hour labels column --}}
            <div class="w-16 shrink-0 bg-white border-r border-gray-100">
                <div class="h-3"></div>
                @foreach($hours as $h)
                    @for($s = 0; $s < $slotsPerHr; $s++)
                        @php $sMin = $s * $slotMins; @endphp
                        <div class="relative" style="height: {{ $pxPerSlot }}px">
                            @php
                                $h12   = $h % 12 ?: 12;
                                $ampm  = $h < 12 ? 'am' : 'pm';
                            @endphp
                            <span class="absolute -top-2.5 right-3 select-none tabular-nums
                                {{ $s === 0 ? 'text-xs text-gray-500 font-semibold' : 'text-[10px] text-gray-300 font-normal' }}">
                                @if($sMin === 0){{ $h12 }}<span class="{{ $s === 0 ? 'text-[9px]' : 'text-[8px]' }} font-normal">{{ $ampm }}</span>@else{{ $h12 }}:{{ str_pad($sMin, 2, '0', STR_PAD_LEFT) }}@endif
                            </span>
                        </div>
                    @endfor
                @endforeach
            </div>

            {{-- Day columns --}}
            @foreach($days as $day)
                @php
                    $dayKey    = $day->format('Y-m-d');
                    $dayAppts  = $byDay[$dayKey] ?? [];
                    $colLayout = $computeColumnLayout($dayAppts);
                    $isToday   = $day->isToday();
                    $isWeekend = $day->isWeekend();
                    $daySchedule   = $getDaySchedule($day);
                    $isDayInactive = $filterClientId && (!$daySchedule || !$daySchedule->active);

                    // Pre-compute overlay ranges (in pixels from top of grid, after the 12px spacer)
                    $overlayBefore = null; // px height of block before opens_at
                    $overlayAfter  = null; // ['top' => px, 'height' => px] of block after closes_at
                    if ($filterClientId && !$isDayInactive && $daySchedule) {
                        $opens = (int) $daySchedule->opens_at;   // e.g. 9 from "09:00"
                        $closes = (int) $daySchedule->closes_at; // e.g. 18 from "18:00"
                        if ($opens > $hourStart) {
                            $overlayBefore = ($opens - $hourStart) * $pxPerHour;
                        }
                        if ($closes < $hourEnd) {
                            $afterTop    = ($closes - $hourStart) * $pxPerHour;
                            $afterHeight = ($hourEnd - $closes) * $pxPerHour;
                            $overlayAfter = ['top' => $afterTop, 'height' => $afterHeight];
                        }
                    }
                @endphp
                <div class="flex-1 border-r border-gray-100 last:border-r-0 relative
                    {{ $loop->index >= 2 ? 'hidden sm:flex sm:flex-col' : '' }}
                    {{ $isToday ? 'bg-green-50/30' : ($isWeekend ? 'bg-gray-50/60' : 'bg-white') }}"
                     style="min-height: {{ $totalHeight + 12 }}px">

                    <div class="h-3"></div>

                    {{-- Slots de tiempo (intervalo configurable) --}}
                    @foreach($hours as $h)
                        @php $isWorking = !$isDayInactive && (!$filterClientId || $isHourInSchedule($day, $h)); @endphp
                        @for($s = 0; $s < $slotsPerHr; $s++)
                            @php
                                $slotMin       = $s * $slotMins;
                                $slotTime      = str_pad($h, 2, '0', STR_PAD_LEFT) . ':' . str_pad($slotMin, 2, '0', STR_PAD_LEFT);
                                $isFirstSlot   = $s === 0;
                                $slotH12       = $h % 12 ?: 12;
                                $slotAmpm      = $h < 12 ? 'am' : 'pm';
                                $slotTimeLabel = $slotH12 . ':' . str_pad($slotMin, 2, '0', STR_PAD_LEFT) . $slotAmpm;
                            @endphp
                            @if($isWorking)
                                <div class="{{ $isFirstSlot ? 'border-t border-gray-100' : 'border-t border-dashed border-gray-100/60' }} group cursor-pointer hover:bg-green-50/60 transition-colors relative"
                                     style="height: {{ $pxPerSlot }}px"
                                     wire:click="openCreate('{{ $dayKey }}', '{{ $slotTime }}')">
                                    <div class="hidden group-hover:flex items-center gap-1 pl-2 h-full text-xs text-green-500 font-medium pointer-events-none">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        {{ $slotTimeLabel }}
                                    </div>
                                </div>
                            @else
                                <div class="{{ $isFirstSlot ? 'border-t border-gray-100' : 'border-t border-dashed border-gray-100/60' }}"
                                     style="height: {{ $pxPerSlot }}px"></div>
                            @endif
                        @endfor
                    @endforeach

                    {{-- ── Non-working overlays ─────────────────────────── --}}

                    {{-- Inactive day: full column overlay --}}
                    @if($isDayInactive)
                        <div class="absolute inset-0 top-3 z-10 pointer-events-none flex flex-col items-center justify-center gap-2"
                             style="background: repeating-linear-gradient(
                                 45deg,
                                 rgba(156,163,175,0.12),
                                 rgba(156,163,175,0.12) 6px,
                                 rgba(243,244,246,0.6) 6px,
                                 rgba(243,244,246,0.6) 12px
                             )">
                            <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                            <span class="text-xs font-medium text-gray-300 tracking-wide uppercase">No laborable</span>
                        </div>
                    @endif

                    {{-- Before hours overlay --}}
                    @if($overlayBefore)
                        <div class="absolute left-0 right-0 z-10 pointer-events-none flex items-center justify-center"
                             style="top: 12px; height: {{ $overlayBefore }}px;
                                    background: repeating-linear-gradient(
                                        45deg,
                                        rgba(156,163,175,0.10),
                                        rgba(156,163,175,0.10) 5px,
                                        rgba(243,244,246,0.55) 5px,
                                        rgba(243,244,246,0.55) 10px
                                    )">
                            @if($overlayBefore >= 40)
                                <span class="text-xs font-medium text-gray-300 uppercase tracking-wide">No disponible</span>
                            @endif
                        </div>
                    @endif

                    {{-- After hours overlay --}}
                    @if($overlayAfter)
                        <div class="absolute left-0 right-0 z-10 pointer-events-none flex items-center justify-center"
                             style="top: {{ $overlayAfter['top'] + 12 }}px; height: {{ $overlayAfter['height'] }}px;
                                    background: repeating-linear-gradient(
                                        45deg,
                                        rgba(156,163,175,0.10),
                                        rgba(156,163,175,0.10) 5px,
                                        rgba(243,244,246,0.55) 5px,
                                        rgba(243,244,246,0.55) 10px
                                    )">
                            @if($overlayAfter['height'] >= 40)
                                <span class="text-xs font-medium text-gray-300 uppercase tracking-wide">No disponible</span>
                            @endif
                        </div>
                    @endif

                    {{-- Current time line --}}
                    @if($isToday && $nowTop >= 0 && $nowTop <= $totalHeight)
                        <div class="absolute left-0 right-0 flex items-center z-20 pointer-events-none"
                             style="top: {{ $nowTop + 12 }}px">
                            <div class="w-3 h-3 bg-green-500 rounded-full -ml-1.5 shrink-0 shadow-sm"></div>
                            <div class="flex-1 border-t-2 border-green-500"></div>
                        </div>
                    @endif

                    {{-- Appointment blocks --}}
                    @foreach($dayAppts as $appt)
                        @php
                            $top      = $apptTop($appt);
                            $height   = $apptHeight($appt);
                            $layout   = $colLayout[$appt->id] ?? ['col' => 0, 'totalCols' => 1];
                            $colPct   = round($layout['col'] / $layout['totalCols'] * 100, 4);
                            $widthPct = round(100 / $layout['totalCols'], 4);
                        @endphp
                        @include('livewire.calendar._appt-block', ['appt' => $appt, 'top' => $top, 'height' => $height, 'colPct' => $colPct, 'widthPct' => $widthPct])
                    @endforeach

                    {{-- Agenda blocks --}}
                    @foreach($blocksByDay[$dayKey] ?? [] as $block)
                        @php
                            if ($block->all_day) {
                                $blockTop    = 0;
                                $blockHeight = $totalHeight;
                            } else {
                                $bStartH = (int) $block->starts_at->format('H');
                                $bStartM = (int) $block->starts_at->format('i');
                                $bEndH   = (int) $block->ends_at->format('H');
                                $bEndM   = (int) $block->ends_at->format('i');
                                $blockTop    = max(0, ($bStartH - $hourStart) * $pxPerHour + ($bStartM / 60 * $pxPerHour));
                                $blockEndPx  = min($totalHeight, ($bEndH - $hourStart) * $pxPerHour + ($bEndM / 60 * $pxPerHour));
                                $blockHeight = max(20, $blockEndPx - $blockTop);
                            }
                        @endphp
                        <div class="absolute left-0 right-0 z-30 border-l-4 border-gray-500 cursor-pointer
                                    hover:brightness-95 transition-colors group/block"
                             style="top: {{ $blockTop + 12 }}px; height: {{ $blockHeight }}px; background-color: #cbd5e1;"
                             wire:click="askDeleteBlock({{ $block->id }})"
                             title="Bloqueo: {{ $block->reason }} — Click para eliminar">
                            <div class="px-2 pt-1 flex flex-col gap-0.5 overflow-hidden">
                                <div class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-gray-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wide">Bloqueado</span>
                                </div>
                                <span class="text-xs font-semibold text-gray-700 pl-0.5 truncate">{{ $block->reason }}</span>
                                @if(! $block->all_day)
                                    <span class="text-[10px] text-gray-600 font-medium pl-0.5">
                                        {{ $block->starts_at->format('g:i a') }} – {{ $block->ends_at->format('g:i a') }}
                                    </span>
                                @else
                                    <span class="text-[10px] text-gray-600 font-medium pl-0.5">Todo el día</span>
                                @endif
                                @if($blockHeight >= 60)
                                    <span class="text-[10px] text-gray-500 pl-0.5 italic">No disponible</span>
                                @endif
                                @if($block->client)
                                    <span class="text-[10px] text-gray-500 font-medium truncate pl-0.5">{{ $block->client->name }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
            @endforeach

        </div>
    </div>
    @endif {{-- end @else month --}}

    {{-- Pending actions bar removed --}}

    {{-- ── Modal nueva cita ────────────────────────────────────── --}}
    @if($showCreate)
        <div class="fixed inset-0 bg-black/40 z-40 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             @keydown.escape.window="$wire.set('showCreate', false)">

            <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl z-50 flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Nueva cita</h3>
                            @if($createDate)
                                <p class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($createDate)->isoFormat('ddd D [de] MMM') }}
                                    @if($createTime) · {{ $createTime }} @endif
                                </p>
                            @endif
                        </div>
                    </div>
                    <button wire:click="$set('showCreate', false)"
                        class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Form (scrollable) --}}
                <form wire:submit="saveCreate" class="flex-1 overflow-y-auto px-6 py-5 space-y-5">

                    {{-- Negocio --}}
                    @if($filterClientId)
                        <div class="flex items-center gap-2 text-sm text-gray-600 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2.5">
                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="font-medium">{{ $clients->firstWhere('id', $filterClientId)?->name }}</span>
                        </div>
                    @else
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Negocio <span class="text-red-500">*</span>
                            </label>
                            <select wire:model.live="createClientId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                                <option value="">Selecciona un negocio...</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('createClientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- Servicio --}}
                    @if($createClientId)
                    @php
                        $svcCategories = $createServices->pluck('category')->filter()->unique('id')->values();
                    @endphp
                    <div x-data="{
                        search: '',
                        catFilter: '',
                        services: @js($createServices->map(fn($s) => [
                            'id'       => $s->id,
                            'name'     => $s->name,
                            'duration' => $s->duration_label,
                            'price'    => $s->price ? '$'.number_format((float)$s->price, 0, ',', '.') : null,
                            'cat_id'   => $s->service_category_id,
                            'cat_name' => $s->category?->name,
                            'cat_emoji'=> $s->category?->emoji,
                            'cat_color'=> $s->category?->color ?? '#6366f1',
                        ])->values()),
                        get filtered() {
                            return this.services.filter(s => {
                                const matchSearch = !this.search || s.name.toLowerCase().includes(this.search.toLowerCase());
                                const matchCat = !this.catFilter || s.cat_id == this.catFilter;
                                return matchSearch && matchCat;
                            });
                        }
                    }">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Servicio <span class="text-red-500">*</span>
                        </label>

                        {{-- Buscador --}}
                        <div class="relative mb-2">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input x-model="search" type="search" placeholder="Buscar servicio..."
                                class="w-full pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:bg-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition">
                        </div>

                        {{-- Pills de categoría --}}
                        @if($svcCategories->isNotEmpty())
                        <div class="flex gap-1.5 mb-2 flex-wrap">
                            <button type="button" @click="catFilter = ''"
                                :class="catFilter === '' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                class="px-3 py-1 rounded-full text-xs font-semibold border transition">Todos</button>
                            @foreach($svcCategories as $cat)
                            <button type="button" @click="catFilter = '{{ $cat->id }}'"
                                :class="catFilter == '{{ $cat->id }}' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                class="px-3 py-1 rounded-full text-xs font-semibold border transition flex items-center gap-1">
                                @if($cat->emoji)<span>{{ $cat->emoji }}</span>@endif{{ $cat->name }}
                            </button>
                            @endforeach
                        </div>
                        @endif

                        {{-- Lista filtrada --}}
                        <div class="space-y-1.5 max-h-52 overflow-y-auto pr-0.5">
                            <template x-if="filtered.length === 0">
                                <p class="text-sm text-gray-400 text-center py-4">Sin resultados</p>
                            </template>
                            <template x-for="svc in filtered" :key="svc.id">
                                <label class="flex items-center justify-between border rounded-lg px-3 py-2.5 cursor-pointer transition"
                                    :class="{{ (int)$createServiceId }} === svc.id ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <input type="radio" wire:model.live="createServiceId" :value="svc.id"
                                            class="text-blue-600 focus:ring-blue-500 shrink-0">
                                        <div class="min-w-0">
                                            <span x-show="svc.cat_name" class="text-[10px] font-semibold px-1.5 py-0.5 rounded-full mr-1"
                                                :style="`background-color:${svc.cat_color}22; color:${svc.cat_color}`"
                                                x-text="(svc.cat_emoji ? svc.cat_emoji+' ' : '') + svc.cat_name"></span>
                                            <span class="text-sm font-medium text-gray-900 truncate" x-text="svc.name"></span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0 ml-2">
                                        <span class="text-xs text-gray-500" x-text="svc.duration"></span>
                                        <span x-show="svc.price" class="text-xs font-bold text-indigo-600" x-text="svc.price"></span>
                                    </div>
                                </label>
                            </template>
                        </div>
                        @error('createServiceId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    @endif

                    {{-- Empleado --}}
                    @if($createClientId && $createStaffMembers->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Empleado</label>
                            <select wire:model="createStaffId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                                <option value="">Sin asignar</option>
                                @foreach($createStaffMembers as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- Fecha y hora --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha <span class="text-red-500">*</span></label>
                            <input wire:model.live="createDate" type="date"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('createDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Hora <span class="text-red-500">*</span></label>
                            <input wire:model.live="createTime" type="time"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('createTime') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    @if($createEndsAt)
                        <div class="flex items-center gap-2 bg-blue-50 text-blue-700 rounded-lg px-4 py-2.5 text-sm">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Finaliza a las <strong class="ml-1">{{ $createEndsAt }}</strong>
                        </div>
                    @endif

                    {{-- Contacto --}}
                    @if($createClientId)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Contacto</label>
                            <div class="flex bg-gray-100 rounded-lg p-1 mb-3">
                                <button type="button"
                                    wire:click="$set('createContactType', 'existing')"
                                    class="flex-1 py-1.5 text-xs font-medium rounded-md transition
                                        {{ $createContactType === 'existing' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                                    Existente
                                </button>
                                <button type="button"
                                    wire:click="$set('createContactType', 'new')"
                                    class="flex-1 py-1.5 text-xs font-medium rounded-md transition
                                        {{ $createContactType === 'new' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                                    Nuevo
                                </button>
                            </div>

                            @if($createContactType === 'existing')
                                <select wire:model="createContactId"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                                    <option value="">Selecciona un contacto...</option>
                                    @foreach($createContacts as $contact)
                                        <option value="{{ $contact->id }}">
                                            {{ $contact->name ?? $contact->phone }} · {{ $contact->phone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('createContactId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            @else
                                <div class="space-y-2">
                                    <div>
                                        <input wire:model="createContactName" type="text"
                                            placeholder="Nombre completo *"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        @error('createContactName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <div class="flex">
                                            <select wire:model="createContactPhoneCode"
                                                class="shrink-0 border border-gray-300 border-r-0 rounded-l-lg px-2 py-2.5 text-sm bg-gray-50 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:z-10">
                                                <option value="+54">🇦🇷 +54</option>
                                                <option value="+591">🇧🇴 +591</option>
                                                <option value="+55">🇧🇷 +55</option>
                                                <option value="+56">🇨🇱 +56</option>
                                                <option value="+57">🇨🇴 +57</option>
                                                <option value="+506">🇨🇷 +506</option>
                                                <option value="+593">🇪🇨 +593</option>
                                                <option value="+503">🇸🇻 +503</option>
                                                <option value="+502">🇬🇹 +502</option>
                                                <option value="+504">🇭🇳 +504</option>
                                                <option value="+52">🇲🇽 +52</option>
                                                <option value="+505">🇳🇮 +505</option>
                                                <option value="+507">🇵🇦 +507</option>
                                                <option value="+595">🇵🇾 +595</option>
                                                <option value="+51">🇵🇪 +51</option>
                                                <option value="+1787">🇵🇷 +1787</option>
                                                <option value="+1809">🇩🇴 +1809</option>
                                                <option value="+598">🇺🇾 +598</option>
                                                <option value="+58">🇻🇪 +58</option>
                                                <option value="+34">🇪🇸 +34</option>
                                                <option value="+1">🇺🇸 +1</option>
                                            </select>
                                            <input wire:model="createContactPhone" type="text"
                                                placeholder="Número de teléfono *"
                                                class="flex-1 min-w-0 border border-gray-300 rounded-r-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:z-10">
                                        </div>
                                        @error('createContactPhone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <input wire:model="createContactEmail" type="email"
                                            placeholder="Email (para enviar confirmación)"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        @error('createContactEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Notas --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Notas <span class="text-gray-400 font-normal">(opcional)</span>
                        </label>
                        <textarea wire:model="createNotes" rows="3"
                            placeholder="Instrucciones especiales, comentarios..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                    </div>

                </form>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t shrink-0 flex gap-3">
                    <button wire:click="saveCreate"
                        class="flex-1 bg-blue-600 text-white px-4 py-2.5 rounded-lg hover:bg-blue-700 transition text-sm font-medium"
                        wire:loading.attr="disabled" wire:loading.class="opacity-70">
                        <span wire:loading.remove wire:target="saveCreate">
                            <svg class="w-4 h-4 inline mr-1.5 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Crear cita
                        </span>
                        <span wire:loading wire:target="saveCreate">Creando...</span>
                    </button>
                    <button type="button" wire:click="$set('showCreate', false)"
                        class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm font-medium text-gray-700">
                        Cancelar
                    </button>
                </div>

            </div>
        </div>
    @endif

    {{-- ── Modal editar cita ──────────────────────────────────── --}}
    @if($showEdit)
        <div class="fixed inset-0 bg-black/40 z-40 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl z-50 flex flex-col max-h-[90vh]"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-900">Editar cita</h3>
                    <button wire:click="$set('showEdit', false)"
                        class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Body scrollable --}}
                <form wire:submit="saveEdit" id="edit-form" class="px-6 py-5 space-y-4 overflow-y-auto flex-1">

                    {{-- ── Contacto ── --}}
                    @php $editApptContact = $this->currentEditAppt?->contact; @endphp
                    @if($editApptContact)
                        <div class="rounded-xl border border-gray-200 bg-gray-50 overflow-hidden">
                            {{-- Modo vista --}}
                            @if(!$editingContact)
                                <div class="flex items-center gap-3 px-4 py-3">
                                    <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                                        <span class="text-indigo-700 text-sm font-bold">
                                            {{ strtoupper(mb_substr($editApptContact->name ?? $editApptContact->phone, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 truncate">
                                            {{ $editApptContact->name ?? '—' }}
                                        </p>
                                        <p class="text-xs text-gray-500 font-mono truncate">{{ $editApptContact->phone }}</p>
                                        @if($editApptContact->email)
                                            <p class="text-xs text-gray-400 truncate">{{ $editApptContact->email }}</p>
                                        @endif
                                    </div>
                                    <button type="button" wire:click="openEditContact"
                                        class="shrink-0 inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 px-3 py-1.5 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                        Editar
                                    </button>
                                </div>
                            @else
                                {{-- Modo edición inline --}}
                                <div class="px-4 py-3 space-y-3">
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Editar contacto</p>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Nombre</label>
                                        <input wire:model="editContactName" type="text"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                            placeholder="Nombre del contacto">
                                        @error('editContactName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Teléfono</label>
                                        <div class="flex">
                                            <select wire:model="editContactPhoneCode"
                                                class="shrink-0 border border-gray-300 border-r-0 rounded-l-lg px-2 py-2 text-sm bg-gray-50 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:z-10">
                                                <option value="+54">🇦🇷 +54</option>
                                                <option value="+591">🇧🇴 +591</option>
                                                <option value="+55">🇧🇷 +55</option>
                                                <option value="+56">🇨🇱 +56</option>
                                                <option value="+57">🇨🇴 +57</option>
                                                <option value="+506">🇨🇷 +506</option>
                                                <option value="+593">🇪🇨 +593</option>
                                                <option value="+503">🇸🇻 +503</option>
                                                <option value="+502">🇬🇹 +502</option>
                                                <option value="+504">🇭🇳 +504</option>
                                                <option value="+52">🇲🇽 +52</option>
                                                <option value="+505">🇳🇮 +505</option>
                                                <option value="+507">🇵🇦 +507</option>
                                                <option value="+595">🇵🇾 +595</option>
                                                <option value="+51">🇵🇪 +51</option>
                                                <option value="+1787">🇵🇷 +1787</option>
                                                <option value="+1809">🇩🇴 +1809</option>
                                                <option value="+598">🇺🇾 +598</option>
                                                <option value="+58">🇻🇪 +58</option>
                                                <option value="+34">🇪🇸 +34</option>
                                                <option value="+1">🇺🇸 +1</option>
                                            </select>
                                            <input wire:model="editContactPhone" type="text"
                                                placeholder="Número"
                                                class="flex-1 min-w-0 border border-gray-300 rounded-r-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:z-10">
                                        </div>
                                        @error('editContactPhone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Email <span class="text-gray-400 font-normal">(opcional)</span></label>
                                        <input wire:model="editContactEmail" type="email"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                            placeholder="correo@ejemplo.com">
                                        @error('editContactEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="flex gap-2 pt-1">
                                        <button type="button" wire:click="saveEditContact"
                                            wire:loading.attr="disabled"
                                            wire:target="saveEditContact"
                                            class="flex-1 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg py-2 transition-colors">
                                            <span wire:loading.remove wire:target="saveEditContact">Guardar</span>
                                            <span wire:loading wire:target="saveEditContact">Guardando...</span>
                                        </button>
                                        <button type="button" wire:click="$set('editingContact', false)"
                                            class="flex-1 text-sm font-semibold text-gray-600 bg-white border border-gray-300 hover:bg-gray-50 rounded-lg py-2 transition-colors">
                                            Cancelar
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha</label>
                            <input wire:model.live="editDate" type="date"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('editDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Hora</label>
                            <input wire:model.live="editTime" type="time"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @error('editTime') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Servicio</label>
                        <select wire:model.live="editServiceId"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                            <option value="">Selecciona un servicio</option>
                            @foreach($editServices as $svc)
                                <option value="{{ $svc->id }}">{{ $svc->name }} ({{ $svc->duration_label }})</option>
                            @endforeach
                        </select>
                        @error('editServiceId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Empleado --}}
                    @php $availStaff = $this->availableEditStaff; @endphp
                    @if($availStaff->isNotEmpty())
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-sm font-medium text-gray-700">Empleado</label>
                                @if($editDate && $editTime && $editServiceId)
                                    <span class="text-[10px] text-gray-400">
                                        {{ $availStaff->where('is_available', true)->count() }} disponible(s)
                                    </span>
                                @endif
                            </div>
                            <select wire:model="editStaffId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                                <option value="">Sin asignar</option>
                                @foreach($availStaff as $staff)
                                    <option value="{{ $staff->id }}"
                                        {{ !$staff->is_available ? 'disabled' : '' }}>
                                        @if(!$staff->is_available)
                                            ⚠ {{ $staff->name }} (ocupado en ese horario)
                                        @else
                                            {{ $staff->name }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @if($availStaff->where('is_available', false)->isNotEmpty())
                                <p class="text-[10px] text-amber-600 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                    Algunos profesionales tienen citas en ese horario. Cambia fecha/hora para ver más disponibilidad.
                                </p>
                            @endif
                        </div>
                    @endif

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirmación</label>
                        <div class="flex gap-2">
                            <button type="button" wire:click="$set('editStatus', 'pending')"
                                class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border text-xs font-semibold transition-all
                                       {{ $editStatus === 'pending'
                                           ? 'bg-amber-50 border-amber-400 text-amber-700'
                                           : 'border-gray-200 text-gray-400 hover:border-gray-300 hover:text-gray-600' }}">
                                <span class="w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
                                Pendiente
                            </button>
                            <button type="button" wire:click="$set('editStatus', 'confirmed')"
                                class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border text-xs font-semibold transition-all
                                       {{ $editStatus === 'confirmed'
                                           ? 'bg-green-50 border-green-500 text-green-700'
                                           : 'border-gray-200 text-gray-400 hover:border-gray-300 hover:text-gray-600' }}">
                                <span class="w-2 h-2 rounded-full bg-green-500 shrink-0"></span>
                                Confirmada
                            </button>
                        </div>
                    </div>

                    {{-- Asistencia (independiente del status de confirmación) --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-sm font-medium text-gray-700">Asistencia</label>
                            @if($editAttendance)
                                <button type="button" wire:click="$set('editAttendance', null)"
                                    class="text-[10px] text-gray-400 hover:text-gray-600 underline">
                                    Limpiar
                                </button>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <button type="button" wire:click="$set('editAttendance', 'attended')"
                                class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border text-xs font-semibold transition-all
                                       {{ $editAttendance === 'attended'
                                           ? 'bg-blue-50 border-blue-500 text-blue-700'
                                           : 'border-gray-200 text-gray-400 hover:border-gray-300 hover:text-gray-600' }}">
                                <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                                Asistió
                            </button>
                            <button type="button" wire:click="$set('editAttendance', 'no_show')"
                                class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border text-xs font-semibold transition-all
                                       {{ $editAttendance === 'no_show'
                                           ? 'bg-purple-50 border-purple-500 text-purple-700'
                                           : 'border-gray-200 text-gray-400 hover:border-gray-300 hover:text-gray-600' }}">
                                <span class="w-2 h-2 rounded-full bg-purple-500 shrink-0"></span>
                                No asistió
                            </button>
                        </div>
                    </div>

                    {{-- Tarjeta WhatsApp — aparece al confirmar --}}
                    @if($editStatus === 'confirmed')
                        @php $waAppt = $this->currentEditAppt; @endphp
                        @if($waAppt && $waAppt->contact)
                            @php
                            $waSent       = $waTemplateType !== '';
                            $hasHistory   = $waAppt->contact->conversations
                                                ->where('client_id', $waAppt->client_id)
                                                ->isNotEmpty();
                            $suggestType  = $hasHistory ? 'reminder' : 'welcome';
                        @endphp
                            <div class="rounded-xl border border-green-300 bg-green-50 px-4 py-3 flex flex-col gap-2.5">
                                {{-- Header --}}
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background-color:#25D366">
                                        <svg class="w-4 h-4 text-white" viewBox="0 0 32 32" fill="currentColor">
                                            <path d="M16 0C7.163 0 0 7.163 0 16c0 2.833.738 5.49 2.027 7.8L0 32l8.424-2.007A15.934 15.934 0 0016 32c8.837 0 16-7.163 16-16S24.837 0 16 0zm0 29.333a13.267 13.267 0 01-6.747-1.836l-.484-.287-5.003 1.194 1.215-4.876-.315-.5A13.267 13.267 0 012.667 16C2.667 8.636 8.636 2.667 16 2.667S29.333 8.636 29.333 16 23.364 29.333 16 29.333z"/>
                                            <path d="M23.3 19.173c-.373-.187-2.207-1.088-2.549-1.213-.342-.125-.591-.187-.84.187-.248.374-.963 1.213-1.18 1.462-.218.248-.435.28-.808.093-.374-.187-1.577-.581-3.003-1.852-1.11-.989-1.86-2.21-2.077-2.584-.218-.374-.023-.576.164-.762.168-.168.373-.436.56-.654.187-.218.248-.374.373-.623.124-.248.062-.467-.031-.654-.094-.187-.84-2.022-1.15-2.77-.303-.727-.611-.628-.84-.64-.218-.01-.467-.013-.716-.013-.249 0-.654.094-.997.467-.342.374-1.306 1.276-1.306 3.11 0 1.836 1.337 3.61 1.524 3.858.187.249 2.63 4.016 6.375 5.632.89.385 1.586.614 2.127.786.894.284 1.708.244 2.35.148.717-.107 2.207-.902 2.52-1.773.312-.87.312-1.616.218-1.773-.093-.156-.342-.249-.716-.436z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-gray-700">Enviar por WhatsApp</p>
                                        <p class="text-xs text-gray-500 truncate">
                                            {{ $waAppt->contact->name }} · <span class="font-mono">{{ $waAppt->contact->phone }}</span>
                                        </p>
                                    </div>
                                </div>

                                {{-- Dos botones --}}
                                @php
                                    $welcomeSuggested = !$waSent && $suggestType === 'welcome';
                                    $reminderSuggested = !$waSent && $suggestType === 'reminder';
                                @endphp
                                <div class="grid grid-cols-2 gap-2">

                                    {{-- Bienvenida --}}
                                    <button type="button"
                                        wire:click="sendWhatsApp({{ $editId }}, 'welcome')"
                                        wire:loading.attr="disabled"
                                        wire:target="sendWhatsApp"
                                        @disabled($waSent)
                                        class="flex flex-col items-center justify-center gap-0.5 px-3 py-2.5 rounded-lg text-xs font-bold transition-all
                                            @if($waSent) opacity-40 cursor-not-allowed bg-gray-100 border border-gray-200 text-gray-400
                                            @elseif($welcomeSuggested) text-white border border-transparent shadow
                                            @else bg-white border border-gray-200 text-gray-700 hover:border-gray-300 hover:bg-gray-50
                                            @endif"
                                        @if($welcomeSuggested && !$waSent)
                                            style="background-color:#25D366;"
                                            onmouseover="this.style.backgroundColor='#1fba58'"
                                            onmouseout="this.style.backgroundColor='#25D366'"
                                        @endif>
                                        @if($welcomeSuggested)
                                            <span class="inline-block bg-amber-400 text-amber-900 text-[8px] font-bold px-1.5 py-0.5 rounded-full leading-none mb-0.5">✦ Recomendado</span>
                                        @endif
                                        <span wire:loading.remove wire:target="sendWhatsApp">👋 Bienvenida</span>
                                        <span wire:loading wire:target="sendWhatsApp" class="flex items-center gap-1">
                                            <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                            </svg>
                                            Enviando...
                                        </span>
                                        <span class="text-[10px] font-normal
                                            {{ $waSent ? 'text-gray-400' : ($welcomeSuggested ? 'text-white/80' : 'text-gray-500') }}">
                                            Primera vez
                                        </span>
                                    </button>

                                    {{-- Recordatorio --}}
                                    <button type="button"
                                        wire:click="sendWhatsApp({{ $editId }}, 'reminder')"
                                        wire:loading.attr="disabled"
                                        wire:target="sendWhatsApp"
                                        @disabled($waSent)
                                        class="flex flex-col items-center justify-center gap-0.5 px-3 py-2.5 rounded-lg text-xs font-bold transition-all
                                            @if($waSent) opacity-40 cursor-not-allowed bg-gray-100 border border-gray-200 text-gray-400
                                            @elseif($reminderSuggested) text-white border border-transparent shadow
                                            @else bg-white border border-gray-200 text-gray-700 hover:border-gray-300 hover:bg-gray-50
                                            @endif"
                                        @if($reminderSuggested && !$waSent)
                                            style="background-color:#25D366;"
                                            onmouseover="this.style.backgroundColor='#1fba58'"
                                            onmouseout="this.style.backgroundColor='#25D366'"
                                        @endif>
                                        @if($reminderSuggested)
                                            <span class="inline-block bg-amber-400 text-amber-900 text-[8px] font-bold px-1.5 py-0.5 rounded-full leading-none mb-0.5">✦ Recomendado</span>
                                        @endif
                                        <span wire:loading.remove wire:target="sendWhatsApp">📅 Recordatorio</span>
                                        <span wire:loading wire:target="sendWhatsApp" class="flex items-center gap-1">
                                            <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                            </svg>
                                            Enviando...
                                        </span>
                                        <span class="text-[10px] font-normal
                                            {{ $waSent ? 'text-gray-400' : ($reminderSuggested ? 'text-white/80' : 'text-gray-500') }}">
                                            Recurrente
                                        </span>
                                    </button>

                                </div>

                                {{-- Feedback éxito --}}
                                @if($waSuccess)
                                    <div class="flex items-center gap-2 px-3 py-2 bg-white border border-green-200 rounded-lg text-xs text-green-700">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        {{ $waSuccess }}
                                    </div>
                                @endif

                                {{-- Feedback error --}}
                                @if($waError)
                                    <div class="flex items-center gap-2 px-3 py-2 bg-red-50 border border-red-200 rounded-lg text-xs text-red-700">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $waError }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Notas <span class="text-gray-400 font-normal">(opcional)</span>
                        </label>
                        <textarea wire:model="editNotes" rows="2"
                            placeholder="Instrucciones especiales, observaciones..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
                    </div>

                    {{-- Pagos (acordeón) --}}
                    @php
                        $editAppt = $editId ? $appointments->firstWhere('id', $editId) : null;
                    @endphp
                    @if($editAppt)
                        @php
                            $abonoPayment = $editAppt->payments->where('type', 'abono')->first();
                            $finalPayment = $editAppt->payments->where('type', 'final')->first();
                            $servicePrice = $editAppt->service?->price;
                            $ps           = $editAppt->payment_status;
                        @endphp

                        @if($editAppt->isConfirmed() && $editAppt->confirmed_by)
                            <div class="flex items-center gap-2 px-3 py-2 bg-green-50 rounded-lg border border-green-100 text-xs text-green-700">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>
                                    Confirmada por <strong>{{ $editAppt->confirmed_by }}</strong>
                                    @if($editAppt->confirmed_at)
                                        · {{ $editAppt->confirmed_at->isoFormat('D MMM [a las] H:i') }}
                                    @endif
                                </span>
                            </div>
                        @endif

                        <div class="border-t pt-3 mt-2"
                             x-data="{ payOpen: false }"
                             @payment-saved.window="payOpen = false">

                            {{-- Acordeón header --}}
                            <button type="button"
                                @click="payOpen = !payOpen; if(payOpen) $wire.openPayment({{ $editAppt->id }})"
                                class="w-full flex items-center justify-between text-xs font-semibold text-gray-600 mb-2 hover:text-gray-900 transition">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Pagos
                                    <span class="font-medium px-1.5 py-0.5 rounded-full text-[10px]
                                        {{ $ps === 'paid' ? 'bg-green-100 text-green-700' : ($ps === 'partial' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-600') }}">
                                        {{ $ps === 'paid' ? 'Pagado' : ($ps === 'partial' ? 'Abonado' : 'Sin pago') }}
                                    </span>
                                </span>
                                @if(!$finalPayment)
                                    <svg :class="payOpen ? 'rotate-180' : ''"
                                         class="w-3.5 h-3.5 text-gray-400 transition-transform shrink-0"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                @endif
                            </button>

                            {{-- Resumen de pagos --}}
                            @if($servicePrice || $abonoPayment || $finalPayment)
                                @php
                                    $totalPagado = ($abonoPayment?->amount ?? 0) + ($finalPayment?->amount ?? 0);
                                    $restante    = $servicePrice ? max(0, $servicePrice - $totalPagado) : null;
                                @endphp
                                <div class="rounded-lg border border-gray-100 bg-gray-50 px-3 py-2 mb-2 space-y-1">
                                    @if($servicePrice)
                                        <div class="flex justify-between text-xs">
                                            <span class="text-gray-500">Precio del servicio</span>
                                            <span class="font-semibold text-gray-700">${{ number_format($servicePrice, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    @if($abonoPayment)
                                        <div class="flex justify-between text-xs">
                                            <span class="text-gray-500">Abono ({{ $abonoPayment->method }})</span>
                                            <span class="text-yellow-600 font-semibold">- ${{ number_format($abonoPayment->amount, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    @if($finalPayment)
                                        <div class="flex justify-between text-xs">
                                            <span class="text-gray-500">Pago final ({{ $finalPayment->method }})</span>
                                            <span class="text-green-600 font-semibold">- ${{ number_format($finalPayment->amount, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    @if($restante !== null && !$finalPayment)
                                        <div class="border-t border-gray-200 pt-1 flex justify-between items-center">
                                            <span class="text-xs font-semibold {{ $restante > 0 ? 'text-red-600' : 'text-green-600' }}">
                                                {{ $restante > 0 ? 'Restante' : 'Saldo' }}
                                            </span>
                                            <span class="text-sm font-bold {{ $restante > 0 ? 'text-red-600' : 'text-green-600' }}">
                                                ${{ number_format($restante, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($finalPayment)
                                <div class="flex items-center gap-1.5 text-xs text-green-600 font-semibold">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Cita pagada completa
                                </div>
                            @else
                                {{-- Formulario de pago (acordeón) --}}
                                <div x-show="payOpen"
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 -translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="bg-gray-50 rounded-lg px-3 py-2.5 space-y-2.5 mt-1">

                                    {{-- Tipo --}}
                                    <div class="flex gap-1.5">
                                        <label class="flex-1 flex items-center justify-center border rounded-lg py-1.5 cursor-pointer transition text-xs font-semibold
                                            {{ $paymentType === 'abono' ? 'border-yellow-400 bg-yellow-50 text-yellow-700' : 'border-gray-200 bg-white text-gray-500 hover:bg-gray-50' }}">
                                            <input type="radio" wire:model.live="paymentType" value="abono" class="sr-only">
                                            Abono
                                        </label>
                                        <label class="flex-1 flex items-center justify-center border rounded-lg py-1.5 cursor-pointer transition text-xs font-semibold
                                            {{ $paymentType === 'final' ? 'border-green-400 bg-green-50 text-green-700' : 'border-gray-200 bg-white text-gray-500 hover:bg-gray-50' }}">
                                            <input type="radio" wire:model.live="paymentType" value="final" class="sr-only">
                                            Pago completo
                                        </label>
                                    </div>

                                    {{-- Monto · Medio · Fecha --}}
                                    <div class="grid grid-cols-3 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-0.5">Monto <span class="text-red-500">*</span></label>
                                            <div class="relative">
                                                <span class="absolute left-2 top-1.5 text-xs text-gray-400">$</span>
                                                <input wire:model="paymentAmount" type="number" min="1" step="1" placeholder="0"
                                                    class="w-full border border-gray-200 rounded-lg pl-5 pr-1.5 py-1.5 text-xs bg-white focus:ring-1 focus:ring-green-400 focus:border-green-400 outline-none">
                                            </div>
                                            @error('paymentAmount') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-0.5">Medio <span class="text-red-500">*</span></label>
                                            <select wire:model="paymentMethod"
                                                class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs bg-white focus:ring-1 focus:ring-green-400 focus:border-green-400 outline-none">
                                                <option value="efectivo">Efectivo</option>
                                                <option value="transferencia">Transfer.</option>
                                                <option value="tarjeta">Tarjeta</option>
                                                <option value="otro">Otro</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wide mb-0.5">Fecha <span class="text-red-500">*</span></label>
                                            <input wire:model="paymentDate" type="date"
                                                class="w-full border border-gray-200 rounded-lg px-1.5 py-1.5 text-xs bg-white focus:ring-1 focus:ring-green-400 focus:border-green-400 outline-none">
                                            @error('paymentDate') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
                                        </div>
                                    </div>

                                    {{-- Notas --}}
                                    <input wire:model="paymentNotes" type="text" placeholder="Notas (opcional)"
                                        class="w-full border border-gray-200 rounded-lg px-2.5 py-1.5 text-xs bg-white focus:ring-1 focus:ring-green-400 focus:border-green-400 outline-none placeholder-gray-400">

                                    <p class="text-[10px] text-gray-400 text-right">
                                        Se guardará al hacer clic en <strong>Guardar cambios</strong>.
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif

                </form>

                {{-- Footer fijo --}}
                <div class="border-t bg-white rounded-b-xl">
                    <div class="flex items-center justify-between gap-3 px-6 py-4">
                        {{-- Eliminar cita (izquierda) --}}
                        <button type="button"
                            wire:click="askCancel({{ $editId }})"
                            class="flex items-center gap-1.5 px-3 py-2 border border-red-200 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 hover:border-red-300 transition text-sm font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Eliminar cita
                        </button>

                        {{-- Cerrar + Guardar (derecha) --}}
                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="$set('showEdit', false)"
                                class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm font-medium text-gray-700">
                                Cerrar
                            </button>
                            <button type="submit" form="edit-form"
                                class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-semibold"
                                wire:loading.attr="disabled" wire:loading.class="opacity-70">
                                <span wire:loading.remove wire:target="saveEdit">Guardar cambios</span>
                                <span wire:loading wire:target="saveEdit">Guardando...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Modal compartir agenda ────────────────────────────── --}}
    @if($showShare)
        <div class="fixed inset-0 bg-black/40 z-40 flex items-center justify-center p-4"
             x-data
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             wire:click.self="closeShare"
             @keydown.escape.window="$wire.closeShare()">

            <div class="bg-white rounded-xl shadow-xl w-full max-w-lg z-50"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">

                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Compartir agenda personal</h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                @if($filterStaffId)
                                    Agenda personal del profesional seleccionado
                                @else
                                    Agenda del negocio y de cada profesional
                                @endif
                            </p>
                        </div>
                    </div>
                    <button wire:click="closeShare"
                        class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Cuerpo --}}
                <div class="px-6 py-5 space-y-5 max-h-[70vh] overflow-y-auto">

                    @if(!$filterClientId)
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Seleccionar negocio</label>
                            <select wire:model.live="shareClientId"
                                class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition bg-white text-gray-700">
                                <option value="">— Elegí un negocio —</option>
                                @foreach($clients as $cl)
                                    <option value="{{ $cl->id }}">{{ $cl->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    @php
                        $resolvedClientId = $filterClientId ?: $shareClientId;
                        $sharedClient     = $resolvedClientId ? $clients->firstWhere('id', $resolvedClientId) : null;
                    @endphp

                    @if($sharedClient)
                        @php
                            $allStaffMembers  = $sharedClient->staffMembers()->where('active', true)->orderBy('name')->get();
                            $activeShareStaff = $shareStaffId ?? $filterStaffId;
                            $selectedStaff    = $activeShareStaff ? $allStaffMembers->firstWhere('id', $activeShareStaff) : null;
                            $showAllStaff     = !$selectedStaff;
                        @endphp

                        @if($selectedStaff)
                            {{-- ── Profesional específico ── --}}
                            @php
                                $staffUrl   = route('portal.staff.agenda', $selectedStaff->portal_token);
                                $smInitials = collect(explode(' ', $selectedStaff->name))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                            @endphp
                            <div x-data="{ copied: false }">
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-200 mb-2">
                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                                         style="background-color: {{ $selectedStaff->color }}">
                                        {{ $smInitials ?: '?' }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-semibold text-gray-900">{{ $selectedStaff->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $sharedClient->name }} · Agenda personal</div>
                                    </div>
                                    <a href="{{ $staffUrl }}" target="_blank"
                                       class="shrink-0 text-xs text-blue-600 hover:text-blue-700 flex items-center gap-1 font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        Abrir
                                    </a>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs text-gray-500 font-mono truncate">
                                        {{ $staffUrl }}
                                    </div>
                                    <button
                                        @click="navigator.clipboard.writeText('{{ $staffUrl }}').then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                        class="shrink-0 flex items-center gap-1.5 px-3 py-2 rounded-lg border text-xs font-medium transition"
                                        :class="copied ? 'border-green-300 bg-green-50 text-green-700' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50'">
                                        <svg x-show="!copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                        <svg x-show="copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span x-text="copied ? 'Copiado' : 'Copiar'"></span>
                                    </button>
                                </div>
                            </div>

                        @else
                            {{-- ── Agenda del negocio + todos los profesionales ── --}}
                            @php $portalUrl = route('portal.agenda', $sharedClient->portal_token); @endphp

                            {{-- Agenda del negocio --}}
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Agenda del negocio</span>
                                    <div class="flex-1 h-px bg-gray-100"></div>
                                </div>
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-200 mb-2">
                                    <div class="w-9 h-9 rounded-lg bg-green-100 flex items-center justify-center text-green-700 text-sm font-bold shrink-0">
                                        {{ strtoupper(mb_substr($sharedClient->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-semibold text-gray-900">{{ $sharedClient->name }}</div>
                                        <div class="text-xs text-gray-400">Todas las citas del negocio</div>
                                    </div>
                                    <a href="{{ $portalUrl }}" target="_blank"
                                       class="shrink-0 text-xs text-blue-600 hover:text-blue-700 flex items-center gap-1 font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        Abrir
                                    </a>
                                </div>
                                <div class="flex items-center gap-2" x-data="{ copied: false }">
                                    <div class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs text-gray-500 font-mono truncate">
                                        {{ $portalUrl }}
                                    </div>
                                    <button
                                        @click="navigator.clipboard.writeText('{{ $portalUrl }}').then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                        class="shrink-0 flex items-center gap-1.5 px-3 py-2 rounded-lg border text-xs font-medium transition"
                                        :class="copied ? 'border-green-300 bg-green-50 text-green-700' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50'">
                                        <svg x-show="!copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                        <svg x-show="copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span x-text="copied ? 'Copiado' : 'Copiar'"></span>
                                    </button>
                                </div>
                            </div>

                            {{-- Agenda personal de cada profesional --}}
                            @if($allStaffMembers->count())
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Agenda personal por profesional</span>
                                        <div class="flex-1 h-px bg-gray-100"></div>
                                    </div>
                                    <div class="space-y-2">
                                        @foreach($allStaffMembers as $sm)
                                            @php
                                                $staffUrl   = route('portal.staff.agenda', $sm->portal_token);
                                                $smInitials = collect(explode(' ', $sm->name))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                                            @endphp
                                            <div x-data="{ copied: false }">
                                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-200 mb-1.5">
                                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                                                         style="background-color: {{ $sm->color }}">
                                                        {{ $smInitials ?: '?' }}
                                                    </div>
                                                    <div class="min-w-0 flex-1">
                                                        <div class="text-sm font-semibold text-gray-900">{{ $sm->name }}</div>
                                                        <div class="text-xs text-gray-400">Agenda personal · solo sus citas</div>
                                                    </div>
                                                    <a href="{{ $staffUrl }}" target="_blank"
                                                       class="shrink-0 text-xs text-blue-600 hover:text-blue-700 flex items-center gap-1 font-medium">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                        </svg>
                                                        Abrir
                                                    </a>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <div class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs text-gray-500 font-mono truncate">
                                                        {{ $staffUrl }}
                                                    </div>
                                                    <button
                                                        @click="navigator.clipboard.writeText('{{ $staffUrl }}').then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                                        class="shrink-0 flex items-center gap-1.5 px-3 py-2 rounded-lg border text-xs font-medium transition"
                                                        :class="copied ? 'border-green-300 bg-green-50 text-green-700' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50'">
                                                        <svg x-show="!copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                                        </svg>
                                                        <svg x-show="copied" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        <span x-text="copied ? 'Copiado' : 'Copiar'"></span>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif

                    @elseif(!$filterClientId)
                        <div class="text-center py-6 text-gray-400 text-sm">
                            Seleccioná un negocio para ver sus enlaces
                        </div>
                    @endif
                </div>

                <div class="px-6 py-4 border-t bg-gray-50 rounded-b-xl">
                    <p class="text-xs text-gray-400 flex items-start gap-1.5">
                        <svg class="w-3.5 h-3.5 shrink-0 mt-0.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        El enlace es permanente y no requiere contraseña. Muestra solo las citas del profesional.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <x-confirm-modal
        model="showConfirm"
        title="Cancelar cita"
        message="¿Estás seguro de que deseas cancelar esta cita? Esta acción no se puede deshacer."
        action="cancel"
        label="Sí, cancelar"
    />

    {{-- ── Modal bloqueo de horario ────────────────────────── --}}
    @if($showBlock)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
             wire:click.self="$set('showBlock', false)">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md"
                 @keydown.escape.window="$wire.set('showBlock', false)">

                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-red-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-gray-900">Bloquear horario</h3>
                    </div>
                    <button wire:click="$set('showBlock', false)" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form wire:submit="saveBlock" class="px-6 py-5 space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Negocio <span class="text-red-500">*</span></label>
                        <select wire:model="blockClientId"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white">
                            <option value="">Selecciona un negocio...</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                        @error('blockClientId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Empleado (opcional) --}}
                    @if($staffMembers->isNotEmpty())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Empleado <span class="text-gray-400 font-normal">(opcional)</span></label>
                            <select wire:model="blockStaffId"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white">
                                <option value="">Todos los empleados</option>
                                @foreach($staffMembers as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Fecha <span class="text-red-500">*</span></label>
                        <input wire:model="blockDate" type="date"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        @error('blockDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <input wire:model.live="blockAllDay" type="checkbox" id="blockAllDay"
                            class="w-4 h-4 text-red-500 rounded focus:ring-red-500">
                        <label for="blockAllDay" class="text-sm font-medium text-gray-700">Todo el día</label>
                    </div>

                    @if(!$blockAllDay)
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Hora inicio <span class="text-red-500">*</span></label>
                                <input wire:model="blockStartTime" type="time"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                @error('blockStartTime') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Hora fin <span class="text-red-500">*</span></label>
                                <input wire:model="blockEndTime" type="time"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                @error('blockEndTime') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif

                    <div x-data="{ custom: @entangle('blockReason').live, preset: '' }"
                         x-init="
                            const presets = ['Mantenimiento','Salud','Vacaciones','Feriado nacional','Capacitación','Reunión interna','Día personal','Otro'];
                            $watch('preset', v => { if (v !== 'otro') custom = v; else custom = ''; })
                         ">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Motivo <span class="text-red-500">*</span></label>
                        <div class="relative mb-2">
                            <select x-model="preset"
                                class="w-full appearance-none border border-gray-300 rounded-lg pl-3 pr-8 py-2.5 text-sm text-gray-700 bg-white focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                <option value="">Seleccioná un motivo...</option>
                                <option value="Mantenimiento">🔧 Mantenimiento</option>
                                <option value="Salud">🏥 Salud</option>
                                <option value="Vacaciones">🏖️ Vacaciones</option>
                                <option value="Feriado nacional">🗓️ Feriado nacional</option>
                                <option value="Capacitación">📚 Capacitación</option>
                                <option value="Reunión interna">💼 Reunión interna</option>
                                <option value="Día personal">🌟 Día personal</option>
                                <option value="otro">✏️ Otro...</option>
                            </select>
                            <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                        <input x-show="preset === 'otro'" x-transition
                               wire:model="blockReason" type="text" placeholder="Describí el motivo..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        @error('blockReason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                            class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg text-sm font-semibold transition">
                            Guardar bloqueo
                        </button>
                        <button type="button" wire:click="$set('showBlock', false)"
                            class="flex-1 border border-gray-300 text-gray-700 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ── Confirm delete block ────────────────────────────── --}}
    @if($showConfirmBlock)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Eliminar bloqueo</h3>
                <p class="text-sm text-gray-500 mb-5">¿Estás seguro de que querés eliminar este bloqueo de horario?</p>
                <div class="flex gap-3">
                    <button wire:click="deleteBlock"
                        class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2.5 rounded-lg text-sm font-semibold transition">
                        Sí, eliminar
                    </button>
                    <button wire:click="$set('showConfirmBlock', false)"
                        class="flex-1 border border-gray-300 text-gray-700 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- modal de pago eliminado — el formulario está integrado como acordeón en el modal de edición --}}

    @endif {{-- fin @else (negocio seleccionado) --}}

    </div>{{-- fin main area --}}

</div>
