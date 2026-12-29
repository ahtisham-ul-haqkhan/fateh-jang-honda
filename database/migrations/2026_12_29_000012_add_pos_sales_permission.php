<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $permission = Permission::updateOrCreate(
            ['slug' => 'pos.sales'],
            [
                'module' => 'POS',
                'name' => 'POS Sales History',
            ]
        );

        $roles = Role::whereIn('slug', ['pos', 'admin'])->get();
        foreach ($roles as $role) {
            $role->permissions()->syncWithoutDetaching([$permission->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $permission = Permission::where('slug', 'pos.sales')->first();
        if ($permission) {
            $permission->roles()->detach();
            $permission->delete();
        }
    }
};
