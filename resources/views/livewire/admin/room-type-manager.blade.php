<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Room Architectural Classes</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Standard Tier Management System</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition emerald-glow">
            + Define New Tier
        </button>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Tier Archetype
                    </th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Occupancy</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Basal
                        Investment</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Status</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Manifesto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($roomTypes as $type)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-8 py-6">
                            <div class="font-bold text-white text-base">{{ $type->name }}</div>
                            <div class="text-[10px] text-slate-600 italic truncate w-64">{{ $type->description }}</div>
                        </td>
                        <td class="px-8 py-6 text-center text-slate-400 text-sm font-mono">
                            {{ str_pad($type->max_occupancy, 2, '0', STR_PAD_LEFT) }} Adults</td>
                        <td class="px-8 py-6 text-emerald-500 font-bold tracking-widest">
                            ₦{{ number_format($type->base_price, 2) }}</td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-3 py-1 text-[9px] font-bold uppercase rounded-full italic {{ $type->is_active ? 'bg-emerald-600/20 text-emerald-400 border border-emerald-500/20' : 'bg-red-600/20 text-red-400 border border-red-500/20' }}">
                                {{ $type->is_active ? 'Online' : 'Offline' }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <button wire:click="edit({{ $type->id }})"
                                class="text-xs font-bold text-emerald-500 hover:text-white transition uppercase tracking-widest mr-4">Refine</button>
                            <button wire:click="delete({{ $type->id }})"
                                class="text-xs font-bold text-red-500/50 hover:text-red-500 transition uppercase tracking-widest"
                                onclick="confirm('Permanently purge this tier?') || event.stopImmediatePropagation()">Purge</button>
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
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-xl shadow-2xl overflow-hidden animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <div class="p-10 space-y-8">
                        <header class="border-b border-white/5 pb-6">
                            <h3 class="text-2xl font-bold text-white font-display tracking-tight">
                                {{ $selected_id ? 'Refine Tier' : 'Define Tier' }}</h3>
                            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Tier
                                Specification Parameters</p>
                        </header>

                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.2em] ml-1">Tier
                                    Designation</label>
                                <input type="text" wire:model="name"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                                @error('name')
                                    <span class="text-red-400 text-[10px] font-bold uppercase">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.2em] ml-1">Architectural
                                    Brief</label>
                                <textarea wire:model="description" rows="3"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition"></textarea>
                                @error('description')
                                    <span class="text-red-400 text-[10px] font-bold uppercase">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.2em] ml-1">Basal
                                        Investment (₦)</label>
                                    <input type="number" step="0.01" wire:model="base_price"
                                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                                </div>
                                <div class="space-y-2">
                                    <label
                                        class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.2em] ml-1">Capacity
                                        Limit</label>
                                    <input type="number" wire:model="max_occupancy"
                                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                                </div>
                            </div>

                            <div class="space-y-4">
                                <label
                                    class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.2em] ml-1">Architectural
                                    Imagery</label>
                                <div class="flex items-center gap-6">
                                    <div
                                        class="w-24 h-24 rounded-2xl bg-black/40 border border-white/5 overflow-hidden flex items-center justify-center relative">
                                        @if ($image)
                                            <img src="{{ $image->temporaryUrl() }}" class="w-full h-full object-cover">
                                        @elseif($existing_image)
                                            <img src="{{ $existing_image }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-8 h-8 text-slate-700" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        @endif
                                        <div wire:loading wire:target="image"
                                            class="absolute inset-0 bg-black/60 flex items-center justify-center">
                                            <div
                                                class="w-5 h-5 border-2 border-emerald-500 border-t-transparent animate-spin rounded-full">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" wire:model="image" class="hidden" id="room_image">
                                        <label for="room_image"
                                            class="inline-block px-6 py-3 glass hover:bg-white/5 text-xs font-bold uppercase tracking-widest cursor-pointer rounded-xl transition">
                                            {{ $image || $existing_image ? 'Modify Visual' : 'Upload Visual' }}
                                        </label>
                                        <p class="text-[9px] text-slate-500 mt-2 uppercase tracking-tight">JPG, PNG
                                            ARCHIVES &bull; MAX 2.0MB</p>
                                    </div>
                                </div>
                                @error('image')
                                    <span class="text-red-400 text-[10px] font-bold uppercase">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="space-y-4">
                                <label
                                    class="text-[10px] font-bold text-emerald-500 uppercase tracking-[0.2em] ml-1">Tier
                                    Features Manifesto</label>
                                <div class="flex gap-2">
                                    <input type="text" wire:model="newAmenities"
                                        wire:keydown.enter.prevent="addAmenity" placeholder="Inscribe feature..."
                                        class="flex-1 bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition text-sm">
                                    <button type="button" wire:click="addAmenity"
                                        class="bg-emerald-600 px-6 rounded-2xl text-white font-bold">+</button>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($amenities as $index => $amenity)
                                        <span
                                            class="inline-flex items-center px-4 py-2 rounded-xl glass text-[10px] font-bold uppercase text-emerald-400 border border-emerald-500/20">
                                            {{ $amenity }}
                                            <button type="button" wire:click="removeAmenity({{ $index }})"
                                                class="ml-2 text-red-500 hover:text-white transition">&times;</button>
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-10 py-8 bg-black/20 flex justify-end gap-4">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass hover:bg-white/5 text-slate-500 hover:text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Cancel
                            Action</button>
                        <button type="submit"
                            class="px-10 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition emerald-glow">Commit
                            Specifications</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
