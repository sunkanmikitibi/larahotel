<div class="space-y-12 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1 text-orange-500">Kitchen Live Analytics</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Real-time Culinary Production Queue</p>
        </div>
        <div class="flex gap-4">
            <span
                class="px-4 py-2 glass rounded-2xl text-[10px] font-bold text-orange-400 border border-orange-500/20 uppercase tracking-widest">{{ $orders->count() }}
                ACTIVE TICKETS</span>
        </div>
    </div>

    <!-- Live Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($orders as $order)
            <div
                class="glass border border-white/5 rounded-[2.5rem] overflow-hidden group hover:border-orange-500/40 transition duration-700">
                <div class="p-8">
                    <div class="flex justify-between items-start mb-6 pb-4 border-b border-white/5">
                        <div>
                            <h4 class="text-2xl font-bold text-white font-display">{{ $order->order_number }}</h4>
                            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Destination:
                                {{ $order->order_type === 'room_service' ? 'RM-' . ($order->room->room_number ?? '---') : 'H-DINE' }}
                            </p>
                        </div>
                        <span
                            class="px-3 py-1 text-[8px] font-bold uppercase rounded-full border {{ $order->status === 'preparing' ? 'bg-orange-600/20 text-orange-400 border-orange-500/20' : 'bg-slate-800 text-slate-500 border-white/5' }}">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="space-y-3 mb-8">
                        @foreach ($order->items as $item)
                            <div
                                class="flex justify-between items-center bg-white/5 p-3 rounded-xl border border-white/5">
                                <span class="text-xs font-bold text-white">{{ $item['name'] }}</span>
                                <span class="text-[10px] font-bold text-orange-500">x{{ $item['quantity'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    @if ($order->special_instructions)
                        <div class="p-4 bg-orange-500/5 rounded-2xl border border-orange-500/10 mb-8">
                            <p class="text-[10px] text-orange-400 italic">"{{ $order->special_instructions }}"</p>
                        </div>
                    @endif

                    <div class="flex gap-4">
                        @if ($order->status === 'pending')
                            <button wire:click="updateStatus({{ $order->id }}, 'preparing')"
                                class="flex-1 py-3 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition shadow-lg shadow-orange-500/10">Initiate
                                Prep</button>
                        @elseif($order->status === 'preparing')
                            <button wire:click="updateStatus({{ $order->id }}, 'ready')"
                                class="flex-1 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition shadow-lg shadow-emerald-500/10">Mark
                                Ready</button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full p-24 text-center glass border border-dashed border-white/10 rounded-[3rem]">
                <p class="text-[10px] text-slate-600 uppercase font-bold tracking-[0.5em] italic">Queue Empty.
                    Monitoring for Incoming Orders...</p>
            </div>
        @endforelse
    </div>
</div>
