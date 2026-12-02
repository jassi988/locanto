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
                'name'             => 'Free',
                'slug'             => 'free',
                'description'      => 'Get started with basic listings',
                'price'            => 0,
                'currency'         => 'INR',
                'max_ads_per_day'  => 3,
                'ad_duration_days' => 30,
                'can_promote'      => false,
                'sort_order'       => 1,
                'is_active'        => true,
                'is_default'       => true,
                'features'         => [
                    '3 ads per day',
                    '30-day ad duration',
                    'Basic listing',
                    'WhatsApp contact button',
                ],
            ],
            [
                'name'             => 'Standard',
                'slug'             => 'standard',
                'description'      => 'More visibility for serious advertisers',
                'price'            => 299,
                'currency'         => 'INR',
                'max_ads_per_day'  => 10,
                'ad_duration_days' => 42,
                'can_promote'      => false,
                'sort_order'       => 2,
                'is_active'        => true,
                'is_default'       => false,
                'features'         => [
                    '10 ads per day',
                    '42-day ad duration',
                    'Priority listing',
                    'WhatsApp contact button',
                    'Ad analytics',
                ],
            ],
            [
                'name'             => 'Premium',
                'slug'             => 'premium',
                'description'      => 'Maximum exposure & promotion power',
                'price'            => 799,
                'currency'         => 'INR',
                'max_ads_per_day'  => 25,
                'ad_duration_days' => 60,
                'can_promote'      => true,
                'sort_order'       => 3,
                'is_active'        => true,
                'is_default'       => false,
                'features'         => [
                    '25 ads per day',
                    '60-day ad duration',
                    'Promoted / Top placement',
                    'WhatsApp + call button',
                    'Ad analytics',
                    'Priority support',
                ],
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