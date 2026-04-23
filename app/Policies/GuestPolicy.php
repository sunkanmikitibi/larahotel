<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Guest;

class GuestPolicy
{
    /**
     * Determine whether the user can view any guests.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist');
    }

    /**
     * Determine whether the user can view the guest.
     */
    public function view(User $user, Guest $guest): bool
    {
        // Admin and receptionist can view all guests
        if ($user->isAdmin() || $user->hasRole('receptionist')) {
            return true;
        }

        // Guest can only view their own profile
        if ($user->hasRole('guest')) {
            return $user->guest && $user->guest->id === $guest->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create guests.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist');
    }

    /**
     * Determine whether the user can update the guest.
     */
    public function update(User $user, Guest $guest): bool
    {
        // Admin and receptionist can update all guests
        if ($user->isAdmin() || $user->hasRole('receptionist')) {
            return true;
        }

        // Guest can update their own profile (limited fields)
        if ($user->hasRole('guest')) {
            return $user->guest && $user->guest->id === $guest->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the guest.
     */
    public function delete(User $user, Guest $guest): bool
    {
        // Only admins can delete guests
        return $user->isAdmin();
    }
}
