<div>
    <h3 class="font-medium mb-4">{{ $clientId ? 'Editar negocio' : 'Nuevo negocio' }}</h3>
    <form wire:submit="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Nombre del negocio</label>
            <input wire:model="name" type="text"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Phone Number ID (Meta)</label>
            <input wire:model="phone_number_id" type="text"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
            @error('phone_number_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Access Token (Meta)</label>
            <textarea wire:model="wa_access_token" rows="3"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500"></textarea>
            @error('wa_access_token') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Google Calendar ID (opcional)</label>
            <input wire:model="google_calendar_id" type="text"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
        </div>
        <div class="flex gap-3">
            <button type="submit"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                Guardar
            </button>
            <button type="button" wire:click="$dispatch('client-saved')"
                class="border px-4 py-2 rounded-lg hover:bg-gray-50">
                Cancelar
            </button>
        </div>
    </form>
</div>
