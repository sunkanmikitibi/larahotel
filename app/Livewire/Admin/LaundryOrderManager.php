<?php

namespace App\Livewire\Admin;

use App\Models\LaundryOrder;
use App\Models\Guest;
use App\Models\LaundryService;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

class LaundryOrderManager extends Component
{
    use WithPagination;

    public $guest_id, $room_id, $status = 'received';
    public $selected_items = []; // [{service_id, quantity}]
    public $total_amount = 0;
    public $selected_id;
    public $isOpen = false;

    protected $rules = [
        'guest_id' => 'required',
        'selected_items' => 'required|array|min:1',
    ];

    public function render()
    {
        $orders = LaundryOrder::with(['guest', 'room'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.laundry-order-manager', [
            'orders' => $orders,
            'guests' => Guest::all(),
            'rooms' => Room::all(),
            'services' => LaundryService::where('is_active', true)->get()
        ]);
    }

    public function addItem($serviceId)
    {
        $service = LaundryService::find($serviceId);
        if ($service) {
            $this->selected_items[] = [
                'id' => $service->id,
                'name' => $service->name,
                'price' => $service->price_per_item,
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
        $this->selected_items = [];
        $this->total_amount = 0;
        $this->status = 'received';
        $this->selected_id = null;
    }

    public function store()
    {
        $this->validate();

        LaundryOrder::updateOrCreate(['id' => $this->selected_id], [
            'guest_id' => $this->guest_id,
            'room_id' => $this->room_id ?: null,
            'items' => $this->selected_items,
            'total_amount' => $this->total_amount,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Laundry order placed.');
        $this->closeModal();
    }

    public function updateStatus($id, $newStatus)
    {
        LaundryOrder::find($id)->update(['status' => $newStatus]);
    }
}
