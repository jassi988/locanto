<?php

namespace App\Services\Plans;

use App\Models\User;

class PlanContext
{
    public function __construct(
        private readonly PlanResolver $resolver,
        private readonly PlanUsageService $usage,
    ) {
    }

    public function bootstrap(User $user): array
    {
        $plan = $this->resolver->ensureUserHasPlan($user);
        $cycle = $this->usage->currentCycleFor($user);

        return [
            'plan' => $plan,
            'cycle' => $cycle,
            'remaining_ads' => max(0, $plan->max_ads_per_month - $cycle->ads_posted_count),
        ];
    }
}
