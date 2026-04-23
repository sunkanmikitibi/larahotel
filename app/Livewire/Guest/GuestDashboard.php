<?php

namespace App\Livewire\Guest;

use App\Models\Booking;
use App\Models\FoodOrder;
use App\Models\LaundryOrder;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class GuestDashboard extends Component
{
    public function submitMaintenance($bookingId, $priority = 'medium')
    {
        $booking = Booking::findOrFail($bookingId);
        
        \App\Models\HousekeepingTask::create([
            'room_id' => $booking->room_id,
            'task_type' => 'maintenance',
            'priority' => $priority,
            'status' => 'pending',
            'description' => 'Guest requested maintenance via portal.',
        ]);

        session()->flash('message', 'Maintenance protocol initiated. An operative is being dispatched.');
    }

    public function requestCheckout($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        $booking->update(['status' => 'checked_out']); // Simulation of express checkout

        session()->flash('message', 'Express checkout confirmed. Thank you for your stay.');
        return redirect()->route('dashboard');
    }

    public function render()
    {
        // For this SAAS, we assume the guest is logged in (using the email from booking or registered)
        $guestId = Auth::user()->guest->id ?? null;

        $activeBookings = [];
        $orderHistory = [];

        if ($guestId) {
            $activeBookings = Booking::with(['room.roomType'])
                ->where('guest_id', $guestId)
                ->whereIn('status', ['confirmed', 'checked_in'])
                ->get();

$foodOrders = FoodOrder::with(['guest', 'room'])
                ->where('guest_id', $guestId)
                ->orderBy('created_at', 'desc')
                ->get();
            $laundryOrders = LaundryOrder::with(['guest', 'room'])
                ->where('guest_id', $guestId)
                ->orderBy('created_at', 'desc')
                ->get();
            
            $orderHistory = $foodOrders->concat($laundryOrders)->sortByDesc('created_at');
        }

        return view('livewire.guest.guest-dashboard', [
            'activeBookings' => $activeBookings,
            'orderHistory' => $orderHistory
        ]);
    }
}
