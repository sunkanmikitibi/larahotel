<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['appetizer', 'main_course', 'dessert', 'beverage', 'breakfast', 'lunch', 'dinner'];
        $items = [
            'appetizer' => ['Spring Rolls', 'Garlic Bread', 'Bruschetta', 'Calamari'],
            'main_course' => ['Grilled Salmon', 'Beef Steak', 'Chicken Pasta', 'Vegetable Curry'],
            'dessert' => ['Chocolate Cake', 'Ice Cream', 'Fruit Tart', 'Cheesecake'],
            'beverage' => ['Fresh Juice', 'Soft Drink', 'Coffee', 'Tea'],
            'breakfast' => ['Eggs Benedict', 'Pancakes', 'Oatmeal', 'Breakfast Burrito'],
            'lunch' => ['Club Sandwich', 'Burger', 'Wrap', 'Salad Bowl'],
            'dinner' => ['Prime Rib', 'Duck Confit', 'Lobster Tail', 'Seafood Paella'],
        ];

        $category = fake()->randomElement($categories);
        $name = fake()->randomElement($items[$category] ?? ['Dish']);

        return [
            'name' => $name,
            'description' => fake()->sentence(),
            'category' => $category,
            'price' => fake()->randomFloat(2, 5.99, 49.99),
            'is_available' => fake()->boolean(80), // 80% chance of being available
        ];
    }

    /**
     * Create an available menu item.
     */
    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_available' => true,
        ]);
    }
}
