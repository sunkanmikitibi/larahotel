<?php

namespace App\Livewire\Admin;

use App\Models\Guest;
use Livewire\Component;
use Livewire\WithPagination;

class GuestManager extends Component
{
    use WithPagination;

    public $search = '';
    public $first_name, $last_name, $email, $phone, $address, $id_type, $id_number;
    public $selected_id;
    public $isOpen = false;

    protected $rules = [
        'first_name' => 'required',
        'last_name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
    ];

    public function render()
    {
        $guests = Guest::where('first_name', 'like', '%' . $this->search . '%')
            ->orWhere('last_name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->orWhere('phone', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.admin.guest-manager', [
            'guests' => $guests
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
        $this->first_name = '';
        $this->last_name = '';
        $this->email = '';
        $this->phone = '';
        $this->address = '';
        $this->id_type = '';
        $this->id_number = '';
        $this->selected_id = null;
    }

    public function store()
    {
        $this->validate();

        Guest::updateOrCreate(['id' => $this->selected_id], [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'id_type' => $this->id_type,
            'id_number' => $this->id_number,
        ]);

        session()->flash('message', $this->selected_id ? 'Guest Updated Successfully.' : 'Guest Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $guest = Guest::findOrFail($id);
        $this->selected_id = $id;
        $this->first_name = $guest->first_name;
        $this->last_name = $guest->last_name;
        $this->email = $guest->email;
        $this->phone = $guest->phone;
        $this->address = $guest->address;
        $this->id_type = $guest->id_type;
        $this->id_number = $guest->id_number;

        $this->openModal();
    }
}
