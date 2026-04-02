<div>
    <button wire:click="$set('show', true)"
        class="flex items-center gap-1 text-xs text-gray-500 hover:text-green-600 px-2 py-1 rounded hover:bg-green-50">
        📅 Agendar cita
    </button>

    @if($show)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
             x-data @keydown.escape.window="$wire.set('show', false)">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold">📅 Nueva Cita</h3>
                    <button wire:click="$set('show', false)" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>
                <form wire:submit="save" class="space-y-4">
                    <div class="bg-gray-50 rounded-lg p-3 text-sm">
                        <div><span class="text-gray-500">Contacto:</span> {{ $contactName }}</div>
                        <div><span class="text-gray-500">Negocio:</span> {{ $clientName }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Servicio</label>
                        <select wire:model.live="serviceId" class="w-full border rounded-lg px-3 py-2 text-sm">
                            <option value="">Seleccionar servicio...</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">
                                    {{ $service->name }} — {{ $service->duration_label }}
                                </option>
                            @endforeach
                        </select>
                        @error('serviceId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium mb-1">Fecha</label>
                            <input wire:model.live="date" type="date"
                                class="w-full border rounded-lg px-3 py-2 text-sm">
                            @error('date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Hora inicio</label>
                            <input wire:model.live="time" type="time"
                                class="w-full border rounded-lg px-3 py-2 text-sm">
                            @error('time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    @if($endsAt)
                        <div class="text-xs text-gray-500 bg-blue-50 rounded px-3 py-2">
                            ⏱ Finaliza aproximadamente a las <strong>{{ $endsAt }}</strong>
                        </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium mb-1">Notas (opcional)</label>
                        <textarea wire:model="notes" rows="2"
                            class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
                    </div>
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input wire:model="syncGoogle" type="checkbox" class="rounded">
                        Sincronizar con Google Calendar
                    </label>
                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                            class="flex-1 bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 text-sm">
                            Confirmar cita
                        </button>
                        <button type="button" wire:click="$set('show', false)"
                            class="flex-1 border py-2 rounded-lg text-sm hover:bg-gray-50">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
