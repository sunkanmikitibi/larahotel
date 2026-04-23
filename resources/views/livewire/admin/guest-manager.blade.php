<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Guest Manifesto</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Global Resident Identification</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition emerald-glow">
            + Admit Resident
        </button>
    </div>

    <!-- Search Tool (Midnight Style) -->
    <div class="relative w-full max-w-sm mb-6">
        <input wire:model.live="search" type="text" placeholder="Scan identification..."
            class="w-full bg-[#1e293b]/50 border-white/5 rounded-2xl text-white px-12 py-4 focus:ring-2 focus:ring-emerald-500 border border-white/5 transition">
        <svg class="absolute left-4 top-4 w-5 h-5 text-slate-500" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Resident
                        Identity</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Communication
                        Vector</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Gov Index (ID)
                    </th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Manifesto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($guests as $guest)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-8 py-6">
                            <div class="font-bold text-white text-base tracking-tight">{{ $guest->full_name }}</div>
                            <div class="text-[9px] text-emerald-500 font-bold uppercase tracking-widest">Resident ID:
                                #{{ $guest->id }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm text-slate-300 font-mono">{{ $guest->email }}</div>
                            <div class="text-[10px] text-slate-500 font-bold">{{ $guest->phone }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-2">
                                <span
                                    class="px-2 py-0.5 border border-white/10 rounded-md text-[9px] font-bold text-slate-400 uppercase tracking-tighter">{{ $guest->id_type ?? 'U-ID' }}</span>
                                <span class="text-xs text-white font-mono">{{ $guest->id_number ?? 'UNSIGNED' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <button wire:click="edit({{ $guest->id }})"
                                class="text-[10px] font-bold text-emerald-500 hover:text-white transition uppercase tracking-widest underline decoration-2 underline-offset-4">Refine
                                Profile</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-8 py-6 bg-black/10">
            {{ $guests->links() }}
        </div>
    </div>

    <!-- Modal Overhaul -->
    @if ($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 animate-fade-in">
            <div class="absolute inset-0 bg-[#070b14]/90 backdrop-blur-md" wire:click="closeModal"></div>
            <div
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-lg p-10 shadow-2xl animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <h3 class="text-2xl font-bold text-white font-display tracking-tight mb-8">Refine Resident Index
                    </h3>

                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Entry
                                Name</label>
                            <input type="text" wire:model="first_name"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Surname
                                Index</label>
                            <input type="text" wire:model="last_name"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Digital
                                Vector (Email)</label>
                            <input type="email" wire:model="email"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Voice
                                Terminal (Phone)</label>
                            <input type="text" wire:model="phone"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6 mt-6 pt-6 border-t border-white/5">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Gov Tier
                                (ID)</label>
                            <select wire:model="id_type"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                                <option value="">Select ID Type</option>
                                <option value="nin">NIN</option>
                                <option value="voters_card">Voters Card</option>
                                <option value="international_passport">Passport</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Index
                                Serial</label>
                            <input type="text" wire:model="id_number"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end gap-4">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass text-slate-500 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Cancel</button>
                        <button type="submit"
                            class="px-10 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition emerald-glow">Update
                            Manifesto</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
