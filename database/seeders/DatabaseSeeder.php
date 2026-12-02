<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PlanSeeder::class,
            AdSettingSeeder::class,
            ServiceCategorySeeder::class,
            ServiceSeeder::class,
            AdSeeder::class,
            CountrySeeder::class,
        ]);

        $defaultPlan = Plan::defaultPlan();

        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'current_plan_id' => $defaultPlan->id,
                'email_verified_at' => now(),
            ]
        );

        if (! $user->current_plan_id) {
            $user->update(['current_plan_id' => $defaultPlan->id]);
        }

        Subscription::firstOrCreate(
            [
                'user_id' => $user->id,
                'plan_id' => $defaultPlan->id,
                'status' => 'active',
            ],
            [
                'source' => 'default',
                'starts_at' => now()->startOfMonth(),
                'ends_at' => null,
                'assigned_by' => null,
                'notes' => 'Default seeded subscription.',
            ]
        );
    }
}
