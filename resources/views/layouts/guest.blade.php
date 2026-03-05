<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'ServeFlow'))</title>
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
<body class="font-sans text-gray-900 antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col sm:justify-center items-center py-8 sm:py-12 px-4">
        <a href="{{ url('/') }}" class="flex items-center gap-2 mb-8">
            <img src="{{ asset('ServeFlow_2026.png') }}" alt="ServeFlow" class="h-10 w-auto object-contain" />
        </a>
        <div class="w-full sm:max-w-md">
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="px-6 py-8 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
        <p class="mt-6 text-center text-sm text-gray-500">
            <a href="{{ url('/') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">← Back to home</a>
        </p>
    </div>
</body>
</html>
