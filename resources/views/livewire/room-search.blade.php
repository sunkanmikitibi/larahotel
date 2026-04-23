<div class="space-y-12">
    <!-- Sophisticated Search Form -->
    <div class="glass border border-white/10 rounded-[2rem] p-10 shadow-2xl">
        <form wire:submit="searchRooms" class="space-y-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Check-in -->
                <div class="space-y-2">
                    <label
                        class="block text-xs font-bold uppercase tracking-widest text-emerald-500/80 ml-1">Arrival</label>
                    <div class="relative">
                        <input type="date" wire:model="checkIn"
                            class="w-full bg-[#1e293b]/50 border-white/10 rounded-2xl text-white px-5 py-4 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        <svg class="absolute right-4 top-4 w-5 h-5 text-slate-500 pointer-events-none" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    @error('checkIn')
                        <span class="text-red-400 text-[10px] font-bold uppercase">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Check-out -->
                <div class="space-y-2">
                    <label
                        class="block text-xs font-bold uppercase tracking-widest text-emerald-500/80 ml-1">Departure</label>
                    <div class="relative">
                        <input type="date" wire:model="checkOut"
                            class="w-full bg-[#1e293b]/50 border-white/10 rounded-2xl text-white px-5 py-4 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        <svg class="absolute right-4 top-4 w-5 h-5 text-slate-500 pointer-events-none" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    @error('checkOut')
                        <span class="text-red-400 text-[10px] font-bold uppercase">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Occupancy -->
                <div class="space-y-2">
                    <label
                        class="block text-xs font-bold uppercase tracking-widest text-emerald-500/80 ml-1">Guests</label>
                    <div class="relative">
                        <select wire:model="guests"
                            class="w-full bg-[#1e293b]/50 border-white/10 rounded-2xl text-white px-5 py-4 focus:ring-2 focus:ring-emerald-500 transition appearance-none">
                            <option value="1">01 Adult</option>
                            <option value="2">02 Adults</option>
                            <option value="3">03 Adults</option>
                            <option value="4">Family Suite (4+)</option>
                        </select>
                        <svg class="absolute right-4 top-4 w-5 h-5 text-slate-500 pointer-events-none" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- Preference -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-widest text-emerald-500/80 ml-1">Room
                        Class</label>
                    <div class="relative">
                        <select wire:model="selectedRoomType"
                            class="w-full bg-[#1e293b]/50 border-white/10 rounded-2xl text-white px-5 py-4 focus:ring-2 focus:ring-emerald-500 transition appearance-none">
                            <option value="">Any Premium Class</option>
                            @foreach ($roomTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-4 top-4 w-5 h-5 text-slate-500 pointer-events-none" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center">
                <button type="submit"
                    class="w-full md:w-auto px-16 py-5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl transition emerald-glow tracking-widest uppercase text-sm">
                    Search Availability
                </button>
            </div>
        </form>
    </div>

    <!-- Architectural Results Gallery -->
    @if ($showResults)
        <div class="space-y-10">
            <h3 class="text-3xl font-bold text-white font-display flex items-center gap-4">
                Available Accommodations
                <span
                    class="text-xs font-bold px-3 py-1 bg-white/5 rounded-full text-emerald-400">{{ count($availableRooms) }}
                    Result(s)</span>
            </h3>

            @if (count($availableRooms) > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                    @foreach ($availableRooms as $room)
                        <div
                            class="group glass rounded-[2.5rem] overflow-hidden hover:border-emerald-500/40 transition duration-500">
                            <!-- Room Image Proxy -->
                            <div class="h-64 relative overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] to-transparent z-10"></div>
                                <img src="{{ $room->roomType->image_url }}"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition duration-1000">

                                <div class="absolute bottom-6 left-6 z-20">
                                    <span
                                        class="px-3 py-1 bg-emerald-600 rounded-full text-[10px] font-bold text-white uppercase tracking-widest italic">₦{{ number_format($room->roomType->base_price, 0) }}
                                        / Night</span>
                                </div>
                            </div>

                            <div class="p-8">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h4 class="text-2xl font-bold dark:text-white font-display">
                                            {{ $room->roomType->name }}</h4>
                                        <p class="text-[10px] text-emerald-500 font-bold uppercase tracking-[0.2em]">
                                            Room {{ $room->room_number }}</p>
                                    </div>
                                </div>

                                <p class="text-slate-400 text-sm leading-relaxed mb-6 h-12 overflow-hidden italic">
                                    {{ $room->roomType->description }}
                                </p>

                                <div class="flex flex-wrap gap-2 mb-8">
                                    @php $amenities = is_array($room->roomType->amenities) ? $room->roomType->amenities : json_decode($room->roomType->amenities ?? '[]', true); @endphp
                                    @foreach (array_slice($amenities, 0, 3) as $am)
                                        <span
                                            class="text-[9px] font-bold uppercase tracking-widest px-3 py-1.5 bg-white/5 text-slate-400 rounded-lg border border-white/5">{{ $am }}</span>
                                    @endforeach
                                    @if (count($amenities) > 3)
                                        <span
                                            class="text-[9px] font-bold text-emerald-500 py-1.5">+{{ count($amenities) - 3 }}
                                            More</span>
                                    @endif
                                </div>

                                <a href="{{ route('book', ['room' => $room->id]) }}"
                                    class="block w-full text-center py-4 bg-white hover:bg-emerald-600 hover:text-white text-slate-900 font-bold rounded-2xl transition duration-300 tracking-widest text-xs uppercase">
                                    Reserve Suite
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-20 text-center glass rounded-[3rem] border-dashed border-white/10">
                    <svg class="w-16 h-16 text-slate-600 mx-auto mb-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.691.34a2 2 0 01-1.788 0l-.691-.34a6 6 0 00-3.86-.517l-2.387.477.126.126a2 2 0 001.022.547l2.146.429a2 2 0 001.442-.236l.691-.34a2 2 0 011.788 0l.691.34a2 2 0 001.442.236l2.146-.429z" />
                    </svg>
                    <p class="text-slate-400 font-medium">No available suites match your requirements for these dates.
                    </p>
                </div>
            @endif
        </div>
    @endif
</div>
