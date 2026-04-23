<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'amount' => fake()->randomFloat(2, 50, 2000),
            'payment_method' => fake()->randomElement(['card', 'cash', 'bank_transfer']),
            'transaction_reference' => 'PAY-' . fake()->unique()->lexify('??????????'),
            'status' => fake()->randomElement(['pending', 'successful', 'failed', 'refunded']),
            'paid_at' => fake()->optional(0.8)->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Create a successful payment.
     */
    public function successful(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'successful',
            'paid_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ]);
    }
}
