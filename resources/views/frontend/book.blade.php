<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservations | LaraHotel</title>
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
            background-color: #0f172a;
        }

        h1,
        h2,
        h3,
        .font-display {
            font-family: 'Outfit', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>

<body class="text-slate-300 antialiased min-h-screen">
    <!-- Simplified Public Nav -->
    <nav class="glass border-b border-white/5 py-4 px-10 flex justify-between items-center sticky top-0 z-50">
        <a href="/" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-emerald-600 rounded flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 10h1m4 0h1m-5-4h1m4 0h1" />
                </svg>
            </div>
            <span class="text-xl font-bold text-white font-display">Lara<span
                    class="text-emerald-500">Hotel</span></span>
        </a>
        <a href="/" class="text-xs font-bold uppercase tracking-widest hover:text-emerald-400 transition">&larr;
            Cancel Booking</a>
    </nav>

    <main class="py-12 animate-fade-in">
        @livewire('booking-wizard')
    </main>

    @livewireScripts
</body>

</html>
