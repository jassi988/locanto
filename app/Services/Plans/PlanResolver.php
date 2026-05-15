<?php

namespace App\Services\Plans;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PlanResolver
{
    public function assignDefaultPlan(User $user, string $source = 'default'): Plan
    {
        return DB::transaction(function () use ($user, $source) {
            $plan = Plan::defaultPlan();

            $user->forceFill([
                'current_plan_id' => $plan->id,
            ])->save();

            Subscription::query()
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->update([
                    'status' => 'expired',
                    'ends_at' => now(),
                ]);

            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'source' => $source,
                'starts_at' => now(),
                'ends_at' => null,
                'status' => 'active',
                'assigned_by' => null,
                'notes' => 'Default plan assigned automatically.',
            ]);

            return $plan;
        });
    }

    public function assignPlan(User $user, Plan $plan, string $source = 'admin_override', ?User $assignedBy = null, ?string $notes = null): Plan
    {
        return DB::transaction(function () use ($user, $plan, $source, $assignedBy, $notes) {
            Subscription::query()
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->update([
                    'status' => 'expired',
                    'ends_at' => now(),
                ]);

            $user->forceFill([
                'current_plan_id' => $plan->id,
            ])->save();

            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'source' => $source,
                'starts_at' => now(),
                'ends_at' => null,
                'status' => 'active',
                'assigned_by' => $assignedBy?->id,
                'notes' => $notes,
            ]);

            return $plan;
        });
    }

    public function ensureUserHasPlan(User $user): Plan
    {
        if ($user->currentPlan) {
            return $user->currentPlan;
        }

        return $this->assignDefaultPlan($user, 'migration');
    }
}
