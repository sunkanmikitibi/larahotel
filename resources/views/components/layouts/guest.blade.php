<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LaraHotel') }} — Concierge Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Outfit', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .emerald-glow { box-shadow: 0 0 15px rgba(16, 185, 129, 0.15); }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
    </style>
</head>

<body class="bg-[#0f172a] text-slate-300 antialiased min-h-screen">

    {{-- Top Navigation --}}
    <nav class="fixed top-0 w-full z-50 glass border-b border-white/5 h-16">
        <div class="max-w-7xl mx-auto px-6 h-full flex justify-between items-center">

            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center emerald-glow group-hover:scale-110 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 10h1m4 0h1m-5-4h1m4 0h1" />
                    </svg>
                </div>
                <span class="text-xl font-bold text-white tracking-tight font-display">Lara<span class="text-emerald-500">Hotel</span></span>
            </a>

            {{-- Right side --}}
            <div class="flex items-center space-x-6">
                <span class="hidden sm:block text-xs text-slate-500">
                    Welcome, <span class="text-emerald-400 font-bold">{{ auth()->user()->name }}</span>
                </span>

                <a href="{{ route('dashboard') }}"
                    class="text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-emerald-400 transition">
                    My Portal
                </a>

                <a href="{{ route('book') }}"
                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs uppercase tracking-widest transition emerald-glow">
                    Book Again
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="text-slate-500 hover:text-red-400 transition"
                        title="Sign out">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="pt-24 pb-16 px-6">
        <div class="max-w-7xl mx-auto">

            {{-- Flash message --}}
            @if (session('message'))
                <div class="mb-8 p-4 bg-emerald-600/10 border border-emerald-500/30 rounded-2xl text-emerald-400 text-sm font-medium flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('message') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    @livewireScripts
</body>

</html>
