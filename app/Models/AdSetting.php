<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdSetting extends Model
{
    protected $fillable = [
        'min_images',
        'max_images',
        'search_page_size',
        'require_approval',
        'promoted_first_in_search',
    ];

    protected $casts = [
        'require_approval'         => 'boolean',
        'promoted_first_in_search' => 'boolean',
    ];

    public static function get(): self
    {
        return \Illuminate\Support\Facades\Cache::rememberForever('ad_settings', function () {
            return static::firstOrCreate(['id' => 1], [
                'min_images'               => 2,
                'max_images'               => 15,
                'search_page_size'         => 20,
                'require_approval'         => false,
                'promoted_first_in_search' => true,
            ]);
        });
    }

    protected static function booted()
    {
        static::updated(fn () => \Illuminate\Support\Facades\Cache::forget('ad_settings'));
    }
}
