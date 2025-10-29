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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('bio')->nullable();
            $table->enum('role', ['artist', 'receptionist', 'manager', 'assistant', 'apprentice', 'other'])->default('artist');
            $table->string('specialization')->nullable(); // e.g., "Traditional Tattoos", "Piercings", "Front Desk"
            $table->decimal('commission_rate', 5, 2)->nullable(); // Only for artists and commission-based roles
            $table->decimal('hourly_rate', 8, 2)->nullable(); // For hourly staff
            $table->string('employee_id')->unique()->nullable(); // Employee ID number
            $table->date('hire_date')->nullable();
            $table->date('termination_date')->nullable();
            $table->text('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->text('address')->nullable();
            $table->string('social_security')->nullable(); // For payroll purposes
            $table->json('skills')->nullable(); // Array of skills/certifications
            $table->json('availability')->nullable(); // Working hours/days
            $table->boolean('is_active')->default(true);
            $table->boolean('can_book_appointments')->default(false); // Can they take bookings?
            $table->boolean('can_manage_inventory')->default(false); // Inventory access
            $table->boolean('can_manage_finances')->default(false); // Financial access
            $table->boolean('can_manage_staff')->default(false); // Staff management access
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};