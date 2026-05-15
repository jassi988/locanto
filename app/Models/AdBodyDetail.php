<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdBodyDetail extends Model
{
    protected $fillable = [
        'ad_id',
        'body_type',
        'hair_color',
        'breast_size',
        'breast_type',
        'height',
        'weight',
        'eye_color',
        'skin_tone',
    ];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
}
