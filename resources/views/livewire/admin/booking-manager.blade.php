<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Reservation Mastery</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Suite Assignment Command Center</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition emerald-glow">
            + New Manifest
        </button>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Deployment Ref
                        / Resident</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Assigned
                        Vector (Room)</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Temporal Index (Dates)</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Live Status</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Manifesto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($bookings as $booking)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-8 py-6">
                            <div class="font-bold text-emerald-500 font-mono text-xs tracking-tighter">
                                {{ $booking->booking_reference }}</div>
                            <div class="text-sm text-white font-bold tracking-tight">{{ $booking->guest->full_name }}
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-xs text-white uppercase font-bold tracking-widest">
                                RM-{{ $booking->room->room_number }}</div>
                            <div class="text-[10px] text-slate-500 italic">{{ $booking->room->roomType->name }}</div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <div class="text-[10px] font-bold text-white uppercase tracking-tighter">
                                {{ $booking->check_in->format('M d') }} &rarr;
                                {{ $booking->check_out->format('M d, Y') }}</div>
                            <div class="text-[8px] text-emerald-500 font-bold uppercase tracking-widest">
                                {{ $booking->check_in->diffInDays($booking->check_out) }} Nights Stay</div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-3 py-1 text-[9px] font-bold uppercase rounded-full italic 
                                @if ($booking->status === 'confirmed') bg-emerald-600/20 text-emerald-400 border border-emerald-500/20
                                @elseif($booking->status === 'pending') bg-yellow-600/20 text-yellow-500 border border-yellow-500/20
                                @elseif($booking->status === 'checked_in') bg-blue-600/20 text-blue-400 border border-blue-500/20
                                @elseif($booking->status === 'checked_out') bg-slate-800 text-slate-400 border border-white/5
                                @else bg-red-600/20 text-red-400 border border-red-500/20 @endif">
                                {{ str_replace('_', ' ', $booking->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3 text-[10px] font-bold uppercase tracking-widest">
                                @if ($booking->status === 'confirmed')
                                    <button wire:click="updateStatus({{ $booking->id }}, 'checked_in')"
                                        class="text-emerald-500 hover:text-white transition underline decoration-emerald-500/30">Admit</button>
                                @elseif($booking->status === 'checked_in')
                                    <button wire:click="updateStatus({{ $booking->id }}, 'checked_out')"
                                        class="text-slate-400 hover:text-white transition underline decoration-slate-500/30">Discharge</button>
                                @endif
                                <button wire:click="edit({{ $booking->id }})"
                                    class="text-slate-500 hover:text-white transition">Administer</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-8 py-6 bg-black/10">
            {{ $bookings->links() }}
        </div>
    </div>

    <!-- Modal Overhaul -->
    @if ($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 animate-fade-in">
            <div class="absolute inset-0 bg-[#070b14]/90 backdrop-blur-md" wire:click="closeModal"></div>
            <div
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-2xl p-10 shadow-2xl animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <h3 class="text-2xl font-bold text-white font-display tracking-tight mb-8">Reservation Specification
                    </h3>

                    <div class="grid md:grid-cols-2 gap-8 mb-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Resident
                                Index</label>
                            <select wire:model="guest_id"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                                <option value="">Select Resident...</option>
                                @foreach ($guests as $guest)
                                    <option value="{{ $guest->id }}">{{ $guest->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Vector
                                Target (Room)</label>
                            <select wire:model="room_id"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                                <option value="">Select Room Vector...</option>
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}">RM-{{ $room->room_number }}
                                        ({{ $room->roomType->name }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8 mb-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Arrival
                                Temporal Index</label>
                            <input type="date" wire:model="check_in"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Departure
                                Temporal Index</label>
                            <input type="date" wire:model="check_out"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-6 mb-8 pt-6 border-t border-white/5">
                        <div class="space-y-2 text-center">
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-[0.2em] block">Adult
                                Census</label>
                            <input type="number" wire:model="adults"
                                class="w-full text-center bg-transparent border-none text-xl font-bold text-white focus:ring-0">
                        </div>
                        <div class="space-y-2 text-center">
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-[0.2em] block">Child
                                Census</label>
                            <input type="number" wire:model="children"
                                class="w-full text-center bg-transparent border-none text-xl font-bold text-white focus:ring-0">
                        </div>
                        <div class="space-y-2 text-center">
                            <label class="text-[9px] font-bold text-emerald-500 uppercase tracking-[0.2em] block">Total
                                Capital (₦)</label>
                            <input type="number" wire:model="total_amount"
                                class="w-full text-center bg-transparent border-none text-xl font-bold text-emerald-500 focus:ring-0">
                        </div>
                    </div>

                    <div class="space-y-2 mb-8">
                        <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Special Protocol
                            Orders</label>
                        <textarea wire:model="special_requests" rows="2"
                            class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition"></textarea>
                    </div>

                    <div class="flex justify-end gap-4">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass text-slate-500 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Cancel
                            Action</button>
                        <button type="submit"
                            class="px-10 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition emerald-glow">Commit
                            Manifest</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
