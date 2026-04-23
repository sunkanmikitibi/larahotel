<?php

namespace App\Livewire\Guest;

use App\Models\MenuItem;
use App\Models\LaundryService;
use App\Models\FoodOrder;
use App\Models\LaundryOrder;
use App\Models\Booking;
use Livewire\Component;

class ServiceRequest extends Component
{
    public $activeBooking;
    public $type; // 'food' or 'laundry'
    public $selectedItems = [];
    public $total = 0;
    public $special_instructions = "";

    public function mount($requestType): void
    {
        $this->type = $requestType;
        $this->activeBooking = Booking::where('guest_id', auth()->user()->guest->id ?? null)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->latest()
            ->first();
    }

    public function addItem($itemId, $name, $price)
    {
        $this->selectedItems[] = [
            'id' => $itemId,
            'name' => $name,
            'price' => $price,
            'quantity' => 1
        ];
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = collect($this->selectedItems)->sum(fn($i) => $i['price'] * $i['quantity']);
    }

    public function submit(): mixed
    {
        if (!$this->activeBooking) {
            session()->flash('error', 'No active booking found. Please contact the front desk.');
            return null;
        }

        if ($this->type === 'food') {
            FoodOrder::create([
                'guest_id' => $this->activeBooking->guest_id,
                'room_id' => $this->activeBooking->room_id,
                'items' => $this->selectedItems,
                'total_amount' => $this->total,
                'order_type' => 'room_service',
                'status' => 'pending',
                'special_instructions' => $this->special_instructions
            ]);
        } else {
            LaundryOrder::create([
                'guest_id' => $this->activeBooking->guest_id,
                'room_id' => $this->activeBooking->room_id,
                'items' => $this->selectedItems,
                'total_amount' => $this->total,
                'status' => 'received'
            ]);
        }

        session()->flash('message', 'Request sent to ' . $this->type . ' department!');
        return redirect()->route('dashboard');
    }

    public function render()
    {
        $guestTier = $this->activeBooking?->room?->roomType?->tier_rank ?? 1;

        return view('livewire.guest.service-request', [
            'menuItems' => MenuItem::where('is_available', true)
                ->where('tier_rank', '<=', $guestTier)
                ->get(),
            'laundryServices' => LaundryService::where('is_active', true)
                ->where('tier_rank', '<=', $guestTier)
                ->get()
        ]);
    }
}
