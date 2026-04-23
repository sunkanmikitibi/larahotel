<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Room;

class RoomPolicy
{
    /**
     * Determine whether the user can view any rooms.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist') || $user->hasRole('housekeeping_staff');
    }

    /**
     * Determine whether the user can view the room.
     */
    public function view(User $user, Room $room): bool
    {
        // All staff members can view rooms
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Determine whether the user can create rooms.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the room.
     */
    public function update(User $user, Room $room): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist') || $user->hasRole('housekeeping_staff');
    }

    /**
     * Determine whether the user can delete the room.
     */
    public function delete(User $user, Room $room): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can manage room status.
     */
    public function manageStatus(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist') || $user->hasRole('housekeeping_staff');
    }

    /**
     * Determine whether the user can view room availability.
     */
    public function viewAvailability(User $user): bool
    {
        // Guests can view room availability for booking
        // All staff can view room availability for management
        return true;
    }
}
