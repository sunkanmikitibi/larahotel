<div class="glass border border-white/10 rounded-[3rem] p-12 shadow-2xl animate-fade-in-up">
    <div class="flex justify-between items-center mb-10 pb-6 border-b border-white/5">
        <div>
            <h3 class="text-4xl font-bold text-white font-display mb-1 capitalize tracking-tight">{{ $type }}
                Requests</h3>
            <p class="text-slate-500 text-xs uppercase tracking-widest font-bold">Suite Information System &bull; Room
                {{ $activeBooking->room->room_number ?? 'N/A' }}</p>
        </div>
        <div
            class="w-16 h-16 bg-emerald-600/10 rounded-[1.5rem] flex items-center justify-center border border-emerald-500/20 text-emerald-500">
            @if ($type === 'food')
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            @else
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M5 13l4 4L19 7" />
                </svg>
            @endif
        </div>
    </div>

    @if (!$activeBooking)
        <div class="p-12 glass border border-dashed border-amber-500/30 rounded-[2rem] text-center space-y-4">
            <svg class="w-12 h-12 text-amber-500/60 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <p class="text-amber-400 font-bold uppercase tracking-widest text-xs">No Active Booking Found</p>
            <p class="text-slate-500 text-sm font-medium max-w-sm mx-auto">
                Services are available once you have a confirmed or active reservation.
                Please <a href="{{ route('book') }}" class="text-emerald-400 hover:underline">book a room</a>
                or contact the front desk if you believe this is an error.
            </p>
            <a href="{{ route('dashboard') }}"
                class="inline-block mt-4 px-8 py-3 glass border border-white/10 hover:border-emerald-500/30 text-white text-xs font-bold uppercase tracking-widest rounded-2xl transition">
                &larr; Back to My Portal
            </a>
        </div>
    @else
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Catalog Overhaul -->
            <div class="space-y-6">
                <h4 class="text-[10px] font-bold text-slate-600 uppercase tracking-[0.4em] ml-2">Premium Selection</h4>
                <div class="grid gap-4 max-h-[500px] overflow-y-auto pr-4 scroll-slim">
                    @if ($type === 'food')
                        @foreach ($menuItems as $item)
                            <button
                                wire:click="addItem({{ $item->id }}, '{{ $item->name }}', {{ $item->price }})"
                                class="group w-full flex justify-between items-center p-6 glass border border-white/5 rounded-[2rem] hover:border-emerald-500/40 hover:bg-emerald-500/5 transition">
                                <div class="text-left">
                                    <span
                                        class="block text-sm dark:text-white font-bold group-hover:text-emerald-400 transition">{{ $item->name }}</span>
                                    <span
                                        class="text-[9px] text-slate-500 italic">{{ strTruncate($item->description, 50) }}</span>
                                </div>
                                <span
                                    class="text-sm font-bold text-emerald-500 bg-emerald-500/10 px-4 py-1.5 rounded-full border border-emerald-500/20">₦{{ number_format($item->price, 0) }}</span>
                            </button>
                        @endforeach
                    @else
                        @foreach ($laundryServices as $service)
                            <button
                                wire:click="addItem({{ $service->id }}, '{{ $service->name }}', {{ $service->price_per_item }})"
                                class="group w-full flex justify-between items-center p-6 glass border border-white/5 rounded-[2rem] hover:border-emerald-500/40 hover:bg-emerald-500/5 transition">
                                <div class="text-left">
                                    <span
                                        class="block text-sm dark:text-white font-bold group-hover:text-emerald-400 transition">{{ $service->name }}</span>
                                </div>
                                <span
                                    class="text-sm font-bold text-emerald-500 bg-emerald-500/10 px-4 py-1.5 rounded-full border border-emerald-500/20">₦{{ number_format($service->price_per_item, 0) }}</span>
                            </button>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Modern Summary Overhaul -->
            <div class="space-y-6">
                <h4 class="text-[10px] font-bold text-slate-600 uppercase tracking-[0.4em] ml-2">Request Manifesto</h4>
                <div class="bg-black/40 rounded-[2.5rem] p-10 border border-white/5 shadow-inner">
                    <div class="space-y-4 mb-8 min-h-[150px]">
                        @forelse($selectedItems as $item)
                            <div class="flex justify-between items-center group animate-fade-in text-xs">
                                <span
                                    class="text-slate-400 font-medium group-hover:text-white transition">{{ $item['name'] }}</span>
                                <span
                                    class="font-bold text-white tracking-widest">₦{{ number_format($item['price']) }}</span>
                            </div>
                        @empty
                            <div class="py-12 text-center">
                                <p class="text-[10px] text-slate-600 uppercase font-bold tracking-[0.2em] italic">
                                    Manifesto Empty.</p>
                            </div>
                        @endforelse
                    </div>

                    @if ($type === 'food')
                        <div class="mb-6">
                            <label
                                class="text-[10px] font-bold text-orange-500 uppercase tracking-widest mb-2 block">Special
                                Culinary Directives</label>
                            <textarea wire:model="special_instructions"
                                class="w-full bg-black/20 border border-white/5 rounded-2xl text-xs text-white p-4 focus:ring-1 focus:ring-orange-500 transition h-20"
                                placeholder="e.g. Allergies, spiciness level, extra cutlery..."></textarea>
                        </div>
                    @endif

                    <div class="border-t border-white/10 pt-8 mt-4">
                        <div class="flex justify-between items-end mb-10">
                            <div>
                                <span
                                    class="text-[9px] font-bold text-emerald-500 uppercase tracking-widest block">Investment
                                    Total</span>
                                <span
                                    class="text-4xl font-bold text-white font-display">₦{{ number_format($total) }}</span>
                            </div>
                        </div>

                        <button wire:click="submit"
                            class="w-full py-5 rounded-2xl font-bold text-xs uppercase tracking-[0.3em] transition-all duration-500 {{ $total > 0 ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-xl shadow-emerald-500/10' : 'bg-slate-800 text-slate-600 cursor-not-allowed' }}">
                            Commit {{ $type }} Request
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@php
    function strTruncate($string, $limit)
    {
        return strlen($string) > $limit ? substr($string, 0, $limit) . '...' : $string;
    }
@endphp
