<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'type',
        'status',
        'amount',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'payment_method',
        'payment_reference',
        'description',
        'metadata',
        'client_id',
        'staff_id',
        'booking_id',
        'sale_id',
        'transaction_date',
    ];

    protected $casts = [
        'metadata' => 'array',
        'transaction_date' => 'datetime',
        'amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Scope for daily transactions
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('transaction_date', $date);
    }

    /**
     * Scope for transaction type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for completed transactions
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Get transaction type display name
     */
    public function getTypeDisplayAttribute(): string
    {
        return match($this->type) {
            'booking' => 'Booking Payment',
            'sale' => 'Product Sale',
            'refund' => 'Refund',
            'deposit' => 'Deposit',
            'commission' => 'Commission',
            'expense' => 'Expense',
            'inventory_purchase' => 'Inventory Purchase',
            'equipment_purchase' => 'Equipment Purchase',
            'other' => 'Other',
            default => ucfirst($this->type),
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'yellow',
            'completed' => 'green',
            'cancelled' => 'red',
            'refunded' => 'blue',
            default => 'gray',
        };
    }
}