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

            'Services' => [
                '69',
                'BDSM',
                'BLOW JOB',
                'COW GIRL STYLE',
                'DOMINATRIX',
                'FANTASY FUCKING',
                'FETISH',
                'FULL NUDE VIDEO CALL SERVICE',
                'GIRL FRIEND EXPERIENCE',
                'HAND JOB',
                'KISSING',
                'LAP DANCE',
                'MASSAGE',
                'MISSIONARY FUCKING',
                'PUSSY LICKING',
                'ROLE PLAYING',
                'STRIP TEASE',
                'THREESOME',
                'TIT FUCK',
                'VIDEO SERVICE',
            ],
        ];

        foreach ($servicesByCategory as $categoryName => $services) {
            $category = ServiceCategory::query()
                ->where('name', $categoryName)
                ->first();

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