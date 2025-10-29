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
    Schema::create('consent_forms', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->constrained()->onDelete('cascade');
        $table->foreignId('client_id')->constrained()->onDelete('cascade');
        
        // Store the path to the saved signature image file
        $table->string('signature_path'); 
        
        // Store a hash of the form content to ensure it hasn't been tampered with
        $table->string('form_content_hash'); 
        
        // Store the client's IP address and user agent for legal traceability
        $table->ipAddress('ip_address');
        $table->text('user_agent');

        $table->timestamps(); // The created_at timestamp serves as the signing date
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consent_forms');
    }
};
