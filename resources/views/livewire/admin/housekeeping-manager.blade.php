<div class="space-y-10 animate-fade-in">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white font-display mb-1">Domestic Protocols</h2>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Housekeeping & Maintenance
                Orchestration</p>
        </div>
        <button wire:click="create()"
            class="px-8 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-2xl text-[10px] uppercase tracking-widest transition shadow-lg shadow-purple-500/10">
            + New Protocol
        </button>
    </div>

    <!-- Modern Dark Table -->
    <div class="glass border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-black/20 border-b border-white/5">
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Target Index
                        (Room)</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Protocol Type
                    </th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Urgency Index</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-center">
                        Execution Status</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Assigned Operative</th>
                    <th class="px-8 py-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] text-right">
                        Control</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($tasks as $task)
                    <tr class="hover:bg-white/[0.02] transition">
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-8 h-8 rounded-lg bg-purple-600/10 flex items-center justify-center text-purple-500 font-bold border border-purple-500/20">
                                    {{ substr($task->room->room_number, 0, 1) }}
                                </div>
                                <span
                                    class="font-bold text-white tracking-widest">RM-{{ $task->room->room_number }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span
                                class="text-[10px] font-bold text-slate-300 uppercase tracking-widest italic">{{ str_replace('_', ' ', $task->task_type) }}</span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-2 py-0.5 text-[8px] font-bold uppercase rounded border 
                                @if ($task->priority === 'urgent') border-red-500 text-red-500 bg-red-500/10
                                @elseif($task->priority === 'high') border-orange-500 text-orange-500 bg-orange-500/10
                                @else border-blue-500 text-blue-500 bg-blue-500/10 @endif">
                                {{ $task->priority }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span
                                class="px-3 py-1 text-[9px] font-bold uppercase rounded-full italic 
                                @if ($task->status === 'completed') bg-emerald-600/20 text-emerald-400 border border-emerald-500/20
                                @elseif($task->status === 'in_progress') bg-blue-600/20 text-blue-400 border border-blue-500/20
                                @else bg-slate-800 text-slate-500 @endif">
                                {{ $task->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <span
                                class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">{{ $task->assignedTo->name ?? 'UNASSIGNED' }}</span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3 text-[10px] font-bold uppercase tracking-widest">
                                @if ($task->status === 'pending')
                                    <button wire:click="updateStatus({{ $task->id }}, 'in_progress')"
                                        class="text-purple-500 hover:text-white transition underline decoration-purple-500/30">Initiate</button>
                                @elseif($task->status === 'in_progress')
                                    <button wire:click="updateStatus({{ $task->id }}, 'completed')"
                                        class="text-emerald-500 hover:text-white transition underline decoration-emerald-500/30">Verify</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-8 py-6 bg-black/10">
            {{ $tasks->links() }}
        </div>
    </div>

    <!-- Modal Overhaul -->
    @if ($isOpen)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-6 animate-fade-in">
            <div class="absolute inset-0 bg-[#070b14]/90 backdrop-blur-md" wire:click="closeModal"></div>
            <div
                class="relative glass border border-white/10 rounded-[3rem] w-full max-w-lg p-10 shadow-2xl animate-fade-in-up">
                <form wire:submit.prevent="store">
                    <h3 class="text-2xl font-bold text-white font-display tracking-tight mb-8">Execute Protocol
                        Assignment</h3>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-purple-500 uppercase tracking-widest ml-1">Target
                                Dimension (Room)</label>
                            <select wire:model="room_id"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-purple-500 transition">
                                <option value="">Select Vector...</option>
                                @foreach ($rooms as $r)
                                    <option value="{{ $r->id }}">RM-{{ $r->room_number }} ({{ $r->status }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-purple-500 uppercase tracking-widest ml-1">Protocol
                                    Tier (Type)</label>
                                <select wire:model="task_type"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-purple-500 transition">
                                    <option value="cleaning">Surface Clean</option>
                                    <option value="deep_cleaning">Total Sterilization</option>
                                    <option value="maintenance">Structural Repair</option>
                                    <option value="inspection">Visual Audit</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label
                                    class="text-[10px] font-bold text-purple-500 uppercase tracking-widest ml-1">Urgency
                                    Index</label>
                                <select wire:model="priority"
                                    class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-purple-500 transition">
                                    <option value="low">Standard</option>
                                    <option value="medium">Elevated</option>
                                    <option value="high">Critical</option>
                                    <option value="urgent">Immediate</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-purple-500 uppercase tracking-widest ml-1">Assigned
                                Operative</label>
                            <select wire:model="assigned_to"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-purple-500 transition">
                                <option value="">Autonomous/Unassigned</option>
                                @foreach ($staff as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label
                                class="text-[10px] font-bold text-purple-500 uppercase tracking-widest ml-1">Operative
                                Memo (Notes)</label>
                            <textarea wire:model="description" rows="2"
                                class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-purple-500 transition"></textarea>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end gap-4 border-t border-white/5 pt-8">
                        <button type="button" wire:click="closeModal"
                            class="px-8 py-3 glass text-slate-500 rounded-2xl text-[10px] font-bold uppercase tracking-widest transition">Cancel</button>
                        <button type="submit"
                            class="px-10 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest transition shadow-lg shadow-purple-500/10">Authorize
                            Execution</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
