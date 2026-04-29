<div>
@php \Carbon\Carbon::setLocale('es'); @endphp

{{-- ─────────────────────────────────────────────────────
     Shared helpers
───────────────────────────────────────────────────── --}}
@php
    $showStaffStep = $hasStaff && !$staffLocked;
    $totalSteps    = $showStaffStep ? 4 : 3;
    if ($showStaffStep) {
        $displayStep = $step;
    } else {
        $displayStep = match(true) {
            $step <= 1 => 1,
            $step <= 3 => 2,
            default    => 3,
        };
    }
    $stepLabels = $showStaffStep
        ? ['Servicio','Profesional','Fecha','Datos']
        : ['Servicio','Fecha','Datos'];
@endphp

{{-- ══════════════════════════════════════════
     STEP 0 — Branch selection
══════════════════════════════════════════ --}}
@if(!$booked && $step === 0)
<div>
    {{-- Header --}}
    <div class="px-6 pt-8 pb-5">
        <span class="inline-flex items-center gap-1.5 text-[9px] font-extrabold text-indigo-500 uppercase tracking-widest mb-4
                      bg-indigo-50 px-2.5 py-1 rounded-full border border-indigo-100">
            <span style="width:5px;height:5px;border-radius:50%;background:#818cf8;display:inline-block;flex-shrink:0"></span>
            Primer paso
        </span>
        <h2 class="text-xl font-extrabold text-slate-900 leading-tight mb-1.5">¿En qué sede reservás?</h2>
        <p class="text-sm text-slate-400 leading-relaxed">Elegí la sede más conveniente para vos</p>
    </div>

    {{-- Branch list --}}
    <div class="px-5 pb-6 space-y-2.5">
        @foreach($branches as $branchOption)
        <button wire:click="selectBranch({{ $branchOption->id }})"
            class="w-full text-left rounded-2xl border border-slate-200 bg-white hover:border-indigo-400 hover:bg-indigo-50/40 transition-all group"
            style="padding: 16px 18px; box-shadow: 0 1px 4px rgba(0,0,0,0.05)">
            <div class="flex items-center gap-3.5">
                {{-- Icon --}}
                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center shrink-0
                             group-hover:bg-indigo-600 transition-all">
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-sm text-slate-800 group-hover:text-indigo-700 transition-colors leading-tight">
                        {{ $branchOption->name }}
                    </p>
                    @if($branchOption->address)
                        <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $branchOption->address }}</p>
                    @endif
                </div>

                {{-- Arrow --}}
                <svg class="w-4 h-4 text-slate-300 group-hover:text-indigo-500 transition-colors shrink-0"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </button>
        @endforeach
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════
     PROGRESS BAR (steps 1-4)
══════════════════════════════════════════ --}}
@if(!$booked && $step > 0)
<div style="padding: 18px 24px 10px">
    {{-- Bars --}}
    <div style="display:flex; gap:6px; margin-bottom:10px">
        @foreach($stepLabels as $i => $label)
        @php $pn = $i + 1; @endphp
        <div style="flex:1; height:3px; border-radius:99px;
                    background:{{ $displayStep > $pn ? '#4f46e5' : ($displayStep === $pn ? '#818cf8' : '#e2e8f0') }}">
        </div>
        @endforeach
    </div>
    {{-- Labels --}}
    <div style="display:flex">
        @foreach($stepLabels as $i => $label)
        @php $pn = $i + 1; @endphp
        <div style="flex:1; text-align:{{ $loop->first ? 'left' : ($loop->last ? 'right' : 'center') }}">
            <span style="font-size:10px; font-weight:700; letter-spacing:0.07em; text-transform:uppercase;
                         color:{{ $displayStep === $pn ? '#4f46e5' : ($displayStep > $pn ? '#6366f1' : '#94a3b8') }}">
                {{ $label }}
            </span>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════
     STEP 1 — Service
══════════════════════════════════════════ --}}
@if(!$booked && $step === 1)
<div class="px-6 pt-3 pb-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900">¿Qué servicio?</h2>
            <p class="text-sm text-slate-400 mt-0.5">Seleccioná para ver disponibilidad</p>
        </div>
        @if(!$branchLocked && count($branches) > 1)
        <button wire:click="backToStep(0)"
            class="text-xs font-semibold text-indigo-500 hover:text-indigo-700 flex items-center gap-1 shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Cambiar sede
        </button>
        @endif
    </div>

    {{-- Buscador --}}
    <div class="relative mb-4">
        {{-- Ícono lupa --}}
        <div style="position:absolute;top:50%;left:16px;transform:translateY(-50%);pointer-events:none;z-index:1">
            <svg style="width:17px;height:17px;color:{{ $searchQuery ? '#6366f1' : '#94a3b8' }};transition:color .15s"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        <input
            wire:model.live.debounce.300ms="searchQuery"
            type="text"
            placeholder="Buscar servicio..."
            autocomplete="off"
            style="width:100%;padding:14px 44px 14px 44px;border-radius:16px;border:1.5px solid {{ $searchQuery ? '#818cf8' : '#e2e8f0' }};background:{{ $searchQuery ? '#fff' : '#f8fafc' }};font-size:14px;font-weight:500;color:#1e293b;outline:none;transition:all .15s;box-shadow:{{ $searchQuery ? '0 0 0 3px rgba(99,102,241,0.12),0 2px 8px rgba(79,70,229,0.1)' : '0 1px 3px rgba(0,0,0,0.04)' }}"
            onfocus="this.style.borderColor='#818cf8';this.style.background='#fff';this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.12),0 2px 8px rgba(79,70,229,0.1)'"
            onblur="if(!this.value){this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';this.style.boxShadow='0 1px 3px rgba(0,0,0,0.04)'}"
        >

        {{-- Botón limpiar / spinner --}}
        <div style="position:absolute;top:50%;right:12px;transform:translateY(-50%);display:flex;align-items:center;gap:4px">
            <div wire:loading wire:target="searchQuery"
                 style="width:16px;height:16px;border:2px solid #c7d2fe;border-top-color:#6366f1;border-radius:50%;animation:spin 0.7s linear infinite">
            </div>
            @if($searchQuery)
            <button wire:click="$set('searchQuery', '')" type="button"
                style="width:24px;height:24px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer;transition:background .15s"
                onmouseover="this.style.background='#cbd5e1'"
                onmouseout="this.style.background='#e2e8f0'">
                <svg style="width:10px;height:10px;color:#64748b" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            @endif
        </div>
    </div>

    <style>
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>

    {{-- Filtro de categorías (pills) --}}
    @if($categories->isNotEmpty() && !$searchQuery)
    <div class="flex gap-2 mb-4 overflow-x-auto pb-1 -mx-1 px-1 scrollbar-hide">
        {{-- Todas --}}
        <button wire:click="selectCategory(null)"
            class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition-all border
                {{ !$selectedCategoryId
                    ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm'
                    : 'bg-white text-slate-600 border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
            Todas
        </button>
        @foreach($categories as $cat)
        <button wire:click="selectCategory({{ $cat->id }})"
            class="shrink-0 flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-semibold transition-all border
                {{ $selectedCategoryId === $cat->id
                    ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm'
                    : 'bg-white text-slate-600 border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
            @if($cat->emoji)<span>{{ $cat->emoji }}</span>@endif
            {{ $cat->name }}
        </button>
        @endforeach
    </div>
    @endif

    {{-- Lista de servicios --}}
    @if($services->isEmpty())
        <div class="rounded-2xl bg-slate-50 border border-slate-200 py-10 text-center">
            @if($searchQuery)
                <p class="text-sm font-semibold text-slate-400">Sin resultados para "{{ $searchQuery }}"</p>
                <button wire:click="$set('searchQuery', '')" class="mt-2 text-xs text-indigo-500 hover:underline">Ver todos</button>
            @else
                <p class="text-sm font-semibold text-slate-400">Sin servicios disponibles</p>
            @endif
        </div>
    @else
        <div class="space-y-2.5">
            @foreach($services as $service)
            <button wire:click="selectService({{ $service->id }})"
                class="w-full text-left rounded-2xl border border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50/40 transition-all group"
                style="padding: 18px 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.05)">
                <div class="flex items-center gap-4">
                    <div class="min-w-0 flex-1">
                        {{-- Categoría badge --}}
                        @if($service->category)
                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full mb-1.5"
                              style="background-color: {{ $service->category->color ?? '#6366f1' }}22; color: {{ $service->category->color ?? '#6366f1' }}">
                            @if($service->category->emoji){{ $service->category->emoji }} @endif{{ $service->category->name }}
                        </span>
                        @endif
                        <p class="font-bold text-base text-slate-900 group-hover:text-indigo-700 transition-colors leading-tight mb-2">{{ $service->name }}</p>
                        @if(isset($service->description) && $service->description)
                            <p class="text-xs text-slate-500 mb-2 leading-relaxed line-clamp-2">{{ $service->description }}</p>
                        @endif
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-500">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $service->duration_label }}
                            </span>
                            @if($service->price)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-indigo-600 text-white">
                                ${{ number_format((float)$service->price, 0, ',', '.') }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="w-9 h-9 rounded-2xl bg-white border border-slate-200 flex items-center justify-center shrink-0 group-hover:bg-indigo-600 group-hover:border-indigo-600 transition-all"
                         style="box-shadow: 0 1px 3px rgba(0,0,0,0.06)">
                        <svg class="w-4 h-4 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </button>
            @endforeach
        </div>
    @endif
</div>
@endif

{{-- ══════════════════════════════════════════
     STEP 2 — Staff
══════════════════════════════════════════ --}}
@if(!$booked && $step === 2)
<div class="px-6 pt-3 pb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900">¿Con quién?</h2>
            <p class="text-sm text-slate-400 mt-0.5">Elegí o dejá sin preferencia</p>
        </div>
        <button wire:click="backToStep(1)"
            class="text-xs font-semibold text-indigo-500 hover:text-indigo-700 flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Atrás
        </button>
    </div>

    {{-- Service context chip --}}
    @if(isset($selectedService))
    <div class="mb-4 flex items-center gap-1.5">
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600 border border-indigo-100">
            {{ $selectedService->name }}
        </span>
    </div>
    @endif

    <div class="space-y-2.5">
        <button wire:click="selectStaff(null)"
            class="w-full text-left rounded-2xl border-2 border-slate-100 bg-slate-50 hover:border-indigo-300 hover:bg-indigo-50 transition-all group flex items-center gap-3"
            style="padding: 12px 14px;">
            <div class="w-10 h-10 rounded-full bg-white border-2 border-slate-200 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="font-bold text-sm text-slate-900 group-hover:text-indigo-700 transition-colors">Sin preferencia</p>
                <p class="text-xs text-slate-400">Cualquier profesional disponible</p>
            </div>
            <div class="w-7 h-7 rounded-lg bg-white border border-slate-200 flex items-center justify-center shrink-0 group-hover:bg-indigo-600 group-hover:border-indigo-600 transition-all">
                <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </button>

        @foreach($staffMembers as $staff)
        @php $initials = collect(explode(' ', $staff->name))->take(2)->map(fn($w) => strtoupper(substr($w,0,1)))->implode(''); @endphp
        <button wire:click="selectStaff({{ $staff->id }})"
            class="w-full text-left rounded-2xl border-2 border-slate-100 bg-slate-50 hover:border-indigo-300 hover:bg-indigo-50 transition-all group flex items-center gap-3"
            style="padding: 12px 14px;">
            @if($staff->avatar_path)
                <img src="{{ asset('uploads/' . $staff->avatar_path) }}" alt="{{ $staff->name }}"
                     class="w-10 h-10 rounded-full object-cover shrink-0 border-2 border-white shadow-sm">
            @else
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm text-white shrink-0 shadow-sm"
                     style="background-color: {{ $staff->color ?? '#4f46e5' }}">{{ $initials ?: '?' }}</div>
            @endif
            <div class="flex-1 min-w-0">
                <p class="font-bold text-sm text-slate-900 group-hover:text-indigo-700 transition-colors">{{ $staff->name }}</p>
                @if($staff->phone)<p class="text-xs text-slate-400 mt-0.5">{{ $staff->phone }}</p>@endif
            </div>
            <div class="w-7 h-7 rounded-lg bg-white border border-slate-200 flex items-center justify-center shrink-0 group-hover:bg-indigo-600 group-hover:border-indigo-600 transition-all">
                <svg class="w-3.5 h-3.5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </button>
        @endforeach
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════
     STEP 3 — Date / time
══════════════════════════════════════════ --}}
@if(!$booked && $step === 3)
<div class="px-6 pt-3 pb-6">

    @error('slotTaken')
    <div class="mb-4 flex items-center gap-2.5 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
        <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <p class="text-sm font-medium text-red-700">{{ $message }}</p>
    </div>
    @enderror

    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900">¿Cuándo?</h2>
            <p class="text-sm text-slate-400 mt-0.5">Elegí el día y horario</p>
        </div>
        <button wire:click="backToStep({{ $staffLocked ? 1 : ($showStaffStep ? 2 : 1) }})"
            class="text-xs font-semibold text-indigo-500 hover:text-indigo-700 flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Atrás
        </button>
    </div>

    {{-- Context chips --}}
    @if(isset($selectedService))
    <div class="flex items-center gap-2 mb-5 flex-wrap">
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600 border border-indigo-100">
            {{ $selectedService->name }}
        </span>
        @if($selectedStaffId && !$staffLocked)
            @php $selStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
            @if($selStaff)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                @if($selStaff->avatar_path)
                    <img src="{{ asset('uploads/'.$selStaff->avatar_path) }}" class="w-4 h-4 rounded-full object-cover">
                @else
                    <span class="w-4 h-4 rounded-full text-white text-[9px] font-bold flex items-center justify-center"
                          style="background-color: {{ $selStaff->color ?? '#4f46e5' }}">{{ strtoupper(substr($selStaff->name,0,1)) }}</span>
                @endif
                {{ $selStaff->name }}
            </span>
            @endif
        @endif
    </div>
    @endif

    {{-- Week navigator --}}
    @php
        $selectedDay = \Carbon\Carbon::parse($windowDay);
        $nowYear     = now()->year;
        // Build list: current month to +18 months
        $monthOptions = collect();
        for ($i = 0; $i <= 18; $i++) {
            $m = now()->startOfMonth()->addMonths($i);
            $monthOptions->push(['y' => $m->year, 'm' => $m->month, 'label' => ucfirst($m->isoFormat('MMMM YYYY'))]);
        }
    @endphp

    <div class="bg-slate-50 rounded-2xl border border-slate-200 mb-5 overflow-hidden">
        {{-- Month/nav header with month picker --}}
        <div class="flex items-center justify-between px-4 py-4 bg-white border-b border-slate-100"
             x-data="{ open: false, pos: { top: 0, left: 0, width: 0 } }"
             @click.outside="open = false">

            <button wire:click="previousWeek" type="button"
                class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-indigo-100 hover:text-indigo-600 flex items-center justify-center transition-all shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            {{-- Clickable month/year label --}}
            @php
                $nowYear  = now()->year;
                $nowMonth = now()->month;
                $selYear  = $selectedDay->year;
                $selMonth = $selectedDay->month;
            @endphp
            <div class="flex-1 mx-2"
                 x-data="{
                    viewYear: {{ $selYear }},
                    months: ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'],
                    fullMonths: ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
                    nowYear: {{ $nowYear }},
                    nowMonth: {{ $nowMonth }},
                    selYear: {{ $selYear }},
                    selMonth: {{ $selMonth }},
                    isPast(y,m){ return y < this.nowYear || (y === this.nowYear && m < this.nowMonth); },
                    isTooFar(y,m){ const d = (y - this.nowYear)*12 + (m - this.nowMonth); return d > 18; }
                 }">
                <button type="button" x-ref="monthBtn"
                    @click="
                        const r = $refs.monthBtn.getBoundingClientRect();
                        pos = { top: r.bottom + 10, left: r.left + r.width/2, width: 300 };
                        open = !open
                    "
                    class="w-full text-center group flex flex-col items-center">
                    <span class="flex items-center gap-1.5 text-base font-bold text-slate-900 capitalize group-hover:text-indigo-600 transition-colors">
                        {{ $selectedDay->isoFormat('MMMM YYYY') }}
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-500 transition-transform duration-150"
                             :class="open ? 'rotate-180' : ''"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </span>
                    <span class="text-sm text-slate-400 capitalize mt-0.5">{{ $selectedDay->isoFormat('dddd D') }}</span>
                </button>

                {{-- Picker teleportado al body --}}
                <template x-teleport="body">
                    <div x-show="open"
                         @click.outside="open = false"
                         :style="`
                            position:fixed;
                            top:${pos.top}px;
                            left:${pos.left}px;
                            transform:translateX(-50%);
                            z-index:9999;
                            width:${pos.width}px;
                            background:#ffffff;
                            border-radius:20px;
                            box-shadow:0 20px 60px rgba(79,70,229,0.22), 0 4px 20px rgba(0,0,0,0.14);
                            overflow:hidden;
                            border:1px solid #e0e7ff;
                         `"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0">

                        {{-- Year navigation --}}
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px 12px;border-bottom:1px solid #f1f5f9">
                            <button type="button"
                                @click.stop="if(viewYear > nowYear) viewYear--"
                                :style="viewYear <= nowYear ? 'opacity:.3;cursor:not-allowed' : 'cursor:pointer'"
                                style="width:32px;height:32px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;transition:all .15s"
                                onmouseover="if(parseFloat(this.style.opacity)!==0.3)this.style.background='#eef2ff'"
                                onmouseout="this.style.background='#f8fafc'">
                                <svg style="width:14px;height:14px;color:#64748b" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>

                            <span x-text="viewYear"
                                  style="font-size:18px;font-weight:800;color:#0f172a;letter-spacing:-.02em"></span>

                            <button type="button"
                                @click.stop="if(viewYear < nowYear + 2) viewYear++"
                                :style="viewYear >= nowYear + 2 ? 'opacity:.3;cursor:not-allowed' : 'cursor:pointer'"
                                style="width:32px;height:32px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;transition:all .15s"
                                onmouseover="if(parseFloat(this.style.opacity)!==0.3)this.style.background='#eef2ff'"
                                onmouseout="this.style.background='#f8fafc'">
                                <svg style="width:14px;height:14px;color:#64748b" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Month grid 4×3 --}}
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:6px;padding:14px 14px 16px">
                            <template x-for="(m, idx) in months" :key="idx">
                                @php /* computed in Alpine */ @endphp
                                <button type="button"
                                    @click.stop="
                                        const y = viewYear, mn = idx+1;
                                        if(!isPast(y,mn) && !isTooFar(y,mn)){
                                            $wire.jumpToMonth(y, mn);
                                            open = false;
                                        }
                                    "
                                    :disabled="isPast(viewYear, idx+1) || isTooFar(viewYear, idx+1)"
                                    :style="`
                                        padding:10px 4px;
                                        border-radius:12px;
                                        font-size:13px;
                                        font-weight:${(viewYear===selYear && idx+1===selMonth) ? '700' : '600'};
                                        text-align:center;
                                        border:none;
                                        transition:all .15s;
                                        cursor:${(isPast(viewYear,idx+1)||isTooFar(viewYear,idx+1)) ? 'not-allowed' : 'pointer'};
                                        opacity:${(isPast(viewYear,idx+1)||isTooFar(viewYear,idx+1)) ? '0.3' : '1'};
                                        background:${(viewYear===selYear && idx+1===selMonth) ? '#4f46e5' : (viewYear===nowYear && idx+1===nowMonth ? '#eef2ff' : 'transparent')};
                                        color:${(viewYear===selYear && idx+1===selMonth) ? 'white' : (viewYear===nowYear && idx+1===nowMonth ? '#4338ca' : '#374151')};
                                        box-shadow:${(viewYear===selYear && idx+1===selMonth) ? '0 4px 12px rgba(79,70,229,0.35)' : 'none'};
                                    `"
                                    x-text="m"
                                    @mouseover="if(!isPast(viewYear,idx+1)&&!isTooFar(viewYear,idx+1)&&!(viewYear===selYear&&idx+1===selMonth)){$el.style.background='#f1f5f9'}"
                                    @mouseout="if(!(viewYear===selYear&&idx+1===selMonth)){$el.style.background=(viewYear===nowYear&&idx+1===nowMonth)?'#eef2ff':'transparent'}">
                                </button>
                            </template>
                        </div>

                    </div>
                </template>
            </div>

            <button wire:click="nextWeek" type="button"
                class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-indigo-100 hover:text-indigo-600 flex items-center justify-center transition-all shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        {{-- 7-day grid --}}
        <div class="grid grid-cols-7 gap-1.5 p-3">
            @foreach($weekDays as $day)
            @php
                $dKey        = $day->format('Y-m-d');
                $isPast      = $day->copy()->endOfDay()->isPast();
                $hasSchedule = $weekActivity[$dKey] ?? false;
                $isSelected  = $dKey === $windowDay;
                $isDisabled  = $isPast || !$hasSchedule;
            @endphp
            <button wire:click="selectWindowDay('{{ $dKey }}')" @disabled($isDisabled)
                class="relative flex flex-col items-center py-3 rounded-xl transition-all
                    {{ $isSelected
                        ? 'bg-indigo-600 shadow-md'
                        : ($isDisabled
                            ? 'opacity-30 cursor-not-allowed'
                            : 'hover:bg-indigo-50 bg-white border border-slate-100') }}">
                <span class="text-[10px] font-bold uppercase tracking-wide leading-none
                    {{ $isSelected ? 'text-indigo-200' : 'text-slate-400' }}">
                    {{ $day->isoFormat('ddd') }}
                </span>
                <span class="text-base font-extrabold mt-1.5 leading-none
                    {{ $isSelected ? 'text-white' : 'text-slate-800' }}">
                    {{ $day->format('j') }}
                </span>
                @if(!$isSelected && !$isPast && $hasSchedule)
                    <span class="absolute bottom-1.5 w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                @endif
            </button>
            @endforeach
        </div>
    </div>

    {{-- Time slots --}}
    @php
        $dayKey    = $windowDays->first()->format('Y-m-d');
        $daySlots  = collect($windowSlots[$dayKey] ?? []);
        $available = $daySlots->where('available', true);
        $amSlots   = $available->filter(fn($s) => (int) explode(':', $s['time'])[0] < 12)->sortBy('time')->values();
        $pmSlots   = $available->filter(fn($s) => (int) explode(':', $s['time'])[0] >= 12)->sortBy('time')->values();
    @endphp

    @if($available->isEmpty())
        <div class="bg-slate-50 border border-slate-200 rounded-2xl py-10 px-6 text-center">
            <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-base font-bold text-slate-600">Sin disponibilidad este día</p>
            <p class="text-sm text-slate-400 mt-1">Probá con otro día</p>
        </div>
    @else
        <div class="space-y-5">
            @if($amSlots->isNotEmpty())
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Mañana</p>
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2.5">
                    @foreach($amSlots as $slot)
                    @php
                        [$sh,$sm] = explode(':', $slot['time']); $sh = (int)$sh; $h12 = $sh % 12 ?: 12;
                        $lbl = $h12.':'.str_pad($sm,2,'0',STR_PAD_LEFT).' AM';
                    @endphp
                    <button wire:click="selectSlot('{{ $dayKey }}', '{{ $slot['time'] }}')"
                        class="py-3 px-2 rounded-xl text-sm font-bold text-center border-2 transition-all active:scale-95
                               bg-white border-slate-200 text-slate-700
                               hover:bg-indigo-600 hover:text-white hover:border-indigo-600 hover:shadow-md">
                        {{ $lbl }}
                    </button>
                    @endforeach
                </div>
            </div>
            @endif
            @if($pmSlots->isNotEmpty())
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Tarde</p>
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2.5">
                    @foreach($pmSlots as $slot)
                    @php
                        [$sh,$sm] = explode(':', $slot['time']); $sh = (int)$sh; $h12 = $sh % 12 ?: 12;
                        $lbl = $h12.':'.str_pad($sm,2,'0',STR_PAD_LEFT).' PM';
                    @endphp
                    <button wire:click="selectSlot('{{ $dayKey }}', '{{ $slot['time'] }}')"
                        class="py-3 px-2 rounded-xl text-sm font-bold text-center border-2 transition-all active:scale-95
                               bg-white border-slate-200 text-slate-700
                               hover:bg-indigo-600 hover:text-white hover:border-indigo-600 hover:shadow-md">
                        {{ $lbl }}
                    </button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    @endif
    <p class="text-xs text-slate-400 text-center mt-6">Zona horaria local</p>
</div>
@endif

{{-- ══════════════════════════════════════════
     STEP 4 — Customer data
══════════════════════════════════════════ --}}
@if(!$booked && $step === 4)
<div class="px-6 pt-5 pb-6">

    {{-- Booking summary --}}
    <div class="rounded-2xl border-2 border-indigo-100 bg-indigo-50 p-4 mb-6">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-extrabold text-indigo-900 text-sm">{{ $selectedService->name }}</p>
                <p class="text-sm text-indigo-700 mt-0.5 capitalize">
                    {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }}
                </p>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    <span class="text-sm font-bold text-indigo-600">{{ $selectedTime }}</span>
                    <span class="text-indigo-300 text-xs">·</span>
                    <span class="text-xs text-indigo-500">{{ $selectedService->duration_minutes }} min</span>
                    @if($selectedService->price)
                        <span class="text-indigo-300 text-xs">·</span>
                        <span class="text-xs font-bold text-indigo-700">${{ number_format($selectedService->price, 0, ',', '.') }}</span>
                    @endif
                    @if($selectedStaffId)
                        @php $ctxStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
                        @if($ctxStaff)
                        <span class="text-indigo-300 text-xs">·</span>
                        <span class="flex items-center gap-1 text-xs text-indigo-700">
                            <span class="w-2 h-2 rounded-full" style="background-color: {{ $ctxStaff->color ?? '#4f46e5' }}"></span>
                            {{ $ctxStaff->name }}
                        </span>
                        @endif
                    @endif
                </div>
            </div>
            <button wire:click="backToStep(3)" class="text-xs font-bold text-indigo-500 hover:text-indigo-700 shrink-0 mt-0.5">
                Cambiar
            </button>
        </div>
    </div>

    {{-- Sub-step: phone input only --}}
    @if($phoneSubStep === 'input')
    <div x-data="{}"
         x-init="
             const saved = JSON.parse(localStorage.getItem('guapi_contact') || '{}');
             if (saved.phone && !$wire.customerPhone) {
                 $wire.set('customerPhone', saved.phone);
                 $wire.set('customerPhoneCode', saved.phoneCode || '+57');
             }
         ">
        <h2 class="text-lg font-extrabold text-slate-900 mb-5">¿Cuál es tu número?</h2>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Teléfono</label>
            <div class="flex gap-2">
                <select wire:model="customerPhoneCode"
                    class="border-2 border-slate-200 rounded-xl px-3 py-3 text-sm bg-slate-50 text-slate-900
                           focus:border-indigo-400 focus:outline-none transition-colors w-28 shrink-0 focus:bg-white">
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
                    <option value="+598">🇺🇾 +598</option>
                    <option value="+58">🇻🇪 +58</option>
                    <option value="+34">🇪🇸 +34</option>
                    <option value="+1">🇺🇸 +1</option>
                </select>
                <input wire:model="customerPhone"
                       wire:keydown.enter.prevent="lookupPhone"
                       type="tel" inputmode="numeric" placeholder="300 000 0000"
                       autocomplete="tel-national"
                    class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400
                           focus:border-indigo-400 focus:outline-none transition-colors bg-slate-50 focus:bg-white">
            </div>
            @error('customerPhone') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div class="mt-8">
            <button wire:click="lookupPhone" wire:loading.attr="disabled"
                class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white font-extrabold
                       py-4 rounded-xl transition-all text-sm"
                style="box-shadow: 0 6px 24px rgba(79,70,229,0.35)">
                <span wire:loading.remove wire:target="lookupPhone">Continuar →</span>
                <span wire:loading wire:target="lookupPhone" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    Buscando...
                </span>
            </button>
        </div>
    </div>{{-- end x-data --}}

    {{-- Sub-step: contact found — mostrar datos y confirmar directo --}}
    @elseif($phoneSubStep === 'found')
    <div class="py-2">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">¡Te encontramos!</h2>
                <p class="text-xs text-slate-400">Confirmá tus datos para continuar</p>
            </div>
        </div>

        {{-- Datos del contacto encontrado --}}
        <div class="bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 space-y-3 mb-6">
            <div class="flex items-center gap-3">
                <span class="text-slate-400 w-5 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </span>
                <span class="text-sm font-semibold text-slate-800">{{ $foundName }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-slate-400 w-5 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </span>
                <span class="text-sm font-semibold text-slate-800">{{ $customerPhoneCode }} {{ $customerPhone }}</span>
            </div>
            @if($foundEmail)
            <div class="flex items-center gap-3">
                <span class="text-slate-400 w-5 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <span class="text-sm font-semibold text-slate-800">{{ $foundEmail }}</span>
            </div>
            @endif
        </div>

        {{-- Botones --}}
        <button wire:click="confirm" wire:loading.attr="disabled"
            class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white font-extrabold
                   py-4 rounded-xl transition-all text-sm mb-3"
            style="box-shadow: 0 6px 24px rgba(79,70,229,0.35)">
            <span wire:loading.remove wire:target="confirm">Confirmar reserva →</span>
            <span wire:loading wire:target="confirm" class="flex items-center justify-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Reservando...
            </span>
        </button>

        <div class="flex gap-2">
            <button wire:click="registerAsNew"
                class="flex-1 border-2 border-slate-200 text-slate-500 hover:bg-slate-50 font-semibold py-2.5 rounded-xl transition-all text-xs">
                No soy yo
            </button>
            <button wire:click="$set('phoneSubStep', 'input')"
                class="flex-1 border-2 border-slate-200 text-slate-500 hover:bg-slate-50 font-semibold py-2.5 rounded-xl transition-all text-xs">
                Cambiar número
            </button>
        </div>
    </div>

    {{-- Sub-step: form (new or pre-filled) --}}
    @else
    <div>
        <h2 class="text-lg font-extrabold text-slate-900 mb-5">Tus datos</h2>
        <div class="space-y-4">

            {{-- Nombre --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">
                    Nombre completo <span class="text-red-400">*</span>
                </label>
                <input wire:model="customerName" type="text" placeholder="María García"
                    autocomplete="name"
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400
                           focus:border-indigo-400 focus:outline-none transition-colors bg-slate-50 focus:bg-white">
                @error('customerName') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            {{-- Teléfono --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">
                    Teléfono <span class="text-red-400">*</span>
                </label>
                <div class="flex gap-2">
                    <select wire:model="customerPhoneCode"
                        class="border-2 border-slate-200 rounded-xl px-3 py-3 text-sm bg-slate-50 text-slate-900
                               focus:border-indigo-400 focus:outline-none transition-colors w-28 shrink-0 focus:bg-white">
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
                        <option value="+598">🇺🇾 +598</option>
                        <option value="+58">🇻🇪 +58</option>
                        <option value="+34">🇪🇸 +34</option>
                        <option value="+1">🇺🇸 +1</option>
                    </select>
                    <input wire:model="customerPhone"
                           type="tel" inputmode="numeric" placeholder="300 000 0000"
                           autocomplete="tel-national"
                        class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400
                               focus:border-indigo-400 focus:outline-none transition-colors bg-slate-50 focus:bg-white">
                </div>
                @error('customerPhone') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">
                    Email <span class="text-slate-400 normal-case font-normal">(opcional)</span>
                </label>
                <input wire:model="customerEmail" type="email" placeholder="maria@email.com"
                    autocomplete="email"
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400
                           focus:border-indigo-400 focus:outline-none transition-colors bg-slate-50 focus:bg-white">
                @error('customerEmail') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

        </div>
        <div class="mt-6">
            <button wire:click="confirm" wire:loading.attr="disabled"
                class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white font-extrabold
                       py-4 rounded-xl transition-all text-sm"
                style="box-shadow: 0 6px 24px rgba(79,70,229,0.35)">
                <span wire:loading.remove wire:target="confirm">Confirmar reserva →</span>
                <span wire:loading wire:target="confirm" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    Reservando...
                </span>
            </button>
            <p class="text-center text-xs text-slate-400 mt-3">Al confirmar recibirás un email de confirmación</p>
        </div>
    </div>
    @endif

</div>
@endif

{{-- ══════════════════════════════════════════
     SUCCESS
══════════════════════════════════════════ --}}
@if($booked)
<div class="px-8 pt-8 pb-14"
     x-data="{}"
     x-init="localStorage.setItem('guapi_contact', JSON.stringify({ name: @js($customerName), phone: @js($customerPhone), phoneCode: @js($customerPhoneCode), email: @js($customerEmail) }))">

    {{-- Success icon + headline --}}
    <div class="text-center mb-7">
        {{-- Outer glow ring → icon --}}
        <div class="mx-auto mb-5" style="width:88px; height:88px; border-radius:50%; background:rgba(99,102,241,0.12); display:flex; align-items:center; justify-content:center">
            <div style="width:68px; height:68px; border-radius:50%; background:linear-gradient(135deg,#4f46e5,#6366f1); box-shadow:0 10px 28px rgba(79,70,229,0.38); display:flex; align-items:center; justify-content:center">
                <svg style="width:30px;height:30px;color:#fff" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 leading-tight mb-1.5">¡Reserva recibida!</h2>
        <p class="text-sm text-slate-400 leading-relaxed">Revisá tu email para la confirmación</p>
    </div>

    {{-- Booking detail card --}}
    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 mb-5 space-y-4">
        <div class="flex items-center gap-3.5">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Servicio</p>
                <p class="text-sm font-bold text-slate-900">{{ $selectedService->name }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Fecha y hora</p>
                <p class="text-sm font-semibold text-slate-800 capitalize">
                    {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd D [de] MMMM') }}
                    · {{ $selectedTime }}
                </p>
            </div>
        </div>

        @if($selectedStaffId)
            @php $bookedStaff = $staffMembers->firstWhere('id', $selectedStaffId); @endphp
            @if($bookedStaff)
            <div class="flex items-center gap-3.5">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Profesional</p>
                    <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $bookedStaff->color ?? '#4f46e5' }}"></span>
                        {{ $bookedStaff->name }}
                    </p>
                </div>
            </div>
            @endif
        @endif
    </div>

    {{-- New booking button --}}
    <button wire:click="startOver"
        class="w-full flex items-center justify-center gap-2 py-4 rounded-2xl border-2 border-slate-200
               text-sm font-bold text-slate-600 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nueva reserva
    </button>

</div>
@endif

</div>
