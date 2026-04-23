<?php

namespace Database\Seeders;

use App\Models\Guest;
use App\Models\User;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\MenuItem;
use App\Models\LaundryService;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\FoodOrder;
use App\Models\LaundryOrder;
use App\Models\HousekeepingTask;
use Illuminate\Database\Seeder;

class HotelSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create room types and rooms
        RoomType::factory(5)->create();
        Room::factory(20)->create(['status' => 'available']);
        Room::factory(10)->create(['status' => 'occupied']);
        
        // Create menu items
        MenuItem::factory(20)->create(['is_available' => true]);
        MenuItem::factory(5)->create(['is_available' => false]);
        
        // Create laundry services
        LaundryService::factory(8)->create();
        
        // Create guests with user accounts
        Guest::factory(30)->create();
        
        // Create sample bookings
        Booking::factory(25)->create()->each(function ($booking) {
            // Create payment for each booking
            Payment::factory()->create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_amount,
                'status' => $booking->status === 'cancelled' ? 'refunded' : 'successful'
            ]);
        });
        
        // Create food orders
        FoodOrder::factory(40)->create();
        
        // Create laundry orders
        LaundryOrder::factory(30)->create();
        
        // Create housekeeping tasks
        HousekeepingTask::factory(50)->create();
        
        // Create some sample checked-in bookings
        Booking::factory(8)->checkedIn()->create()->each(function ($booking) {
            // Create corresponding housekeeping tasks for checked-out rooms
            if (fake()->boolean(70)) {
                HousekeepingTask::factory()->create([
                    'room_id' => $booking->room_id,
                    'task_type' => 'cleaning',
                    'status' => 'pending',
                    'priority' => 'high'
                ]);
            }
        });
    }
}
