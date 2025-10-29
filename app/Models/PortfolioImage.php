<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioImage extends Model
{
    protected $fillable = ['artist_id', 'image_path', 'title', 'description'];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}
