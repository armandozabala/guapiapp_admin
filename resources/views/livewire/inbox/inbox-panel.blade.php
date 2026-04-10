<div class="flex h-full overflow-hidden bg-white"
    x-data="{ delOpen: false, delId: null, delName: '' }"
    @keydown.escape.window="delOpen = false">
    <style>
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    </style>

    {{-- ── Columna izquierda: lista de conversaciones ──────── --}}
    <div class="w-full md:w-80 xl:w-96 flex flex-col border-r bg-white shrink-0 {{ $activeConversationId ? 'hidden md:flex' : 'flex' }}">

        {{-- Header bandeja --}}
        <div class="px-4 py-4 border-b bg-white shrink-0">
            <h1 class="text-lg font-bold text-gray-900 mb-3">Mensajes</h1>

            {{-- Filtros --}}
            <div class="flex gap-1 bg-gray-100 rounded-lg p-1">
                <button wire:click="setFilter('all')"
                    class="flex-1 px-3 py-1.5 rounded-md text-xs font-medium transition
                        {{ $filter === 'all' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Todos
                </button>
                <button wire:click="setFilter('unread')"
                    class="flex-1 px-3 py-1.5 rounded-md text-xs font-medium transition
                        {{ $filter === 'unread' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Sin leer
                </button>
                <button wire:click="setFilter('resolved')"
                    class="flex-1 px-3 py-1.5 rounded-md text-xs font-medium transition
                        {{ $filter === 'resolved' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Resueltos
                </button>
            </div>
        </div>

        {{-- Lista --}}
        <div class="flex-1 overflow-y-auto">
            @php
            $clientPalettes = [
                '#6366f1' => ['bg' => '#eef2ff', 'border' => '#c7d2fe', 'text' => '#4338ca'],
                '#3b82f6' => ['bg' => '#eff6ff', 'border' => '#bfdbfe', 'text' => '#1d4ed8'],
                '#0d9488' => ['bg' => '#f0fdfa', 'border' => '#99f6e4', 'text' => '#0f766e'],
                '#10b981' => ['bg' => '#f0fdf4', 'border' => '#bbf7d0', 'text' => '#065f46'],
                '#f97316' => ['bg' => '#fff7ed', 'border' => '#fed7aa', 'text' => '#c2410c'],
                '#e11d48' => ['bg' => '#fff1f2', 'border' => '#fecdd3', 'text' => '#be123c'],
                '#8b5cf6' => ['bg' => '#f5f3ff', 'border' => '#ddd6fe', 'text' => '#6d28d9'],
                '#ec4899' => ['bg' => '#fdf2f8', 'border' => '#fbcfe8', 'text' => '#9d174d'],
                '#64748b' => ['bg' => '#f8fafc', 'border' => '#cbd5e1', 'text' => '#334155'],
                '#0ea5e9' => ['bg' => '#f0f9ff', 'border' => '#bae6fd', 'text' => '#0369a1'],
            ];
            $fallbackPalettes = array_values($clientPalettes);
            $cIdx = 0;
        @endphp
        @forelse($clients as $client)
                @php
                    $dot    = $client->color ?? array_keys($clientPalettes)[$cIdx % count($clientPalettes)];
                    $extras = $clientPalettes[$dot] ?? $fallbackPalettes[$cIdx % count($fallbackPalettes)];
                    $cp     = array_merge(['dot' => $dot], $extras);
                    $cIdx++;
                    $totalUnread = $client->conversations->sum('unread_count');
                    $convCount   = $client->conversations->count();
                    $initial     = strtoupper(mb_substr($client->name, 0, 1));
                @endphp
                <div x-data="{ open: true }">

                    {{-- Cabecera acordeón --}}
                    <button @click="open = !open"
                        class="w-full flex items-center gap-3 px-3 py-2.5 sticky top-0 z-10 border-b transition-all"
                        style="background-color: {{ $cp['bg'] }}; border-color: {{ $cp['border'] }};">

                        {{-- Avatar del negocio --}}
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0 shadow-sm"
                             style="background-color: {{ $cp['dot'] }}">
                            {{ $initial }}
                        </div>

                        {{-- Nombre + conteo --}}
                        <div class="flex-1 min-w-0 text-left">
                            <div class="text-sm font-semibold truncate" style="color: {{ $cp['text'] }}">
                                {{ $client->name }}
                            </div>
                            <div class="text-xs" style="color: {{ $cp['dot'] }}; opacity: 0.7">
                                {{ $convCount }} {{ $convCount === 1 ? 'conversación' : 'conversaciones' }}
                            </div>
                        </div>

                        {{-- Badges + flecha --}}
                        <div class="flex items-center gap-1.5 shrink-0">
                            @if($totalUnread > 0)
                                <span class="text-white text-xs rounded-full min-w-[20px] h-5 flex items-center justify-center px-1.5 font-semibold shadow-sm"
                                      style="background-color: {{ $cp['dot'] }}">
                                    {{ $totalUnread }}
                                </span>
                            @endif
                            <svg class="w-4 h-4 transition-transform duration-200 shrink-0"
                                :class="open ? 'rotate-0' : '-rotate-90'"
                                style="color: {{ $cp['dot'] }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>

                    {{-- Conversaciones --}}
                    <div x-show="open" x-collapse>
                        @foreach($client->conversations as $conversation)
                            @php
                                $isActive = $activeConversationId === $conversation->id;
                                $name = $conversation->contact->name ?? $conversation->contact->phone;
                                $initial = strtoupper(mb_substr($name, 0, 1));
                                $avatarColors = [
                                    'bg-pink-500', 'bg-purple-500', 'bg-indigo-500',
                                    'bg-blue-500', 'bg-teal-500', 'bg-orange-500',
                                    'bg-red-500', 'bg-yellow-500', 'bg-cyan-500',
                                ];
                                $avatarColor = $isActive ? 'bg-green-500' : $avatarColors[$conversation->contact_id % count($avatarColors)];
                            @endphp
                            <div x-data="{ showDel: false }"
                                @mouseenter="showDel = true" @mouseleave="showDel = false"
                                class="relative flex items-center group transition
                                    {{ $isActive
                                        ? 'bg-green-50 border-l-2 border-l-green-500'
                                        : 'hover:bg-gray-50 border-l-2 border-l-transparent' }}">

                                {{-- Área clickeable principal --}}
                                <button
                                    wire:click="openConversation({{ $conversation->id }})"
                                    class="flex-1 flex items-center gap-3 px-4 py-3 text-left min-w-0">

                                    {{-- Avatar --}}
                                    <div class="relative shrink-0">
                                        <div class="w-11 h-11 rounded-full flex items-center justify-center font-semibold text-sm text-white {{ $avatarColor }}">
                                            {{ $initial }}
                                        </div>
                                        @if($conversation->unread_count > 0)
                                            <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-green-500 rounded-full border-2 border-white"></span>
                                        @endif
                                    </div>

                                    {{-- Info --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="flex justify-between items-baseline">
                                            <span class="text-sm font-semibold text-gray-900 truncate
                                                {{ $conversation->unread_count > 0 ? 'font-bold' : '' }}">
                                                {{ $name }}
                                            </span>
                                            <span class="text-xs text-gray-400 shrink-0 ml-1">
                                                {{ $conversation->last_message_at?->diffForHumans(short: true) }}
                                            </span>
                                        </div>
                                        <p class="text-xs truncate mt-0.5
                                            {{ $conversation->unread_count > 0 ? 'text-gray-900 font-medium' : 'text-gray-500' }}">
                                            {{ $conversation->last_message_body ?? 'Sin mensajes' }}
                                        </p>
                                    </div>

                                    {{-- Badge unread --}}
                                    @if($conversation->unread_count > 0)
                                        <span class="bg-green-500 text-white text-xs rounded-full min-w-[20px] h-5 flex items-center justify-center px-1 font-medium shrink-0">
                                            {{ $conversation->unread_count }}
                                        </span>
                                    @endif
                                </button>

                                {{-- Botón eliminar: siempre visible en mobile, hover en desktop --}}
                                <button
                                    @click.stop="delId = {{ $conversation->id }}; delName = '{{ addslashes($name) }}'; delOpen = true"
                                    class="shrink-0 mr-2 p-1.5 rounded-lg text-gray-300 hover:text-red-500 hover:bg-red-50 transition
                                        sm:opacity-0 sm:group-hover:opacity-100"
                                    title="Eliminar conversación">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-20 text-gray-400 gap-3">
                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <p class="text-sm">Sin conversaciones</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ── Modal confirmar eliminación ───────────────────── --}}
    <div x-show="delOpen"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;">

        <div class="absolute inset-0 bg-black/40" @click="delOpen = false"></div>

        <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl p-6"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95">

            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>

            <h3 class="text-base font-semibold text-gray-900 text-center mb-1">Eliminar conversación</h3>
            <p class="text-sm text-gray-500 text-center mb-6">
                Se eliminará el historial completo de mensajes con
                <span class="font-semibold text-gray-700" x-text="delName"></span>.
                Esta acción no se puede deshacer.
            </p>

            <div class="flex gap-3">
                <button @click="delOpen = false"
                    class="flex-1 px-4 py-2.5 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button
                    @click="$wire.deleteConversation(delId); delOpen = false"
                    class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-medium transition">
                    Sí, eliminar
                </button>
            </div>
        </div>
    </div>

    {{-- ── Panel conversación ──────────────────────────────── --}}
    @if($activeConversationId)
        <div class="flex-1 flex flex-col bg-gray-50 min-w-0"
             style="animation: slideInRight 0.15s ease-out;">
            <livewire:inbox.conversation-slide
                :conversation-id="$activeConversationId"
                :key="'conv-'.$activeConversationId"
            />
        </div>
    @else
        {{-- Empty state --}}
        <div class="flex-1 hidden md:flex flex-col items-center justify-center text-gray-400 bg-gray-50">
            <svg class="w-20 h-20 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            <p class="text-sm font-medium text-gray-400">Selecciona una conversación</p>
            <p class="text-xs text-gray-300 mt-1">para ver los mensajes aquí</p>
        </div>
    @endif

</div>
