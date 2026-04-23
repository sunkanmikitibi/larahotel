<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Room Command Inventory</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Tracking Live Deployment Status</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition emerald-glow">
            + Deploy Room
        </button>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Deployment
                        Identity</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Class Tier</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Level/Floor</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Live Status</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($rooms as $room)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-8 h-8 rounded-lg bg-emerald-600/10 flex items-center justify-center text-emerald-500 font-bold border border-emerald-500/20">
                                    {{ substr($room->room_number, 0, 1) }}
                                </div>
                                <span class="font-bold text-white tracking-widest">RM-{{ $room->room_number }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center text-slate-400 text-xs font-bold uppercase tracking-widest">
                            {{ $room->roomType->name }}
                        </td>
                        <td class="px-8 py-6 text-center text-slate-400 font-mono text-xs">
                            {{ $room->floor ?? 'Base Level' }}</td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-3 py-1 text-[9px] font-bold uppercase rounded-full italic 
                                @if ($room->status === 'available') bg-emerald-600/20 text-emerald-400 border border-emerald-500/20
                                @elseif($room->status === 'occupied') bg-blue-600/20 text-blue-400 border border-blue-500/20
                                @elseif($room->status === 'maintenance') bg-yellow-600/20 text-yellow-500 border border-yellow-500/20
                                @else bg-red-600/20 text-red-400 border border-red-500/20 @endif">
                                {{ ucfirst($room->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <button wire:click="edit({{ $room->id }})"
                                class="text-xs font-bold text-emerald-500 hover:text-white transition uppercase tracking-widest mr-4">Edit</button>
                            <button wire:click="delete({{ $room->id }})"
                                class="text-xs font-bold text-red-500/50 hover:text-red-500 transition uppercase tracking-widest"
                                onclick="confirm('Permanent Purge?') || event.stopImmediatePropagation()">Purge</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Overhaul -->
    @if ($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 animate-fade-in">
            <div class="absolute inset-0 bg-[#070b14]/90 backdrop-blur-md" wire:click="closeModal"></div>
            <div
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-lg shadow-2xl overflow-hidden animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <div class="p-10 space-y-8">
                        <header class="border-b border-white/5 pb-6">
                            <h3 class="text-2xl font-bold text-white font-display tracking-tight">
                                {{ $selected_id ? 'Refine Deployment' : 'New Deployment' }}</h3>
                        </header>

                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Room
                                    Vector Index (Number)</label>
                                <input type="text" wire:model="room_number"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                                @error('room_number')
                                    <span class="text-red-400 text-[10px] font-bold uppercase">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Architectural
                                    Tier</label>
                                <select wire:model="room_type_id"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition appearance-none">
                                    <option value="">Select Tier...</option>
                                    @foreach ($roomTypes as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}
                                            (₦{{ number_format($type->base_price) }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Level
                                        (Floor)</label>
                                    <input type="text" wire:model="floor"
                                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Initial
                                        Status</label>
                                    <select wire:model="status"
                                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition appearance-none">
                                        <option value="available">Available</option>
                                        <option value="occupied">Occupied</option>
                                        <option value="maintenance">Maintenance</option>
                                        <option value="reserved">Reserved</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-10 py-8 bg-black/20 flex justify-end gap-4">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass text-slate-500 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Cancel</button>
                        <button type="submit"
                            class="px-10 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition emerald-glow">Authorize
                            Deployment</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
