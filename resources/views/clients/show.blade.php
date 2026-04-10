<x-app-layout>
    <div class="p-6 overflow-auto h-full">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('clients.index') }}" class="hover:text-gray-700 transition">Negocios</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 font-medium">{{ $client->name }}</span>
        </div>

        <div class="max-w-4xl mx-auto">
            <livewire:clients.branch-list :client="$client" />
            <div class="mt-8">
                <livewire:services.service-list :client="$client" />
            </div>
            <div class="mt-8">
                <livewire:clients.staff-member-list :client="$client" />
            </div>
            <livewire:clients.schedule-editor :client="$client" />
            <livewire:clients.message-template-list :client="$client" />
        </div>
    </div>
</x-app-layout>
