<?php

namespace App\Livewire\Admin;

use App\Models\MenuItem;
use Livewire\Component;
use Livewire\WithFileUploads;

class MenuItemManager extends Component
{
    use WithFileUploads;

    public $items;
    public $name, $description, $category = 'main_course', $price, $tier_rank = 1, $image, $is_available = true;
    public $selected_id;
    public $isOpen = false;

    protected $rules = [
        'name' => 'required',
        'category' => 'required',
        'price' => 'required|numeric',
        'tier_rank' => 'required|integer|min:1|max:3',
    ];

    public function render()
    {
        $this->items = MenuItem::orderBy('tier_rank')->get();
        return view('livewire.admin.menu-item-manager');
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
        $this->name = '';
        $this->description = '';
        $this->category = 'main_course';
        $this->price = '';
        $this->tier_rank = 1;
        $this->is_available = true;
        $this->selected_id = null;
    }

    public function store()
    {
        $this->validate();

        MenuItem::updateOrCreate(['id' => $this->selected_id], [
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'price' => $this->price,
            'tier_rank' => $this->tier_rank,
            'is_available' => $this->is_available,
        ]);

        session()->flash('message', $this->selected_id ? 'Menu Item Updated Successfully.' : 'Menu Item Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $item = MenuItem::findOrFail($id);
        $this->selected_id = $id;
        $this->name = $item->name;
        $this->description = $item->description;
        $this->category = $item->category;
        $this->price = $item->price;
        $this->tier_rank = $item->tier_rank;
        $this->is_available = $item->is_available;

        $this->openModal();
    }

    public function delete($id)
    {
        MenuItem::find($id)->delete();
        session()->flash('message', 'Menu Item Deleted.');
    }
}
