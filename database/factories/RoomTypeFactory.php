<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RoomType>
 */
class RoomTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roomTypes = [
            ['Standard', 89.99, 'Comfortable standard room with basic amenities'],
            ['Deluxe', 129.99, 'Spacious deluxe room with premium amenities'],
            ['Suite', 199.99, 'Luxury suite with separate living area'],
            ['Presidential', 399.99, 'Ultimate luxury with exclusive services'],
        ];

        $type = fake()->randomElement($roomTypes);

        return [
            'name' => $type[0] . ' Room',
            'description' => $type[2],
            'base_price' => $type[1],
            'max_occupancy' => fake()->numberBetween(2, 6),
            'image_path' => fake()->imageUrl(640, 480, 'hotel'),
        ];
    }
}
