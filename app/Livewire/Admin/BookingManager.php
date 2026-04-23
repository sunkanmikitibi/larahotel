<?php

namespace App\Livewire\Admin;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class BookingManager extends Component
{
    use WithPagination;

    public $search = '';
    public $guest_id, $room_id, $check_in, $check_out, $adults = 1, $children = 0, $special_requests;
    public $total_amount, $status = 'pending';
    public $selected_id;
    public $isOpen = false;

    protected $rules = [
        'guest_id' => 'required|exists:guests,id',
        'room_id' => 'required|exists:rooms,id',
        'check_in' => 'required|date',
        'check_out' => 'required|date|after:check_in',
        'total_amount' => 'required|numeric',
    ];

    public function render()
    {
        $bookings = Booking::with(['guest', 'room.roomType'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.booking-manager', [
            'bookings' => $bookings,
            'guests' => Guest::all(),
            'rooms' => Room::with('roomType')->where('status', 'available')->get()
        ]);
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
        $this->check_in = Carbon::today()->format('Y-m-d');
        $this->check_out = Carbon::tomorrow()->format('Y-m-d');
        $this->adults = 1;
        $this->children = 0;
        $this->total_amount = 0;
        $this->status = 'pending';
        $this->special_requests = '';
        $this->selected_id = null;
    }

    public function store()
    {
        $this->validate();

        $booking = Booking::updateOrCreate(['id' => $this->selected_id], [
            'guest_id' => $this->guest_id,
            'room_id' => $this->room_id,
            'check_in' => $this->check_in,
            'check_out' => $this->check_out,
            'adults' => $this->adults,
            'children' => $this->children,
            'total_amount' => $this->total_amount,
            'status' => $this->status,
            'special_requests' => $this->special_requests,
        ]);

        // If checking in, update room status
        if ($this->status === 'checked_in') {
            $booking->room->update(['status' => 'occupied']);
            $booking->update(['checked_in_at' => now()]);
        } elseif ($this->status === 'checked_out') {
            $booking->room->update(['status' => 'available']);
            $booking->update(['checked_out_at' => now()]);
        }

        session()->flash('message', $this->selected_id ? 'Booking Updated Successfully.' : 'Booking Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $this->selected_id = $id;
        $this->guest_id = $booking->guest_id;
        $this->room_id = $booking->room_id;
        $this->check_in = $booking->check_in->format('Y-m-d');
        $this->check_out = $booking->check_out->format('Y-m-d');
        $this->adults = $booking->adults;
        $this->children = $booking->children;
        $this->total_amount = $booking->total_amount;
        $this->status = $booking->status;
        $this->special_requests = $booking->special_requests;

        $this->openModal();
    }

    public function updateStatus($id, $newStatus)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = $newStatus;
        
        if ($newStatus === 'checked_in') {
            $booking->room->update(['status' => 'occupied']);
            $booking->checked_in_at = now();
        } elseif ($newStatus === 'checked_out') {
            $booking->room->update(['status' => 'available']);
            $booking->checked_out_at = now();
        }
        
        $booking->save();
        session()->flash('message', 'Booking status updated to ' . $newStatus);
    }
}
