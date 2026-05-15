<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Service extends Model
{
    protected $fillable = ['category_id', 'name', 'is_active', 'sort_order'];
    protected $casts    = ['is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class);
    }
    public function ads()
    {
        return $this->belongsToMany(Ad::class, 'ad_services');
    }

    public function scopeActive(Builder $q)
    {
        return $q->where('is_active', true);
    }
}
