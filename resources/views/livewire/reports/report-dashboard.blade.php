<div class="space-y-12 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Financial Intelligence</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Global Revenue & Performance Audits</p>
        </div>
        <button
            class="px-8 py-3 glass hover:bg-white/5 text-slate-300 font-bold rounded-2xl text-[10px] uppercase tracking-widest transition border border-white/10">
            Export Master PDF
        </button>
    </div>

    <!-- Reports Hub (Mock/Conceptual UI) -->
    <div class="grid lg:grid-cols-2 gap-10">
        <div class="glass border border-white/10 rounded-[3rem] p-10 space-y-10">
            <h3 class="text-xl font-bold text-white font-display">Revenue Temporal Flux</h3>
            <div class="h-64 flex items-end justify-between px-4 pb-4">
                @foreach ([40, 65, 30, 85, 55, 95, 70] as $h)
                    <div class="w-12 bg-emerald-600/20 border border-emerald-500/30 rounded-t-xl group relative cursor-pointer hover:bg-emerald-600/40 transition"
                        style="height: {{ $h }}%">
                        <div
                            class="absolute -top-10 left-1/2 -translate-x-1/2 bg-[#0f172a] border border-white/5 px-2 py-1 rounded text-[8px] font-bold text-white opacity-0 group-hover:opacity-100 transition">
                            ₦{{ rand(100, 999) }}k</div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between text-[8px] text-slate-600 font-bold uppercase tracking-widest px-2">
                <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
            </div>
        </div>

        <div class="glass border border-white/10 rounded-[3rem] p-10 flex flex-col justify-center text-center">
            <div
                class="w-32 h-32 border-[12px] border-emerald-600 border-t-white/10 rounded-full mx-auto relative flex items-center justify-center mb-8">
                <span class="text-2xl font-bold text-white font-display">74%</span>
            </div>
            <h4 class="text-lg font-bold text-white mb-2">Occupancy Saturation</h4>
            <p class="text-slate-500 text-xs px-10">Current real-time utilization of the architectural inventory.</p>
        </div>
    </div>
</div>
