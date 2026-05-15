<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdReport extends Model
{
    protected $fillable = ['ad_id', 'reported_by', 'reason', 'description', 'status', 'resolved_by', 'resolved_at'];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
