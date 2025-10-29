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
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('model')->nullable();
            $table->string('serial_number')->unique()->nullable();
            $table->string('brand')->nullable();
            $table->text('description')->nullable();
            $table->enum('category', ['tattoo_machine', 'power_supply', 'chair', 'lighting', 'sterilizer', 'furniture', 'computer', 'printer', 'other']);
            $table->enum('status', ['active', 'maintenance', 'broken', 'retired', 'lost']);
            $table->enum('condition', ['excellent', 'good', 'fair', 'poor', 'broken']);
            $table->decimal('purchase_price', 10, 2)->nullable();
            $table->decimal('current_value', 10, 2)->nullable();
            $table->date('purchase_date')->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->date('last_maintenance')->nullable();
            $table->date('next_maintenance')->nullable();
            $table->integer('usage_hours')->default(0);
            $table->integer('maintenance_interval_hours')->nullable();
            $table->text('maintenance_notes')->nullable();
            $table->string('location')->nullable(); // Which room/station
            $table->string('assigned_to')->nullable(); // Staff member assigned
            $table->json('specifications')->nullable(); // Technical specs
            $table->json('maintenance_history')->nullable(); // Array of maintenance records
            $table->boolean('requires_calibration')->default(false);
            $table->date('last_calibration')->nullable();
            $table->date('next_calibration')->nullable();
            $table->string('supplier')->nullable();
            $table->string('supplier_contact')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['category', 'status']);
            $table->index(['status', 'condition']);
            $table->index('next_maintenance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};