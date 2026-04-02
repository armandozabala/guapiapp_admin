<div class="p-6">
    {{-- Controles --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-2">
            <button wire:click="previous" class="p-2 border rounded-lg hover:bg-gray-50">←</button>
            <button wire:click="goToday" class="px-3 py-2 border rounded-lg hover:bg-gray-50 text-sm">Hoy</button>
            <button wire:click="next" class="p-2 border rounded-lg hover:bg-gray-50">→</button>
            <span class="font-medium ml-2 capitalize">{{ $dateLabel }}</span>
        </div>
        <div class="flex items-center gap-3">
            <select wire:model.live="filterClientId" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">Todos los negocios</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                @endforeach
            </select>
            <div class="flex border rounded-lg overflow-hidden">
                <button wire:click="$set('view', 'day')"
                    class="px-3 py-2 text-sm {{ $view === 'day' ? 'bg-green-600 text-white' : 'hover:bg-gray-50' }}">
                    Día
                </button>
                <button wire:click="$set('view', 'week')"
                    class="px-3 py-2 text-sm border-l {{ $view === 'week' ? 'bg-green-600 text-white' : 'hover:bg-gray-50' }}">
                    Semana
                </button>
            </div>
        </div>
    </div>

    {{-- Lista de citas --}}
    <div class="space-y-3">
        @forelse($appointments as $appointment)
            <div class="bg-white border rounded-lg p-4 flex items-center justify-between
                {{ $appointment->isConfirmed() ? 'border-l-4 border-l-green-500' : 'border-l-4 border-l-yellow-400' }}">
                <div class="flex items-center gap-4">
                    <div class="text-center min-w-[3rem]">
                        <div class="text-sm font-semibold">{{ $appointment->scheduled_at->format('H:i') }}</div>
                        <div class="text-xs text-gray-400">{{ $appointment->ends_at->format('H:i') }}</div>
                    </div>
                    <div>
                        <div class="font-medium text-sm">
                            {{ $appointment->contact->name ?? $appointment->contact->phone }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $appointment->service->name }} • {{ $appointment->client->name }}
                        </div>
                        @if($appointment->notes)
                            <div class="text-xs text-gray-400 mt-0.5">{{ $appointment->notes }}</div>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    @if($appointment->isPending())
                        <button wire:click="confirm({{ $appointment->id }})"
                            class="text-xs px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                            ✓ Confirmar
                        </button>
                    @endif
                    <button wire:click="cancel({{ $appointment->id }})"
                        wire:confirm="¿Cancelar esta cita?"
                        class="text-xs px-3 py-1 border border-red-200 text-red-600 rounded hover:bg-red-50">
                        Cancelar
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <div class="text-4xl mb-3">📅</div>
                <p class="text-sm">Sin citas para este período</p>
            </div>
        @endforelse
    </div>
</div>
