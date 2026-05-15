<?php

namespace Database\Seeders;

use App\Models\AdSetting;
use Illuminate\Database\Seeder;

class AdSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AdSetting::updateOrCreate(
            ['id' => 1],
            [
                'min_images' => 2,
                'max_images' => 15,
                'search_page_size' => 20,
                'require_approval' => false,
                'promoted_first_in_search' => true,
            ]
        );
    }
}
