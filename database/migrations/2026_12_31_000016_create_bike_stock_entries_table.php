<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bike_models', function (Blueprint $table) {
            $table->integer('stock_qty')->default(0)->after('price');
        });

        Schema::create('bike_stock_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bike_model_id')->constrained('bike_models')->cascadeOnDelete();
            $table->date('allocation_date');
            $table->integer('quantity');
            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('sale_price', 12, 2)->default(0);
            $table->string('remarks', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        $permIds = [];
        foreach (['view' => 'View Bike Stock', 'create' => 'Create Bike Stock', 'delete' => 'Delete Bike Stock'] as $action => $label) {
            $perm = Permission::updateOrCreate(
                ['slug' => "bike-stock.{$action}"],
                [
                    'module' => 'Bike Stock',
                    'name' => $label,
                ]
            );
            $permIds[] = $perm->id;
        }

        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole) {
            $adminRole->permissions()->syncWithoutDetaching($permIds);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $perms = Permission::where('module', 'Bike Stock')->get();
        foreach ($perms as $perm) {
            $perm->roles()->detach();
            $perm->delete();
        }

        Schema::dropIfExists('bike_stock_entries');

        Schema::table('bike_models', function (Blueprint $table) {
            $table->dropColumn('stock_qty');
        });
    }
};
