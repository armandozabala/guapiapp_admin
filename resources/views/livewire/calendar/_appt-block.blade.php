@php
    $colPct   = $colPct ?? 0;
    $widthPct = $widthPct ?? 100;

    // Attendance takes priority over status for color
    // attendance: attended=blue, no_show=purple
    // status: confirmed=green, pending=amber, cancelled=gray
    $colorKey = $appt->attendance ?? $appt->status;
    $color = match($colorKey) {
        'attended'  => '#2563eb',
        'no_show'   => '#7c3aed',
        'confirmed' => '#16a34a',
        'pending'   => '#d97706',
        default     => '#9ca3af', // cancelled
    };
    $bgColor = match($colorKey) {
        'attended'  => '#dbeafe',
        'no_show'   => '#ede9fe',
        'confirmed' => '#dcfce7',
        'pending'   => '#fef3c7',
        default     => '#f3f4f6', // cancelled
    };

    $ps           = $appt->payment_status;
    $abonoPayment = $appt->payments->where('type', 'abono')->first();
    $finalPayment = $appt->payments->where('type', 'final')->first();
    $servicePrice = $appt->service?->price;

    if ($ps === 'paid') {
        $payBg     = '#16a34a';
        $totalPaid = ($finalPayment?->amount ?? 0) + ($abonoPayment?->amount ?? 0);
        $payAmount = $totalPaid > 0 ? '$'.number_format($totalPaid, 0, ',', '.') : '';
        $payExtra  = '';
    } elseif ($ps === 'partial') {
        $payBg     = '#d97706';
        $abonoAmt  = $abonoPayment?->amount ?? 0;
        $payAmount = $abonoAmt > 0 ? '$'.number_format($abonoAmt, 0, ',', '.') : '';
        $pending   = $servicePrice ? max(0, $servicePrice - $abonoAmt) : null;
        $payExtra  = $pending > 0 ? 'Resta $'.number_format($pending, 0, ',', '.') : '';
    } else {
        $payBg     = '#dc2626';
        $payAmount = $servicePrice ? '$'.number_format($servicePrice, 0, ',', '.') : '';
        $payExtra  = '';
    }

    $payInitial = $ps === 'paid' ? 'P' : ($ps === 'partial' ? 'A' : 'S');
    $tipLines   = [];
    if ($ps === 'paid') {
        $tipLines[] = ['label' => 'Estado', 'value' => '✓ Pagado'];
        if ($payAmount) $tipLines[] = ['label' => 'Total', 'value' => $payAmount, 'bold' => true];
    } elseif ($ps === 'partial') {
        $tipLines[] = ['label' => 'Estado', 'value' => 'Abonado'];
        if ($payAmount) $tipLines[] = ['label' => 'Abono', 'value' => $payAmount];
        if ($payExtra)  $tipLines[] = ['label' => 'Resta',  'value' => str_replace('Resta ', '', $payExtra), 'bold' => true];
    } else {
        $tipLines[] = ['label' => 'Estado', 'value' => 'Sin pago'];
        if ($payAmount) $tipLines[] = ['label' => 'Total',  'value' => $payAmount, 'bold' => true];
    }

    $px = $height < 30 ? 'px-1.5' : 'px-2';
    $py = $height < 30 ? 'pt-0.5 pb-0.5' : 'pt-1 pb-1';
@endphp
<div class="absolute rounded shadow-sm border-l-[3px] z-10 group/appt cursor-pointer
            hover:shadow-md hover:brightness-95 transition-all flex
            {{ $appt->isPending() ? 'opacity-80' : '' }}
            {{ $appt->isCancelled() ? 'opacity-40' : '' }}"
     style="top: {{ $top + 12 }}px;
            height: {{ $height - 2 }}px;
            left: calc({{ $colPct }}% + 4px);
            width: calc({{ $widthPct }}% - 8px);
            background-color: {{ $bgColor }};
            border-left-color: {{ $color }};
            {{ $appt->isPending() ? 'border-left-style: dashed;' : '' }}"
     wire:click="openEdit({{ $appt->id }})">

    <div class="flex-1 min-w-0 {{ $px }} {{ $py }} flex flex-col justify-between rounded-l overflow-hidden">

        {{-- TIER 1: < 26px --}}
        @if($height < 26)
            <div class="flex items-center gap-1 min-w-0">
                <span class="font-bold leading-none truncate shrink-0" style="font-size:9px; color:{{ $color }}">
                    {{ $appt->scheduled_at->format('g:i a') }}
                </span>
                <span class="leading-none truncate" style="font-size:9px; color:{{ $color }}; opacity:0.8">
                    {{ $appt->contact->name ?? $appt->contact->phone }}
                </span>
            </div>

        {{-- TIER 2: 26-44px --}}
        @elseif($height < 44)
            <div class="flex items-center gap-1 min-w-0">
                <button wire:click.stop="askCancel({{ $appt->id }})"
                    class="shrink-0 w-4 h-4 rounded flex items-center justify-center opacity-0 group-hover/appt:opacity-100 transition-opacity hover:bg-red-100" title="Cancelar">
                    <svg class="w-2.5 h-2.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <span class="font-bold leading-tight shrink-0" style="font-size:10px; color:{{ $color }}">{{ $appt->scheduled_at->format('g:i a') }}</span>
                <span class="leading-tight truncate font-semibold" style="font-size:10px; color:{{ $color }}">{{ $appt->contact->name ?? $appt->contact->phone }}</span>
                <span class="leading-tight truncate shrink-0" style="font-size:10px; color:{{ $color }}; opacity:0.65">· {{ $appt->service?->name ?? '—' }}</span>
            </div>

        {{-- TIER 3: 44-65px --}}
        @elseif($height < 65)
            <div>
                <div class="flex items-start justify-between gap-1">
                    <div class="min-w-0 flex-1">
                        <div class="font-bold leading-tight truncate text-xs" style="color:{{ $color }}">
                            {{ $appt->scheduled_at->format('g:i a') }} · {{ $appt->contact->name ?? $appt->contact->phone }}
                        </div>
                        <div class="leading-tight truncate mt-0.5" style="font-size:10px; color:{{ $color }}; opacity:0.75">
                            {{ $appt->service?->name ?? '—' }}@if($appt->staffMember) · {{ $appt->staffMember->name }}@endif
                        </div>
                    </div>
                    <button wire:click.stop="askCancel({{ $appt->id }})"
                        class="shrink-0 w-4 h-4 rounded flex items-center justify-center opacity-0 group-hover/appt:opacity-100 transition-opacity hover:bg-red-100" title="Cancelar">
                        <svg class="w-2.5 h-2.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            @php
                $statusLabel = $appt->attendance
                    ? ($appt->attendance === 'attended' ? 'Asistió' : 'No asistió')
                    : match($appt->status) {
                        'pending'   => 'Pendiente',
                        'confirmed' => 'Confirmada',
                        default     => 'Cancelada',
                    };
            @endphp
            <div class="flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color:{{ $color }}"></span>
                <span style="font-size:9px; color:{{ $color }}; opacity:0.8" class="leading-none">{{ $statusLabel }}</span>
            </div>

        {{-- TIER 4: 65-90px --}}
        @elseif($height < 90)
            <div class="flex items-start justify-between gap-1">
                <div class="min-w-0 flex-1">
                    <div class="font-bold leading-tight truncate text-xs" style="color:{{ $color }}">
                        {{ $appt->scheduled_at->format('g:i a') }} · {{ $appt->contact->name ?? $appt->contact->phone }}
                    </div>
                    <div class="text-xs leading-tight truncate mt-0.5 font-medium" style="color:{{ $color }}; opacity:0.75">
                        {{ $appt->service?->name ?? '—' }}
                    </div>
                    @if($appt->staffMember)
                        <div class="flex items-center gap-1 mt-0.5">
                            @if($appt->staffMember->avatar_path)
                                <img src="{{ asset('uploads/' . $appt->staffMember->avatar_path) }}"
                                     class="w-3 h-3 rounded-full object-cover shrink-0 border border-white/50">
                            @else
                                <span class="w-2 h-2 rounded-full shrink-0" style="background-color:{{ $appt->staffMember->color }}"></span>
                            @endif
                            <span class="leading-tight truncate font-medium" style="font-size:10px; color:{{ $color }}; opacity:0.7">{{ $appt->staffMember->name }}</span>
                        </div>
                    @endif
                </div>
                <button wire:click.stop="askCancel({{ $appt->id }})"
                    class="shrink-0 w-5 h-5 rounded-lg flex items-center justify-center opacity-0 group-hover/appt:opacity-100 transition-opacity hover:bg-red-100" title="Cancelar">
                    <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @php
                $statusLabel = $appt->attendance
                    ? ($appt->attendance === 'attended' ? 'Asistió' : 'No asistió')
                    : match($appt->status) {
                        'pending'   => 'Pendiente',
                        'confirmed' => 'Confirmada',
                        default     => 'Cancelada',
                    };
            @endphp
            <div class="flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color:{{ $color }}"></span>
                <span class="text-[9px] font-medium leading-none" style="color:{{ $color }}">
                    {{ $statusLabel }}
                </span>
            </div>

        {{-- TIER 5: >= 90px --}}
        @else
            <div class="flex items-start justify-between gap-1">
                <div class="min-w-0 flex-1">
                    <div class="font-bold leading-tight truncate text-xs" style="color:{{ $color }}">
                        {{ $appt->scheduled_at->format('g:i a') }} · {{ $appt->contact->name ?? $appt->contact->phone }}
                    </div>
                    <div class="text-xs leading-tight truncate mt-0.5 font-medium" style="color:{{ $color }}; opacity:0.75">
                        {{ $appt->service?->name ?? '—' }}
                    </div>
                    @if($appt->staffMember)
                        <div class="flex items-center gap-1 mt-0.5">
                            @if($appt->staffMember->avatar_path)
                                <img src="{{ asset('uploads/' . $appt->staffMember->avatar_path) }}"
                                     class="w-4 h-4 rounded-full object-cover shrink-0 border border-white/50">
                            @else
                                <span class="w-2 h-2 rounded-full shrink-0" style="background-color:{{ $appt->staffMember->color }}"></span>
                            @endif
                            <span class="leading-tight truncate font-medium" style="font-size:10px; color:{{ $color }}; opacity:0.7">{{ $appt->staffMember->name }}</span>
                        </div>
                    @elseif(isset($staffMembers) && $staffMembers->isNotEmpty())
                        <div class="flex items-center gap-1 mt-0.5">
                            <svg class="w-2.5 h-2.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                            <span class="text-[10px] leading-tight font-medium text-amber-600">Sin asignar</span>
                        </div>
                    @endif
                    <div class="text-[10px] leading-tight truncate mt-0.5" style="color:{{ $color }}; opacity:0.5">
                        {{ $appt->client?->name ?? '—' }}
                    </div>
                </div>
                <button wire:click.stop="askCancel({{ $appt->id }})"
                    class="shrink-0 w-5 h-5 rounded-lg flex items-center justify-center opacity-0 group-hover/appt:opacity-100 transition-opacity hover:bg-red-100" title="Cancelar">
                    <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @php
                $statusLabel5 = $appt->attendance
                    ? ($appt->attendance === 'attended' ? 'Asistió' : 'No asistió')
                    : match($appt->status) {
                        'pending'   => 'Pendiente',
                        'confirmed' => 'Confirmada',
                        default     => 'Cancelada',
                    };
            @endphp
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color:{{ $color }}"></span>
                    <span class="text-[9px] font-medium leading-none" style="color:{{ $color }}">
                        {{ $statusLabel5 }}
                    </span>
                </div>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-white font-semibold leading-none shrink-0"
                      style="font-size:9px; background-color:{{ $payBg }}">
                    @if($ps === 'paid') ✓ Pagado
                    @elseif($ps === 'partial') ½ Abono
                    @else $ Sin pago
                    @endif
                </span>
            </div>
        @endif

    </div>

    {{-- Franja derecha de pago + tooltip --}}
    <div x-data="{ show: false, tx: 0, ty: 0 }"
         @mouseenter="show = true"
         @mouseleave="show = false"
         @mousemove="tx = $event.clientX; ty = $event.clientY"
         class="shrink-0 w-7 rounded-r self-stretch flex flex-col items-center justify-center"
         style="background-color: {{ $payBg }};"
         wire:click.stop>
        <span class="text-white font-bold select-none pointer-events-none"
              style="font-size:{{ $height < 40 ? '9px' : '11px' }}; writing-mode:vertical-rl; text-orientation:mixed; letter-spacing:0.05em;">
            {{ $payInitial }}
        </span>
        <template x-teleport="body">
            <div x-show="show"
                 :style="`position:fixed; left:${tx - 165}px; top:${ty - 16}px; z-index:9999; pointer-events:none; min-width:150px; border-radius:12px; padding:10px 12px; box-shadow:0 8px 24px rgba(0,0,0,0.25); background:{{ $payBg }};`">
                @foreach($tipLines as $line)
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom: {{ !$loop->last ? '6px' : '0' }};">
                        <span style="font-size:11px; color:rgba(255,255,255,0.7); font-weight:400; white-space:nowrap;">{{ $line['label'] }}</span>
                        <span style="font-size:11px; color:#fff; font-weight:{{ ($line['bold'] ?? false) ? '700' : '600' }}; white-space:nowrap;">{{ $line['value'] }}</span>
                    </div>
                @endforeach
                <span style="position:absolute; left:100%; top:50%; transform:translateY(-50%); width:0; height:0; border-top:6px solid transparent; border-bottom:6px solid transparent; border-left:6px solid {{ $payBg }};"></span>
            </div>
        </template>
    </div>

</div>
