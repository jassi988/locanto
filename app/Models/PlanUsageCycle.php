<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanUsageCycle extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'cycle_start',
        'cycle_end',
        'ads_posted_count',
        'promotions_used_count',
    ];

    protected $casts = [
        'cycle_start' => 'date',
        'cycle_end'   => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function containsToday(): bool
    {
        $today = now()->toDateString();

        return $this->cycle_start->toDateString() <= $today
            && $this->cycle_end->toDateString() >= $today;
    }
}
