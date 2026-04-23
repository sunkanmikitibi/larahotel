<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CacheService
{
    private const CACHE_TTL = 3600; // 1 hour
    private const LONG_CACHE_TTL = 86400; // 24 hours

    /**
     * Cache room availability data.
     */
    public function cacheRoomAvailability(array $roomIds, Carbon $checkIn, Carbon $checkOut): array
    {
        $cacheKey = $this->generateRoomAvailabilityCacheKey($roomIds, $checkIn, $checkOut);
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($roomIds, $checkIn, $checkOut) {
            return $this->calculateRoomAvailability($roomIds, $checkIn, $checkOut);
        });
    }

    /**
     * Cache menu items.
     */
    public function cacheAvailableMenuItems(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('available_menu_items', self::CACHE_TTL, function () {
            return \App\Models\MenuItem::where('is_available', true)
                ->orderBy('category')
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * Cache laundry services.
     */
    public function cacheLaundryServices(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('laundry_services', self::LONG_CACHE_TTL, function () {
            return \App\Models\LaundryService::orderBy('tier_rank')
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * Cache booking statistics.
     */
    public function cacheBookingStats(Carbon $startDate, Carbon $endDate): array
    {
        $cacheKey = "booking_stats_{$startDate->format('Y-m-d')}_{$endDate->format('Y-m-d')}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($startDate, $endDate) {
            return $this->calculateBookingStats($startDate, $endDate);
        });
    }

    /**
     * Cache room types.
     */
    public function cacheRoomTypes(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('room_types', self::LONG_CACHE_TTL, function () {
            return \App\Models\RoomType::where('is_active', true)
                ->orderBy('base_price')
                ->get();
        });
    }

    /**
     * Cache guest order history.
     */
    public function cacheGuestOrderHistory(int $guestId): array
    {
        $cacheKey = "guest_orders_{$guestId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($guestId) {
            return $this->getGuestOrderHistory($guestId);
        });
    }

    /**
     * Clear specific cache keys.
     */
    public function clearRoomAvailabilityCache(): void
    {
        $pattern = 'room_availability_*';
        Cache::forget($pattern);
    }

    /**
     * Clear menu items cache.
     */
    public function clearMenuItemsCache(): void
    {
        Cache::forget('available_menu_items');
    }

    /**
     * Clear booking statistics cache.
     */
    public function clearBookingStatsCache(): void
    {
        $pattern = 'booking_stats_*';
        Cache::forget($pattern);
    }

    /**
     * Clear guest order cache.
     */
    public function clearGuestOrderCache(int $guestId): void
    {
        Cache::forget("guest_orders_{$guestId}");
    }

    /**
     * Clear all application caches.
     */
    public function clearAllCaches(): void
    {
        Cache::flush();
    }

    /**
     * Cache frequently accessed dashboard data.
     */
    public function cacheDashboardData(): array
    {
        return Cache::remember('dashboard_data', 300, function () { // 5 minutes
            return [
                'total_rooms' => \App\Models\Room::count(),
                'available_rooms' => \App\Models\Room::where('status', 'available')->count(),
                'occupied_rooms' => \App\Models\Room::where('status', 'occupied')->count(),
                'total_guests' => \App\Models\Guest::count(),
                'today_bookings' => \App\Models\Booking::whereDate('created_at', today())->count(),
                'pending_orders' => \App\Models\FoodOrder::where('status', 'pending')->count() +
                                  \App\Models\LaundryOrder::where('status', 'received')->count(),
                'today_revenue' => \App\Models\Payment::whereDate('paid_at', today())
                    ->where('status', 'successful')
                    ->sum('amount'),
            ];
        });
    }

    /**
     * Generate room availability cache key.
     */
    private function generateRoomAvailabilityCacheKey(array $roomIds, Carbon $checkIn, Carbon $checkOut): string
    {
        sort($roomIds);
        $roomIdsStr = implode(',', $roomIds);
        return "room_availability_{$roomIdsStr}_{$checkIn->format('Y-m-d')}_{$checkOut->format('Y-m-d')}";
    }

    /**
     * Calculate room availability.
     */
    private function calculateRoomAvailability(array $roomIds, Carbon $checkIn, Carbon $checkOut): array
    {
        $rooms = \App\Models\Room::with('roomType')->whereIn('id', $roomIds)->get();
        $availability = [];

        foreach ($rooms as $room) {
            $availability[$room->id] = [
                'room' => $room,
                'is_available' => $room->isAvailableFor($checkIn, $checkOut),
            ];
        }

        return $availability;
    }

    /**
     * Calculate booking statistics.
     */
    private function calculateBookingStats(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'total_bookings' => \App\Models\Booking::whereBetween('created_at', [$startDate, $endDate])->count(),
            'confirmed_bookings' => \App\Models\Booking::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'confirmed')->count(),
            'cancelled_bookings' => \App\Models\Booking::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'cancelled')->count(),
            'revenue' => \App\Models\Payment::whereBetween('paid_at', [$startDate, $endDate])
                ->where('status', 'successful')
                ->sum('amount'),
        ];
    }

    /**
     * Get guest order history.
     */
    private function getGuestOrderHistory(int $guestId): array
    {
        $foodOrders = \App\Models\FoodOrder::with('menuItem')
            ->where('guest_id', $guestId)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        $laundryOrders = \App\Models\LaundryOrder::with('laundryService')
            ->where('guest_id', $guestId)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return [
            'food_orders' => $foodOrders,
            'laundry_orders' => $laundryOrders,
        ];
    }

    /**
     * Warm up caches on application startup.
     */
    public function warmupCaches(): void
    {
        // Pre-cache frequently accessed data
        $this->cacheRoomTypes();
        $this->cacheLaundryServices();
        $this->cacheAvailableMenuItems();
        $this->cacheDashboardData();
    }

    /**
     * Get cache hit rate for monitoring.
     */
    public function getCacheStats(): array
    {
        // This would require Redis or Memcached for detailed stats
        // For now, return basic information
        return [
            'driver' => config('cache.default'),
            'prefix' => config('cache.prefix'),
        ];
    }
}
