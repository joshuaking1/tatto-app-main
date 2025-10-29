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
    Schema::create('walk_in_queues', function (Blueprint $table) {
        $table->id();
        $table->string('queue_number'); // e.g., A01, A02
        $table->foreignId('client_id')->constrained()->onDelete('cascade');
        $table->foreignId('artist_id')->nullable()->constrained()->onDelete('set null');
        $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
        $table->enum('status', ['waiting', 'serving', 'completed', 'cancelled'])->default('waiting');
        $table->timestamp('served_at')->nullable();
        $table->timestamps(); // `created_at` is when they joined the queue
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('walk_in_queues');
    }
};
