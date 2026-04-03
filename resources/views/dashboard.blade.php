<x-app-layout>
    @php
        $user = auth()->user();
        $clientIds = $user->isAdmin()
            ? \App\Models\Client::where('active', true)->pluck('id')
            : $user->clients()->where('active', true)->pluck('clients.id');

        $openConversations = \App\Models\Conversation::whereIn('client_id', $clientIds)
            ->where('status', 'open')->count();
        $unreadMessages = \App\Models\Conversation::whereIn('client_id', $clientIds)
            ->sum('unread_count');
        $activeClients = \App\Models\Client::whereIn('id', $clientIds)->count();
        $todayAppointments = \App\Models\Appointment::whereHas('client', fn($q) => $q->whereIn('id', $clientIds))
            ->whereDate('scheduled_at', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $recentConversations = \App\Models\Conversation::whereIn('client_id', $clientIds)
            ->with(['contact', 'client'])
            ->where('status', 'open')
            ->orderByDesc('last_message_at')
            ->limit(5)
            ->get();
    @endphp

    <div class="p-6 space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Bienvenido, {{ $user->name }} 👋</h1>
            <p class="text-gray-500 text-sm mt-1">{{ now()->format('l, d \d\e F \d\e Y') }}</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            <a href="{{ route('inbox') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow">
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
            </a>

            <a href="{{ route('inbox') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow">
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
            </a>

            <a href="{{ route('calendar') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow">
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
            </a>

            @if($user->isAdmin())
            <a href="{{ route('clients.index') }}" class="bg-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-shadow">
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
            @endif

        </div>

        {{-- Conversaciones recientes --}}
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">Conversaciones recientes</h2>
                <a href="{{ route('inbox') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
                    Ver todas →
                </a>
            </div>

            @forelse($recentConversations as $conv)
                <a href="{{ route('inbox') }}"
                   class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-0">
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
                            <span class="text-xs text-gray-400 truncate">{{ $conv->client->name }}</span>
                            <span class="text-gray-300">·</span>
                            <span class="text-xs text-gray-500 truncate">{{ $conv->last_message_body ?? '...' }}</span>
                        </div>
                    </div>
                    @if($conv->unread_count > 0)
                        <span class="bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 shrink-0">
                            {{ $conv->unread_count }}
                        </span>
                    @endif
                </a>
            @empty
                <div class="text-center py-10 text-gray-400">
                    <p class="text-sm">Sin conversaciones aún</p>
                </div>
            @endforelse
        </div>

    </div>
</x-app-layout>
