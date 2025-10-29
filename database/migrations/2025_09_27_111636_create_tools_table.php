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
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // needle, grip, tube, etc.
            $table->string('size')->nullable(); // gauge, length, etc.
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->text('description')->nullable();
            $table->enum('category', ['needle', 'grip', 'tube', 'tip', 'clip_cord', 'foot_pedal', 'power_cord', 'other']);
            $table->enum('status', ['available', 'in_use', 'maintenance', 'disposed', 'lost']);
            $table->enum('condition', ['excellent', 'good', 'fair', 'poor', 'disposed']);
            $table->integer('quantity')->default(1);
            $table->integer('quantity_in_use')->default(0);
            $table->integer('quantity_available')->default(1);
            $table->integer('minimum_stock')->default(0);
            $table->integer('maximum_stock')->nullable();
            $table->decimal('unit_cost', 8, 2)->nullable();
            $table->decimal('total_value', 10, 2)->nullable();
            $table->date('purchase_date')->nullable();
            $table->date('expiry_date')->nullable(); // For disposable items
            $table->integer('usage_count')->default(0);
            $table->integer('max_usage_count')->nullable(); // For disposable items
            $table->boolean('is_disposable')->default(false);
            $table->boolean('is_sterilizable')->default(true);
            $table->enum('sterilization_method', ['autoclave', 'chemical', 'uv', 'not_required'])->nullable();
            $table->integer('sterilization_cycles')->default(0);
            $table->integer('max_sterilization_cycles')->nullable();
            $table->string('location')->nullable(); // Storage location
            $table->string('assigned_to')->nullable(); // Staff member using it
            $table->json('compatibility')->nullable(); // Compatible with which equipment
            $table->json('usage_history')->nullable(); // Usage tracking
            $table->text('maintenance_notes')->nullable();
            $table->string('supplier')->nullable();
            $table->string('supplier_contact')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['category', 'status']);
            $table->index(['status', 'condition']);
            $table->index('expiry_date');
            $table->index('assigned_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};