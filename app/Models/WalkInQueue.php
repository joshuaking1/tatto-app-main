<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalkInQueue extends Model
{
    use HasFactory;
    protected $fillable = ['queue_number', 'client_id', 'artist_id', 'service_id', 'status', 'served_at'];

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function artist(): BelongsTo { return $this->belongsTo(Artist::class); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
}