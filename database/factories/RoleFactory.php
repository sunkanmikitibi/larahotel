<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roles = [
            ['admin', 'System Administrator', 'Full system access'],
            ['receptionist', 'Receptionist', 'Front desk operations and guest management'],
            ['restaurant_staff', 'Restaurant Staff', 'Food order management and menu items'],
            ['laundry_staff', 'Laundry Staff', 'Laundry service management'],
            ['kitchen_staff', 'Kitchen Staff', 'Food preparation and kitchen operations'],
            ['housekeeping_staff', 'Housekeeping Staff', 'Room cleaning and maintenance'],
            ['guest', 'Guest', 'Hotel guest with limited access'],
        ];

        $role = fake()->randomElement($roles);

        return [
            'name' => $role[1],
            'slug' => $role[0],
            'description' => $role[2],
        ];
    }
}
