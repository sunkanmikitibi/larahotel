<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\Booking;
use App\Models\Room;
use App\Models\LaundryService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LaundryOrder>
 */
class LaundryOrderFactory extends Factory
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
                    'service_id' => LaundryService::factory()->create()->id,
                    'quantity' => fake()->numberBetween(1, 5),
                    'notes' => fake()->optional()->sentence(),
                ]
            ],
            'total_amount' => fake()->randomFloat(2, 15.99, 199.99),
            'status' => fake()->randomElement(['received', 'washing', 'drying', 'ironing', 'ready', 'delivered', 'cancelled']),
            'pickup_time' => fake()->optional(0.8)->dateTimeBetween('-1 week', '+1 week'),
            'delivery_time' => fake()->optional(0.6)->dateTimeBetween('+1 day', '+3 days'),
        ];
    }

    /**
     * Create a pending laundry order.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Create a delivered laundry order.
     */
    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
        ]);
    }
}
