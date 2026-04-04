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
        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4">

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
