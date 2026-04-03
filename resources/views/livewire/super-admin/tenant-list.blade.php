<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Organizaciones</h1>
            <p class="text-sm text-gray-500 mt-0.5">Panel de superadmin</p>
        </div>
        <button wire:click="openCreate"
            class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva organización
        </button>
    </div>

    {{-- Tabla --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Organización</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">Creada</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Usuarios</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Negocios</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($tenants as $tenant)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $tenant->name }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $tenant->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-center text-gray-700">{{ $tenant->users_count }}</td>
                    <td class="px-4 py-3 text-center text-gray-700">{{ $tenant->clients_count }}</td>
                    <td class="px-4 py-3 text-center">
                        <button wire:click="toggleActive({{ $tenant->id }})"
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition
                                {{ $tenant->active
                                    ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                    : 'bg-red-100 text-red-600 hover:bg-red-200' }}">
                            {{ $tenant->active ? 'Activo' : 'Suspendido' }}
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($tenants->isEmpty())
            <div class="py-12 text-center text-gray-400 text-sm">No hay organizaciones registradas.</div>
        @endif
    </div>

    {{ $tenants->links() }}

    {{-- Modal crear tenant --}}
    @if($showCreate)
    <div class="fixed inset-0 bg-black/40 z-40 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md z-50">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-900">Nueva organización</h3>
                <button wire:click="$set('showCreate', false)" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @if($createdPassword)
            <div class="px-6 py-4 bg-green-50 border-b border-green-200">
                <p class="text-sm font-semibold text-green-800 mb-1">¡Organización creada!</p>
                <p class="text-sm text-green-700">Contraseña temporal del administrador:</p>
                <code class="block mt-1 bg-white border border-green-300 rounded px-3 py-2 text-sm font-mono text-green-900 select-all">{{ $createdPassword }}</code>
                <p class="text-xs text-green-600 mt-1">Copia esta contraseña — no se mostrará de nuevo.</p>
                <button wire:click="$set('showCreate', false)" class="mt-3 w-full bg-green-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-green-700 transition">
                    Listo
                </button>
            </div>
            @else
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre de la organización</label>
                    <input wire:model="newOrgName" type="text" placeholder="Ej: Barbería Don Luis"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('newOrgName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nombre del administrador</label>
                    <input wire:model="newAdminName" type="text" placeholder="Nombre completo"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('newAdminName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Correo del administrador</label>
                    <input wire:model="newAdminEmail" type="email" placeholder="admin@empresa.com"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    @error('newAdminEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 px-6 py-4 border-t">
                <button type="button" wire:click="$set('showCreate', false)"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition">
                    Cancelar
                </button>
                <button type="button" wire:click="createTenant"
                    class="px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm font-semibold transition">
                    Crear organización
                </button>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>
