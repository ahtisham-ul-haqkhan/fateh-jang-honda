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
        Schema::table('bike_stock_entries', function (Blueprint $table) {
            $table->decimal('gst_percentage', 5, 2)->default(18)->after('sale_price');
            $table->decimal('gst_amount', 12, 2)->default(0)->after('gst_percentage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bike_stock_entries', function (Blueprint $table) {
            $table->dropColumn(['gst_percentage', 'gst_amount']);
        });
    }
};
