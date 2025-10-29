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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique(); // Stock Keeping Unit
            $table->string('barcode')->nullable();
            $table->text('description')->nullable();
            $table->enum('category', ['ink', 'aftercare', 'consumables', 'cleaning', 'safety', 'packaging', 'other']);
            $table->enum('type', ['tattoo_ink', 'aftercare_cream', 'bandage', 'gloves', 'disinfectant', 'paper', 'plastic', 'other']);
            $table->string('brand')->nullable();
            $table->string('color')->nullable(); // For inks
            $table->string('size')->nullable(); // Volume, weight, etc.
            $table->string('unit')->default('piece'); // piece, ml, gram, etc.
            $table->integer('quantity_in_stock')->default(0);
            $table->integer('quantity_reserved')->default(0);
            $table->integer('quantity_available')->default(0);
            $table->integer('minimum_stock_level')->default(0);
            $table->integer('maximum_stock_level')->nullable();
            $table->integer('reorder_point')->default(0);
            $table->integer('reorder_quantity')->default(0);
            $table->decimal('unit_cost', 8, 2)->nullable();
            $table->decimal('selling_price', 8, 2)->nullable();
            $table->decimal('total_value', 10, 2)->nullable();
            $table->date('purchase_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->date('last_restocked')->nullable();
            $table->integer('usage_rate_per_day')->default(0);
            $table->integer('days_until_stockout')->nullable();
            $table->boolean('is_expirable')->default(false);
            $table->boolean('is_consumable')->default(true);
            $table->boolean('is_sellable')->default(false);
            $table->enum('storage_condition', ['room_temperature', 'refrigerated', 'frozen', 'dry', 'other'])->default('room_temperature');
            $table->string('storage_location')->nullable();
            $table->json('supplier_info')->nullable(); // Supplier details
            $table->json('usage_history')->nullable(); // Usage tracking
            $table->json('cost_history')->nullable(); // Price changes over time
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['category', 'type']);
            $table->index(['quantity_available', 'minimum_stock_level']);
            $table->index('expiry_date');
            $table->index('reorder_point');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};