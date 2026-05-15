<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    protected $fillable = ['name', 'sort_order'];

    public function activeServices()
    {
        return $this->hasMany(Service::class, 'category_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }


    public function services()
    {
        return $this->hasMany(Service::class, 'category_id')->orderBy('sort_order');
    }
}
