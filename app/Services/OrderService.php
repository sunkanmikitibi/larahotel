<?php

namespace App\Services;

use App\Models\FoodOrder;
use App\Models\LaundryOrder;
use App\Models\MenuItem;
use App\Models\LaundryService;
use App\Models\Guest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    /**
     * Create a food order.
     */
    public function createFoodOrder(Guest $guest, array $orderData): FoodOrder
    {
        return DB::transaction(function () use ($guest, $orderData) {
            // Calculate total amount
            $totalAmount = 0;
            $items = [];

            foreach ($orderData['items'] as $item) {
                $menuItem = MenuItem::findOrFail($item['menu_item_id']);
                if (!$menuItem->is_available) {
                    throw new \InvalidArgumentException("Menu item {$menuItem->name} is not available");
                }

                $itemTotal = $menuItem->price * $item['quantity'];
                $totalAmount += $itemTotal;

                $items[] = [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $item['quantity'],
                    'price' => $menuItem->price,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            return FoodOrder::create([
                'guest_id' => $guest->id,
                'booking_id' => $orderData['booking_id'] ?? null,
                'room_id' => $orderData['room_id'] ?? null,
                'items' => $items,
                'total_amount' => $totalAmount,
                'order_type' => $orderData['order_type'] ?? 'restaurant',
                'special_instructions' => $orderData['special_instructions'] ?? null,
                'status' => 'pending',
            ]);
        });
    }

    /**
     * Create a laundry order.
     */
    public function createLaundryOrder(Guest $guest, array $orderData): LaundryOrder
    {
        return DB::transaction(function () use ($guest, $orderData) {
            // Calculate total amount
            $totalAmount = 0;
            $items = [];

            foreach ($orderData['items'] as $item) {
                $service = LaundryService::findOrFail($item['service_id']);
                $itemTotal = $service->price * $item['quantity'];
                $totalAmount += $itemTotal;

                $items[] = [
                    'service_id' => $service->id,
                    'quantity' => $item['quantity'],
                    'price' => $service->price,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            return LaundryOrder::create([
                'guest_id' => $guest->id,
                'booking_id' => $orderData['booking_id'] ?? null,
                'room_id' => $orderData['room_id'] ?? null,
                'items' => $items,
                'total_amount' => $totalAmount,
                'pickup_time' => $orderData['pickup_time'] ?? now()->addHour(),
                'status' => 'received',
            ]);
        });
    }

    /**
     * Update food order status.
     */
    public function updateFoodOrderStatus(FoodOrder $order, string $status): bool
    {
        try {
            $order->update(['status' => $status]);

            Log::info('Food order status updated', [
                'order_id' => $order->id,
                'old_status' => $order->getOriginal('status'),
                'new_status' => $status,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update food order status', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Update laundry order status.
     */
    public function updateLaundryOrderStatus(LaundryOrder $order, string $status): bool
    {
        try {
            $order->update(['status' => $status]);

            Log::info('Laundry order status updated', [
                'order_id' => $order->id,
                'old_status' => $order->getOriginal('status'),
                'new_status' => $status,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update laundry order status', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Cancel food order.
     */
    public function cancelFoodOrder(FoodOrder $order, string $reason = null): bool
    {
        if ($order->status === 'delivered' || $order->status === 'billed') {
            throw new \InvalidArgumentException('Cannot cancel delivered or billed order');
        }

        try {
            $order->update([
                'status' => 'cancelled',
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
            ]);

            Log::info('Food order cancelled', [
                'order_id' => $order->id,
                'reason' => $reason,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to cancel food order', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Cancel laundry order.
     */
    public function cancelLaundryOrder(LaundryOrder $order, string $reason = null): bool
    {
        if ($order->status === 'delivered') {
            throw new \InvalidArgumentException('Cannot cancel delivered laundry order');
        }

        try {
            $order->update([
                'status' => 'cancelled',
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
            ]);

            Log::info('Laundry order cancelled', [
                'order_id' => $order->id,
                'reason' => $reason,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to cancel laundry order', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Get order statistics for a guest.
     */
    public function getGuestOrderStats(Guest $guest): array
    {
        return [
            'total_food_orders' => $guest->foodOrders()->count(),
            'total_laundry_orders' => $guest->laundryOrders()->count(),
            'total_spent' => $guest->foodOrders()->sum('total_amount') + 
                            $guest->laundryOrders()->sum('total_amount'),
            'pending_orders' => $guest->foodOrders()->where('status', 'pending')->count() +
                              $guest->laundryOrders()->where('status', 'received')->count(),
            'completed_orders' => $guest->foodOrders()->whereIn('status', ['served', 'billed'])->count() +
                               $guest->laundryOrders()->where('status', 'delivered')->count(),
        ];
    }

    /**
     * Get popular menu items.
     */
    public function getPopularMenuItems(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return FoodOrder::selectRaw('
                JSON_UNQUOTE(JSON_EXTRACT(items, "$[0].menu_item_id")) as menu_item_id,
                COUNT(*) as order_count,
                SUM(total_amount) as revenue
            ')
            ->groupBy('menu_item_id')
            ->orderBy('order_count', 'desc')
            ->limit($limit)
            ->with('menuItem')
            ->get();
    }

    /**
     * Get popular laundry services.
     */
    public function getPopularLaundryServices(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return LaundryOrder::selectRaw('
                JSON_UNQUOTE(JSON_EXTRACT(items, "$[0].service_id")) as service_id,
                COUNT(*) as order_count,
                SUM(total_amount) as revenue
            ')
            ->groupBy('service_id')
            ->orderBy('order_count', 'desc')
            ->limit($limit)
            ->with('laundryService')
            ->get();
    }
}
