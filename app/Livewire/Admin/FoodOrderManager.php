<?php

namespace App\Livewire\Admin;

use App\Models\FoodOrder;
use App\Models\Guest;
use App\Models\MenuItem;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class FoodOrderManager extends Component
{
    use WithPagination;

    public $guest_id, $room_id, $order_type = 'restaurant', $status = 'pending', $special_instructions;
    public $selected_items = []; // [{menu_item_id, quantity}]
    public $total_amount = 0;
    public $selected_id;
    public $isOpen = false;

    protected $rules = [
        'guest_id' => 'required',
        'order_type' => 'required',
        'selected_items' => 'required|array|min:1',
    ];

    public function render()
    {
        $orders = FoodOrder::with(['guest', 'room'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.food-order-manager', [
            'orders' => $orders,
            'guests' => Guest::all(),
            'rooms' => Room::all(),
            'menuItems' => MenuItem::where('is_available', true)->get()
        ]);
    }

    public function addItem($itemId)
    {
        $item = MenuItem::find($itemId);
        if ($item) {
            $this->selected_items[] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'quantity' => 1
            ];
            $this->calculateTotal();
        }
    }

    public function removeItem($index)
    {
        unset($this->selected_items[$index]);
        $this->selected_items = array_values($this->selected_items);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total_amount = collect($this->selected_items)->sum(fn($i) => $i['price'] * $i['quantity']);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->guest_id = '';
        $this->room_id = '';
        $this->order_type = 'restaurant';
        $this->selected_items = [];
        $this->total_amount = 0;
        $this->status = 'pending';
        $this->special_instructions = '';
        $this->selected_id = null;
    }

    public function store()
    {
        $this->validate();

        FoodOrder::updateOrCreate(['id' => $this->selected_id], [
            'guest_id' => $this->guest_id,
            'room_id' => $this->room_id ?: null,
            'items' => $this->selected_items,
            'total_amount' => $this->total_amount,
            'order_type' => $this->order_type,
            'status' => $this->status,
            'special_instructions' => $this->special_instructions,
        ]);

        session()->flash('message', 'Order placed successfully.');
        $this->closeModal();
    }

    public function updateStatus($id, $newStatus)
    {
        FoodOrder::find($id)->update(['status' => $newStatus]);
    }
}
