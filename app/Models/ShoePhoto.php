<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ShoePhoto extends Model
{
    protected $fillable = ['shoe_id', 'path'];

    public function shoe()
    {
        return $this->belongsTo(Shoe::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
