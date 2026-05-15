<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdImage extends Model
{
    protected $fillable = ['ad_id', 'path', 'thumbnail_path', 'sort_order', 'is_cover'];
    protected $casts    = ['is_cover' => 'boolean'];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    public function getThumbnailUrlAttribute(): string
    {
        return asset('storage/' . ($this->thumbnail_path ?? $this->path));
    }
}
