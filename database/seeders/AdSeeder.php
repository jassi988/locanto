<?php

namespace Database\Seeders;

use App\Models\Ad;
use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdSeeder extends Seeder
{
    public function run()
    {
        $cities = City::all(); // Fetch all active cities.

        foreach ($cities as $city) {
            for ($i = 1; $i <= 20; $i++) {
                Ad::create([
    'user_id' => 1, // Default user or update with logic.
    'city_id' => (int) $city->id,

    // Realistic Ad Info
    'title' => "Premium Escort Services in {$city->name} - {$i}",
    'description' => "Discover premium escort services in {$city->name}. Our carefully selected professionals guarantee an unforgettable experience.",
    'slug' => Str::slug("Premium Escort Services {$city->name} {$i} " . uniqid()),

    // Personal Info
    'name' => ['Sophia', 'Liam', 'Emma', 'Noah', 'Olivia'][array_rand(['Sophia', 'Liam', 'Emma', 'Noah', 'Olivia'])],
    'gender' => ['female', 'male', 'transgender'][array_rand(['female', 'male', 'transgender'])],
    'nationality' => ['American', 'Canadian', 'Indian', 'British'][array_rand(['American', 'Canadian', 'Indian', 'British'])],
    'ethnicity' => ['Asian', 'Caucasian', 'African', 'Hispanic'][array_rand(['Asian', 'Caucasian', 'African', 'Hispanic'])],
    'age' => rand(21, 40),

    // Contact Info
    'whatsapp_number' => '+91' . rand(7000000000, 9999999999),
    'alt_contact' => '+91' . rand(6000000000, 7999999999),

    // Ad Lifecycle
    'status' => rand(0, 1) ? 'active' : 'expired',
    'published_at' => now()->subDays(rand(1, 15)),
    'expires_at' => now()->addDays(rand(-10, 30)), // Older ads may already be expired

    // Promotion & Analytics
    'is_promoted' => (bool) rand(0, 1),
    'views_count' => rand(15, 500),
    'contact_clicks' => rand(5, 50),

    // Admin Info
    'sort_order' => $i,
    'rejection_reason' => null,
    'approved_by' => 1,
    'approved_at' => now(),
]);
            }
        }
    }
}
