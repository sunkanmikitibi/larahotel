<?php

use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use Carbon\Carbon;

test('room is available when no bookings exist', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id]);
    
    $checkIn = Carbon::tomorrow();
    $checkOut = Carbon::tomorrow()->addDays(2);
    
    expect($room->isAvailableFor($checkIn, $checkOut))->toBeTrue();
});

test('room is not available when booking overlaps', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id]);
    
    $existingBooking = Booking::factory()->create([
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow(),
        'check_out' => Carbon::tomorrow()->addDays(3),
        'status' => 'confirmed'
    ]);
    
    // Try to book overlapping dates
    $checkIn = Carbon::tomorrow()->addDay();
    $checkOut = Carbon::tomorrow()->addDays(4);
    
    expect($room->isAvailableFor($checkIn, $checkOut))->toBeFalse();
});

test('room is available for dates before existing booking', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id]);
    
    Booking::factory()->create([
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow()->addDays(5),
        'check_out' => Carbon::tomorrow()->addDays(7),
        'status' => 'confirmed'
    ]);
    
    $checkIn = Carbon::tomorrow();
    $checkOut = Carbon::tomorrow()->addDays(2);
    
    expect($room->isAvailableFor($checkIn, $checkOut))->toBeTrue();
});

test('room is available for dates after existing booking', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id]);
    
    Booking::factory()->create([
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow(),
        'check_out' => Carbon::tomorrow()->addDays(2),
        'status' => 'confirmed'
    ]);
    
    $checkIn = Carbon::tomorrow()->addDays(3);
    $checkOut = Carbon::tomorrow()->addDays(5);
    
    expect($room->isAvailableFor($checkIn, $checkOut))->toBeTrue();
});

test('cancelled bookings do not affect availability', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id]);
    
    Booking::factory()->create([
        'room_id' => $room->id,
        'check_in' => Carbon::tomorrow(),
        'check_out' => Carbon::tomorrow()->addDays(3),
        'status' => 'cancelled'
    ]);
    
    $checkIn = Carbon::tomorrow()->addDay();
    $checkOut = Carbon::tomorrow()->addDays(4);
    
    expect($room->isAvailableFor($checkIn, $checkOut))->toBeTrue();
});

test('room availability query handles edge cases correctly', function () {
    $roomType = RoomType::factory()->create();
    $room = Room::factory()->create(['room_type_id' => $roomType->id]);
    
    // Booking from Jan 10 to Jan 15
    Booking::factory()->create([
        'room_id' => $room->id,
        'check_in' => Carbon::create(2024, 1, 10),
        'check_out' => Carbon::create(2024, 1, 15),
        'status' => 'confirmed'
    ]);
    
    // Test case 1: Same dates (should be false)
    expect($room->isAvailableFor(
        Carbon::create(2024, 1, 10),
        Carbon::create(2024, 1, 15)
    ))->toBeFalse();
    
    // Test case 2: One day before to one day after (should be false)
    expect($room->isAvailableFor(
        Carbon::create(2024, 1, 9),
        Carbon::create(2024, 1, 16)
    ))->toBeFalse();
    
    // Test case 3: Completely before (should be true)
    expect($room->isAvailableFor(
        Carbon::create(2024, 1, 5),
        Carbon::create(2024, 1, 9)
    ))->toBeTrue();
    
    // Test case 4: Completely after (should be true)
    expect($room->isAvailableFor(
        Carbon::create(2024, 1, 15),
        Carbon::create(2024, 1, 20)
    ))->toBeTrue();
});

test('room status affects availability', function () {
    $roomType = RoomType::factory()->create();
    
    // Available room
    $availableRoom = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'status' => 'available'
    ]);
    
    // Occupied room
    $occupiedRoom = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'status' => 'occupied'
    ]);
    
    // Maintenance room
    $maintenanceRoom = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'status' => 'maintenance'
    ]);
    
    $checkIn = Carbon::tomorrow();
    $checkOut = Carbon::tomorrow()->addDays(2);
    
    // Only available rooms should be returned by the scope
    $availableRooms = Room::available()->get();
    
    expect($availableRooms)->toContain($availableRoom);
    expect($availableRooms)->not->toContain($occupiedRoom);
    expect($availableRooms)->not->toContain($maintenanceRoom);
});
