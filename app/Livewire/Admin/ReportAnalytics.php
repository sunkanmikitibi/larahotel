<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\FoodOrder;
use App\Models\LaundryOrder;
use App\Models\Payment;
use App\Models\Room;
use Livewire\Component;

class ReportAnalytics extends Component
{
    public function render()
    {
        $totalRevenue = Payment::where('status', 'successful')->sum('amount');
        $activeBookings = Booking::where('status', 'checked_in')->count();
        $totalRooms = Room::count();
        $occupancyRate = $totalRooms > 0 ? ($activeBookings / $totalRooms) * 100 : 0;

        $roomRevenue = Booking::where('status', 'confirmed')->orWhere('status', 'checked_in')->sum('total_amount');
        $foodRevenue = FoodOrder::sum('total_amount');
        $laundryRevenue = LaundryOrder::sum('total_amount');

        $monthlyRevenue = Payment::where('status', 'successful')
            ->get()
            ->groupBy(function ($payment) {
                return \Carbon\Carbon::parse($payment->paid_at)->format('Y-m');
            })->map(function ($group, $month) {
                return (object) [
                    'month' => $month,
                    'total' => $group->sum('amount'),
                ];
            })->sortByDesc('month')->take(6);

        return view('livewire.admin.report-analytics', [
            'totalRevenue' => $totalRevenue,
            'occupancyRate' => $occupancyRate,
            'roomRevenue' => $roomRevenue,
            'foodRevenue' => $foodRevenue,
            'laundryRevenue' => $laundryRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'activeBookings' => $activeBookings,
            'pendingFoodOrders' => FoodOrder::where('status', 'pending')->count(),
            'pendingLaundryOrders' => LaundryOrder::where('status', 'received')->count(),
        ]);
    }
}
