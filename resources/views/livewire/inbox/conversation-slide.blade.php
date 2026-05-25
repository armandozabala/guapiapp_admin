<div class="flex flex-col h-full">

    {{-- ── Header ─────────────────────────────────────────── --}}
    <div class="flex items-center gap-3 px-4 py-3 border-b bg-white shrink-0 shadow-sm">

        {{-- Back (mobile) --}}
        <button class="md:hidden text-gray-500 hover:text-gray-700 mr-1"
            x-on:click="$dispatch('close-conversation')">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        {{-- Avatar --}}
        @php $name = $conversation->contact->name ?? $conversation->contact->phone; @endphp
        <div class="w-9 h-9 rounded-full bg-green-500 flex items-center justify-center text-white font-semibold text-sm shrink-0">
            {{ strtoupper(mb_substr($name, 0, 1)) }}
        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-0">
            <div class="font-semibold text-sm text-gray-900 truncate">{{ $name }}</div>
            <div class="text-xs text-gray-500">{{ $conversation->client->name }}</div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-2">
            <button wire:click="resolveConversation"
                class="flex items-center gap-1.5 text-xs px-3 py-1.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-600 transition font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Resolver
            </button>
            <button x-on:click="$dispatch('close-conversation')"
                class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ── Historial mensajes ──────────────────────────────── --}}
    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-1"
         style="background-color: #f0f2f5;"
         x-data="{
             savedH: 0,
             init() {
                 this.$nextTick(() => { this.$el.scrollTop = this.$el.scrollHeight; });
             },
             scrollBottom() {
                 this.$nextTick(() => { this.$el.scrollTop = this.$el.scrollHeight; });
             },
             loadMore() {
                 this.savedH = this.$el.scrollHeight;
                 this.$wire.loadMore().then(() => {
                     this.$nextTick(() => {
                         this.$el.scrollTop = this.$el.scrollHeight - this.savedH;
                     });
                 });
             }
         }"
         @message-sent.window="scrollBottom()"
         @scroll-to-bottom.window="scrollBottom()">

        {{-- Botón cargar más --}}
        @if($hasMore)
            <div class="flex justify-center py-2">
                <button @click="loadMore()"
                    wire:loading.attr="disabled"
                    wire:target="loadMore"
                    class="flex items-center gap-1.5 text-xs text-gray-500 bg-white/80 hover:bg-white border border-gray-200 px-4 py-1.5 rounded-full shadow-sm transition">
                    <span wire:loading.remove wire:target="loadMore">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                        </svg>
                    </span>
                    <span wire:loading wire:target="loadMore">
                        <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                    </span>
                    Mensajes anteriores
                </button>
            </div>
        @endif

        @php
            $grouped = $messages->groupBy(fn($m) => $m->created_at->format('Y-m-d'));
        @endphp

        @foreach($grouped as $date => $messages)
            {{-- Date separator --}}
            <div class="flex items-center justify-center py-3">
                <span class="bg-white/80 text-gray-500 text-xs px-3 py-1 rounded-full shadow-sm">
                    @php
                        $d = \Carbon\Carbon::parse($date);
                        echo $d->isToday() ? 'Hoy'
                           : ($d->isYesterday() ? 'Ayer'
                           : $d->isoFormat('D [de] MMMM YYYY'));
                    @endphp
                </span>
            </div>

            @foreach($messages as $message)
                @php $out = $message->isOutbound(); @endphp
                <div class="flex {{ $out ? 'justify-end' : 'justify-start' }} mb-1">
                    <div class="max-w-[70%] rounded-2xl text-sm shadow-sm overflow-hidden
                        {{ $out
                            ? 'bg-[#dcf8c6] text-gray-900 rounded-br-sm'
                            : 'bg-white text-gray-900 rounded-bl-sm' }}">
                        @if($message->type === 'image' && $message->media_url)
                            <a href="{{ $message->media_url }}" target="_blank" rel="noopener">
                                <img src="{{ $message->media_url }}"
                                     alt="Imagen"
                                     class="block max-w-full w-64 object-cover cursor-pointer hover:opacity-90 transition" />
                            </a>
                            @if($message->body)
                                <p class="break-words leading-relaxed px-3 pt-1">{{ $message->body }}</p>
                            @endif
                            <div class="flex items-center justify-end gap-1 px-3 pb-2 mt-0.5">
                        @elseif(($message->type === 'audio' || $message->type === 'ptt') && $message->media_url)
                            <div class="px-3 py-2">
                                <audio src="{{ $message->media_url }}" controls class="max-w-full rounded-lg"></audio>
                                @if($message->body)
                                    <p class="break-words leading-relaxed mt-1">{{ $message->body }}</p>
                                @endif
                            </div>
                            <div class="flex items-center justify-end gap-1 px-3 pb-2 -mt-1.5">
                        @elseif($message->type === 'ptt' || $message->type === 'audio')
                            <div class="px-3 py-2 flex items-center gap-2 text-gray-500 italic">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
                                </svg>
                                <span>🎤 {{ $message->type === 'ptt' ? 'Nota de voz' : 'Mensaje de audio' }}</span>
                            </div>
                            <div class="flex items-center justify-end gap-1 px-3 pb-2 -mt-1.5">
                        @else
                        <div class="px-3 py-2">
                            <p class="break-words leading-relaxed">{{ $message->body }}</p>
                        </div>
                        <div class="flex items-center justify-end gap-1 px-3 pb-2 -mt-1.5">
                        @endif
                            <span class="text-xs text-gray-400">{{ $message->created_at->format('H:i') }}</span>
                            @if($out)
                                <svg class="w-3.5 h-3.5 text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 7l-1.41-1.41-6.34 6.34 1.41 1.41L18 7zm4.24-1.41L11.66 16.17 7.48 12l-1.41 1.41L11.66 19l12-12-1.42-1.41zM.41 13.41L6 19l1.41-1.41L1.83 12 .41 13.41z"/>
                                </svg>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        @endforeach

    </div>

    {{-- ── Agendar cita ────────────────────────────────────── --}}
    <div class="px-4 pt-2 bg-white border-t">
        <livewire:inbox.appointment-modal
            :conversation-id="$conversation->id"
            :key="'appt-'.$conversation->id"
        />
    </div>

    {{-- ── Panel de plantillas ────────────────────────────── --}}
    @if($showTemplates)
    <div class="bg-white border-t border-gray-100 shrink-0" style="max-height: 260px; overflow-y: auto;">
        @if($templates->isEmpty())
            <p class="text-xs text-gray-400 text-center py-5">
                No hay plantillas. Podés crearlas en la configuración del negocio.
            </p>
        @else
            @php $grouped = $templates->groupBy('category'); @endphp
            @foreach($categories as $catKey => $catLabel)
                @if(isset($grouped[$catKey]))
                <div class="px-3 pt-3">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">{{ $catLabel }}</p>
                    <div class="flex flex-wrap gap-1.5 pb-2">
                        @foreach($grouped[$catKey] as $tpl)
                        <button wire:click="useTemplate({{ $tpl->id }})"
                            class="text-xs bg-gray-100 hover:bg-indigo-50 hover:text-indigo-700 text-gray-700 font-medium px-3 py-1.5 rounded-full border border-gray-200 hover:border-indigo-200 transition">
                            {{ $tpl->title }}
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        @endif
    </div>
    @endif

    {{-- ── Input mensaje ───────────────────────────────────── --}}
    <div class="bg-white px-4 py-3 shrink-0" style="border-top: 1px solid #e9edef;">
        @error('messageText')
            <p class="text-xs text-red-500 mb-2 px-1">{{ $message }}</p>
        @enderror
        <form wire:submit="sendMessage" class="flex items-center gap-2">
            {{-- Botón plantillas --}}
            <button type="button" wire:click="$toggle('showTemplates')"
                title="Respuestas rápidas"
                class="w-9 h-9 rounded-full flex items-center justify-center transition shrink-0
                    {{ $showTemplates
                        ? 'bg-indigo-100 text-indigo-600'
                        : 'text-gray-400 hover:bg-gray-100 hover:text-gray-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </button>
            <input
                wire:model="messageText"
                type="text"
                placeholder="Escribe un mensaje..."
                autocomplete="off"
                class="flex-1 bg-gray-100 border-0 rounded-full px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
            />
            <button type="submit"
                class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 disabled:opacity-50 transition shrink-0"
                wire:loading.attr="disabled">
                <svg class="w-5 h-5 rotate-45" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
            </button>
        </form>
    </div>

</div>
