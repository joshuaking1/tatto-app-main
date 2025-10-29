<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sjinkand Beyond') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-200">
    <header class="py-4 border-b border-gray-800">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('public.home') }}" class="flex items-center text-2xl font-bold text-white">
                <img src="{{ asset('images/sjonblack.png') }}" alt="Sjinkand Beyond" class="w-10 h-10 mr-3 object-contain">
                <span>Sjinkand Beyond</span>
            </a>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="py-8 mt-16 border-t border-gray-800 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} Sjinkand Beyond. All Rights Reserved.
    </footer>
    
    @stack('scripts')
</body>
</html>
