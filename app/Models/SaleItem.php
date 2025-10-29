<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SaleItem extends Model
{
    use HasFactory;
    protected $fillable = ['sale_id', 'saleable_id', 'saleable_type', 'description', 'quantity', 'unit_price', 'total_price'];

    public function saleable(): MorphTo
    {
        return $this->morphTo();
    }
}