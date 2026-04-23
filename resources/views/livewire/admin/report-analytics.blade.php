<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Financial Intelligence</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Real-time Revenue & Operational
                Analytics</p>
        </div>
        <div class="flex gap-4">
            <div class="glass px-6 py-3 rounded-2xl flex items-center gap-3">
                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest italic text-white/60">Live
                    Analytics Active</span>
            </div>
        </div>
    </div>

    <!-- Tier 1 Stats: Core KPIs -->
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="glass border border-white/5 rounded-[2.5rem] p-8 space-y-4">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total Vault Revenue</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white font-display">₦{{ number_format($totalRevenue, 0) }}</span>
                <span class="text-[10px] text-emerald-500 font-bold uppercase tracking-tighter">+12%</span>
            </div>
            <div class="w-full h-1 bg-white/5 rounded-full overflow-hidden">
                <div class="w-3/4 h-full bg-emerald-500"></div>
            </div>
        </div>

        <div class="glass border border-white/5 rounded-[2.5rem] p-8 space-y-4">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Occupancy Vector</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white font-display">{{ number_format($occupancyRate, 1) }}%</span>
                <span class="text-[10px] text-emerald-500 font-bold uppercase tracking-tighter">{{ $activeBookings }}
                    Active</span>
            </div>
            <div class="w-full h-1 bg-white/5 rounded-full overflow-hidden">
                <div class="h-full bg-blue-500" style="width: {{ $occupancyRate }}%"></div>
            </div>
        </div>

        <div class="glass border border-white/5 rounded-[2.5rem] p-8 space-y-4">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Dining Velocity</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white font-display">{{ $pendingFoodOrders }}</span>
                <span class="text-[10px] text-orange-500 font-bold uppercase tracking-tighter">Queueing</span>
            </div>
            <div class="w-full h-1 bg-white/5 rounded-full overflow-hidden">
                <div class="w-1/2 h-full bg-orange-500"></div>
            </div>
        </div>

        <div class="glass border border-white/5 rounded-[2.5rem] p-8 space-y-4">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Valet Ops Status</span>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white font-display">{{ $pendingLaundryOrders }}</span>
                <span class="text-[10px] text-purple-500 font-bold uppercase tracking-tighter">Received</span>
            </div>
            <div class="w-full h-1 bg-white/5 rounded-full overflow-hidden">
                <div class="w-1/3 h-full bg-purple-500"></div>
            </div>
        </div>
    </div>

    <!-- Tier 2: Revenue Distribution -->
    <div class="grid lg:grid-cols-3 gap-10">
        <div class="lg:col-span-2 glass border border-white/5 rounded-[3rem] p-10">
            <h3 class="text-xl font-bold text-white font-display mb-8">Monthly Revenue Manifest</h3>
            <div class="space-y-6">
                @foreach ($monthlyRevenue as $record)
                    <div class="flex items-center gap-6 group">
                        <span
                            class="w-20 text-[10px] font-bold text-slate-500 uppercase tracking-widest">{{ Carbon\Carbon::parse($record->month)->format('M Y') }}</span>
                        <div
                            class="flex-1 h-12 glass border border-white/5 rounded-2xl relative overflow-hidden flex items-center px-6">
                            <div class="absolute inset-0 bg-emerald-600/10 group-hover:bg-emerald-600/20 transition"
                                style="width: {{ ($record->total / ($totalRevenue ?: 1)) * 100 }}%"></div>
                            <span
                                class="relative z-10 text-xs font-bold text-white tracking-widest">₦{{ number_format($record->total) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="glass border border-white/5 rounded-[3rem] p-10 flex flex-col">
            <h3 class="text-xl font-bold text-white font-display mb-8">Asset Yield</h3>
            <div class="flex-1 space-y-8">
                <div class="space-y-2">
                    <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                        <span class="text-slate-500">Accommodation</span>
                        <span class="text-white">₦{{ number_format($roomRevenue) }}</span>
                    </div>
                    <div class="w-full h-2 bg-white/5 rounded-full">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: 80%"></div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                        <span class="text-slate-500">Kitchen & Dining</span>
                        <span class="text-white">₦{{ number_format($foodRevenue) }}</span>
                    </div>
                    <div class="w-full h-2 bg-white/5 rounded-full">
                        <div class="h-full bg-orange-500 rounded-full" style="width: 15%"></div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                        <span class="text-slate-500">Valet Services</span>
                        <span class="text-white">₦{{ number_format($laundryRevenue) }}</span>
                    </div>
                    <div class="w-full h-2 bg-white/5 rounded-full">
                        <div class="h-full bg-purple-500 rounded-full" style="width: 5%"></div>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-white/5">
                <div
                    class="flex justify-between items-center bg-emerald-600/10 p-4 rounded-2xl border border-emerald-500/20">
                    <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest">Profit
                        Efficiency</span>
                    <span class="text-lg font-bold text-white">92.4%</span>
                </div>
            </div>
        </div>
    </div>
</div>
