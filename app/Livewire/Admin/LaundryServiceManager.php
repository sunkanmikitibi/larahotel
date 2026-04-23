<?php

namespace App\Livewire\Admin;

use App\Models\LaundryService;
use Livewire\Component;

class LaundryServiceManager extends Component
{
    public $services;
    public $name, $description, $price_per_item, $tier_rank = 1, $estimated_duration = 24, $is_active = true;
    public $selected_id;
    public $isOpen = false;

    protected $rules = [
        'name' => 'required',
        'price_per_item' => 'required|numeric',
        'tier_rank' => 'required|integer|min:1|max:3',
    ];

    public function render()
    {
        $this->services = LaundryService::orderBy('tier_rank')->get();
        return view('livewire.admin.laundry-service-manager');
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
        $this->price_per_item = '';
        $this->tier_rank = 1;
        $this->estimated_duration = 24;
        $this->is_active = true;
        $this->selected_id = null;
    }

    public function store()
    {
        $this->validate();

        LaundryService::updateOrCreate(['id' => $this->selected_id], [
            'name' => $this->name,
            'description' => $this->description,
            'price_per_item' => $this->price_per_item,
            'tier_rank' => $this->tier_rank,
            'estimated_duration' => $this->estimated_duration,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', 'Laundry service saved.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $service = LaundryService::findOrFail($id);
        $this->selected_id = $id;
        $this->name = $service->name;
        $this->description = $service->description;
        $this->price_per_item = $service->price_per_item;
        $this->tier_rank = $service->tier_rank;
        $this->estimated_duration = $service->estimated_duration;
        $this->is_active = $service->is_active;

        $this->openModal();
    }
}
