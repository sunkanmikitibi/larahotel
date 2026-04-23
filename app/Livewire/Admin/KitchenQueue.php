<?php

namespace App\Livewire\Admin;

use App\Models\FoodOrder;
use Livewire\Component;

class KitchenQueue extends Component
{
    public function render()
    {
        $orders = FoodOrder::with(['guest', 'room'])
            ->whereIn('status', ['pending', 'preparing'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('livewire.admin.kitchen-queue', [
            'orders' => $orders
        ]);
    }

    public function updateStatus($id, $status)
    {
        FoodOrder::find($id)->update(['status' => $status]);
    }
}
