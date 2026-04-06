<div class="p-6 space-y-6 overflow-auto h-full">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Bienvenido, {{ $user->name }}</h1>
                <p class="text-gray-500 text-sm mt-1">{{ now()->translatedFormat('l, j \d\e F \d\e Y') }}</p>
            </div>

            @if($user->isSuperAdmin())
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <label class="text-sm text-gray-500 whitespace-nowrap">Organización:</label>
                <select wire:model.live="filterTenantId"
                    class="flex-1 sm:flex-none border border-gray-200 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition bg-white text-gray-700 sm:min-w-52">
                    <option value="">Todas las organizaciones</option>
                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
        </div>

        {{-- Stats --}}
        @if($user->isSuperAdmin())
        {{-- Stats superadmin: organizaciones, negocios, usuarios, citas hoy --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">

            <a href="{{ route('superadmin.tenants') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow block">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $totalTenants }}</div>
                <div class="text-sm text-gray-500 mt-1">Organizaciones</div>
            </a>

            <a href="{{ route('superadmin.clients') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow block">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $activeClients }}</div>
                <div class="text-sm text-gray-500 mt-1">Negocios activos</div>
            </a>

            <a href="{{ route('superadmin.users') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow block">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $totalUsers }}</div>
                <div class="text-sm text-gray-500 mt-1">Usuarios totales</div>
            </a>

            <a href="{{ route('superadmin.stats') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow block">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $todayAppointments }}</div>
                <div class="text-sm text-gray-500 mt-1">Citas hoy (global)</div>
            </a>

            <a href="{{ route('superadmin.wa-requests') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow block relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.558 4.121 1.533 5.851L.057 23.786a.5.5 0 00.616.637l6.059-1.527A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.907 0-3.698-.51-5.24-1.397l-.373-.222-3.865.974.947-3.77-.239-.386A9.94 9.94 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                        </svg>
                    </div>
                    @if($pendingWaRequests->isNotEmpty())
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                    @endif
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $pendingWaRequests->count() }}</div>
                <div class="text-sm text-gray-500 mt-1">WhatsApp pendientes</div>
            </a>

        </div>
        @else
        {{-- Stats admin/agente --}}
        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4">

            <div class="bg-white rounded-xl p-5 border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $openConversations }}</div>
                <div class="text-sm text-gray-500 mt-1">Conversaciones abiertas</div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $unreadMessages }}</div>
                <div class="text-sm text-gray-500 mt-1">Mensajes sin leer</div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $todayAppointments }}</div>
                <div class="text-sm text-gray-500 mt-1">Citas hoy</div>
            </div>

            <a href="{{ route('clients.index') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow block">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900">{{ $activeClients }}</div>
                <div class="text-sm text-gray-500 mt-1">Negocios activos</div>
            </a>

        </div>
        @endif

        {{-- Solicitudes WhatsApp pendientes (solo superadmin) --}}
        @if($user->isSuperAdmin() && $pendingWaRequests->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <h2 class="font-semibold text-gray-900">Solicitudes de WhatsApp</h2>
                    <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $pendingWaRequests->count() }}
                    </span>
                </div>
                <a href="{{ route('superadmin.wa-requests') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
                    Ver todas →
                </a>
            </div>

            @foreach($pendingWaRequests as $req)
                <div class="flex items-center gap-4 px-5 py-3.5 border-b border-gray-50 last:border-0">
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
                            <span class="text-xs font-mono text-gray-600">{{ $req->requested_phone }}</span>
                        </div>
                    </div>
                    <span class="text-xs font-semibold px-2 py-1 rounded-full shrink-0
                        {{ $req->status === 'processing' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $req->statusLabel() }}
                    </span>
                </div>
            @endforeach
        </div>
        @endif

        {{-- Conversaciones recientes (solo para admin/agente) --}}
        @if(!$user->isSuperAdmin())
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Conversaciones recientes</h2>
                <a href="{{ route('inbox') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
                    Ver todas →
                </a>
            </div>

            @forelse($recentConversations as $conv)
                <div class="flex items-center gap-4 px-5 py-3.5 border-b border-gray-50 last:border-0">
                    <div class="w-9 h-9 bg-gray-200 rounded-full flex items-center justify-center shrink-0">
                        <span class="text-sm font-semibold text-gray-600">
                            {{ strtoupper(substr($conv->contact->name ?? $conv->contact->phone, 0, 1)) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-sm text-gray-900 truncate">
                                {{ $conv->contact->name ?? $conv->contact->phone }}
                            </span>
                            <span class="text-xs text-gray-400 shrink-0 ml-2">
                                {{ $conv->last_message_at?->diffForHumans(short: true) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs text-gray-400 truncate">{{ $conv->client?->name }}</span>
                            <span class="text-gray-300">·</span>
                            <span class="text-xs text-gray-500 truncate">{{ $conv->last_message_body ?? '...' }}</span>
                        </div>
                    </div>
                    @if($conv->unread_count > 0)
                        <span class="bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 shrink-0">
                            {{ $conv->unread_count }}
                        </span>
                    @endif
                </div>
            @empty
                <div class="text-center py-10 text-gray-400">
                    <p class="text-sm">Sin conversaciones aún</p>
                </div>
            @endforelse
        </div>
        @endif

    </div>
</div>
