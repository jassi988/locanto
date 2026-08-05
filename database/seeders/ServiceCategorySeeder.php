<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Services', 'sort_order' => 1],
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
