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
        Schema::create('bike_sales', function (Blueprint $table) {
            $table->id();
            $table->string('sales_number', 50)->unique();
            $table->string('manual_invoice_no', 80)->nullable();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('bike_model_id')->constrained('bike_models')->restrictOnDelete();
            $table->date('sale_date');
            $table->decimal('sale_amount', 12, 2);
            $table->string('chassis_no', 80)->nullable();
            $table->string('engine_no', 80)->nullable();
            $table->string('color', 40)->nullable();
            $table->string('notes', 255)->nullable();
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
        Schema::dropIfExists('bike_sales');
    }
};
