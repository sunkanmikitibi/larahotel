<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Culinary Manifesto</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Gourmet Menu Orchestration</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition shadow-lg shadow-orange-500/10">
            + Inscribe New Dish
        </button>
    </div>

    <!-- Modern Dark Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach ($items as $item)
            <div
                class="group glass border border-white/5 rounded-[2.5rem] overflow-hidden hover:border-orange-500/40 transition duration-500">
                <div class="h-48 bg-[#111827] relative overflow-hidden flex items-center justify-center">
                    <span class="text-5xl opacity-40 group-hover:scale-125 transition duration-1000">🍲</span>
                    <div class="absolute top-6 right-6">
                        <span
                            class="px-3 py-1 text-[8px] font-bold uppercase rounded-full italic border {{ $item->is_available ? 'bg-orange-600/20 text-orange-400 border-orange-500/20' : 'bg-red-600/20 text-red-400 border-red-500/20' }}">
                            {{ $item->is_available ? 'Manifest' : 'Void' }}
                        </span>
                    </div>
                </div>
                <div class="p-8">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h4 class="text-xl font-bold text-white font-display tracking-tight">{{ $item->name }}
                            </h4>
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">{{ str_replace('_', ' ', $item->category) }}</span>
                                <span
                                    class="text-[8px] font-bold px-2 py-0.5 rounded {{ $item->tier_rank == 3 ? 'bg-purple-600/20 text-purple-400 border border-purple-500/20' : ($item->tier_rank == 2 ? 'bg-blue-600/20 text-blue-400 border border-blue-500/20' : 'bg-slate-800 text-slate-500') }}">
                                    {{ $item->tier_rank == 3 ? 'Platinum+' : ($item->tier_rank == 2 ? 'Diamond+' : 'All Tiers') }}
                                </span>
                            </div>
                        </div>
                        <span class="text-lg font-bold text-orange-500">₦{{ number_format($item->price, 0) }}</span>
                    </div>
                    <p class="text-xs text-slate-500 h-10 overflow-hidden italic leading-relaxed mb-6">
                        {{ $item->description }}</p>
                    <div class="flex justify-between items-center pt-4 border-t border-white/5">
                        <button wire:click="edit({{ $item->id }})"
                            class="text-[10px] font-bold text-slate-400 hover:text-white transition uppercase tracking-widest">Refine</button>
                        <button wire:click="delete({{ $item->id }})"
                            class="text-[10px] font-bold text-red-500/40 hover:text-red-500 transition uppercase tracking-widest"
                            onclick="confirm('Purge Dish?') || event.stopImmediatePropagation()">Purge</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Overhaul -->
    @if ($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 animate-fade-in">
            <div class="absolute inset-0 bg-[#070b14]/90 backdrop-blur-md" wire:click="closeModal"></div>
            <div
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-lg p-10 shadow-2xl animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <h3 class="text-2xl font-bold text-white font-display tracking-tight mb-8">Culinary Specification
                    </h3>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-orange-500 uppercase tracking-widest ml-1">Dish
                                Nomenclature</label>
                            <input type="text" wire:model="name"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-orange-500 transition">
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-orange-500 uppercase tracking-widest ml-1">Category
                                    Tier</label>
                                <select wire:model="category"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-orange-500 transition">
                                    <option value="appetizer">Appetizer</option>
                                    <option value="main_course">Main Course</option>
                                    <option value="dessert">Dessert</option>
                                    <option value="beverage">Beverage</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-orange-500 uppercase tracking-widest ml-1">Valuation
                                    (₦)</label>
                                <input type="number" wire:model="price"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-orange-500 transition">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label
                                class="text-[10px] font-bold text-orange-500 uppercase tracking-widest ml-1">Accessibility
                                Protocol (Min Rank)</label>
                            <select wire:model="tier_rank"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-orange-500 transition">
                                <option value="1">Level 1 (All Tiers/Gold+)</option>
                                <option value="2">Level 2 (Diamond + Platinum)</option>
                                <option value="3">Level 3 (Platinum Exclusive)</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label
                                class="text-[10px] font-bold text-orange-500 uppercase tracking-widest ml-1">Composition
                                Description</label>
                            <textarea wire:model="description" rows="2"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-orange-500 transition"></textarea>
                        </div>

                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <input type="checkbox" wire:model="is_available"
                                class="w-5 h-5 rounded-lg bg-black border-white/10 text-orange-600 focus:ring-orange-500">
                            <span
                                class="text-xs font-bold text-slate-500 group-hover:text-white transition uppercase tracking-widest">Mark
                                as Manifest (Available)</span>
                        </label>
                    </div>

                    <div class="mt-10 flex justify-end gap-4 border-t border-white/5 pt-8">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass text-slate-500 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Cancel</button>
                        <button type="submit"
                            class="px-10 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition shadow-lg shadow-orange-500/10">Commit
                            Specifications</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
