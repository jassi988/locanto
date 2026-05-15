<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Starter plan for new users.',
                'max_ads_per_month' => 3,
                'ad_duration_days' => 30,
                'can_promote' => false,
                'price' => 0,
                'currency' => 'INR',
                'features' => ['basic_search_visibility' => true],
                'is_default' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Plus',
                'slug' => 'plus',
                'description' => 'More ad capacity and promotion access.',
                'max_ads_per_month' => 15,
                'ad_duration_days' => 45,
                'can_promote' => true,
                'price' => 499,
                'currency' => 'INR',
                'features' => ['priority_support' => true],
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'description' => 'High-volume plan for frequent posters.',
                'max_ads_per_month' => 50,
                'ad_duration_days' => 60,
                'can_promote' => true,
                'price' => 1499,
                'currency' => 'INR',
                'features' => ['priority_support' => true, 'bulk_tools' => true],
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $attributes) {
            Plan::updateOrCreate(['slug' => $attributes['slug']], $attributes);
        }
    }
}
