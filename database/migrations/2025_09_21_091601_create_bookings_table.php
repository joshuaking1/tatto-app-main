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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();

        // Foreign keys to link our models
        $table->foreignId('artist_id')->constrained()->onDelete('cascade');
        $table->foreignId('service_id')->constrained()->onDelete('cascade');
        
        // For now, we'll just store the client's name. We'll build a full CRM later.
        $table->string('client_name');
        $table->string('client_phone')->nullable();

        // The actual date and time for the booking
        $table->dateTime('start_time');
        $table->dateTime('end_time');

        // Notes for the booking (e.g., design details)
        $table->text('notes')->nullable();
        
        // The booking status
        $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
