<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Full access to all hotel management features',
            ],
            [
                'name' => 'Receptionist',
                'slug' => 'receptionist',
                'description' => 'Manage bookings, check-ins, check-outs, and guest information',
            ],
            [
                'name' => 'Restaurant Staff',
                'slug' => 'restaurant_staff',
                'description' => 'Manage restaurant menu, take food orders, and update order status',
            ],
            [
                'name' => 'Laundry Staff',
                'slug' => 'laundry_staff',
                'description' => 'Manage laundry services and orders',
            ],
            [
                'name' => 'Kitchen Staff',
                'slug' => 'kitchen_staff',
                'description' => 'View and manage food orders from the kitchen',
            ],
            [
                'name' => 'Housekeeping Staff',
                'slug' => 'housekeeping_staff',
                'description' => 'Manage room cleaning and maintenance tasks',
            ],
            [
                'name' => 'Guest',
                'slug' => 'guest',
                'description' => 'Book rooms and access guest services',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
