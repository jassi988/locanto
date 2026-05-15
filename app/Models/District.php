<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = ['state_id', 'external_id', 'name', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    public function cities()
    {
        return $this->hasMany(City::class);
    }
}
