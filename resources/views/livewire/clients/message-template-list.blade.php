<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mt-6">

    <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-bold text-gray-900">Respuestas rápidas</h3>
        @if(!$showForm)
        <button wire:click="openCreate"
            class="flex items-center gap-1.5 text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva
        </button>
        @endif
    </div>

    {{-- Form --}}
    @if($showForm)
    <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 mb-4">
        <p class="text-xs font-bold text-gray-700 mb-3">{{ $editId ? 'Editar plantilla' : 'Nueva plantilla' }}</p>

        <div class="space-y-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Nombre corto</label>
                <input wire:model="title" type="text" placeholder="Ej: Bienvenida inicial"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Categoría</label>
                <select wire:model="category"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none bg-white">
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Mensaje</label>
                <textarea wire:model="body" rows="3" placeholder="Escribe el texto del mensaje..."
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none resize-none"></textarea>
                <p class="text-xs text-gray-400 mt-1">Máx. 1000 caracteres</p>
                @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-2 mt-4">
            <button wire:click="save"
                class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg transition">
                Guardar
            </button>
            <button wire:click="$set('showForm', false)"
                class="px-4 py-1.5 text-gray-600 hover:text-gray-800 text-xs font-medium transition">
                Cancelar
            </button>
        </div>
    </div>
    @endif

    {{-- List --}}
    @if($templates->isEmpty())
        <p class="text-xs text-gray-400 text-center py-4">No hay plantillas todavía. Creá la primera.</p>
    @else
        @php
            $grouped = $templates->groupBy('category');
            $catColors = [
                'bienvenida'  => 'bg-green-50 text-green-700 border-green-100',
                'servicios'   => 'bg-blue-50 text-blue-700 border-blue-100',
                'agenda'      => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                'seguimiento' => 'bg-amber-50 text-amber-700 border-amber-100',
                'general'     => 'bg-gray-50 text-gray-600 border-gray-100',
            ];
        @endphp

        <div class="space-y-4">
            @foreach($categories as $catKey => $catLabel)
                @if(isset($grouped[$catKey]))
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">{{ $catLabel }}</p>
                    <div class="space-y-2">
                        @foreach($grouped[$catKey] as $tpl)
                        <div class="flex items-start gap-2 group">
                            <div class="flex-1 min-w-0 border border-gray-100 rounded-xl p-3 bg-white">
                                <p class="text-xs font-semibold text-gray-800 mb-1">{{ $tpl->title }}</p>
                                <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">{{ $tpl->body }}</p>
                            </div>
                            <div class="flex flex-col gap-1 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button wire:click="openEdit({{ $tpl->id }})"
                                    class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                @if($deleteId === $tpl->id)
                                    <button wire:click="delete"
                                        class="p-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                @else
                                    <button wire:click="confirmDelete({{ $tpl->id }})"
                                        class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    @endif

</div>
