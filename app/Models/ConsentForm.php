<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsentForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'client_id',
        'signature_path',
        'form_content_hash',
        'ip_address',
        'user_agent',
        'form_data', // Add this
    ];

    protected $casts = [
        'form_data' => 'array', // Add this
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}