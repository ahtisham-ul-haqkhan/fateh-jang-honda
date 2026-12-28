<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            BikeModelSeeder::class,
            SparePartSeeder::class,
            CustomerSeeder::class,
        ]);

        $superAdminRole = Role::where('slug', 'super-admin')->first();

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
    }
}
