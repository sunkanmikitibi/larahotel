<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaraHotel | Luxury Redefined in Nigeria</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap"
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
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        }
    </style>
</head>

<body class="bg-[#0f172a] text-slate-200 antialiased overflow-x-hidden">

    <!-- Premium Navigation -->
    <nav class="fixed top-0 w-full z-50 glass border-b border-white/5 py-4">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center emerald-glow">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 10h1m4 0h1m-5-4h1m4 0h1" />
                    </svg>
                </div>
                <span class="text-2xl font-bold tracking-tight text-white font-display">Lara<span
                        class="text-emerald-500">Hotel</span></span>
            </a>

            <div class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="#rooms" class="hover:text-emerald-400 transition">Rooms</a>
                <a href="#amenities" class="hover:text-emerald-400 transition">Amenities</a>
                <a href="#about" class="hover:text-emerald-400 transition">About</a>
            </div>

            <div class="flex items-center space-x-6">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold hover:text-emerald-400">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('book') }}"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-full font-bold text-sm transition emerald-glow">
                            Book Now
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Immersive Hero Section -->
    <section class="relative min-h-screen flex items-center pt-20 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <!-- Representing a high-end architectural photo of a modern Nigerian hotel lobby -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#0f172a] via-[#0f172a]/80 to-transparent"></div>
            <div
                class="w-full h-full bg-[url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&q=80&w=2070')] bg-cover bg-center">
            </div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12">
            <div class="animate-fade-in-up">
                <span
                    class="inline-block px-4 py-1.5 bg-emerald-600/10 border border-emerald-500/20 rounded-full text-emerald-400 text-xs font-bold uppercase tracking-widest mb-6">
                    Exclusive Nigerian Hospitality
                </span>
                <h1 class="text-6xl md:text-8xl font-bold text-white mb-8 leading-[1.1] font-display">
                    Your Oasis of <br><span class="text-emerald-500">Urban Luxury</span>
                </h1>
                <p class="text-xl text-slate-400 mb-10 max-w-lg leading-relaxed">
                    Experience world-class comfort at the heart of the city. Merging modern aesthetics with the
                    legendary warmth of Nigerian hospitality.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('book') }}"
                        class="px-10 py-5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-lg transition text-center emerald-glow">
                        Reserved Your Stay
                    </a>
                    <a href="#rooms"
                        class="px-10 py-5 glass hover:bg-white/5 text-white font-bold rounded-2xl text-lg transition text-center">
                        Explore Rooms
                    </a>
                </div>
            </div>

            <div class="hidden lg:flex items-center justify-center">
                <div class="grid grid-cols-2 gap-4 w-full h-[500px]">
                    <div class="glass rounded-3xl p-8 flex flex-col justify-end translate-y-12">
                        <span class="text-4xl font-bold text-emerald-500 mb-2 font-display">15+</span>
                        <span class="text-slate-400 font-medium">Bespoke Suites</span>
                    </div>
                    <div
                        class="glass rounded-3xl bg-[url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center">
                    </div>
                    <div
                        class="glass rounded-3xl bg-[url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&q=80&w=800')] bg-cover bg-center -translate-y-12">
                    </div>
                    <div class="glass rounded-3xl p-8 flex flex-col justify-start">
                        <span class="text-4xl font-bold text-emerald-500 mb-2 font-display">24/7</span>
                        <span class="text-slate-400 font-medium">Power & Support</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section (Cool Integration) -->
    <section id="rooms" class="py-32 relative bg-[#131b2d]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 font-display">Our Curated Suites</h2>
                <div class="w-20 h-1.5 bg-emerald-600 mx-auto rounded-full mb-8"></div>
                <p class="text-slate-400 max-w-2xl mx-auto">
                    From business essentials to executive luxury, every room is designed to be your sanctuary.
                </p>
            </div>

            <!-- Enhanced Room Search Component -->
            <div class="mb-20">
                @livewire('room-search')
            </div>
        </div>
    </section>

    <!-- Amenities Grid (Nigerian Market) -->
    <section id="amenities" class="py-32 bg-[#0f172a]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="col-span-full mb-12">
                    <h2 class="text-3xl font-bold text-white font-display">Refined Amenities</h2>
                </div>

                <div class="p-8 glass rounded-3xl hover:border-emerald-500/30 transition group">
                    <div
                        class="w-14 h-14 bg-emerald-600/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 transition">
                        <svg class="w-6 h-6 text-emerald-500 group-hover:text-white" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Uninterrupted Power</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Dual industrial generators and solar backup ensure
                        your work and comfort never experience a flicker.</p>
                </div>

                <div class="p-8 glass rounded-3xl hover:border-emerald-500/30 transition group">
                    <div
                        class="w-14 h-14 bg-emerald-600/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 transition">
                        <svg class="w-6 h-6 text-emerald-500 group-hover:text-white" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.343 5.858c5.858-5.858 15.355-5.858 21.213 0" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Fiber Internet</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Enterprise-grade dedicated fiber optic
                        connectivity throughout the premises. Perfect for video calls and streaming.</p>
                </div>

                <div class="p-8 glass rounded-3xl hover:border-emerald-500/30 transition group">
                    <div
                        class="w-14 h-14 bg-emerald-600/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 transition">
                        <svg class="w-6 h-6 text-emerald-500 group-hover:text-white" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Elite Security</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">24-hour physical security detail, smart access
                        controls, and comprehensive CCTV monitoring for absolute peace of mind.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#0a0f1d] py-20 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-2">
                    <span class="text-2xl font-bold text-white font-display mb-6 block">Lara<span
                            class="text-emerald-500">Hotel</span></span>
                    <p class="text-slate-400 max-w-sm decoration-slate-600 leading-relaxed">
                        Redefining the standards of hospitality in Nigeria with a focus on technological integration,
                        security, and world-class comfort.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6">Quick Hub</h4>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li><a href="{{ route('book') }}" class="hover:text-white">Book a Stay</a></li>
                        <li><a href="/login" class="hover:text-white">Staff Portal</a></li>
                        <li><a href="#" class="hover:text-white">Corporate Accounts</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6">Contact</h4>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li>Lagos, Nigeria</li>
                        <li>+234 (0) 800 LARA HOTEL</li>
                        <li>concierge@larahotel.com</li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-white/5 text-center text-slate-500 text-xs">
                &copy; {{ date('Y') }} LaraHotel Systems. Engineered for Excellence.
            </div>
        </div>
    </footer>

    @livewireScripts
</body>

</html>
