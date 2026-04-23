<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\Booking;
use App\Models\Room;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FoodOrder>
 */
class FoodOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'guest_id' => Guest::factory(),
            'booking_id' => Booking::factory(),
            'room_id' => Room::factory(),
            'items' => [
                [
                    'menu_item_id' => MenuItem::factory()->available()->create(['id' => MenuItem::max('id') + 1])->id,
                    'quantity' => fake()->numberBetween(1, 3),
                    'price' => fake()->randomFloat(2, 5.99, 49.99),
                    'notes' => fake()->optional()->sentence(),
                ]
            ],
            'total_amount' => fake()->randomFloat(2, 10.99, 149.99),
            'order_type' => fake()->randomElement(['room_service', 'restaurant']),
            'status' => fake()->randomElement(['pending', 'preparing', 'ready', 'served', 'billed', 'cancelled']),
            'special_instructions' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Create a pending food order.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Create a delivered food order.
     */
    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
        ]);
    }
}
