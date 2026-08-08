<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'price' => 0,
                'max_ads_per_day' => 3,
                'ad_duration_days' => 30,
                'is_active' => true,
                'is_default' => true,
            ],
            [
                'name' => 'Standard',
                'slug' => 'standard',
                'price' => 299,
                'max_ads_per_day' => 6,
                'ad_duration_days' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'price' => 799,
                'max_ads_per_day' => 10,
                'ad_duration_days' => 7,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}