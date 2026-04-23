<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\Room;
use App\Services\UserService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Component;

class BookingWizard extends Component
{
    public $step = 1;

    // Step 1: Search & Selection
    public $checkIn;

    public $checkOut;

    public $guests = 1;

    public $selectedRoomId;

    public $availableRooms = [];

    // Step 2: Guest Details
    public $first_name;

    public $last_name;

    public $email;

    public $phone;

    // Step 3: Payment
    public $paymentMethod = 'card';

    public $totalAmount = 0;

    public $selectedRoom = null;

    public $nights = 1;

    protected UserService $userService;

    public function boot(UserService $userService): void
    {
        $this->userService = $userService;
    }

    public function mount()
    {
        $this->checkIn = Carbon::tomorrow()->format('Y-m-d');
        $this->checkOut = Carbon::tomorrow()->addDay()->format('Y-m-d');
    }

    public function findRooms()
    {
        $this->validate([
            'checkIn' => 'required|date|after_or_equal:today',
            'checkOut' => 'required|date|after:checkIn',
        ]);

        $this->availableRooms = Room::with('roomType')
            ->where('status', 'available')
            ->get()
            ->filter(fn ($r) => $r->isAvailableFor($this->checkIn, $this->checkOut));
    }

    public function selectRoom($id)
    {
        $this->selectedRoomId = $id;
        $this->selectedRoom = Room::with('roomType')->findOrFail($id);
        $this->step = 2;
    }

    public function submitGuestDetails()
    {
        $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ]);

        $this->nights = Carbon::parse($this->checkIn)->diffInDays(Carbon::parse($this->checkOut));
        if ($this->nights < 1) {
            $this->nights = 1;
        }

        $this->totalAmount = $this->selectedRoom->roomType->base_price * $this->nights;

        $this->step = 3;
    }

    public function completeBooking()
    {
        // Validate all input data
        $this->validate([
            'checkIn' => 'required|date|after_or_equal:today',
            'checkOut' => 'required|date|after:checkIn',
            'guests' => 'required|integer|min:1|max:10',
            'selectedRoomId' => 'required|exists:rooms,id',
            'first_name' => 'required|string|min:2|max:50',
            'last_name' => 'required|string|min:2|max:50',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|min:10|max:20|regex:/^[+]?[0-9\s\-\(\)]+$/',
            'paymentMethod' => 'required|in:card,cash,bank_transfer',
        ]);

        $room = Room::with('roomType')->findOrFail($this->selectedRoomId);

        // Double check room availability
        if (! $room->isAvailableFor($this->checkIn, $this->checkOut)) {
            $this->addError('selectedRoomId', 'This room is no longer available for the selected dates.');

            return;
        }

        $nights = Carbon::parse($this->checkIn)->diffInDays(Carbon::parse($this->checkOut));
        $total = $room->roomType->base_price * $nights;

        if ($this->paymentMethod === 'card') {
            $reference = 'PAY-'.Str::upper(Str::random(12));
            $this->dispatch('processPaystack', [
                'key' => env('PAYSTACK_PUBLIC_KEY'),
                'email' => $this->email,
                'amount' => $total * 100, // Paystack requires amount in kobo
                'ref' => $reference,
            ]);

            return;
        }

        // For bank transfer, proceed immediately
        $this->processFinalBooking('bank_transfer', 'BNK-'.Str::upper(Str::random(10)), $room, $total);
    }

    #[Livewire\Attributes\On('paymentSuccessful')]
    public function verifyAndCompleteBooking($reference)
    {
        try {
            $response = \Illuminate\Support\Facades\Http::withToken(env('PAYSTACK_SECRET_KEY'))
                ->get("https://api.paystack.co/transaction/verify/{$reference}");

            if ($response->successful() && $response->json('data.status') === 'success') {
                $room = Room::with('roomType')->findOrFail($this->selectedRoomId);
                $nights = Carbon::parse($this->checkIn)->diffInDays(Carbon::parse($this->checkOut));
                $total = $room->roomType->base_price * $nights;

                $this->processFinalBooking('card', $reference, $room, $total);
            } else {
                $this->addError('booking', 'Payment verification failed. Please try again.');
            }
        } catch (\Exception $e) {
            Log::error('Paystack verification failed: '.$e->getMessage());
            $this->addError('booking', 'An error occurred while verifying payment.');
        }
    }

    #[Livewire\Attributes\On('paymentCancelled')]
    public function handlePaymentCancelled()
    {
        $this->addError('booking', 'Payment window was closed. You can try again when ready.');
    }

    private function processFinalBooking($method, $reference, $room, $total)
    {
        try {
            // 1. Create User account for the guest if it doesn't exist
            $existingUser = \App\Models\User::where('email', $this->email)->first();
            $plainPassword = null;

            if (! $existingUser) {
                ['user' => $user, 'password' => $plainPassword] = $this->userService->createGuestUser([
                    'name' => $this->first_name.' '.$this->last_name,
                    'email' => $this->email,
                ]);
            } else {
                $user = $existingUser;
            }

            // 2. Create Guest profile if not exists (linked to User)
            $guest = Guest::updateOrCreate(
                ['email' => $this->email],
                [
                    'user_id' => $user->id,
                    'first_name' => $this->first_name,
                    'last_name' => $this->last_name,
                    'phone' => $this->phone,
                ]
            );

            // 3. Create Booking
            $booking = Booking::create([
                'guest_id' => $guest->id,
                'room_id' => $room->id,
                'check_in' => $this->checkIn,
                'check_out' => $this->checkOut,
                'adults' => $this->guests,
                'total_amount' => $total,
                'status' => 'confirmed',
            ]);

            // 4. Create Payment record
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $total,
                'payment_method' => $method,
                'transaction_reference' => $reference,
                'status' => 'successful',
                'paid_at' => now(),
            ]);

            // 5. Send booking confirmation email with login credentials (new accounts only)
            if ($plainPassword !== null) {
                $this->userService->sendWelcomeEmail($user, $plainPassword, $booking);
            }

            // 6. Auto-login the guest so they can access the Concierge Hub immediately
            \Illuminate\Support\Facades\Auth::login($user);

            session()->flash('message', 'Booking confirmed! Your login details and booking summary have been sent to '.$user->email.'.');
            $this->redirectRoute('dashboard');

        } catch (\Exception $e) {
            Log::error('Booking creation failed: '.$e->getMessage());
            $this->addError('booking', 'An error occurred while processing your booking. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.booking-wizard');
    }
}
