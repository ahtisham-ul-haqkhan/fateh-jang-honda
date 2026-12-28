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
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Full system access across Fateh Jang Honda 3S showroom, accounts, and settings.',
                'is_active' => true,
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrative access to manage showroom staff, roles, and daily operations.',
                'is_active' => true,
            ],
            [
                'name' => 'Showroom Manager',
                'slug' => 'showroom-manager',
                'description' => 'Oversees daily motorcycle sales, inventory allocation, and staff performance.',
                'is_active' => true,
            ],
            [
                'name' => 'Sales Executive',
                'slug' => 'sales-executive',
                'description' => 'Handles customer inquiries, cash/installment bookings, and bike deliveries.',
                'is_active' => true,
            ],
            [
                'name' => 'Service Advisor',
                'slug' => 'service-advisor',
                'description' => 'Manages 3S workshop service bays, job cards, and free service schedules.',
                'is_active' => true,
            ],
            [
                'name' => 'Spare Parts Manager',
                'slug' => 'spare-parts-manager',
                'description' => 'Controls Honda genuine parts stock, counter sales, and warranty replacements.',
                'is_active' => true,
            ],
            [
                'name' => 'Accountant',
                'slug' => 'accountant',
                'description' => 'Tracks showroom invoices, installment recovery, and monthly financial reports.',
                'is_active' => true,
            ],
            [
                'name' => 'POS',
                'slug' => 'pos',
                'description' => 'Handles point-of-sale counter billing, spare parts invoices, and daily cash receipts.',
                'is_active' => true,
            ],
            [
                'name' => 'Mechanic',
                'slug' => 'mechanic',
                'description' => 'Handles workshop bike repairs, tuning, and labor/mazdoori jobs.',
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::withTrashed()->updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
