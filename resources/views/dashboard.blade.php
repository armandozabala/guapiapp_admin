<div class="flex flex-col overflow-auto h-full bg-gray-50">

    {{-- ── Welcome bar ──────────────────────────────────────────── --}}
    <div class="bg-white border-b border-gray-200 shrink-0">
        <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Bienvenido, {{ $user->name }}</h1>
                <p class="text-sm text-gray-400 mt-0.5">{{ now()->translatedFormat('l, j \d\e F \d\e Y') }}</p>
            </div>

            @if($user->isSuperAdmin())
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <label class="text-sm text-gray-500 whitespace-nowrap shrink-0">Organización:</label>
                    <select wire:model.live="filterTenantId"
                        class="flex-1 sm:flex-none border border-gray-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-rose-400 focus:border-transparent outline-none bg-white text-gray-700 sm:min-w-52">
                        <option value="">Todas las organizaciones</option>
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('calendar') }}" wire:navigate
                       class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Nueva cita
                    </a>
                    <a href="{{ route('inbox') }}" wire:navigate
                       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition-colors">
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
    <div class="flex-1 p-6 space-y-6">

        {{-- ── Stats ─────────────────────────────────────────────── --}}
        @if($user->isSuperAdmin())

        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">

            <a href="{{ route('superadmin.tenants') }}" wire:navigate
               class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 bg-purple-50 rounded-xl flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                    </div>
                    <svg class="w-4 h-4 text-gray-200 group-hover:text-purple-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $totalTenants }}</div>
                <div class="text-sm text-gray-500 mt-1">Organizaciones</div>
            </a>

            <a href="{{ route('superadmin.clients') }}" wire:navigate
               class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <svg class="w-4 h-4 text-gray-200 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $activeClients }}</div>
                <div class="text-sm text-gray-500 mt-1">Negocios activos</div>
            </a>

            <a href="{{ route('superadmin.users') }}" wire:navigate
               class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <svg class="w-4 h-4 text-gray-200 group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $totalUsers }}</div>
                <div class="text-sm text-gray-500 mt-1">Usuarios totales</div>
            </a>

            <a href="{{ route('superadmin.stats') }}" wire:navigate
               class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 bg-orange-50 rounded-xl flex items-center justify-center group-hover:bg-orange-100 transition-colors">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <svg class="w-4 h-4 text-gray-200 group-hover:text-orange-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $todayAppointments }}</div>
                <div class="text-sm text-gray-500 mt-1">Citas hoy</div>
            </a>

            <a href="{{ route('superadmin.wa-requests') }}" wire:navigate
               class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block relative">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 bg-green-50 rounded-xl flex items-center justify-center group-hover:bg-green-100 transition-colors">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.558 4.121 1.533 5.851L.057 23.786a.5.5 0 00.616.637l6.059-1.527A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.907 0-3.698-.51-5.24-1.397l-.373-.222-3.865.974.947-3.77-.239-.386A9.94 9.94 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                        </svg>
                    </div>
                    @if($pendingWaRequests->isNotEmpty())
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                    @else
                        <svg class="w-4 h-4 text-gray-200 group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    @endif
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $pendingWaRequests->count() }}</div>
                <div class="text-sm text-gray-500 mt-1">WhatsApp pendientes</div>
            </a>

        </div>

        @else

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            <a href="{{ route('inbox') }}" wire:navigate
               class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <svg class="w-4 h-4 text-gray-200 group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $openConversations }}</div>
                <div class="text-sm text-gray-500 mt-1">Conversaciones abiertas</div>
            </a>

            <a href="{{ route('inbox') }}" wire:navigate
               class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 {{ $unreadMessages > 0 ? 'bg-red-50' : 'bg-gray-50' }} rounded-xl flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5 {{ $unreadMessages > 0 ? 'text-red-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    @if($unreadMessages > 0)
                        <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded-full">nuevo</span>
                    @else
                        <svg class="w-4 h-4 text-gray-200 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    @endif
                </div>
                <div class="text-3xl font-bold {{ $unreadMessages > 0 ? 'text-red-600' : 'text-gray-900' }} tracking-tight">{{ $unreadMessages }}</div>
                <div class="text-sm text-gray-500 mt-1">Mensajes sin leer</div>
            </a>

            <a href="{{ route('calendar') }}" wire:navigate
               class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-11 h-11 bg-green-50 rounded-xl flex items-center justify-center group-hover:bg-green-100 transition-colors">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <svg class="w-4 h-4 text-gray-200 group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $todayAppointments }}</div>
                <div class="text-sm text-gray-500 mt-1">Citas hoy</div>
            </a>

            @if($user->isAdmin())
                <a href="{{ route('clients.index') }}" wire:navigate
                   class="bg-white rounded-2xl p-5 border border-gray-100 hover:shadow-md hover:border-gray-200 transition-all group block">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 bg-indigo-50 rounded-xl flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <svg class="w-4 h-4 text-gray-200 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $activeClients }}</div>
                    <div class="text-sm text-gray-500 mt-1">Negocios activos</div>
                </a>
            @else
                <div class="bg-white rounded-2xl p-5 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 bg-indigo-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 tracking-tight">{{ $activeClients }}</div>
                    <div class="text-sm text-gray-500 mt-1">Negocios activos</div>
                </div>
            @endif

        </div>
        @endif

        {{-- ── Lower content ─────────────────────────────────────── --}}
        @if($user->isSuperAdmin())

            {{-- WA Requests --}}
            @if($pendingWaRequests->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-gray-900">Solicitudes de WhatsApp</h2>
                        <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $pendingWaRequests->count() }}
                        </span>
                    </div>
                    <a href="{{ route('superadmin.wa-requests') }}" wire:navigate
                       class="text-sm text-indigo-600 hover:text-indigo-700 font-medium flex items-center gap-1">
                        Ver todas
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="divide-y divide-gray-50">
                    @foreach($pendingWaRequests as $req)
                        <div class="flex items-center gap-4 px-6 py-3.5">
                            <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                                <span class="text-green-700 text-sm font-bold">
                                    {{ strtoupper(mb_substr($req->client->name ?? '?', 0, 1)) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-medium text-sm text-gray-900 truncate">{{ $req->client->name ?? '—' }}</span>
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
            <div class="bg-white rounded-2xl border border-gray-100 px-6 py-10 text-center">
                <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-600">Sin solicitudes pendientes</p>
                <p class="text-xs text-gray-400 mt-1">Todo al día con WhatsApp</p>
            </div>
            @endif

        @else

        {{-- Two-column: conversations + quick panel --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Conversaciones recientes --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-gray-900">Conversaciones recientes</h2>
                    </div>
                    <a href="{{ route('inbox') }}" wire:navigate
                       class="text-sm text-indigo-600 hover:text-indigo-700 font-medium flex items-center gap-1">
                        Ver todas
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                @forelse($recentConversations as $conv)
                    <a href="{{ route('inbox') }}" wire:navigate
                       class="flex items-center gap-4 px-6 py-3.5 border-b border-gray-50 last:border-0 hover:bg-gray-50/60 transition-colors block">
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
                        <p class="text-sm font-medium text-gray-500">Sin conversaciones abiertas</p>
                        <p class="text-xs text-gray-400 mt-1">Todo tranquilo por aquí</p>
                    </div>
                @endforelse
            </div>

            {{-- Panel lateral: Hoy + Acciones --}}
            <div class="space-y-4">

                {{-- Citas de hoy --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 text-sm">Hoy en agenda</h3>
                        </div>
                        <a href="{{ route('calendar') }}" wire:navigate
                           class="text-xs text-indigo-600 hover:text-indigo-700 font-medium flex items-center gap-1">
                            Ver agenda
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                    <div class="flex items-end gap-2">
                        <span class="text-4xl font-bold text-gray-900 tracking-tight">{{ $todayAppointments }}</span>
                        <span class="text-sm text-gray-400 pb-1">{{ $todayAppointments === 1 ? 'cita' : 'citas' }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">{{ now()->translatedFormat('l, j \d\e F') }}</p>
                </div>

                {{-- Acciones rápidas --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Acciones rápidas</h3>
                    <div class="space-y-2">
                        <a href="{{ route('calendar') }}" wire:navigate
                           class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 hover:bg-indigo-50 hover:text-indigo-700 transition-colors group">
                            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:shadow-none transition-shadow shrink-0">
                                <svg class="w-4 h-4 text-gray-500 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-indigo-700">Nueva cita</span>
                        </a>
                        <a href="{{ route('inbox') }}" wire:navigate
                           class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 hover:bg-blue-50 hover:text-blue-700 transition-colors group">
                            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:shadow-none transition-shadow shrink-0">
                                <svg class="w-4 h-4 text-gray-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Ir a bandeja</span>
                        </a>
                        <a href="{{ route('reports.payments') }}" wire:navigate
                           class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 hover:bg-green-50 hover:text-green-700 transition-colors group">
                            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:shadow-none transition-shadow shrink-0">
                                <svg class="w-4 h-4 text-gray-500 group-hover:text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-green-700">Ver cobros</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>
        @endif

    </div>

</div>
