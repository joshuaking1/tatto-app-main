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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('sku')->unique()->nullable()->comment('Stock Keeping Unit');
        $table->text('description')->nullable();
        $table->decimal('purchase_price', 10, 2)->default(0.00)->comment('How much we buy it for');
        $table->decimal('sale_price', 10, 2)->comment('How much we sell it for');
        $table->integer('quantity')->default(0)->comment('Current stock on hand');
        $table->integer('reorder_threshold')->default(10)->comment('Low stock warning level');
        $table->boolean('is_for_sale')->default(true)->comment('Is this sold to clients or just used internally?');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
