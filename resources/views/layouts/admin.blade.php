<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LaraHotel') }} - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        .font-display {
            font-family: 'Outfit', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .emerald-glow {
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.1);
        }

        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-[#0f172a] text-slate-300 antialiased overflow-hidden">
    <div class="flex h-screen">
        <!-- Modernized Sidebar -->
        <aside class="w-64 glass border-r border-white/5 flex-shrink-0 z-50">
            <div class="h-full flex flex-col">
                <!-- Logo -->
                <div class="h-20 flex items-center px-6 border-b border-white/5">
                    <a href="/admin/dashboard" class="flex items-center space-x-3 group">
                        <div
                            class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center emerald-glow group-hover:scale-110 transition">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 10h1m4 0h1m-5-4h1m4 0h1" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white tracking-tight font-display">Lara<span
                                class="text-emerald-500">Hotel</span></span>
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center space-x-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white emerald-glow font-bold' : 'hover:bg-white/5 text-slate-400' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span class="text-sm">Overview</span>
                    </a>

                    @if (auth()->user()->isAdmin() || auth()->user()->hasRole('receptionist'))
                        <div class="pt-6 pb-2 px-4">
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Operations</p>
                        </div>
                        <a href="{{ route('admin.room-types') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400 {{ request()->routeIs('admin.room-types') ? 'bg-white/5 text-emerald-400 font-bold border-l-2 border-emerald-500 rounded-l-none' : '' }}">
                            <span class="text-sm">Room Types</span>
                        </a>
                        <a href="{{ route('admin.rooms') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400 {{ request()->routeIs('admin.rooms') ? 'bg-white/5 text-emerald-400 font-bold border-l-2 border-emerald-500 rounded-l-none' : '' }}">
                            <span class="text-sm">Inventory</span>
                        </a>
                        <a href="{{ route('admin.bookings') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400 {{ request()->routeIs('admin.bookings') ? 'bg-white/5 text-emerald-400 font-bold border-l-2 border-emerald-500 rounded-l-none' : '' }}">
                            <span class="text-sm">Reservations</span>
                        </a>
                        <a href="{{ route('admin.guests') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400 {{ request()->routeIs('admin.guests') ? 'bg-white/5 text-emerald-400 font-bold border-l-2 border-emerald-500 rounded-l-none' : '' }}">
                            <span class="text-sm">Guest List</span>
                        </a>
                    @endif

                    @if (auth()->user()->isAdmin() || auth()->user()->hasRole('restaurant_staff'))
                        <div class="pt-6 pb-2 px-4">
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Dining</p>
                        </div>
                        <a href="{{ route('admin.restaurant.menu') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400">
                            <span class="text-sm">Menu Curator</span>
                        </a>
                        <a href="{{ route('admin.restaurant.orders') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400">
                            <span class="text-sm">Live Orders</span>
                        </a>
                    @endif

                    @if (auth()->user()->isAdmin() || auth()->user()->hasRole('laundry_staff'))
                        <div class="pt-6 pb-2 px-4">
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Valet</p>
                        </div>
                        <a href="{{ route('admin.laundry.orders') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400">
                            <span class="text-sm">Laundry Desk</span>
                        </a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <div class="pt-6 pb-2 px-4">
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Management</p>
                        </div>
                        <a href="{{ route('admin.employees') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400">
                            <span class="text-sm">Personnel</span>
                        </a>
                        <a href="{{ route('admin.reports') }}"
                            class="flex items-center space-x-3 px-4 py-3 rounded-xl transition hover:bg-white/5 text-slate-400">
                            <span class="text-sm">Analytics</span>
                        </a>
                    @endif
                </nav>

                <!-- User Account Section -->
                <div class="p-6 border-t border-white/5 bg-black/20">
                    <div class="flex items-center space-x-4">
                        <div
                            class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center text-white font-bold emerald-glow">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-emerald-500 font-bold uppercase tracking-tighter">
                                {{ auth()->user()->role->name ?? 'Staff' }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-slate-500 hover:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-[#0a0f1d]">
            <!-- Top Bar -->
            <header
                class="h-20 glass border-b border-white/5 flex items-center justify-between px-10 sticky top-0 z-40">
                <h1 class="text-2xl font-bold text-white font-display">
                    @yield('header', 'Dashboard')
                </h1>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}"
                        class="text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-emerald-400 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Main Website
                    </a>
                </div>
            </header>

            <!-- Dynamically Rendered Content -->
            <div class="p-10 animate-fade-in">
                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
</body>

</html>
