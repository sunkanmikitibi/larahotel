<?php

namespace App\Livewire;

use App\Models\Room;
use App\Models\RoomType;
use Livewire\Component;
use Carbon\Carbon;

class RoomSearch extends Component
{
    public $checkIn;
    public $checkOut;
    public $guests = 1;
    public $selectedRoomType = '';
    public $availableRooms = [];
    public $showResults = false;

    public function mount()
    {
        $this->checkIn = Carbon::tomorrow()->format('Y-m-d');
        $this->checkOut = Carbon::tomorrow()->addDay()->format('Y-m-d');
    }

    public function searchRooms()
    {
        $this->validate([
            'checkIn' => 'required|date|after_or_equal:today',
            'checkOut' => 'required|date|after:checkIn',
            'guests' => 'required|integer|min:1',
        ]);

        $query = Room::with('roomType')
            ->where('status', 'available');

        if ($this->selectedRoomType) {
            $query->where('room_type_id', $this->selectedRoomType);
        }

        $rooms = $query->get()->filter(function ($room) {
            // Check if room can accommodate guests
            if ($room->roomType->max_occupancy < $this->guests) {
                return false;
            }

            // Check availability for date range
            return $room->isAvailableFor($this->checkIn, $this->checkOut);
        });

        $this->availableRooms = $rooms;
        $this->showResults = true;
    }

    public function render()
    {
        $roomTypes = RoomType::where('is_active', true)->get();
        
        return view('livewire.room-search', [
            'roomTypes' => $roomTypes,
        ]);
    }
}
