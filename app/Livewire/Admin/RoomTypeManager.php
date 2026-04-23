<?php

namespace App\Livewire\Admin;

use App\Models\RoomType;
use Livewire\Component;
use Livewire\WithFileUploads;

class RoomTypeManager extends Component
{
    use WithFileUploads;

    public $roomTypes;
    public $name, $description, $base_price, $max_occupancy, $amenities = [], $is_active = true, $image, $existing_image;
    public $selected_id;
    public $isOpen = false;
    public $newAmenities = "";

    protected $rules = [
        'name' => 'required|min:3',
        'description' => 'required',
        'base_price' => 'required|numeric|min:0',
        'max_occupancy' => 'required|integer|min:1',
        'is_active' => 'boolean',
        'image' => 'nullable|image|max:2048', // 2MB Max
    ];

    public function render()
    {
        $this->roomTypes = RoomType::all();
        return view('livewire.admin.room-type-manager');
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
        $this->resetErrorBag();
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->description = '';
        $this->base_price = '';
        $this->max_occupancy = 2;
        $this->amenities = [];
        $this->newAmenities = "";
        $this->is_active = true;
        $this->selected_id = null;
        $this->image = null;
        $this->existing_image = null;
    }

    public function addAmenity()
    {
        if ($this->newAmenities) {
            $this->amenities[] = $this->newAmenities;
            $this->newAmenities = "";
        }
    }

    public function removeAmenity($index)
    {
        unset($this->amenities[$index]);
        $this->amenities = array_values($this->amenities);
    }

    public function store()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'base_price' => $this->base_price,
            'max_occupancy' => $this->max_occupancy,
            'amenities' => $this->amenities,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image_path'] = $this->image->store('room_types', 'public');
        }

        RoomType::updateOrCreate(['id' => $this->selected_id], $data);

        session()->flash('message', $this->selected_id ? 'Room Type Updated Successfully.' : 'Room Type Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $roomType = RoomType::findOrFail($id);
        $this->selected_id = $id;
        $this->name = $roomType->name;
        $this->description = $roomType->description;
        $this->base_price = $roomType->base_price;
        $this->max_occupancy = $roomType->max_occupancy;
        $this->amenities = $roomType->amenities ?? [];
        $this->is_active = $roomType->is_active;
        $this->existing_image = $roomType->image_url;
        $this->image = null;

        $this->openModal();
    }

    public function delete($id)
    {
        RoomType::find($id)->delete();
        session()->flash('message', 'Room Type Deleted Successfully.');
    }
}
