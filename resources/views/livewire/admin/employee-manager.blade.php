<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Human Resource Archives</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Global Personnel Command & Control</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-white text-slate-900 font-bold rounded-2xl text-[10px] uppercase tracking-widest transition hover:bg-emerald-600 hover:text-white duration-500">
            + Recruit Operative
        </button>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Personnel
                        Identity / Digital Index</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Protocol Designation (Role)</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Records Management</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($employees as $emp)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-emerald-600/10 flex items-center justify-center text-emerald-500 font-bold border border-emerald-500/20">
                                    {{ substr($emp->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-white text-base tracking-tight">{{ $emp->name }}</div>
                                    <div class="text-[10px] text-slate-500 font-mono italic">{{ $emp->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-4 py-1.5 text-[9px] font-bold uppercase rounded-full bg-white/5 text-emerald-400 border border-white/5 tracking-widest italic">
                                {{ $emp->role->name ?? 'Operative' }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <button wire:click="edit({{ $emp->id }})"
                                class="text-[10px] font-bold text-emerald-500 hover:text-white transition uppercase tracking-widest underline decoration- emerald-500/30">Administer
                                Profile</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-8 py-6 bg-black/10">
            {{ $employees->links() }}
        </div>
    </div>

    <!-- Modal Overhaul -->
    @if ($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 animate-fade-in">
            <div class="absolute inset-0 bg-[#070b14]/90 backdrop-blur-md" wire:click="closeModal"></div>
            <div
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-lg p-10 shadow-2xl animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <h3 class="text-2xl font-bold text-white font-display tracking-tight mb-8">Refine Operative Profile
                    </h3>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Legal
                                Nomenclature (Full Name)</label>
                            <input type="text" wire:model="name"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Digital
                                Index (Email)</label>
                            <input type="email" wire:model="email"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                        </div>

                        <div class="space-y-2">
                            <label
                                class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Operational
                                Designation (Role)</label>
                            <select wire:model="role_id"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition appearance-none uppercase text-[10px] font-bold tracking-widest">
                                <option value="">Choose Protocol...</option>
                                @foreach ($roles as $r)
                                    <option value="{{ $r->id }}">{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2 pt-4 border-t border-white/5">
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-1">Access
                                Pass (Password)</label>
                            <input type="password" wire:model="password"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition"
                                placeholder="{{ $selected_id ? 'Keep Blank for Status Quo' : 'Initial: password123' }}">
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end gap-4 border-t border-white/5 pt-8">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass text-slate-500 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Abort</button>
                        <button type="submit"
                            class="px-10 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Commit
                            Rekord</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
