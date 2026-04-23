<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LaundryService>
 */
class LaundryServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $services = [
            ['Regular Wash', 15.99, 'Standard washing and drying service'],
            ['Dry Cleaning', 25.99, 'Professional dry cleaning service'],
            ['Ironing Only', 8.99, 'Press and iron service only'],
            ['Express Service', 35.99, 'Same-day express laundry service'],
            ['Deluxe Package', 45.99, 'Premium service with washing, drying, and ironing'],
        ];

        $service = fake()->randomElement($services);

        return [
            'name' => $service[0],
            'description' => $service[2],
            'price_per_item' => $service[1],
            'tier_rank' => fake()->numberBetween(1, 5),
        ];
    }
}
