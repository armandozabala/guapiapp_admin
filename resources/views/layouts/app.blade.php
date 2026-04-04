<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'WhatsApp Admin') }}</title>

        <link rel="icon" type="image/svg+xml" href="/favicon.svg">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="flex h-screen overflow-hidden">

            <livewire:layout.navigation />

            <div class="flex-1 flex flex-col overflow-hidden">
                @if (isset($header))
                    <header class="bg-white border-b border-gray-200 px-6 py-4 shrink-0">
                        {{ $header }}
                    </header>
                @endif

                <main class="flex-1 overflow-auto">
                    {{ $slot }}
                </main>
            </div>

        </div>
        @livewireScripts
    </body>
</html>
