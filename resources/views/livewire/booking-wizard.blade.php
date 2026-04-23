<div class="max-w-4xl mx-auto py-12 px-6">
    <!-- Modern Sophisticated Stepper -->
    <div class="mb-16">
        <div class="flex items-center justify-between relative px-2">
            <div class="absolute top-5 left-0 w-full h-[2px] bg-white/5 -z-10"></div>
            <div class="absolute top-5 left-0 h-[2px] bg-emerald-500 transition-all duration-700 -z-10"
                style="width: {{ ($step - 1) * 50 }}%"></div>

            @foreach (['Select', 'Details', 'Confirm'] as $i => $label)
                <div class="flex flex-col items-center group">
                    <div
                        class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold transition-all duration-500 {{ $step > $i + 1 ? 'bg-emerald-500 text-white' : ($step == $i + 1 ? 'bg-emerald-600 text-white scale-110 shadow-lg shadow-emerald-500/20' : 'bg-[#1e293b] text-slate-500') }}">
                        @if ($step > $i + 1)
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            {{ $i + 1 }}
                        @endif
                    </div>
                    <span
                        class="text-[10px] mt-3 font-bold uppercase tracking-[0.2em] {{ $step >= $i + 1 ? 'text-emerald-400' : 'text-slate-600' }}">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Step 1: Selection Overhaul -->
    @if ($step === 1)
        <div class="glass border border-white/10 rounded-[2.5rem] p-10 shadow-2xl space-y-10">
            <div class="flex justify-between items-end border-b border-white/5 pb-8">
                <div>
                    <h2 class="text-4xl font-bold text-white font-display mb-2">Plan Your Stay</h2>
                    <p class="text-slate-500 text-sm">Select dates and choose from our curated suites.</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Check
                        In</label>
                    <input type="date" wire:model="checkIn"
                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest ml-1">Check
                        Out</label>
                    <input type="date" wire:model="checkOut"
                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                </div>
            </div>

            <button wire:click="findRooms"
                class="w-full py-5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl transition tracking-widest uppercase text-sm group">
                Search Availability
                <span class="inline-block transform group-hover:translate-x-2 transition ml-2">&rarr;</span>
            </button>

            @if (count($availableRooms) > 0)
                <div class="space-y-4 pt-4">
                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-[.3em] mb-6">Available Options</h4>
                    <div class="grid gap-4">
                        @foreach ($availableRooms as $room)
                            <button wire:click="selectRoom({{ $room->id }})"
                                class="w-full text-left glass border border-white/5 rounded-[2rem] hover:border-emerald-500/50 hover:bg-emerald-500/5 transition group flex overflow-hidden">
                                <div class="w-32 h-32 flex-shrink-0 bg-slate-900 overflow-hidden">
                                    <img src="{{ $room->roomType->image_url }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-1000">
                                </div>
                                <div class="p-6 flex-1 flex justify-between items-center">
                                    <div>
                                        <h5
                                            class="text-lg font-bold text-white group-hover:text-emerald-400 transition">
                                            {{ $room->roomType->name }}</h5>
                                        <p
                                            class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-1 italic">
                                            Suite {{ $room->room_number }} &bull; Floor {{ $room->floor }}</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xl font-bold text-white">
                                            ₦{{ number_format($room->roomType->base_price) }}</div>
                                        <span
                                            class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Reserve
                                            &rarr;</span>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Step 2: Guest Details (Midnight Style) -->
    @if ($step === 2)
        <div class="glass border border-white/10 rounded-[2.5rem] p-10 shadow-2xl animate-fade-in">
            <h2 class="text-3xl font-bold text-white font-display mb-8">Guest Particulars</h2>
            <div class="grid md:grid-cols-2 gap-8 mb-10">
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-1">First
                        Name</label>
                    <input type="text" wire:model="first_name"
                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-1">Last Name</label>
                    <input type="text" wire:model="last_name"
                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-1">Email
                        Terminal</label>
                    <input type="email" wire:model="email"
                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-1">Contact
                        Dial</label>
                    <input type="text" wire:model="phone"
                        class="w-full bg-[#111827] border-white/10 rounded-2xl text-white px-6 py-4 focus:ring-2 focus:ring-emerald-500 transition">
                </div>
            </div>
            <div class="flex gap-4">
                <button wire:click="$set('step', 1)"
                    class="flex-1 py-5 glass hover:bg-white/5 text-white font-bold rounded-2xl transition text-xs uppercase tracking-widest italic">Previous</button>
                <button wire:click="submitGuestDetails"
                    class="flex-[2] py-5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl transition shadow-lg shadow-emerald-500/10 text-xs uppercase tracking-widest">Verify
                    & Continue</button>
            </div>
        </div>
    @endif

    <!-- Step 3: Confirmation Overhaul -->
    @if ($step === 3)
        <div class="glass border border-white/10 rounded-[2.5rem] p-10 shadow-2xl animate-fade-in">
            <h2 class="text-3xl font-bold text-white font-display mb-8">Secure Confirmation</h2>

            <div class="bg-black/40 rounded-[2rem] p-8 mb-10 border border-white/5">
                <div class="flex flex-col md:flex-row justify-between md:items-center gap-6 mb-8">
                    <div>
                        <span class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest">Total
                            Investment</span>
                        <div class="text-4xl font-bold text-white font-display mt-1">₦{{ number_format($totalAmount) }}
                        </div>
                        <p class="text-[10px] text-slate-500 uppercase font-bold mt-2">{{ $nights }} Nocturnal
                            Cycles &bull; Suite {{ $selectedRoom->room_number }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <h5 class="text-sm font-bold text-white">{{ $selectedRoom->roomType->name }}</h5>
                            <p class="text-[10px] text-slate-500 uppercase font-bold tracking-tight">Access Rank:
                                {{ $selectedRoom->roomType->tier_rank }}</p>
                        </div>
                        <div class="w-16 h-16 rounded-2xl overflow-hidden glass border border-white/10">
                            <img src="{{ $selectedRoom->roomType->image_url }}" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>

                <div class="space-y-4 pt-6 border-t border-white/5">
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500 uppercase font-bold tracking-widest">Selected Method</span>
                        <span
                            class="text-emerald-400 font-bold uppercase tracking-widest">{{ $paymentMethod === 'card' ? 'Secure Terminal' : 'Direct Bank Transfer' }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4 mb-10">
                <label
                    class="flex items-center p-5 glass border border-white/5 rounded-2xl cursor-pointer group hover:border-emerald-500/30 transition {{ $paymentMethod === 'card' ? 'border-emerald-500/40 bg-emerald-500/5' : '' }}">
                    <input type="radio" wire:model="paymentMethod" value="card"
                        class="w-5 h-5 text-emerald-600 bg-transparent border-slate-600">
                    <div class="ml-4">
                        <span class="block text-sm font-bold text-white">Credit / Debit Card</span>
                        <span class="block text-[10px] text-slate-500 uppercase tracking-widest">Secure Paystack
                            Terminal</span>
                    </div>
                </label>
                <label
                    class="flex items-center p-5 glass border border-white/5 rounded-2xl cursor-pointer group hover:border-emerald-500/30 transition {{ $paymentMethod === 'bank_transfer' ? 'border-emerald-500/40 bg-emerald-500/5' : '' }}">
                    <input type="radio" wire:model="paymentMethod" value="bank_transfer"
                        class="w-5 h-5 text-emerald-600 bg-transparent border-slate-600">
                    <div class="ml-4">
                        <span class="block text-sm font-bold text-white">Direct Bank Transfer</span>
                        <span class="block text-[10px] text-slate-500 uppercase tracking-widest">Manual Confirmation
                            required</span>
                    </div>
                </label>
            </div>

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 rounded-2xl space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-400 text-sm font-medium">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="flex gap-4">
                <button wire:click="$set('step', 2)"
                    class="flex-1 py-5 glass hover:bg-white/5 text-white font-bold rounded-2xl transition text-xs uppercase tracking-widest italic">
                    &larr; Back
                </button>

                <button wire:click="completeBooking" wire:loading.attr="disabled" wire:target="completeBooking"
                    class="flex-[3] py-6 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 disabled:cursor-wait text-white font-bold rounded-[2rem] text-sm transition shadow-xl shadow-emerald-500/20 tracking-[0.2em] uppercase">
                    <span wire:loading.remove wire:target="completeBooking">Authorize &amp; Confirm Booking</span>
                    <span wire:loading wire:target="completeBooking" class="flex items-center justify-center gap-3">
                        <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        Processing...
                    </span>
                </button>
            </div>
        </div>
    @endif
</div>

<script src="https://js.paystack.co/v1/inline.js"></script>

@script
<script>
    $wire.on('processPaystack', (data) => {
        let options = data[0];
        let handler = PaystackPop.setup({
            key: options.key,
            email: options.email,
            amount: options.amount,
            ref: options.ref,
            currency: 'NGN',
            callback: function(response) {
                $wire.verifyAndCompleteBooking(response.reference);
            },
            onClose: function() {
                // User closed the payment window
            }
        });
        handler.openIframe();
    });
</script>
@endscript
