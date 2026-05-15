<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'max_ads_per_month',
        'ad_duration_days',
        'can_promote',
        'price',
        'currency',
        'features',
        'is_default',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'features'   => 'array',
        'can_promote' => 'boolean',
        'is_default' => 'boolean',
        'is_active'  => 'boolean',
        'price'      => 'decimal:2',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'current_plan_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function usageCycles()
    {
        return $this->hasMany(PlanUsageCycle::class);
    }

    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault(Builder $query)
    {
        return $query->where('is_default', true);
    }

    public static function defaultPlan(): self
    {
        return static::default()->firstOrFail();
    }
}
