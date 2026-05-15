<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = ['name', 'code', 'external_id', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function districts()
    {
        return $this->hasMany(District::class);
    }
}
