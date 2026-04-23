<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Payment;
use Livewire\Component;
use Illuminate\Support\Carbon;

class AdminDashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'checked_in' => Booking::where('status', 'checked_in')->count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'total_guests' => Guest::count(),
            'today_revenue' => Payment::whereDate('paid_at', Carbon::today())
                ->where('status', 'successful')
                ->sum('amount'),
            'month_revenue' => Payment::whereMonth('paid_at', Carbon::now()->month)
                ->where('status', 'successful')
                ->sum('amount'),
        ];

        $recent_bookings = Booking::with(['guest', 'room.roomType'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $upcoming_checkins = Booking::with(['guest', 'room'])
            ->where('check_in', '>=', Carbon::today())
            ->where('check_in', '<=', Carbon::today()->addDays(7))
            ->where('status', 'confirmed')
            ->orderBy('check_in')
            ->get();

        return view('livewire.admin.admin-dashboard', [
            'stats' => $stats,
            'recent_bookings' => $recent_bookings,
            'upcoming_checkins' => $upcoming_checkins,
        ]);
    }
}
