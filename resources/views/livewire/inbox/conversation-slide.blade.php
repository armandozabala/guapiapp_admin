<div class="flex flex-col h-full">

    {{-- Header --}}
    <div class="flex items-center justify-between px-4 py-3 border-b bg-white shrink-0">
        <div>
            <div class="font-semibold text-sm">
                {{ $conversation->contact->name ?? $conversation->contact->phone }}
            </div>
            <div class="text-xs text-gray-500">{{ $conversation->client->name }}</div>
        </div>
        <div class="flex items-center gap-2">
            <button wire:click="resolveConversation"
                class="text-xs px-3 py-1 border rounded hover:bg-gray-50 text-gray-600">
                ✓ Resolver
            </button>
            <button
                x-on:click="$dispatch('close-conversation')"
                class="text-gray-400 hover:text-gray-600 p-1 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Historial de mensajes --}}
    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-3 bg-gray-50"
         x-data
         x-init="$el.scrollTop = $el.scrollHeight"
         x-on:message-sent.window="$nextTick(() => { $el.scrollTop = $el.scrollHeight })">

        @foreach($conversation->messages as $message)
            <div class="flex {{ $message->isOutbound() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-xs lg:max-w-sm px-3 py-2 rounded-lg text-sm
                    {{ $message->isOutbound()
                        ? 'bg-green-500 text-white rounded-br-none'
                        : 'bg-white border rounded-bl-none shadow-sm' }}">
                    <p class="break-words">{{ $message->body }}</p>
                    <p class="text-xs mt-1 {{ $message->isOutbound() ? 'text-green-100' : 'text-gray-400' }} text-right">
                        {{ $message->created_at->format('H:i') }}
                    </p>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Botón agendar cita --}}
    <div class="px-4 pt-2 border-t bg-white">
        <livewire:inbox.appointment-modal
            :conversation-id="$conversation->id"
            :key="'appt-'.$conversation->id"
        />
    </div>

    {{-- Input para responder --}}
    <div class="border-t bg-white px-4 py-3 shrink-0">
        <form wire:submit="sendMessage" class="flex gap-2">
            <input
                wire:model="messageText"
                type="text"
                placeholder="Escribe un mensaje..."
                autocomplete="off"
                class="flex-1 border rounded-full px-4 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent"
            />
            <button type="submit"
                class="bg-green-500 text-white rounded-full p-2 hover:bg-green-600 disabled:opacity-50"
                wire:loading.attr="disabled">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </form>
    </div>

</div>
