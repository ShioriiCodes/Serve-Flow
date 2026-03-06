<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ServeFlow — Smart Restaurant Ordering System</title>
    <link rel="icon" type="image/png" href="{{ asset('ServeFlow_2026.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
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
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="antialiased bg-white text-gray-900 min-h-screen">
    {{-- Navbar --}}
    <header class="sticky top-0 z-50 w-full border-b border-gray-200/80 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('ServeFlow_2026.png') }}" alt="ServeFlow" class="h-8 w-auto object-contain" />
            </a>
            <nav class="hidden items-center gap-8 md:flex">
                <a href="#features" class="text-sm font-medium text-gray-600 transition hover:text-indigo-600">Features</a>
                <a href="#how-it-works" class="text-sm font-medium text-gray-600 transition hover:text-indigo-600">How it Works</a>
                <a href="{{ route('login') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Login</a>
            </nav>
            <div class="flex md:hidden">
                <a href="{{ route('login') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Login</a>
            </div>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="relative overflow-hidden border-b border-gray-100 bg-gradient-to-b from-gray-50 to-white px-4 pb-20 pt-12 sm:px-6 sm:pt-16 lg:px-8 lg:pt-24">
            <div class="mx-auto max-w-6xl">
                <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
                    <div class="max-w-xl">
                        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                            ServeFlow
                        </h1>
                        <p class="mt-4 text-xl font-semibold text-indigo-600">
                            Smart Restaurant Ordering System
                        </p>
                        <p class="mt-6 text-lg leading-relaxed text-gray-600">
                            Allow restaurants to manage menus, receive orders, and run their kitchen efficiently.
                        </p>
                        <div class="mt-10 grid max-w-md grid-cols-1 gap-4 sm:grid-cols-2">
                            <a href="{{ route('menu.index') }}" class="inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-6 py-3.5 text-base font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                View Demo
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-xl border-2 border-gray-300 bg-white px-6 py-3.5 text-base font-semibold text-gray-700 transition hover:border-gray-400 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Admin Login
                            </a>
                        </div>
                    </div>
                    <div class="relative hidden lg:block">
                        <div class="relative rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl shadow-gray-200/50 ring-1 ring-gray-900/5">
                            <div class="flex items-center gap-2 border-b border-gray-100 pb-4">
                                <div class="h-3 w-3 rounded-full bg-red-400"></div>
                                <div class="h-3 w-3 rounded-full bg-amber-400"></div>
                                <div class="h-3 w-3 rounded-full bg-green-400"></div>
                                <span class="ml-4 text-sm font-medium text-gray-400">Dashboard</span>
                            </div>
                            <div class="mt-6 grid grid-cols-3 gap-4">
                                @foreach([['Orders', '24', 'indigo'], ['Menu Items', '12', 'emerald'], ['Tables', '8', 'amber']] as $card)
                                    <div class="rounded-xl bg-gray-50 p-4">
                                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">{{ $card[0] }}</p>
                                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $card[1] }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-6 rounded-xl border border-gray-100 bg-gray-50/50 p-4">
                                <div class="flex gap-2">
                                    <div class="h-2 flex-1 rounded-full bg-indigo-200"></div>
                                    <div class="h-2 flex-1 rounded-full bg-indigo-400"></div>
                                    <div class="h-2 flex-1 rounded-full bg-indigo-300"></div>
                                    <div class="h-2 flex-1 rounded-full bg-indigo-100"></div>
                                </div>
                                <p class="mt-2 text-xs text-gray-500">Recent activity</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section id="features" class="border-b border-gray-100 bg-white px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-6xl">
                <div class="text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Everything you need to run your restaurant</h2>
                    <p class="mt-4 text-lg text-gray-600">From QR ordering to kitchen display and analytics.</p>
                </div>
                <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @php
                        $features = [
                            ['QR Table Ordering', 'Customers scan a code and order from their phone. No app download.', 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0v.01M12 20v-4M4 16v.01M20 12v.01'],
                            ['Kitchen Display System', 'Real-time order board. Pending, preparing, and ready at a glance.', 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2v10a2 2 0 002 2h2a2 2 0 002-2z'],
                            ['Real-time Order Updates', 'Live notifications when new orders arrive. No refresh needed.', 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                            ['Menu Management', 'Categories and items. Prices, descriptions, and availability.', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                            ['Analytics Dashboard', 'Orders, revenue, and reports. Know how your restaurant is doing.', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                            ['Customer Ordering', 'Simple menu, cart, and checkout. Works on any device.', 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                        ];
                    @endphp
                    @foreach($features as $f)
                        <div class="rounded-2xl border border-gray-100 bg-white p-8 shadow-sm transition hover:border-indigo-100 hover:shadow-md">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f[2] }}" /></svg>
                            </div>
                            <h3 class="mt-6 text-lg font-semibold text-gray-900">{{ $f[0] }}</h3>
                            <p class="mt-3 text-gray-600">{{ $f[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- How it Works --}}
        <section id="how-it-works" class="border-b border-gray-100 bg-gradient-to-b from-white to-gray-50 px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-6xl">
                <div class="text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">How it works</h2>
                    <p class="mt-4 text-lg text-gray-600">Three simple steps from table to kitchen.</p>
                </div>
                <div class="mt-16 grid gap-12 sm:grid-cols-3">
                    <div class="relative text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-500/30">
                            <span class="text-2xl font-bold">1</span>
                        </div>
                        <h3 class="mt-6 text-lg font-semibold text-gray-900">Customers scan QR code</h3>
                        <p class="mt-2 text-gray-600">Each table has a unique QR code. Guests scan to open the menu.</p>
                    </div>
                    <div class="relative text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-500/30">
                            <span class="text-2xl font-bold">2</span>
                        </div>
                        <h3 class="mt-6 text-lg font-semibold text-gray-900">Browse menu and place order</h3>
                        <p class="mt-2 text-gray-600">Select items, add to cart, and checkout with name and table number.</p>
                    </div>
                    <div class="relative text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-500/30">
                            <span class="text-2xl font-bold">3</span>
                        </div>
                        <h3 class="mt-6 text-lg font-semibold text-gray-900">Kitchen receives order instantly</h3>
                        <p class="mt-2 text-gray-600">Orders appear on the kitchen display in real time. No paper tickets.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Screenshots --}}
        <section class="border-b border-gray-100 bg-white px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-6xl">
                <div class="text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">See ServeFlow in action</h2>
                    <p class="mt-4 text-lg text-gray-600">Admin, kitchen, and customer views.</p>
                </div>
                <div class="mt-16 grid gap-8 md:grid-cols-3">
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-gray-50 shadow-lg">
                        <div class="flex items-center gap-2 border-b border-gray-200 bg-white px-4 py-3">
                            <div class="h-2 w-2 rounded-full bg-red-400"></div>
                            <div class="h-2 w-2 rounded-full bg-amber-400"></div>
                            <div class="h-2 w-2 rounded-full bg-green-400"></div>
                            <span class="ml-2 text-sm font-medium text-gray-500">Admin Dashboard</span>
                        </div>
                        <div class="aspect-video bg-gradient-to-br from-indigo-50 to-white p-6">
                            <div class="rounded-lg border border-indigo-100 bg-white p-4 shadow-sm">
                                <div class="h-3 w-24 rounded bg-gray-200"></div>
                                <div class="mt-4 grid grid-cols-3 gap-2">
                                    @foreach(range(1,6) as $i) <div class="h-12 rounded bg-gray-100"></div> @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-gray-50 shadow-lg">
                        <div class="flex items-center gap-2 border-b border-gray-200 bg-white px-4 py-3">
                            <div class="h-2 w-2 rounded-full bg-red-400"></div>
                            <div class="h-2 w-2 rounded-full bg-amber-400"></div>
                            <div class="h-2 w-2 rounded-full bg-green-400"></div>
                            <span class="ml-2 text-sm font-medium text-gray-500">Kitchen Panel</span>
                        </div>
                        <div class="aspect-video bg-gradient-to-br from-amber-50 to-white p-6">
                            <div class="flex h-full gap-2">
                                <div class="flex-1 rounded-lg border border-amber-100 bg-white p-2"><div class="h-4 w-full rounded bg-amber-100"></div><div class="mt-2 space-y-2"><div class="h-8 rounded bg-amber-50"></div><div class="h-8 rounded bg-amber-50"></div></div></div>
                                <div class="flex-1 rounded-lg border border-amber-100 bg-white p-2"><div class="h-4 w-full rounded bg-amber-100"></div><div class="mt-2 h-8 rounded bg-amber-50"></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-gray-50 shadow-lg">
                        <div class="flex items-center gap-2 border-b border-gray-200 bg-white px-4 py-3">
                            <div class="h-2 w-2 rounded-full bg-red-400"></div>
                            <div class="h-2 w-2 rounded-full bg-amber-400"></div>
                            <div class="h-2 w-2 rounded-full bg-green-400"></div>
                            <span class="ml-2 text-sm font-medium text-gray-500">Customer Menu</span>
                        </div>
                        <div class="aspect-video bg-gradient-to-br from-emerald-50 to-white p-6">
                            <div class="space-y-2">
                                <div class="h-6 w-3/4 rounded bg-gray-200"></div>
                                <div class="flex gap-2"><div class="h-16 w-16 rounded-lg bg-gray-100"></div><div class="flex-1 space-y-1"><div class="h-3 w-full rounded bg-gray-100"></div><div class="h-3 w-2/3 rounded bg-gray-100"></div></div></div>
                                <div class="flex gap-2"><div class="h-16 w-16 rounded-lg bg-gray-100"></div><div class="flex-1 space-y-1"><div class="h-3 w-full rounded bg-gray-100"></div><div class="h-3 w-2/3 rounded bg-gray-100"></div></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="bg-indigo-600 px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Start managing your restaurant smarter</h2>
                <p class="mt-4 text-lg text-indigo-100">Login to the admin or try the customer menu with no account.</p>
                <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3.5 text-base font-semibold text-indigo-600 shadow-lg transition hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600">Login</a>
                    <a href="{{ route('menu.index') }}" class="inline-flex items-center justify-center rounded-xl border-2 border-white/80 bg-transparent px-6 py-3.5 text-base font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600">View Menu Demo</a>
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="border-t border-gray-200 bg-white px-4 py-12 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-6xl">
                <div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('ServeFlow_2026.png') }}" alt="ServeFlow" class="h-8 w-auto object-contain" />
                    </div>
                    <nav class="flex flex-wrap items-center justify-center gap-8">
                        <a href="#features" class="text-sm font-medium text-gray-600 transition hover:text-indigo-600">Features</a>
                        <a href="#" class="text-sm font-medium text-gray-600 transition hover:text-indigo-600">Docs</a>
                        <a href="#" class="text-sm font-medium text-gray-600 transition hover:text-indigo-600">Contact</a>
                    </nav>
                </div>
                {{-- Developer credit --}}
                <div class="mt-10 flex flex-col items-center gap-4 border-t border-gray-100 pt-8">
                    <p class="text-sm text-gray-500">Developed by <span class="font-semibold text-gray-700">Kent Daniel E. Dulman</span></p>
                    <div class="flex flex-wrap items-center justify-center gap-6">
                        <a href="https://www.facebook.com/Lustrousity" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-gray-500 transition hover:text-indigo-600" aria-label="Facebook">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            <span class="text-sm">Facebook</span>
                        </a>
                        <a href="https://www.instagram.com/ctrlaltdeefeat/" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-gray-500 transition hover:text-indigo-600" aria-label="Instagram">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.919-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.919.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            <span class="text-sm">Instagram</span>
                        </a>
                        <a href="https://github.com/ShioriiCodes" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-gray-500 transition hover:text-indigo-600" aria-label="GitHub">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg>
                            <span class="text-sm">GitHub</span>
                        </a>
                        <a href="mailto:kenzunknowntv@gmail.com" class="flex items-center gap-2 text-gray-500 transition hover:text-indigo-600" aria-label="Email">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="text-sm">kenzunknowntv@gmail.com</span>
                        </a>
                    </div>
                </div>
                <p class="mt-8 text-center text-sm text-gray-500">© 2026 ServeFlow. All rights reserved.</p>
            </div>
        </footer>
    </main>
</body>
</html>
