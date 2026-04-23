<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BookingService
{
    /**
     * Create a new booking with proper validation and business logic.
     */
    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            // Verify room availability
            $room = Room::findOrFail($data['room_id']);
            $checkIn = Carbon::parse($data['check_in']);
            $checkOut = Carbon::parse($data['check_out']);

            if (!$room->isAvailableFor($checkIn, $checkOut)) {
                throw new \InvalidArgumentException('Room is not available for the selected dates.');
            }

            // Calculate total amount
            $nights = $checkIn->diffInDays($checkOut);
            $totalAmount = $room->roomType->base_price * $nights;

            // Create booking
            $booking = Booking::create([
                'guest_id' => $data['guest_id'],
                'room_id' => $data['room_id'],
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'adults' => $data['adults'] ?? 1,
                'children' => $data['children'] ?? 0,
                'total_amount' => $totalAmount,
                'status' => 'confirmed',
                'special_requests' => $data['special_requests'] ?? null,
            ]);

            // Update room status if check-in is today
            if ($checkIn->isToday()) {
                $room->update(['status' => 'occupied']);
            }

            return $booking;
        });
    }

    /**
     * Check in a guest.
     */
    public function checkIn(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'checked_in',
                'checked_in_at' => now(),
            ]);

            $booking->room->update(['status' => 'occupied']);

            // Create housekeeping task for checkout
            $this->scheduleCheckoutHousekeeping($booking);
        });
    }

    /**
     * Check out a guest.
     */
    public function checkOut(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'checked_out',
                'checked_out_at' => now(),
            ]);

            $booking->room->update(['status' => 'available']);

            // Create immediate housekeeping task
            $this->createImmediateHousekeepingTask($booking);
        });
    }

    /**
     * Cancel a booking.
     */
    public function cancelBooking(Booking $booking, string $reason = null): void
    {
        DB::transaction(function () use ($booking, $reason) {
            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $reason,
            ]);

            // If room was marked as occupied, revert it
            if ($booking->room->status === 'occupied') {
                $booking->room->update(['status' => 'available']);
            }

            // Process refund if payment was made
            $this->processRefund($booking);
        });
    }

    /**
     * Get available rooms for date range.
     */
    public function getAvailableRooms(Carbon $checkIn, Carbon $checkOut): \Illuminate\Database\Eloquent\Collection
    {
        return Room::with('roomType')
            ->where('status', 'available')
            ->get()
            ->filter(fn($room) => $room->isAvailableFor($checkIn, $checkOut));
    }

    /**
     * Get booking statistics.
     */
    public function getBookingStats(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'total_bookings' => Booking::whereBetween('created_at', [$startDate, $endDate])->count(),
            'confirmed_bookings' => Booking::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'confirmed')->count(),
            'checked_in_bookings' => Booking::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'checked_in')->count(),
            'revenue' => Booking::whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('payments', fn($q) => $q->where('status', 'successful'))
                ->with('payments')
                ->get()
                ->sum(function ($booking) {
                    return $booking->payments->sum('amount');
                }),
        ];
    }

    /**
     * Schedule housekeeping task for checkout.
     */
    private function scheduleCheckoutHousekeeping(Booking $booking): void
    {
        $booking->room->housekeepingTasks()->create([
            'task_type' => 'Checkout Preparation',
            'priority' => 'medium',
            'status' => 'pending',
            'description' => 'Prepare room for guest checkout on ' . $booking->check_out->format('Y-m-d'),
            'due_date' => $booking->check_out,
        ]);
    }

    /**
     * Create immediate housekeeping task.
     */
    private function createImmediateHousekeepingTask(Booking $booking): void
    {
        $booking->room->housekeepingTasks()->create([
            'task_type' => 'Room Cleaning',
            'priority' => 'high',
            'status' => 'pending',
            'description' => 'Post-checkout room cleaning required',
            'due_date' => now()->addHours(2),
        ]);
    }

    /**
     * Process refund for cancelled booking.
     */
    private function processRefund(Booking $booking): void
    {
        $payment = $booking->payments()->where('status', 'successful')->first();
        if ($payment) {
            $payment->update(['status' => 'refunded']);
            
            // Log refund processing
            Log::info('Refund processed for booking', [
                'booking_id' => $booking->id,
                'amount' => $payment->amount,
                'payment_id' => $payment->id,
            ]);
        }
    }
}
