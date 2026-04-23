<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Role;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class EmployeeManager extends Component
{
    use WithPagination;

    public $name, $email, $password, $role_id;
    public $selected_id;
    public $isOpen = false;

    protected $rules = [
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'role_id' => 'required|exists:roles,id',
    ];

    public function render()
    {
        $employees = User::with('role')
            ->whereHas('role', function($q) {
                $q->where('slug', '!=', 'guest');
            })
            ->paginate(10);

        return view('livewire.admin.employee-manager', [
            'employees' => $employees,
            'roles' => Role::where('slug', '!=', 'guest')->get()
        ]);
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role_id = '';
        $this->selected_id = null;
    }

    public function store()
    {
        if ($this->selected_id) {
             $this->rules['email'] = 'required|email|unique:users,email,' . $this->selected_id;
        }
        
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role_id' => $this->role_id,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        } elseif (!$this->selected_id) {
            $data['password'] = Hash::make('password123'); // Default password
        }

        User::updateOrCreate(['id' => $this->selected_id], $data);

        session()->flash('message', 'Staff record saved.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->selected_id = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role_id = $user->role_id;
        $this->password = '';

        $this->isOpen = true;
    }
}
