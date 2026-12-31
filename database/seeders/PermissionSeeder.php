<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            'System Access' => ['login'],
            'Dashboard' => ['view'],
            'Bike Models' => ['view', 'create', 'edit', 'delete'],
            'Bike Stock' => ['view', 'create', 'delete'],
            'Bike Sales' => ['view', 'create', 'delete'],
            'Customer Khata' => ['view', 'create', 'delete'],
            'Parts Catalog' => ['view', 'create', 'edit', 'delete'],
            'Parts Inventory' => ['view', 'create', 'delete'],
            'Customers' => ['view', 'create', 'edit', 'delete'],
            'POS' => ['view', 'sales', 'udhar'],
            'Reports' => ['daily'],
            'Users' => ['view', 'create', 'edit', 'delete'],
            'Roles' => ['view', 'create', 'edit', 'delete'],
        ];

        $prefixMap = [
            'System Access' => 'auth',
            'Dashboard' => 'dashboard',
            'Bike Models' => 'bike-models',
            'Bike Stock' => 'bike-stock',
            'Bike Sales' => 'bike-sales',
            'Customer Khata' => 'customer-ledger',
            'Parts Catalog' => 'spare-parts',
            'Parts Inventory' => 'inventory',
            'Customers' => 'customers',
            'POS' => 'pos',
            'Reports' => 'reports',
            'Users' => 'users',
            'Roles' => 'roles',
        ];

        $allPermissionIds = [];

        foreach ($modules as $module => $actions) {
            $prefix = $prefixMap[$module];
            foreach ($actions as $action) {
                $label = match (true) {
                    $action === 'login' => 'Login Access',
                    $prefix === 'pos' && $action === 'sales' => 'POS Sales History',
                    $prefix === 'pos' && $action === 'udhar' => 'POS Udhar / Khata',
                    $prefix === 'reports' && $action === 'daily' => 'Daily Sales Report',
                    default => ucfirst($action).' '.$module,
                };
                $permission = Permission::updateOrCreate(
                    ['slug' => "{$prefix}.{$action}"],
                    [
                        'module' => $module,
                        'name' => $label,
                    ]
                );
                $allPermissionIds[] = $permission->id;
            }
        }

        $loginPermId = Permission::where('slug', 'auth.login')->value('id');
        $posSalesPermId = Permission::where('slug', 'pos.sales')->value('id');
        $posUdharPermId = Permission::where('slug', 'pos.udhar')->value('id');
        $dailyReportPermId = Permission::where('slug', 'reports.daily')->value('id');
        $bikeStockPermIds = Permission::where('module', 'Bike Stock')->pluck('id')->all();

        // Ensure Admin role has all permissions (including Login Access, POS Sales, POS Udhar, Daily Report, and Bike Stock)
        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole) {
            if ($adminRole->permissions()->count() === 0) {
                $adminRole->permissions()->sync($allPermissionIds);
            } else {
                $attachIds = array_filter(array_merge([$loginPermId, $posSalesPermId, $posUdharPermId, $dailyReportPermId], $bikeStockPermIds));
                if (! empty($attachIds)) {
                    $adminRole->permissions()->syncWithoutDetaching($attachIds);
                }
            }
        }

        // Ensure POS role has default permissions (including Login Access, POS Sales, and POS Udhar)
        $posRole = Role::where('slug', 'pos')->first();
        if ($posRole) {
            if ($posRole->permissions()->count() === 0) {
                $posPermIds = Permission::whereIn('slug', ['auth.login', 'pos.view', 'pos.sales', 'pos.udhar', 'spare-parts.view', 'customers.view', 'customers.create'])->pluck('id');
                $posRole->permissions()->sync($posPermIds);
            } else {
                $attachIds = array_filter([$loginPermId, $posSalesPermId, $posUdharPermId]);
                if (! empty($attachIds)) {
                    $posRole->permissions()->syncWithoutDetaching($attachIds);
                }
            }
        }
    }
}
