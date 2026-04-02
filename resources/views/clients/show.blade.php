<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $client->name }}
        </h2>
    </x-slot>
    <div class="py-8 max-w-4xl mx-auto px-4">
        <livewire:services.service-list :client="$client" />
    </div>
</x-app-layout>
