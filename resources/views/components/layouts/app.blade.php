<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Community Alert System' }}</title>

    {{-- This will load the CSS and JS assets pushed from your components --}}
    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">



    {{-- Your Livewire component will be injected here --}}
    <main>
        {{ $slot }}
    </main>

    @stack('scripts')
</body>

</html>
