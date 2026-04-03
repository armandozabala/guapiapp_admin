<div>
    <form wire:submit="save" class="space-y-5">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Nombre del negocio <span class="text-red-500">*</span>
            </label>
            <input wire:model="name" type="text"
                placeholder="Ej: Barbería Don Luis"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Phone Number ID <span class="text-red-500">*</span>
            </label>
            <input wire:model="phone_number_id" type="text"
                placeholder="Ej: 123456789012345"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
            <p class="text-xs text-gray-400 mt-1">Encuéntralo en Meta Business → WhatsApp → Configuración</p>
            @error('phone_number_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Access Token (Meta) <span class="text-red-500">*</span>
            </label>
            <textarea wire:model="wa_access_token" rows="4"
                placeholder="EAAxxxxxxxxxx..."
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm font-mono focus:ring-2 focus:ring-green-500 focus:border-transparent transition resize-none"></textarea>
            @error('wa_access_token')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Google Calendar ID
                <span class="text-gray-400 font-normal">(opcional)</span>
            </label>
            <input wire:model="google_calendar_id" type="text"
                placeholder="nombre@group.calendar.google.com"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                class="flex-1 bg-green-600 text-white px-4 py-2.5 rounded-lg hover:bg-green-700 transition text-sm font-medium"
                wire:loading.attr="disabled"
                wire:loading.class="opacity-70 cursor-not-allowed">
                <span wire:loading.remove>{{ $clientId ? 'Guardar cambios' : 'Crear negocio' }}</span>
                <span wire:loading>Guardando...</span>
            </button>
            <button type="button" wire:click="$dispatch('client-saved')"
                class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-sm font-medium text-gray-700">
                Cancelar
            </button>
        </div>
    </form>
</div>
