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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->unique(); // Custom transaction ID
            $table->enum('type', ['booking', 'sale', 'refund', 'deposit', 'commission', 'expense', 'inventory_purchase', 'equipment_purchase', 'other']);
            $table->enum('status', ['pending', 'completed', 'cancelled', 'refunded']);
            $table->decimal('amount', 12, 2);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_method')->nullable(); // cash, card, mobile_money, bank_transfer
            $table->string('payment_reference')->nullable();
            $table->text('description')->nullable();
            $table->json('metadata')->nullable(); // Additional transaction data
            $table->unsignedBigInteger('client_id')->nullable();
            $table->unsignedBigInteger('staff_id')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('sale_id')->nullable();
            $table->timestamp('transaction_date');
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');
            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('set null');
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('set null');
            $table->foreign('sale_id')->references('id')->on('sales')->onDelete('set null');
            
            $table->index(['transaction_date', 'type']);
            $table->index(['staff_id', 'transaction_date']);
            $table->index(['client_id', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};