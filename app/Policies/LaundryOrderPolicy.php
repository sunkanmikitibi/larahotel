<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LaundryOrder;

class LaundryOrderPolicy
{
    /**
     * Determine whether the user can view any laundry orders.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist') || $user->hasRole('laundry_staff');
    }

    /**
     * Determine whether the user can view the laundry order.
     */
    public function view(User $user, LaundryOrder $order): bool
    {
        // Admin and laundry staff can view all orders
        if ($user->isAdmin() || $user->hasRole('receptionist') || $user->hasRole('laundry_staff')) {
            return true;
        }

        // Guest can only view their own orders
        if ($user->hasRole('guest')) {
            return $user->guest && $user->guest->id === $order->guest_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create laundry orders.
     */
    public function create(User $user): bool
    {
        // Guests can create laundry orders
        return $user->hasRole('guest');
    }

    /**
     * Determine whether the user can update the laundry order.
     */
    public function update(User $user, LaundryOrder $order): bool
    {
        // Admin and laundry staff can update orders
        if ($user->isAdmin() || $user->hasRole('laundry_staff')) {
            return true;
        }

        // Guest can update their own received orders
        if ($user->hasRole('guest')) {
            return $user->guest && 
                   $user->guest->id === $order->guest_id && 
                   in_array($order->status, ['received', 'washing']);
        }

        return false;
    }

    /**
     * Determine whether the user can delete the laundry order.
     */
    public function delete(User $user, LaundryOrder $order): bool
    {
        // Admin can delete any order
        if ($user->isAdmin()) {
            return true;
        }

        // Guest can delete their own received orders
        if ($user->hasRole('guest')) {
            return $user->guest && 
                   $user->guest->id === $order->guest_id && 
                   $order->status === 'received';
        }

        return false;
    }

    /**
     * Determine whether the user can update order status.
     */
    public function updateStatus(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('laundry_staff');
    }
}
