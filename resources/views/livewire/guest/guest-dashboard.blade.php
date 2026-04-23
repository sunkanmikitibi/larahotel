<div class="max-w-6xl mx-auto space-y-12">
    <!-- Active Request Overlay (Midnight Style) -->
    @if (request()->has('request'))
        <div class="animate-fade-in-up">
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center text-[10px] font-bold text-emerald-500 uppercase tracking-[0.3em] mb-6 hover:text-white transition">
                &larr; Back to Command Center
            </a>
            @livewire('guest.service-request', ['requestType' => request('request')])
        </div>
    @endif

    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-4xl font-bold text-white font-display mb-2 tracking-tight">Guest Command Center</h2>
            <p class="text-slate-500 text-sm">Monitor your stay and request premium services.</p>
        </div>
        <a href="{{ route('book') }}"
            class="px-8 py-3 bg-white text-slate-900 font-bold rounded-2xl text-xs uppercase tracking-widest hover:bg-emerald-600 hover:text-white transition duration-500">
            Book New Suite
        </a>
    </div>

    <!-- Layout Grid -->
    <div class="grid lg:grid-cols-3 gap-10">
        <!-- Live Stays Column -->
        <div class="lg:col-span-2 space-y-8">
            <h3 class="text-xs font-bold text-slate-600 uppercase tracking-[0.3em]">Live Accommodations</h3>

            @forelse($activeBookings as $booking)
                <div
                    class="group relative overflow-hidden glass border border-white/10 rounded-[2.5rem] p-1 bg-gradient-to-br from-emerald-500/10 to-transparent">
                    <div class="p-8 bg-[#0f172a]/80 backdrop-blur rounded-[2.3rem] flex flex-col md:flex-row gap-8">
                        <!-- Key Stats -->
                        <div class="flex-1 space-y-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-3xl font-bold text-white font-display mb-1">Suite
                                        {{ $booking->room->room_number }}</h4>
                                    <p class="text-xs font-bold text-emerald-500 uppercase tracking-widest">
                                        {{ $booking->room->roomType->name }}</p>
                                </div>
                                <span
                                    class="px-4 py-1.5 bg-emerald-600/20 text-emerald-400 border border-emerald-500/30 rounded-full text-[10px] font-bold uppercase tracking-widest italic animate-pulse">
                                    {{ $booking->status }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="glass p-4 rounded-2xl border-white/5">
                                    <span
                                        class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Arrival</span>
                                    <span
                                        class="text-sm text-white font-medium">{{ $booking->check_in->format('M d, Y') }}</span>
                                </div>
                                <div class="glass p-4 rounded-2xl border-white/5">
                                    <span
                                        class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Departure</span>
                                    <span
                                        class="text-sm text-white font-medium">{{ $booking->check_out->format('M d, Y') }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-4 pt-4">
                                <a href="{{ route('dashboard') }}?request=food"
                                    class="flex-1 min-w-[120px] text-center py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition shadow-lg shadow-emerald-500/10">Dining
                                    Request</a>
                                <a href="{{ route('dashboard') }}?request=laundry"
                                    class="flex-1 min-w-[120px] text-center py-4 glass hover:bg-white/10 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition">Laundry
                                    Valet</a>
                                <button wire:click="submitMaintenance({{ $booking->id }})"
                                    class="flex-1 min-w-[120px] py-4 bg-purple-600/20 hover:bg-purple-600 border border-purple-500/30 text-purple-400 hover:text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition">
                                    Maintenance
                                </button>
                                <button wire:click="requestCheckout({{ $booking->id }})"
                                    onclick="confirm('Confirm express checkout? This will finalize your manifest.') || event.stopImmediatePropagation()"
                                    class="flex-1 min-w-[120px] py-4 glass text-red-500 hover:bg-red-600 hover:text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition">
                                    Checkout
                                </button>
                            </div>

                            @if ($booking->room->roomType->tier_rank >= 2)
                                <div class="mt-6 p-4 bg-white/5 rounded-2xl border border-emerald-500/10 animate-pulse">
                                    <p class="text-[9px] font-bold text-emerald-400 uppercase tracking-[0.2em] mb-1">💎
                                        Tier Privilege Active</p>
                                    <p class="text-[10px] text-slate-500 italic">As a
                                        {{ $booking->room->roomType->name }} resident, you have access to exclusive
                                        boutique services.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-20 text-center glass border border-dashed border-white/10 rounded-[3rem]">
                    <p class="text-slate-500 font-medium italic">No active suite assignments found.</p>
                </div>
            @endforelse
        </div>

        <!-- Activity Feed Sidebar -->
        <div class="space-y-8">
            <h3 class="text-xs font-bold text-slate-600 uppercase tracking-[0.3em]">Operational Logs</h3>
            <div class="glass border border-white/10 rounded-[2.5rem] p-8 space-y-6">
                @forelse($orderHistory as $order)
                    <div class="flex justify-between items-center py-4 border-b border-white/5 last:border-0 group">
                        <div class="space-y-1">
                            <span
                                class="text-[9px] font-bold uppercase tracking-widest block {{ isset($order->order_number) && str_starts_with($order->order_number, 'FO') ? 'text-orange-500' : 'text-blue-500' }}">
                                {{ isset($order->order_number) && str_starts_with($order->order_number, 'FO') ? 'Dining Entry' : 'Valet Entry' }}
                            </span>
                            <span
                                class="text-xs text-white font-medium group-hover:text-emerald-400 transition">{{ $order->order_number }}</span>
                        </div>
                        <div class="text-right">
                            <span
                                class="text-[8px] px-2 py-0.5 border border-white/10 rounded-full text-slate-500 uppercase font-bold tracking-tighter block mb-1">
                                {{ $order->status }}
                            </span>
                            <span
                                class="text-[10px] font-bold text-white">₦{{ number_format($order->total_amount, 0) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <p class="text-[10px] text-slate-600 uppercase font-bold tracking-widest italic">No Records
                            found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
