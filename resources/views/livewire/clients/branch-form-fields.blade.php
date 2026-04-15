{{-- Campos reutilizables para crear/editar sucursal --}}

<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
    <div class="sm:col-span-2">
        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
            Nombre <span class="text-red-400 normal-case font-normal">*</span>
        </label>
        <input wire:model="name" type="text"
            placeholder="Ej: Sede Norte, Sucursal Centro"
            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm placeholder-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition bg-white">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
            Dirección <span class="text-gray-400 normal-case font-normal">(opcional)</span>
        </label>
        <input wire:model="address" type="text"
            placeholder="Calle 123 #45-67, Bogotá"
            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm placeholder-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition bg-white">
        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
            Teléfono <span class="text-gray-400 normal-case font-normal">(opcional)</span>
        </label>
        <div class="flex gap-2">
            <select wire:model="phoneCode"
                class="w-28 shrink-0 border border-gray-200 rounded-lg px-2 py-2.5 text-sm bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition cursor-pointer">
                @foreach(['+57'=>'🇨🇴 +57','+1'=>'🇺🇸 +1','+52'=>'🇲🇽 +52','+54'=>'🇦🇷 +54','+55'=>'🇧🇷 +55','+56'=>'🇨🇱 +56','+51'=>'🇵🇪 +51','+58'=>'🇻🇪 +58','+593'=>'🇪🇨 +593','+591'=>'🇧🇴 +591','+595'=>'🇵🇾 +595','+598'=>'🇺🇾 +598','+502'=>'🇬🇹 +502','+503'=>'🇸🇻 +503','+504'=>'🇭🇳 +504','+505'=>'🇳🇮 +505','+506'=>'🇨🇷 +506','+507'=>'🇵🇦 +507','+34'=>'🇪🇸 +34','+44'=>'🇬🇧 +44','+49'=>'🇩🇪 +49','+33'=>'🇫🇷 +33','+39'=>'🇮🇹 +39'] as $code => $label)
                    <option value="{{ $code }}">{{ $label }}</option>
                @endforeach
            </select>
            <input wire:model="phoneNumber" type="tel"
                placeholder="300 000 0000"
                class="flex-1 border border-gray-200 rounded-lg px-3 py-2.5 text-sm placeholder-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition bg-white">
        </div>
        @error('phoneNumber') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

{{-- WhatsApp --}}
<div class="border border-gray-200 rounded-lg overflow-hidden mt-1"
     x-data="{ waOpen: {{ ($waPhoneNumberId || $waAccessToken) ? 'true' : 'false' }} }">
    <button type="button" @click="waOpen = !waOpen"
        class="w-full flex items-center justify-between px-3 py-2.5 bg-gray-50 hover:bg-gray-100 transition text-left">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            <span class="text-xs font-semibold text-gray-600">WhatsApp propio</span>
            @if($waPhoneNumberId)
                <span class="text-xs text-green-600 font-medium">· Configurado</span>
            @else
                <span class="text-xs text-gray-400">(opcional)</span>
            @endif
        </div>
        <svg class="w-3.5 h-3.5 text-gray-400 transition-transform duration-150" :class="waOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="waOpen" x-collapse class="px-3 py-3 space-y-3 bg-white border-t border-gray-100">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Phone Number ID</label>
            <input wire:model="waPhoneNumberId" type="text" placeholder="123456789012345"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm placeholder-gray-400 focus:border-green-400 focus:ring-2 focus:ring-green-100 outline-none transition bg-white font-mono">
            @error('waPhoneNumberId') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Access Token</label>
            <div class="relative" x-data="{ showToken: false }">
                <input wire:model="waAccessToken" :type="showToken ? 'text' : 'password'" placeholder="EAAxxxxx..."
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 pr-9 text-sm placeholder-gray-400 focus:border-green-400 focus:ring-2 focus:ring-green-100 outline-none transition bg-white font-mono">
                <button type="button" @click="showToken = !showToken"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg x-show="!showToken" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showToken" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            @error('waAccessToken') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
