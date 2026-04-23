<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Booking;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    /**
     * Determine whether the user can view any bookings.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist');
    }

    /**
     * Determine whether the user can view the booking.
     */
    public function view(User $user, Booking $booking): bool
    {
        // Admin and receptionist can view all bookings
        if ($user->isAdmin() || $user->hasRole('receptionist')) {
            return true;
        }

        // Guest can only view their own bookings
        if ($user->hasRole('guest')) {
            return $user->guest && $user->guest->id === $booking->guest_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create bookings.
     */
    public function create(User $user): bool
    {
        // Guests can create bookings
        return $user->hasRole('guest');
    }

    /**
     * Determine whether the user can update the booking.
     */
    public function update(User $user, Booking $booking): bool
    {
        // Admin and receptionist can update all bookings
        if ($user->isAdmin() || $user->hasRole('receptionist')) {
            return true;
        }

        // Guests can update their own bookings (limited fields)
        if ($user->hasRole('guest')) {
            return $user->guest && $user->guest->id === $booking->guest_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the booking.
     */
    public function delete(User $user, Booking $booking): bool
    {
        // Only admins can delete bookings
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can change booking status.
     */
    public function changeStatus(User $user, Booking $booking): bool
    {
        // Admin and receptionist can change booking status
        return $user->isAdmin() || $user->hasRole('receptionist');
    }

    /**
     * Determine whether the user can check in guests.
     */
    public function checkIn(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist');
    }

    /**
     * Determine whether the user can check out guests.
     */
    public function checkOut(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist');
    }
}
