<div class="flex flex-col overflow-auto h-full bg-gray-50/80">

    {{-- ── Welcome banner ──────────────────────────────────────────── --}}
    <div class="shrink-0 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 px-6 py-6 sm:py-8 relative overflow-hidden">
        {{-- Decorative blobs --}}
        <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full opacity-10 {{ $user->isSuperAdmin() ? 'bg-rose-400' : 'bg-indigo-400' }}"></div>
        <div class="absolute bottom-0 left-1/3 w-24 h-24 rounded-full opacity-5 {{ $user->isSuperAdmin() ? 'bg-rose-300' : 'bg-indigo-300' }}"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-widest {{ $user->isSuperAdmin() ? 'text-rose-400' : 'text-indigo-400' }} mb-1">
                    {{ now()->translatedFormat('l, j \d\e F') }}
                </p>
                <h1 class="text-xl sm:text-2xl font-bold text-white leading-tight">
                    Hola, {{ explode(' ', $user->name)[0] }} 👋
                </h1>
                <p class="text-sm text-gray-400 mt-1">
                    @if($user->isSuperAdmin())
                        Panel de administración general
                    @else
                        Aquí está el resumen de hoy
                    @endif
                </p>
            </div>

            @if($user->isSuperAdmin())
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <select wire:model.live="filterTenantId"
                        class="flex-1 sm:flex-none border border-white/10 rounded-xl px-3.5 py-2.5 text-sm bg-white/10 text-white placeholder-gray-400 focus:ring-2 focus:ring-rose-400 focus:border-transparent outline-none sm:min-w-52">
                        <option value="" class="text-gray-900">Todas las organizaciones</option>
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}" class="text-gray-900">{{ $tenant->name }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('calendar') }}" wire:navigate
                       class="inline-flex items-center gap-2 px-4 py-2.5 {{ $user->isSuperAdmin() ? 'bg-rose-500 hover:bg-rose-400' : 'bg-indigo-500 hover:bg-indigo-400' }} text-white text-sm font-semibold rounded-xl transition shadow-lg shadow-indigo-900/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Nueva cita
                    </a>
                    <a href="{{ route('inbox') }}" wire:navigate
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white text-sm font-medium rounded-xl transition border border-white/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        Bandeja
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- ── Content ───────────────────────────────────────────────── --}}
    <div class="flex-1 p-4 sm:p-6 space-y-5">

        {{-- ── Stats ─────────────────────────────────────────────── --}}
        @if($user->isSuperAdmin())

        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-3 sm:gap-4">

            @php
                $saCards = [
                    ['route' => 'superadmin.tenants',   'color' => 'rose',   'label' => 'Organizaciones',     'value' => $totalTenants,              'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
                    ['route' => 'superadmin.clients',   'color' => 'emerald','label' => 'Negocios activos',   'value' => $activeClients,             'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                    ['route' => 'superadmin.users',     'color' => 'blue',   'label' => 'Usuarios',           'value' => $totalUsers,                'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['route' => 'superadmin.stats',     'color' => 'orange', 'label' => 'Citas hoy',          'value' => $todayAppointments,         'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ];
                $colorMap = [
                    'rose'    => ['bg' => 'bg-rose-100',    'text' => 'text-rose-700',    'hover' => 'group-hover:text-rose-600'],
                    'emerald' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'hover' => 'group-hover:text-emerald-600'],
                    'blue'    => ['bg' => 'bg-blue-100',    'text' => 'text-blue-700',    'hover' => 'group-hover:text-blue-600'],
                    'orange'  => ['bg' => 'bg-orange-100',  'text' => 'text-orange-700',  'hover' => 'group-hover:text-orange-600'],
                ];
            @endphp

            @foreach($saCards as $card)
                @php $c = $colorMap[$card['color']]; @endphp
                <a href="{{ route($card['route']) }}" wire:navigate
                   class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 {{ $c['bg'] }} rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $card['icon'] }}"/>
                            </svg>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 {{ $c['hover'] }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                    <div class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight tabular-nums">{{ $card['value'] }}</div>
                    <div class="text-xs sm:text-sm text-gray-500 mt-1">{{ $card['label'] }}</div>
                </a>
            @endforeach

            {{-- WA card (special) --}}
            <a href="{{ route('superadmin.wa-requests') }}" wire:navigate
               class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-green-700" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.558 4.121 1.533 5.851L.057 23.786a.5.5 0 00.616.637l6.059-1.527A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.907 0-3.698-.51-5.24-1.397l-.373-.222-3.865.974.947-3.77-.239-.386A9.94 9.94 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                        </svg>
                    </div>
                    @if($pendingWaRequests->isNotEmpty())
                        <span class="flex items-center gap-1 text-xs font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                            Nuevo
                        </span>
                    @else
                        <svg class="w-4 h-4 text-gray-200 group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    @endif
                </div>
                <div class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight tabular-nums">{{ $pendingWaRequests->count() }}</div>
                <div class="text-xs sm:text-sm text-gray-500 mt-1">WhatsApp pendientes</div>
            </a>

        </div>

        @else

        {{-- Non-SA stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

            @php
                $statCards = [
                    ['route' => 'inbox',    'color' => 'blue',   'label' => 'Conversaciones',  'value' => $openConversations, 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                    ['route' => 'calendar', 'color' => 'green',  'label' => 'Citas hoy',       'value' => $todayAppointments,  'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ];
                $nsColorMap = [
                    'blue'   => ['bg' => 'bg-blue-100',   'text' => 'text-blue-700',   'hover' => 'group-hover:text-blue-600'],
                    'green'  => ['bg' => 'bg-green-100',  'text' => 'text-green-700',  'hover' => 'group-hover:text-green-600'],
                    'indigo' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-700', 'hover' => 'group-hover:text-indigo-600'],
                ];
            @endphp

            @foreach($statCards as $card)
                @php $c = $nsColorMap[$card['color']]; @endphp
                <a href="{{ route($card['route']) }}" wire:navigate
                   class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 {{ $c['bg'] }} rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 {{ $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $card['icon'] }}"/>
                            </svg>
                        </div>
                        <svg class="w-4 h-4 text-gray-200 {{ $c['hover'] }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                    <div class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight tabular-nums">{{ $card['value'] }}</div>
                    <div class="text-xs sm:text-sm text-gray-500 mt-1">{{ $card['label'] }}</div>
                </a>
            @endforeach

            {{-- Mensajes sin leer --}}
            <a href="{{ route('inbox') }}" wire:navigate
               class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block
                   {{ $unreadMessages > 0 ? 'border-red-100 bg-red-50/30' : '' }}">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 {{ $unreadMessages > 0 ? 'bg-red-100' : 'bg-gray-100' }} rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 {{ $unreadMessages > 0 ? 'text-red-700' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    @if($unreadMessages > 0)
                        <span class="text-xs font-bold text-red-500 bg-red-100 px-2 py-0.5 rounded-full">nuevo</span>
                    @else
                        <svg class="w-4 h-4 text-gray-200 group-hover:text-gray-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    @endif
                </div>
                <div class="text-2xl sm:text-3xl font-bold {{ $unreadMessages > 0 ? 'text-red-600' : 'text-gray-900' }} tracking-tight tabular-nums">{{ $unreadMessages }}</div>
                <div class="text-xs sm:text-sm text-gray-500 mt-1">Sin leer</div>
            </a>

            {{-- Negocios --}}
            @if($user->isAdmin())
                <a href="{{ route('clients.index') }}" wire:navigate
                   class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                    <div class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight tabular-nums">{{ $activeClients }}</div>
                    <div class="text-xs sm:text-sm text-gray-500 mt-1">Negocios activos</div>
                </a>
            @else
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-gray-100 block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight tabular-nums">{{ $activeClients }}</div>
                    <div class="text-xs sm:text-sm text-gray-500 mt-1">Negocios activos</div>
                </div>
            @endif

        </div>
        @endif

        {{-- ── Lower content ─────────────────────────────────────── --}}
        @if($user->isSuperAdmin())

            @if($pendingWaRequests->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-gray-900 text-sm">Solicitudes de WhatsApp</h2>
                        <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $pendingWaRequests->count() }}
                        </span>
                    </div>
                    <a href="{{ route('superadmin.wa-requests') }}" wire:navigate
                       class="text-xs text-indigo-600 hover:text-indigo-700 font-semibold flex items-center gap-1">
                        Ver todas
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="divide-y divide-gray-50">
                    @foreach($pendingWaRequests as $req)
                        <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50/60 transition-colors">
                            <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                                <span class="text-green-700 text-sm font-bold">
                                    {{ strtoupper(mb_substr($req->client->name ?? '?', 0, 1)) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-sm text-gray-900 truncate">{{ $req->client->name ?? '—' }}</span>
                                    <span class="text-xs text-gray-400 shrink-0">{{ $req->created_at->diffForHumans(short: true) }}</span>
                                </div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs text-gray-400 truncate">{{ $req->tenant->name ?? '—' }}</span>
                                    <span class="text-gray-300">·</span>
                                    <span class="text-xs font-mono text-gray-500">{{ $req->requested_phone }}</span>
                                </div>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0
                                {{ $req->status === 'processing' ? 'bg-blue-50 text-blue-600' : 'bg-amber-50 text-amber-600' }}">
                                {{ $req->statusLabel() }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="bg-white rounded-2xl border border-gray-100 px-6 py-10 text-center shadow-sm">
                <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-700">Sin solicitudes pendientes</p>
                <p class="text-xs text-gray-400 mt-1">Todo al día con WhatsApp</p>
            </div>
            @endif

        @else

        {{-- Two-column: conversations + quick panel --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5">

            {{-- Conversaciones recientes (2/3) --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-gray-900 text-sm">Conversaciones recientes</h2>
                    </div>
                    <a href="{{ route('inbox') }}" wire:navigate
                       class="text-xs text-indigo-600 hover:text-indigo-700 font-semibold flex items-center gap-1">
                        Ver todas
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                @forelse($recentConversations as $conv)
                    <a href="{{ route('inbox') }}" wire:navigate
                       class="flex items-center gap-3.5 px-5 py-3.5 border-b border-gray-50 last:border-0 hover:bg-gray-50/70 transition-colors block">
                        <div class="w-9 h-9 bg-indigo-100 rounded-full flex items-center justify-center shrink-0">
                            <span class="text-sm font-bold text-indigo-600">
                                {{ strtoupper(substr($conv->contact->name ?? $conv->contact->phone, 0, 1)) }}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-sm text-gray-900 truncate">
                                    {{ $conv->contact->name ?? $conv->contact->phone }}
                                </span>
                                <span class="text-xs text-gray-400 shrink-0">
                                    {{ $conv->last_message_at?->diffForHumans(short: true) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 mt-0.5">
                                @if($conv->client)
                                    <span class="text-xs font-medium text-gray-400 shrink-0">{{ $conv->client->name }}</span>
                                    <span class="text-gray-200">·</span>
                                @endif
                                <span class="text-xs text-gray-400 truncate">{{ $conv->last_message_body ?? '...' }}</span>
                            </div>
                        </div>
                        @if($conv->unread_count > 0)
                            <span class="bg-red-500 text-white text-xs font-bold rounded-full min-w-[20px] h-5 flex items-center justify-center px-1.5 shrink-0">
                                {{ $conv->unread_count }}
                            </span>
                        @endif
                    </a>
                @empty
                    <div class="flex flex-col items-center justify-center py-14 text-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-500">Sin conversaciones abiertas</p>
                        <p class="text-xs text-gray-400 mt-1">Todo tranquilo por aquí</p>
                    </div>
                @endforelse
            </div>

            {{-- Panel lateral (1/3) --}}
            <div class="space-y-4">

                {{-- Hoy en agenda --}}
                <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-2xl p-5 text-white shadow-lg shadow-indigo-200">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="font-semibold text-sm">Hoy en agenda</span>
                        </div>
                        <a href="{{ route('calendar') }}" wire:navigate
                           class="text-xs text-white/70 hover:text-white font-medium flex items-center gap-1 transition-colors">
                            Ver
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                    <div class="flex items-end gap-2">
                        <span class="text-5xl font-bold tracking-tight tabular-nums">{{ $todayAppointments }}</span>
                        <span class="text-sm text-white/60 pb-1.5">{{ $todayAppointments === 1 ? 'cita' : 'citas' }}</span>
                    </div>
                    <p class="text-xs text-white/50 mt-1.5">{{ now()->translatedFormat('l, j \d\e F') }}</p>
                </div>

                {{-- Acciones rápidas --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                    <h3 class="font-semibold text-gray-700 text-xs uppercase tracking-widest mb-3">Acciones rápidas</h3>
                    <div class="space-y-1.5">
                        <a href="{{ route('calendar') }}" wire:navigate
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-indigo-50 transition-colors group">
                            <div class="w-7 h-7 bg-indigo-100 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-indigo-200 transition-colors">
                                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-indigo-700">Nueva cita</span>
                            <svg class="w-3.5 h-3.5 text-gray-300 ml-auto group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <a href="{{ route('inbox') }}" wire:navigate
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-blue-50 transition-colors group">
                            <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-blue-200 transition-colors">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Bandeja de entrada</span>
                            <svg class="w-3.5 h-3.5 text-gray-300 ml-auto group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <a href="{{ route('reports.payments') }}" wire:navigate
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl hover:bg-green-50 transition-colors group">
                            <div class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-green-200 transition-colors">
                                <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-green-700">Ver cobros</span>
                            <svg class="w-3.5 h-3.5 text-gray-300 ml-auto group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>

            </div>

        </div>
        @endif

    </div>

</div>
