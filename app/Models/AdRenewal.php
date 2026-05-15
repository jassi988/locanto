<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdRenewal extends Model
{
    protected $fillable = ['ad_id', 'user_id', 'renewed_by', 'added_days', 'note'];

    protected $casts = [
        'added_days' => 'integer',
    ];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function renewedBy()
    {
        return $this->belongsTo(User::class, 'renewed_by');
    }
}
