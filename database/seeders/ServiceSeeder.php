<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $servicesByCategory = [
            'Companionship' => [
                'GFE',
                'Dinner Date',
                'Travel Companion',
                'Party Companion',
                'Overnight',
            ],
            'Massage' => [
                'Relaxing Massage',
                'Deep Tissue Massage',
                'Body to Body Massage',
                'Aromatherapy Massage',
            ],
            'Wellness' => [
                'Yoga Session',
                'Fitness Session',
                'Stress Relief Session',
            ],
            'Events' => [
                'Weekend Booking',
                'Outstation Booking',
                'Corporate Event Companion',
            ],
        ];

        foreach ($servicesByCategory as $categoryName => $services) {
            $category = ServiceCategory::query()->where('name', $categoryName)->first();

            if (! $category) {
                continue;
            }

            foreach ($services as $index => $serviceName) {
                Service::query()->updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'name' => $serviceName,
                    ],
                    [
                        'is_active' => true,
                        'sort_order' => $index + 1,
                    ]
                );
            }
        }
    }
}
