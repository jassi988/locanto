<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Companionship', 'sort_order' => 1],
            ['name' => 'Massage', 'sort_order' => 2],
            ['name' => 'Wellness', 'sort_order' => 3],
            ['name' => 'Events', 'sort_order' => 4],
        ];

        foreach ($categories as $category) {
            ServiceCategory::query()->updateOrCreate(
                ['name' => $category['name']],
                [
                    'sort_order' => $category['sort_order'],
                ]
            );
        }
    }
}
