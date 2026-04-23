<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Provisioning Live Stream</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Food & Room Service Operational Control
            </p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition shadow-lg shadow-orange-500/10">
            + Create Ticket
        </button>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Ticket Ref /
                        Resident</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Deployment
                        Location</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Capital
                        Investment</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Live Status</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Control Flow</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($orders as $order)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-8 py-6">
                            <div class="text-xs font-bold text-orange-500 font-mono tracking-tighter">
                                {{ $order->order_number }}</div>
                            <div class="text-sm text-white font-bold tracking-tight">{{ $order->guest->full_name }}
                            </div>
                        </td>
                        <td class="px-8 py-6 text-slate-400">
                            <span
                                class="text-[10px] font-bold uppercase border border-white/5 px-3 py-1 rounded-full bg-white/5 italic">
                                {{ $order->order_type === 'room_service' ? 'RM-' . ($order->room->room_number ?? 'N/A') : 'H-Dine' }}
                            </span>
                        </td>
                        <td class="px-8 py-6 font-bold text-white">₦{{ number_format($order->total_amount, 0) }}</td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-3 py-1 text-[9px] font-bold uppercase rounded-full italic 
                                @if ($order->status === 'ready') bg-emerald-600/20 text-emerald-400 border border-emerald-500/20
                                @elseif($order->status === 'preparing') bg-orange-600/20 text-orange-400 border border-orange-500/20
                                @else bg-slate-800 text-slate-500 @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3 text-[10px] font-bold uppercase tracking-widest">
                                @if ($order->status === 'pending')
                                    <button wire:click="updateStatus({{ $order->id }}, 'preparing')"
                                        class="text-orange-500 hover:text-white transition underline decoration-orange-500/30">Activate</button>
                                @elseif($order->status === 'preparing')
                                    <button wire:click="updateStatus({{ $order->id }}, 'ready')"
                                        class="text-emerald-500 hover:text-white transition underline decoration-emerald-500/30">Manifest</button>
                                @endif
                                <button class="text-slate-500 hover:text-white transition">View</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-8 py-6 bg-black/10">
            {{ $orders->links() }}
        </div>
    </div>

    <!-- Modal Overhaul (Full Order Workflow) -->
    @if ($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 animate-fade-in">
            <div class="absolute inset-0 bg-[#070b14]/90 backdrop-blur-md" wire:click="closeModal"></div>
            <div
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-2xl p-10 shadow-2xl animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <h3 class="text-2xl font-bold text-white font-display tracking-tight mb-8">Ticket Specification</h3>

                    <div class="grid md:grid-cols-2 gap-8 mb-8">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-orange-500 uppercase tracking-widest">Resident
                                Index</label>
                            <select wire:model="guest_id"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-orange-500 transition">
                                <option value="">Select Resident...</option>
                                @foreach ($guests as $guest)
                                    <option value="{{ $guest->id }}">{{ $guest->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-orange-500 uppercase tracking-widest">Deployment
                                Type</label>
                            <select wire:model="order_type"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-orange-500 transition">
                                <option value="restaurant">Restaurant Dine-in</option>
                                <option value="room_service">Room Deployment</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-10">
                        <!-- Culinary Selection -->
                        <div class="space-y-4">
                            <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Culinary
                                Manifesto</h4>
                            <div class="space-y-2 max-h-60 overflow-y-auto pr-2 scroll-slim">
                                @foreach ($menuItems as $item)
                                    <button type="button" wire:click="addItem({{ $item->id }})"
                                        class="w-full flex justify-between items-center p-4 glass border border-white/5 rounded-2xl hover:bg-orange-500/5 transition group">
                                        <span
                                            class="text-xs text-slate-300 group-hover:text-white transition">{{ $item->name }}</span>
                                        <span
                                            class="text-[10px] font-bold text-orange-500">₦{{ number_format($item->price, 0) }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Bill Summary -->
                        <div class="space-y-4">
                            <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Ticket Manifesto
                            </h4>
                            <div class="bg-black/30 rounded-2xl p-6 border border-white/5 space-y-4">
                                <div class="space-y-2 min-h-[100px]">
                                    @foreach ($selected_items as $index => $item)
                                        <div
                                            class="flex justify-between items-center text-[10px] animate-fade-in group">
                                            <span class="text-slate-400 italic">{{ $item['name'] }} x
                                                {{ $item['quantity'] }}</span>
                                            <button type="button" wire:click="removeItem({{ $index }})"
                                                class="text-red-500/50 hover:text-red-500 transition">&times;</button>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="border-t border-white/5 pt-4 flex justify-between items-end">
                                    <span class="text-[9px] font-bold text-orange-500 uppercase tracking-widest">Grand
                                        Total</span>
                                    <span
                                        class="text-xl font-bold text-white tracking-widest">₦{{ number_format($total_amount, 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end gap-4 border-t border-white/5 pt-8">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass text-slate-500 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Void</button>
                        <button type="submit"
                            class="px-10 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition shadow-lg shadow-orange-500/10">Authorize
                            Provisioning</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
