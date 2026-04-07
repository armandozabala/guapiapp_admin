<div class="fixed top-6 right-6 z-[9999] flex flex-col gap-2 pointer-events-none">
    @foreach($toasts as $toast)
        <div
            wire:key="{{ $toast['id'] }}"
            x-data="{ show: true }"
            x-init="setTimeout(() => { show = false; setTimeout(() => $wire.remove('{{ $toast['id'] }}'), 350) }, 3500)"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-sm font-medium pointer-events-auto min-w-[220px] max-w-xs
                @if($toast['type'] === 'success') bg-green-600 text-white
                @elseif($toast['type'] === 'error') bg-red-600 text-white
                @elseif($toast['type'] === 'warning') bg-yellow-500 text-white
                @else bg-gray-800 text-white @endif"
        >
            @if($toast['type'] === 'success')
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            @elseif($toast['type'] === 'error')
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            @endif
            <span class="flex-1">{{ $toast['message'] }}</span>
            <button wire:click="remove('{{ $toast['id'] }}')" class="opacity-70 hover:opacity-100 pointer-events-auto">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endforeach
</div>
