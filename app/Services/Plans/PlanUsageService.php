<?php

namespace App\Services\Plans;

use App\Models\PlanUsageCycle;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PlanUsageService
{
    public function currentCycleFor(User $user): PlanUsageCycle
    {
        $plan = $user->currentPlan;

        abort_unless($plan, 422, 'A posting plan is required.');

        $cycleStart = now()->startOfMonth()->toDateString();
        $cycleEnd = now()->endOfMonth()->toDateString();

        return PlanUsageCycle::firstOrCreate(
            [
                'user_id' => $user->id,
                'cycle_start' => $cycleStart,
                'cycle_end' => $cycleEnd,
            ],
            [
                'plan_id' => $plan->id,
                'ads_posted_count' => 0,
                'promotions_used_count' => 0,
            ]
        );
    }

    public function canPostAd(User $user): bool
    {
        $plan = $user->currentPlan;

        if (! $plan) {
            return false;
        }

        $cycle = $this->currentCycleFor($user);

        return $cycle->ads_posted_count < $plan->max_ads_per_month;
    }

    public function remainingAds(User $user): int
    {
        $plan = $user->currentPlan;

        if (! $plan) {
            return 0;
        }

        $cycle = $this->currentCycleFor($user);

        return max(0, $plan->max_ads_per_month - $cycle->ads_posted_count);
    }

    public function recordPublishedAd(User $user): PlanUsageCycle
    {
        return DB::transaction(function () use ($user) {
            $cycle = $this->currentCycleFor($user);
            $cycle->increment('ads_posted_count');
            $cycle->refresh();

            return $cycle;
        });
    }

    public function ensureCanPostAd(User $user): void
    {
        abort_unless($this->canPostAd($user), 422, 'Your current plan has reached its monthly ad limit.');
    }
}
