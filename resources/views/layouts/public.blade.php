<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title', 'ServeFlow') — {{ config('app.name', 'ServeFlow') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('ServeFlow_2026.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @php
        $useVite = (file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot')))
            || (file_exists(public_path('hot')) && !app()->environment('production'));
    @endphp
    @if ($useVite)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('build/assets/app-d10rGpXD.css') }}" />
        <script src="{{ asset('build/assets/app-DOzi15Nk.js') }}" defer></script>
    @endif
</head>
<body class="font-sans antialiased bg-gray-50 min-h-screen">
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('ServeFlow_2026.png') }}" alt="ServeFlow" class="h-8 w-auto object-contain" />
            </a>
            <nav class="flex items-center gap-4">
                <a href="{{ route('menu.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Menu</a>
                <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Cart
                    @php $cartCount = count(session('cart', [])); @endphp
                    @if($cartCount > 0)
                        <span class="rounded-full bg-indigo-500 px-2 py-0.5 text-xs font-semibold">{{ $cartCount }}</span>
                    @endif
                </a>
            </nav>
        </div>
    </header>
    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if (session('info'))
            <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">{{ session('info') }}</div>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
