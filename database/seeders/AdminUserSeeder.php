<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultPlan = Plan::defaultPlan();

        $admin = User::updateOrCreate(
            ['email' => 'admin@Deep Escorts.test'],
            [
                'name' => 'Deep Escorts Admin',
                'phone' => null,
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'current_plan_id' => $defaultPlan->id,
                'email_verified_at' => now(),
            ]
        );

        Subscription::updateOrCreate(
            [
                'user_id' => $admin->id,
                'plan_id' => $defaultPlan->id,
                'status' => 'active',
            ],
            [
                'source' => 'migration',
                'starts_at' => now()->startOfMonth(),
                'ends_at' => null,
                'assigned_by' => null,
                'notes' => 'Default plan assigned during bootstrap seeding.',
            ]
        );
    }
}
