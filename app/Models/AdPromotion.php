<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdPromotion extends Model
{
    protected $fillable = ['ad_id', 'user_id', 'plan_name', 'amount', 'payment_ref', 'payment_status', 'starts_at', 'ends_at'];
    protected $casts    = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'amount' => 'decimal:2'];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
