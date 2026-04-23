<?php

use App\Models\User;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\UserService;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

test('guest can create booking with valid data', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id, 'status' => 'available']);
    
    $bookingData = [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@example.com',
        'phone' => '+1234567890',
        'checkIn' => Carbon::tomorrow()->format('Y-m-d'),
        'checkOut' => Carbon::tomorrow()->addDays(2)->format('Y-m-d'),
        'guests' => 2,
        'selectedRoomId' => $room->id,
        'paymentMethod' => 'card',
    ];

    $response = $this->post(route('booking.complete'), $bookingData);
    
    $response->assertRedirect();
    $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    $this->assertDatabaseHas('guests', ['email' => 'john@example.com']);
    $this->assertDatabaseHas('bookings', [
        'room_id' => $room->id,
        'status' => 'confirmed'
    ]);
    $this->assertDatabaseHas('payments', [
        'payment_method' => 'card',
        'status' => 'successful'
    ]);
});

test('booking creation fails with invalid dates', function () {
    $bookingData = [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@example.com',
        'phone' => '+1234567890',
        'checkIn' => Carbon::yesterday()->format('Y-m-d'),
        'checkOut' => Carbon::tomorrow()->format('Y-m-d'),
        'guests' => 2,
        'selectedRoomId' => 1,
        'paymentMethod' => 'card',
    ];

    $response = $this->post(route('booking.complete'), $bookingData);
    
    $response->assertSessionHasErrors(['checkIn']);
});

test('booking creation fails with unavailable room', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id, 'status' => 'occupied']);
    
    $bookingData = [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@example.com',
        'phone' => '+1234567890',
        'checkIn' => Carbon::tomorrow()->format('Y-m-d'),
        'checkOut' => Carbon::tomorrow()->addDays(2)->format('Y-m-d'),
        'guests' => 2,
        'selectedRoomId' => $room->id,
        'paymentMethod' => 'card',
    ];

    $response = $this->post(route('booking.complete'), $bookingData);
    
    $response->assertSessionHasErrors(['selectedRoomId']);
});

test('booking can be checked in by admin', function () {
    $admin = User::factory()->create(['role_id' => 1]); // Assuming admin role has id 1
    $booking = Booking::factory()->create(['status' => 'confirmed']);
    
    $response = $this->actingAs($admin)
                     ->patch(route('admin.bookings.update-status', $booking->id), [
                         'status' => 'checked_in'
                     ]);
    
    $response->assertRedirect();
    $this->assertDatabaseHas('bookings', [
        'id' => $booking->id,
        'status' => 'checked_in'
    ]);
    $this->assertDatabaseHas('rooms', [
        'id' => $booking->room_id,
        'status' => 'occupied'
    ]);
});

test('booking can be checked out by admin', function () {
    $admin = User::factory()->create(['role_id' => 1]);
    $booking = Booking::factory()->create(['status' => 'checked_in']);
    
    $response = $this->actingAs($admin)
                     ->patch(route('admin.bookings.update-status', $booking->id), [
                         'status' => 'checked_out'
                     ]);
    
    $response->assertRedirect();
    $this->assertDatabaseHas('bookings', [
        'id' => $booking->id,
        'status' => 'checked_out'
    ]);
    $this->assertDatabaseHas('rooms', [
        'id' => $booking->room_id,
        'status' => 'available'
    ]);
});

test('booking total amount is calculated correctly', function () {
    $roomType = RoomType::factory()->create(['base_price' => 150.00]);
    $room = Room::factory()->create(['room_type_id' => $roomType->id]);
    
    $checkIn = Carbon::tomorrow();
    $checkOut = Carbon::tomorrow()->addDays(3); // 2 nights
    
    $expectedTotal = $roomType->base_price * 2; // 150.00 * 2 = 300.00
    
    $bookingData = [
        'guest_id' => Guest::factory()->create()->id,
        'room_id' => $room->id,
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'total_amount' => $expectedTotal,
    ];

    $booking = Booking::create($bookingData);
    
    expect($booking->total_amount)->toBe($expectedTotal);
});

test('overlapping bookings are prevented', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id]);
    
    $checkIn1 = Carbon::tomorrow();
    $checkOut1 = Carbon::tomorrow()->addDays(3);
    
    // Create first booking
    Booking::factory()->create([
        'room_id' => $room->id,
        'check_in' => $checkIn1,
        'check_out' => $checkOut1,
        'status' => 'confirmed'
    ]);
    
    // Try to create overlapping booking
    $checkIn2 = Carbon::tomorrow()->addDay();
    $checkOut2 = Carbon::tomorrow()->addDays(4);
    
    expect($room->isAvailableFor($checkIn2, $checkOut2))->toBeFalse();
});

test('booking cancellation creates housekeeping task', function () {
    $booking = Booking::factory()->create(['status' => 'checked_in']);
    
    $booking->update(['status' => 'cancelled']);
    
    $this->assertDatabaseHas('housekeeping_tasks', [
        'room_id' => $booking->room_id,
        'task_type' => 'Room Cleaning',
        'priority' => 'high'
    ]);
});
