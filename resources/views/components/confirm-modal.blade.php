@props([
    'model'   => 'showConfirm',
    'title'   => '¿Confirmar acción?',
    'message' => '¿Estás seguro de que deseas continuar?',
    'action'  => '',
    'danger'  => true,
    'label'   => 'Eliminar',
])

<div
    x-data
    x-show="$wire.{{ $model }}"
    x-transition:enter="ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    style="display: none;">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/40" @click="$wire.{{ $model }} = false"></div>

    {{-- Dialog --}}
    <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm p-6 z-10"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100">

        <div class="flex items-start gap-4">
            @if($danger)
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            @endif
            <div class="flex-1">
                <h3 class="font-semibold text-gray-900">{{ $title }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ $message }}</p>
            </div>
        </div>

        <div class="flex gap-3 mt-6 justify-end">
            <button @click="$wire.{{ $model }} = false"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                Cancelar
            </button>
            <button wire:click="{{ $action }}" @click="$wire.{{ $model }} = false"
                class="px-4 py-2 text-sm font-medium text-white rounded-lg transition
                    {{ $danger ? 'bg-red-600 hover:bg-red-700' : 'bg-blue-600 hover:bg-blue-700' }}">
                {{ $label }}
            </button>
        </div>
    </div>
</div>
