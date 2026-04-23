<?php

namespace App\Livewire\Admin;

use App\Models\HousekeepingTask;
use App\Models\Room;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class HousekeepingManager extends Component
{
    use WithPagination;

    public $room_id, $assigned_to, $task_type = 'cleaning', $priority = 'medium', $description;
    public $isOpen = false;

    protected $rules = [
        'room_id' => 'required',
        'task_type' => 'required',
        'priority' => 'required',
    ];

    public function render()
    {
        $tasks = HousekeepingTask::with(['room', 'assignedTo'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.housekeeping-manager', [
            'tasks' => $tasks,
            'rooms' => Room::all(),
            'staff' => User::whereHas('role', function($q) {
                $q->where('slug', 'housekeeping_staff');
            })->get()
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
        $this->room_id = '';
        $this->assigned_to = '';
        $this->task_type = 'cleaning';
        $this->priority = 'medium';
        $this->description = '';
    }

    public function store()
    {
        $this->validate();

        HousekeepingTask::create([
            'room_id' => $this->room_id,
            'assigned_to' => $this->assigned_to ?: null,
            'task_type' => $this->task_type,
            'priority' => $this->priority,
            'status' => 'pending',
            'description' => $this->description,
            'scheduled_at' => now(),
        ]);

        session()->flash('message', 'Housekeeping task assigned.');
        $this->closeModal();
    }

    public function updateStatus($id, $status)
    {
        $task = HousekeepingTask::find($id);
        $task->update([
            'status' => $status,
            'completed_at' => $status === 'completed' ? now() : null
        ]);

        // If completed, ensure room is available again if it was under maintenance
        if ($status === 'completed' && $task->room->status === 'maintenance') {
            $task->room->update(['status' => 'available']);
        }
    }
}
