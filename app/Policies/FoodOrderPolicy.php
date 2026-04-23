<?php

namespace App\Policies;

use App\Models\User;
use App\Models\FoodOrder;

class FoodOrderPolicy
{
    /**
     * Determine whether the user can view any food orders.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('receptionist') || $user->hasRole('restaurant_staff');
    }

    /**
     * Determine whether the user can view the food order.
     */
    public function view(User $user, FoodOrder $order): bool
    {
        // Admin and restaurant staff can view all orders
        if ($user->isAdmin() || $user->hasRole('receptionist') || $user->hasRole('restaurant_staff')) {
            return true;
        }

        // Guest can only view their own orders
        if ($user->hasRole('guest')) {
            return $user->guest && $user->guest->id === $order->guest_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create food orders.
     */
    public function create(User $user): bool
    {
        // Guests can create food orders
        if ($user->hasRole('guest')) {
            return true;
        }

        // Restaurant staff can create orders (for restaurant orders)
        return $user->hasRole('restaurant_staff');
    }

    /**
     * Determine whether the user can update the food order.
     */
    public function update(User $user, FoodOrder $order): bool
    {
        // Admin and restaurant staff can update orders
        if ($user->isAdmin() || $user->hasRole('restaurant_staff')) {
            return true;
        }

        // Guest can update their own pending orders
        if ($user->hasRole('guest')) {
            return $user->guest && 
                   $user->guest->id === $order->guest_id && 
                   $order->status === 'pending';
        }

        return false;
    }

    /**
     * Determine whether the user can delete the food order.
     */
    public function delete(User $user, FoodOrder $order): bool
    {
        // Admin can delete any order
        if ($user->isAdmin()) {
            return true;
        }

        // Guest can delete their own pending orders
        if ($user->hasRole('guest')) {
            return $user->guest && 
                   $user->guest->id === $order->guest_id && 
                   $order->status === 'pending';
        }

        return false;
    }

    /**
     * Determine whether the user can update order status.
     */
    public function updateStatus(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('restaurant_staff');
    }
}
