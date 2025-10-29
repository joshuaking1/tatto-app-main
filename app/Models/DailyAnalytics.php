<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyAnalytics extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'total_revenue',
        'booking_revenue',
        'product_sales_revenue',
        'service_revenue',
        'commission_paid',
        'refunds',
        'tax_collected',
        'discounts_given',
        'total_transactions',
        'booking_transactions',
        'sale_transactions',
        'refund_transactions',
        'expense_transactions',
        'new_customers',
        'returning_customers',
        'total_customers_served',
        'average_transaction_value',
        'average_booking_value',
        'staff_hours_worked',
        'staff_commission_earned',
        'appointments_completed',
        'appointments_cancelled',
        'appointment_completion_rate',
        'service_breakdown',
        'staff_performance',
        'payment_method_breakdown',
        'items_sold',
        'items_restocked',
        'inventory_value',
        'low_stock_alerts',
        'equipment_usage_hours',
        'equipment_maintenance_count',
        'equipment_cost',
        'operating_expenses',
        'net_profit',
        'profit_margin',
        'peak_hours',
        'off_peak_hours',
        'apprentices_trained',
        'apprenticeship_hours',
        'apprenticeship_revenue',
        'customer_complaints',
        'customer_compliments',
        'customer_satisfaction_score',
        'rework_count',
        'walk_ins',
        'online_bookings',
        'referrals',
        'marketing_spend',
    ];

    protected $casts = [
        'date' => 'date',
        'service_breakdown' => 'array',
        'staff_performance' => 'array',
        'payment_method_breakdown' => 'array',
        'total_revenue' => 'decimal:2',
        'booking_revenue' => 'decimal:2',
        'product_sales_revenue' => 'decimal:2',
        'service_revenue' => 'decimal:2',
        'commission_paid' => 'decimal:2',
        'refunds' => 'decimal:2',
        'tax_collected' => 'decimal:2',
        'discounts_given' => 'decimal:2',
        'average_transaction_value' => 'decimal:2',
        'average_booking_value' => 'decimal:2',
        'staff_commission_earned' => 'decimal:2',
        'appointment_completion_rate' => 'decimal:2',
        'inventory_value' => 'decimal:2',
        'equipment_cost' => 'decimal:2',
        'operating_expenses' => 'decimal:2',
        'net_profit' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'apprenticeship_revenue' => 'decimal:2',
        'customer_satisfaction_score' => 'decimal:2',
        'marketing_spend' => 'decimal:2',
    ];

    /**
     * Scope for date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope for recent days
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('date', '>=', now()->subDays($days));
    }

    /**
     * Get daily growth rate
     */
    public function getGrowthRateAttribute(): float
    {
        $previousDay = self::where('date', $this->date->subDay())->first();
        if (!$previousDay || $previousDay->total_revenue == 0) {
            return 0;
        }
        
        return (($this->total_revenue - $previousDay->total_revenue) / $previousDay->total_revenue) * 100;
    }

    /**
     * Get profit margin percentage
     */
    public function getProfitMarginPercentageAttribute(): float
    {
        if ($this->total_revenue == 0) {
            return 0;
        }
        
        return ($this->net_profit / $this->total_revenue) * 100;
    }

    /**
     * Get customer retention rate
     */
    public function getCustomerRetentionRateAttribute(): float
    {
        if ($this->total_customers_served == 0) {
            return 0;
        }
        
        return ($this->returning_customers / $this->total_customers_served) * 100;
    }
}