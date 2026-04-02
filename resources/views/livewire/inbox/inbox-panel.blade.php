<div class="flex h-[calc(100vh-4rem)] overflow-hidden" x-data>
    <style>
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    </style>

    {{-- Columna bandeja --}}
    <div class="flex-1 flex flex-col overflow-hidden border-r">

        {{-- Filtros --}}
        <div class="border-b px-4 py-3 flex gap-2 bg-white shrink-0">
            <button wire:click="setFilter('all')"
                class="px-3 py-1 rounded text-sm {{ $filter === 'all' ? 'bg-green-600 text-white' : 'border hover:bg-gray-50' }}">
                Todos
            </button>
            <button wire:click="setFilter('unread')"
                class="px-3 py-1 rounded text-sm {{ $filter === 'unread' ? 'bg-green-600 text-white' : 'border hover:bg-gray-50' }}">
                Sin leer
            </button>
            <button wire:click="setFilter('resolved')"
                class="px-3 py-1 rounded text-sm {{ $filter === 'resolved' ? 'bg-green-600 text-white' : 'border hover:bg-gray-50' }}">
                Resueltos
            </button>
        </div>

        {{-- Lista agrupada por negocio --}}
        <div class="flex-1 overflow-y-auto">
            @forelse($clients as $client)
                <div x-data="{ open: true }" class="border-b">

                    {{-- Header negocio --}}
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 bg-gray-50 hover:bg-gray-100">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-sm">📱 {{ $client->name }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            @php $totalUnread = $client->conversations->sum('unread_count'); @endphp
                            @if($totalUnread > 0)
                                <span class="bg-red-500 text-white text-xs rounded-full px-2 py-0.5">
                                    {{ $totalUnread }}
                                </span>
                            @endif
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200"
                                :class="open ? 'rotate-180' : ''"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>

                    {{-- Conversaciones --}}
                    <div x-show="open" x-collapse>
                        @foreach($client->conversations as $conversation)
                            @php $lastMsg = $conversation->messages->first(); @endphp
                            <button
                                wire:click="openConversation({{ $conversation->id }})"
                                class="w-full flex items-start gap-3 px-4 py-3 hover:bg-blue-50 border-t border-gray-100 text-left
                                    {{ $activeConversationId === $conversation->id ? 'bg-blue-50 border-l-4 border-l-green-500' : '' }}">
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-baseline">
                                        <span class="font-medium text-sm truncate">
                                            {{ $conversation->contact->name ?? $conversation->contact->phone }}
                                        </span>
                                        <span class="text-xs text-gray-400 ml-2 shrink-0">
                                            {{ $conversation->last_message_at?->diffForHumans(short: true) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 truncate mt-0.5">
                                        {{ $lastMsg?->body ?? '...' }}
                                    </p>
                                </div>
                                @if($conversation->unread_count > 0)
                                    <span class="bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 shrink-0 mt-0.5">
                                        {{ $conversation->unread_count }}
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-20 text-gray-400">
                    <span class="text-4xl mb-3">💬</span>
                    <p class="text-sm">Sin conversaciones</p>
                </div>
            @endforelse
        </div>

    </div>

    {{-- Panel slide-in de conversación (disponible a partir de T6) --}}
    @if($activeConversationId && class_exists(\App\Livewire\Inbox\ConversationSlide::class))
        <div class="w-full md:w-96 lg:w-[480px] border-l bg-white flex flex-col shadow-xl shrink-0"
             style="animation: slideInRight 0.2s ease-out;">
            <livewire:inbox.conversation-slide
                :conversation-id="$activeConversationId"
                :key="'conv-'.$activeConversationId"
            />
        </div>
    @endif

</div>
