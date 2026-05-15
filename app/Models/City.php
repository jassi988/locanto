<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = ['district_id', 'name', 'slug', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function fullName(): string
    {
        return $this->district?->state?->name
            ? "{$this->name}, {$this->district->name}, {$this->district->state->name}"
            : $this->name;
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }
    public function ads()
    {
        return $this->hasMany(Ad::class);
    }
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
