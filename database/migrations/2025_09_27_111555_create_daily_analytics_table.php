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
        Schema::create('daily_analytics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            
            // Revenue Analytics
            $table->decimal('total_revenue', 12, 2)->default(0);
            $table->decimal('booking_revenue', 12, 2)->default(0);
            $table->decimal('product_sales_revenue', 12, 2)->default(0);
            $table->decimal('service_revenue', 12, 2)->default(0);
            $table->decimal('commission_paid', 12, 2)->default(0);
            $table->decimal('refunds', 12, 2)->default(0);
            $table->decimal('tax_collected', 12, 2)->default(0);
            $table->decimal('discounts_given', 12, 2)->default(0);
            
            // Transaction Counts
            $table->integer('total_transactions')->default(0);
            $table->integer('booking_transactions')->default(0);
            $table->integer('sale_transactions')->default(0);
            $table->integer('refund_transactions')->default(0);
            $table->integer('expense_transactions')->default(0);
            
            // Customer Analytics
            $table->integer('new_customers')->default(0);
            $table->integer('returning_customers')->default(0);
            $table->integer('total_customers_served')->default(0);
            $table->decimal('average_transaction_value', 10, 2)->default(0);
            $table->decimal('average_booking_value', 10, 2)->default(0);
            
            // Staff Performance
            $table->integer('staff_hours_worked')->default(0);
            $table->decimal('staff_commission_earned', 12, 2)->default(0);
            $table->integer('appointments_completed')->default(0);
            $table->integer('appointments_cancelled')->default(0);
            $table->decimal('appointment_completion_rate', 5, 2)->default(0);
            
            // Service Analytics
            $table->json('service_breakdown')->nullable(); // Service type counts and revenue
            $table->json('staff_performance')->nullable(); // Individual staff performance data
            $table->json('payment_method_breakdown')->nullable(); // Payment method distribution
            
            // Inventory Analytics
            $table->integer('items_sold')->default(0);
            $table->integer('items_restocked')->default(0);
            $table->decimal('inventory_value', 12, 2)->default(0);
            $table->integer('low_stock_alerts')->default(0);
            
            // Equipment & Tools
            $table->integer('equipment_usage_hours')->default(0);
            $table->integer('equipment_maintenance_count')->default(0);
            $table->decimal('equipment_cost', 12, 2)->default(0);
            
            // Operational Metrics
            $table->decimal('operating_expenses', 12, 2)->default(0);
            $table->decimal('net_profit', 12, 2)->default(0);
            $table->decimal('profit_margin', 5, 2)->default(0);
            $table->integer('peak_hours')->default(0);
            $table->integer('off_peak_hours')->default(0);
            
            // Apprenticeship Analytics
            $table->integer('apprentices_trained')->default(0);
            $table->integer('apprenticeship_hours')->default(0);
            $table->decimal('apprenticeship_revenue', 12, 2)->default(0);
            
            // Quality Metrics
            $table->integer('customer_complaints')->default(0);
            $table->integer('customer_compliments')->default(0);
            $table->decimal('customer_satisfaction_score', 3, 2)->default(0);
            $table->integer('rework_count')->default(0);
            
            // Marketing Analytics
            $table->integer('walk_ins')->default(0);
            $table->integer('online_bookings')->default(0);
            $table->integer('referrals')->default(0);
            $table->decimal('marketing_spend', 12, 2)->default(0);
            
            $table->timestamps();
            
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_analytics');
    }
};