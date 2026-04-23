<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Valet Operational Indices</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Laundry & Fabric Care Catalog</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition shadow-lg shadow-blue-500/10">
            + Define Service
        </button>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Service
                        Distinction</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Base Valuation</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Temporal Projection</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Live Status</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($services as $service)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-8 py-6">
                            <div class="font-bold text-white text-base tracking-tight font-display">{{ $service->name }}
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-[9px] text-slate-500 italic truncate w-48">{{ $service->description }}</span>
                                <span
                                    class="text-[8px] font-bold px-2 py-0.5 rounded {{ $service->tier_rank == 3 ? 'bg-purple-600/20 text-purple-400 border border-purple-500/20' : ($service->tier_rank == 2 ? 'bg-blue-600/20 text-blue-400 border border-blue-500/20' : 'bg-slate-800 text-slate-500') }}">
                                    {{ $service->tier_rank == 3 ? 'Platinum+' : ($service->tier_rank == 2 ? 'Diamond+' : 'All Tiers') }}
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="text-sm font-bold text-blue-500">₦{{ number_format($service->price_per_item, 0) }}</span>
                        </td>
                        <td class="px-8 py-6 text-center text-slate-400 font-mono text-xs">
                            {{ $service->estimated_duration }} HRS</td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-3 py-1 text-[9px] font-bold uppercase rounded-full italic border {{ $service->is_active ? 'bg-emerald-600/20 text-emerald-400 border-emerald-500/20' : 'bg-red-600/20 text-red-400 border-red-500/20' }}">
                                {{ $service->is_active ? 'Online' : 'Offline' }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <button wire:click="edit({{ $service->id }})"
                                class="text-[10px] font-bold text-blue-500 hover:text-white transition uppercase tracking-widest underline decoration-blue-500/30">Refine</button>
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
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-lg p-10 shadow-2xl animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <h3 class="text-2xl font-bold text-white font-display tracking-tight mb-8">Valet Service
                        Specification</h3>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-blue-500 uppercase tracking-widest ml-1">Service
                                Archetype</label>
                            <input type="text" wire:model="name"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-blue-500 transition">
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold text-blue-500 uppercase tracking-widest ml-1">Basal
                                    Valuation (₦)</label>
                                <input type="number" wire:model="price_per_item"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-blue-500 transition">
                            </div>
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-blue-500 uppercase tracking-widest ml-1">Accessibility
                                    Protocol (Min Rank)</label>
                                <select wire:model="tier_rank"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-blue-500 transition">
                                    <option value="1">Level 1 (All Tiers/Gold+)</option>
                                    <option value="2">Level 2 (Diamond + Platinum)</option>
                                    <option value="3">Level 3 (Platinum Exclusive)</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-blue-500 uppercase tracking-widest ml-1">Projection
                                (Hours)</label>
                            <input type="number" wire:model="estimated_duration"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-blue-500 transition">
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-blue-500 uppercase tracking-widest ml-1">Brief
                                Description</label>
                            <textarea wire:model="description" rows="3"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-blue-500 transition"></textarea>
                        </div>

                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" wire:model="is_active"
                                class="w-5 h-5 rounded-lg bg-black border-white/10 text-blue-600 focus:ring-blue-500">
                            <span
                                class="text-xs font-bold text-slate-500 group-hover:text-white transition uppercase tracking-widest">Mark
                                as Manifest (Online)</span>
                        </label>
                    </div>

                    <div class="mt-10 flex justify-end gap-4 border-t border-white/5 pt-8">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass text-slate-500 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Cancel</button>
                        <button type="submit"
                            class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition shadow-lg shadow-blue-500/10">Commit
                            Parameters</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
