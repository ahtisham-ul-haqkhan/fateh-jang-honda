<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $mechanicRole = Role::where('slug', 'mechanic')->first();

        // Hidden Super Admin: Showroom Admin
        User::query()->updateOrCreate(
            ['email' => 'admin@fatehjanghonda.pk'],
            [
                'name' => 'Showroom Admin',
                'phone' => '0300-0000000',
                'role_id' => $superAdminRole?->id,
                'is_active' => true,
                'password' => 'Honda@123',
            ]
        );

        // Hidden Super Admin: Rehman
        User::query()->updateOrCreate(
            ['email' => 'rehman@fatehjanghonda.pk'],
            [
                'name' => 'Rehman',
                'phone' => '0300-0000001',
                'role_id' => $superAdminRole?->id,
                'is_active' => true,
                'password' => 'Honda@125',
            ]
        );

        // Mechanic User (appears in POS Mechanic dropdown)
        User::query()->updateOrCreate(
            ['email' => 'mechanic@fatehjanghonda.pk'],
            [
                'name' => 'Ustad Bilal (Mechanic)',
                'phone' => '0300-1112233',
                'role_id' => $mechanicRole?->id,
                'is_active' => true,
                'password' => 'Honda@123',
            ]
        );
    }
}
