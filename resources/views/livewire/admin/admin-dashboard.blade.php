<div class="space-y-12">
    <!-- Sophisticated Metrics Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Revenue Card -->
        <div
            class="glass border border-white/10 rounded-[2rem] p-8 relative overflow-hidden group hover:border-emerald-500/40 transition duration-700">
            <div
                class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/5 rounded-full group-hover:scale-150 transition duration-1000">
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.3em] mb-4">Gross Revenue (MTD)</p>
                <div class="flex items-end gap-2">
                    <span
                        class="text-4xl font-bold text-white font-display tracking-tight">₦{{ number_format($stats['month_revenue'] / 1000, 1) }}k</span>
                    <span class="text-xs text-slate-500 mb-2 font-medium">/
                        ₦{{ number_format($stats['month_revenue'], 0) }}</span>
                </div>
            </div>
        </div>

        <!-- Occupancy Card -->
        <div
            class="glass border border-white/10 rounded-[2rem] p-8 group hover:border-emerald-500/40 transition duration-700">
            <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.3em] mb-4">Room Availability</p>
            <div class="flex justify-between items-center">
                <div>
                    <span
                        class="text-4xl font-bold text-white font-display tracking-tight">{{ $stats['available_rooms'] }}</span>
                    <span class="text-xs text-slate-500 block font-bold uppercase tracking-widest mt-1">Available
                        Now</span>
                </div>
                <div
                    class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center text-emerald-500 border border-white/5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Guests Card -->
        <div
            class="glass border border-white/10 rounded-[2rem] p-8 group hover:border-emerald-500/40 transition duration-700">
            <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.3em] mb-4">Checked In Profile</p>
            <div class="flex justify-between items-center">
                <div>
                    <span
                        class="text-4xl font-bold text-white font-display tracking-tight">{{ $stats['checked_in'] }}</span>
                    <span class="text-xs text-slate-500 block font-bold uppercase tracking-widest mt-1">Guest(s)
                        on-site</span>
                </div>
                <div
                    class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center text-emerald-500 border border-white/5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Bookings Card -->
        <div
            class="glass border border-white/10 rounded-[2rem] p-8 group hover:border-emerald-500/40 transition duration-700">
            <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.3em] mb-4">Total Reservations</p>
            <div class="flex justify-between items-center">
                <div>
                    <span
                        class="text-4xl font-bold text-white font-display tracking-tight">{{ $stats['total_bookings'] }}</span>
                    <span class="text-xs text-slate-500 block font-bold uppercase tracking-widest mt-1">Lifetime
                        Cycle</span>
                </div>
                <div
                    class="w-12 h-12 bg-white/5 rounded-2xl flex items-center justify-center text-emerald-500 border border-white/5">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity & Check-ins Grid -->
    <div class="grid lg:grid-cols-2 gap-10">
        <!-- Recent Reservation Logs -->
        <div class="glass border border-white/10 rounded-[3rem] p-10">
            <h3 class="text-xl font-bold text-white font-display mb-8">Recent Reservation Logs</h3>
            @if ($recent_bookings->count() > 0)
                <div class="space-y-4">
                    @foreach ($recent_bookings as $booking)
                        <div
                            class="flex items-center justify-between p-5 rounded-2xl bg-white/5 group hover:bg-emerald-500/5 transition">
                            <div class="space-y-1">
                                <p class="text-sm font-bold text-white">{{ $booking->guest->full_name }}</p>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest">Room
                                    {{ $booking->room->room_number }} &bull; {{ $booking->room->roomType->name }}</p>
                            </div>
                            <div class="text-right flex flex-col items-end">
                                <span
                                    class="px-3 py-1 text-[9px] font-bold uppercase rounded-full tracking-widest mb-1 italic
                                    @if ($booking->status === 'confirmed') bg-emerald-600/20 text-emerald-400 border border-emerald-500/20
                                    @elseif($booking->status === 'pending') bg-orange-600/20 text-orange-400 border border-orange-500/20
                                    @else bg-slate-800 text-slate-500 @endif">
                                    {{ $booking->status }}
                                </span>
                                <p class="text-xs font-bold text-white tracking-widest">
                                    ₦{{ number_format($booking->total_amount, 0) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="py-12 text-center text-slate-600 font-bold uppercase text-[10px] tracking-[0.3em] italic">No
                    Logs Exist.</p>
            @endif
        </div>

        <!-- Upcoming Arrivals -->
        <div class="glass border border-white/10 rounded-[3rem] p-10">
            <h3 class="text-xl font-bold text-white font-display mb-8">Upcoming Command Arrivals</h3>
            @if ($upcoming_checkins->count() > 0)
                <div class="space-y-4">
                    @foreach ($upcoming_checkins as $booking)
                        <div class="flex items-center justify-between p-5 rounded-2xl bg-white/5">
                            <div class="space-y-1">
                                <p class="text-sm font-bold text-white">{{ $booking->guest->full_name }}</p>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest font-mono">ETA:
                                    {{ $booking->check_in->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <span
                                    class="text-[10px] font-bold text-emerald-500 uppercase tracking-tighter">{{ $booking->check_in->diffForHumans() }}</span>
                                <p class="text-[9px] text-slate-600 uppercase font-bold tracking-widest">Room
                                    {{ $booking->room->room_number }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="py-12 text-center text-slate-600 font-bold uppercase text-[10px] tracking-[0.3em] italic">No
                    ETA Schedule.</p>
            @endif
        </div>
    </div>
</div>
