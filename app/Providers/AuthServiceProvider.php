<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\FoodOrder;
use App\Models\LaundryOrder;
use App\Policies\BookingPolicy;
use App\Policies\GuestPolicy;
use App\Policies\RoomPolicy;
use App\Policies\FoodOrderPolicy;
use App\Policies\LaundryOrderPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Booking::class => BookingPolicy::class,
        Guest::class => GuestPolicy::class,
        Room::class => RoomPolicy::class,
        FoodOrder::class => FoodOrderPolicy::class,
        LaundryOrder::class => LaundryOrderPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
