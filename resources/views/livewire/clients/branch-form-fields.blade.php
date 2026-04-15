{{-- Campos para crear/editar sucursal (nombre, dirección, teléfono) --}}
{{-- La configuración de WhatsApp va por solicitud de aprobación, no en este formulario. --}}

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
