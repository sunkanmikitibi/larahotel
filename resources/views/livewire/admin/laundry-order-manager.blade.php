<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Fabric Command Dispatch</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Laundry & Valet Service Live Matrix</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition shadow-lg shadow-blue-500/10">
            + New Dispatch
        </button>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Dispatch Ref /
                        Resident</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Deployment Vector</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Temporal Index</th>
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
                            <div class="text-xs font-bold text-blue-500 font-mono tracking-tighter">
                                {{ $order->order_number }}</div>
                            <div class="text-sm text-white font-bold tracking-tight">{{ $order->guest->full_name }}
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="text-[9px] font-bold uppercase border border-white/10 px-3 py-1 rounded-full bg-white/5 italic text-slate-400">
                                RM-{{ $order->room->room_number ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-center text-slate-500 text-[10px] font-mono">
                            {{ $order->created_at->format('M d, H:i') }}
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-3 py-1 text-[9px] font-bold uppercase rounded-full italic 
                                @if ($order->status === 'ready') bg-emerald-600/20 text-emerald-400 border border-emerald-500/20
                                @elseif($order->status === 'washing' || $order->status === 'ironing') bg-blue-600/20 text-blue-400 border border-blue-500/20
                                @else bg-slate-800 text-slate-500 @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3 text-[10px] font-bold uppercase tracking-widest">
                                @if ($order->status === 'received')
                                    <button wire:click="updateStatus({{ $order->id }}, 'washing')"
                                        class="text-blue-500 hover:text-white transition underline decoration-blue-500/30">Launder</button>
                                @elseif($order->status === 'washing')
                                    <button wire:click="updateStatus({{ $order->id }}, 'ironing')"
                                        class="text-purple-500 hover:text-white transition underline decoration-purple-500/30">Press</button>
                                @elseif($order->status === 'ironing')
                                    <button wire:click="updateStatus({{ $order->id }}, 'ready')"
                                        class="text-emerald-500 hover:text-white transition underline decoration-emerald-500/30">Manifest</button>
                                @endif
                                <button class="text-slate-500 hover:text-white transition">Verify</button>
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

    <!-- Modal Overhaul -->
    @if ($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 animate-fade-in">
            <div class="absolute inset-0 bg-[#070b14]/90 backdrop-blur-md" wire:click="closeModal"></div>
            <div
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-2xl p-10 shadow-2xl animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <h3 class="text-2xl font-bold text-white font-display tracking-tight mb-8">Dispatch Manifesto</h3>

                    <div class="grid md:grid-cols-2 gap-8 mb-8">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-blue-500 uppercase tracking-widest">Resident
                                Index</label>
                            <select wire:model="guest_id"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-blue-500 transition">
                                <option value="">Select Resident...</option>
                                @foreach ($guests as $guest)
                                    <option value="{{ $guest->id }}">{{ $guest->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-blue-500 uppercase tracking-widest">Target Vector
                                (Room)</label>
                            <select wire:model="room_id"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-blue-500 transition">
                                <option value="">Select Room Vector...</option>
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}">RM-{{ $room->room_number }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-10">
                        <!-- Service Catalog -->
                        <div class="space-y-4">
                            <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Valet Catalog
                            </h4>
                            <div class="space-y-2 max-h-60 overflow-y-auto pr-2 scroll-slim">
                                @foreach ($services as $serv)
                                    <button type="button" wire:click="addItem({{ $serv->id }})"
                                        class="w-full flex justify-between items-center p-4 glass border border-white/5 rounded-2xl hover:bg-blue-500/5 transition group">
                                        <span
                                            class="text-xs text-slate-300 group-hover:text-white transition">{{ $serv->name }}</span>
                                        <span
                                            class="text-[10px] font-bold text-blue-500">₦{{ number_format($serv->price_per_item, 0) }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Ticket Summary -->
                        <div class="space-y-4">
                            <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Dispatch
                                Manifesto</h4>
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
                                    <span
                                        class="text-[9px] font-bold text-blue-500 uppercase tracking-widest">Deployment
                                        Cost</span>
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
                            class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition shadow-lg shadow-blue-500/10">Authorize
                            Dispatch</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
