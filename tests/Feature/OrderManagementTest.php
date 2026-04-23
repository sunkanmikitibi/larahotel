<?php

use App\Models\User;
use App\Models\Guest;
use App\Models\MenuItem;
use App\Models\LaundryService;
use App\Models\FoodOrder;
use App\Models\LaundryOrder;
use App\Models\HousekeepingTask;
use App\Models\Room;
use App\Models\Booking;
use Carbon\Carbon;

test('guest can create food order', function () {
    $guest = Guest::factory()->create();
    $menuItem = MenuItem::factory()->available()->create();
    
    $orderData = [
        'items' => [
            [
                'menu_item_id' => $menuItem->id,
                'quantity' => 2,
                'price' => $menuItem->price,
                'notes' => 'Extra spicy'
            ]
        ],
        'total_amount' => $menuItem->price * 2,
        'special_instructions' => 'Deliver to room 201',
    ];
    
    $order = FoodOrder::create([
        'guest_id' => $guest->id,
        'items' => $orderData['items'],
        'total_amount' => $orderData['total_amount'],
        'special_instructions' => $orderData['special_instructions'],
    ]);
    
    expect($order)->toBeInstanceOf(FoodOrder::class);
    expect($order->guest_id)->toBe($guest->id);
    expect($order->status)->toBe('pending');
    expect($order->order_number)->toStartWith('FO-');
});

test('guest can create laundry order', function () {
    $guest = Guest::factory()->create();
    $laundryService = LaundryService::factory()->create();
    
    $orderData = [
        'items' => [
            [
                'service_id' => $laundryService->id,
                'quantity' => 3,
                'notes' => 'Delicate items'
            ]
        ],
        'total_amount' => $laundryService->price * 3,
    ];
    
    $order = LaundryOrder::create([
        'guest_id' => $guest->id,
        'items' => $orderData['items'],
        'total_amount' => $orderData['total_amount'],
    ]);
    
    expect($order)->toBeInstanceOf(LaundryOrder::class);
    expect($order->guest_id)->toBe($guest->id);
    expect($order->status)->toBe('received');
    expect($order->order_number)->toStartWith('LO-');
});

test('food order status transitions work correctly', function () {
    $order = FoodOrder::factory()->create(['status' => 'pending']);
    
    // Preparing
    $order->update(['status' => 'preparing']);
    expect($order->status)->toBe('preparing');
    
    // Ready
    $order->update(['status' => 'ready']);
    expect($order->status)->toBe('ready');
    
    // Served
    $order->update(['status' => 'served']);
    expect($order->status)->toBe('served');
    
    // Billed
    $order->update(['status' => 'billed']);
    expect($order->status)->toBe('billed');
});

test('laundry order status transitions work correctly', function () {
    $order = LaundryOrder::factory()->create(['status' => 'received']);
    
    // Washing
    $order->update(['status' => 'washing']);
    expect($order->status)->toBe('washing');
    
    // Drying
    $order->update(['status' => 'drying']);
    expect($order->status)->toBe('drying');
    
    // Ironing
    $order->update(['status' => 'ironing']);
    expect($order->status)->toBe('ironing');
    
    // Ready
    $order->update(['status' => 'ready']);
    expect($order->status)->toBe('ready');
    
    // Delivered
    $order->update(['status' => 'delivered']);
    expect($order->status)->toBe('delivered');
});

test('housekeeping task can be assigned to staff', function () {
    $staffUser = User::factory()->create();
    $room = Room::factory()->create();
    
    $task = HousekeepingTask::factory()->create([
        'room_id' => $room->id,
        'assigned_to' => $staffUser->id,
        'status' => 'pending',
    ]);
    
    expect($task->assigned_to)->toBe($staffUser->id);
    expect($task->assignedUser->id)->toBe($staffUser->id);
});

test('housekeeping task status transitions work correctly', function () {
    $task = HousekeepingTask::factory()->create(['status' => 'pending']);
    
    // In progress
    $task->update(['status' => 'in_progress']);
    expect($task->status)->toBe('in_progress');
    
    // Completed
    $task->update(['status' => 'completed']);
    expect($task->status)->toBe('completed');
});

test('guest can request maintenance via dashboard', function () {
    $guest = Guest::factory()->create();
    $booking = Booking::factory()->create([
        'guest_id' => $guest->id,
        'status' => 'checked_in'
    ]);
    
    // Simulate the maintenance request
    $task = HousekeepingTask::create([
        'room_id' => $booking->room_id,
        'task_type' => 'maintenance',
        'priority' => 'medium',
        'status' => 'pending',
        'description' => 'Guest requested maintenance via portal.',
    ]);
    
    expect($task)->toBeInstanceOf(HousekeepingTask::class);
    expect($task->room_id)->toBe($booking->room_id);
    expect($task->task_type)->toBe('maintenance');
});

test('orders are scoped by guest correctly', function () {
    $guest1 = Guest::factory()->create();
    $guest2 = Guest::factory()->create();
    
    // Create orders for guest1
    FoodOrder::factory(3)->create(['guest_id' => $guest1->id]);
    LaundryOrder::factory(2)->create(['guest_id' => $guest1->id]);
    
    // Create orders for guest2
    FoodOrder::factory(2)->create(['guest_id' => $guest2->id]);
    LaundryOrder::factory(1)->create(['guest_id' => $guest2->id]);
    
    $guest1FoodOrders = FoodOrder::where('guest_id', $guest1->id)->get();
    $guest1LaundryOrders = LaundryOrder::where('guest_id', $guest1->id)->get();
    
    expect($guest1FoodOrders)->toHaveCount(3);
    expect($guest1LaundryOrders)->toHaveCount(2);
    
    // Ensure guest2 orders are not mixed up
    expect($guest1FoodOrders->pluck('guest_id')->unique())->toHaveCount(1);
    expect($guest1LaundryOrders->pluck('guest_id')->unique())->toHaveCount(1);
});

test('order numbers are unique', function () {
    $foodOrders = FoodOrder::factory(10)->create();
    $laundryOrders = LaundryOrder::factory(10)->create();
    
    $foodOrderNumbers = $foodOrders->pluck('order_number');
    $laundryOrderNumbers = $laundryOrders->pluck('order_number');
    
    expect($foodOrderNumbers)->toHaveCount(10);
    expect($laundryOrderNumbers)->toHaveCount(10);
    
    // Check uniqueness within each type
    expect($foodOrderNumbers->unique())->toHaveCount(10);
    expect($laundryOrderNumbers->unique())->toHaveCount(10);
});

test('orders can be cancelled', function () {
    $foodOrder = FoodOrder::factory()->create(['status' => 'pending']);
    $laundryOrder = LaundryOrder::factory()->create(['status' => 'received']);
    
    // Cancel food order
    $foodOrder->update(['status' => 'cancelled']);
    expect($foodOrder->status)->toBe('cancelled');
    
    // Cancel laundry order
    $laundryOrder->update(['status' => 'cancelled']);
    expect($laundryOrder->status)->toBe('cancelled');
});
