<?php

namespace App\Livewire\Admin;

use App\Models\Room;
use App\Models\RoomType;
use Livewire\Component;

class RoomManager extends Component
{
    public $rooms;
    public $room_number, $room_type_id, $floor, $status = 'available', $notes;
    public $selected_id;
    public $isOpen = false;

    protected $rules = [
        'room_number' => 'required',
        'room_type_id' => 'required|exists:room_types,id',
        'status' => 'required|in:available,occupied,maintenance,reserved',
    ];

    public function render()
    {
        $this->rooms = Room::with('roomType')->get();
        return view('livewire.admin.room-manager', [
            'roomTypes' => RoomType::all()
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
        $this->room_number = '';
        $this->room_type_id = '';
        $this->floor = '';
        $this->status = 'available';
        $this->notes = '';
        $this->selected_id = null;
    }

    public function store()
    {
        $this->validate();

        Room::updateOrCreate(['id' => $this->selected_id], [
            'room_number' => $this->room_number,
            'room_type_id' => $this->room_type_id,
            'floor' => $this->floor,
            'status' => $this->status,
            'notes' => $this->notes,
        ]);

        session()->flash('message', $this->selected_id ? 'Room Updated Successfully.' : 'Room Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $this->selected_id = $id;
        $this->room_number = $room->room_number;
        $this->room_type_id = $room->room_type_id;
        $this->floor = $room->floor;
        $this->status = $room->status;
        $this->notes = $room->notes;

        $this->openModal();
    }

    public function delete($id)
    {
        Room::find($id)->delete();
        session()->flash('message', 'Room Deleted Successfully.');
    }
}
