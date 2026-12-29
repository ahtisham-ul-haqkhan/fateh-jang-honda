<?php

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
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->integer('stock_qty')->default(0)->after('unit_price');
            $table->decimal('purchase_price', 12, 2)->default(0)->after('unit_price');
            $table->decimal('gst_percentage', 5, 2)->default(18)->after('purchase_price');
        });

        Schema::create('part_stock_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spare_part_id')->constrained('spare_parts')->cascadeOnDelete();
            $table->date('allocation_date');
            $table->integer('quantity');
            $table->decimal('purchase_price', 12, 2);
            $table->decimal('sale_price', 12, 2);
            $table->decimal('gst_percentage', 5, 2)->default(18);
            $table->decimal('gst_amount', 12, 2)->default(0);
            $table->string('remarks', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('part_stock_entries');

        Schema::table('spare_parts', function (Blueprint $table) {
            $table->dropColumn(['stock_qty', 'purchase_price', 'gst_percentage']);
        });
    }
};
