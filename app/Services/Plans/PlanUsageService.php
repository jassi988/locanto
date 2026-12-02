<?php

namespace App\Services\Plans;

use App\Models\Ad;
use App\Models\PlanUsageCycle;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PlanUsageService
{
    protected int $windowHours = 24;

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

    /**
     * Number of ads this user has published in the last 24 hours
     * (rolling window, not calendar day).
     */
    public function adsPostedInWindow(User $user): int
    {
        return Ad::where('user_id', $user->id)
            ->whereNotIn('status', ['draft'])
            ->where('created_at', '>=', now()->subHours($this->windowHours))
            ->count();
    }

    public function nextSlotAvailableAt(User $user): ?Carbon
    {
        $oldest = Ad::where('user_id', $user->id)
            ->whereNotIn('status', ['draft'])
            ->where('created_at', '>=', now()->subHours($this->windowHours))
            ->orderBy('created_at', 'asc')
            ->first();

        return $oldest?->created_at->addHours($this->windowHours);
    }

    public function canPostAd(User $user): bool
    {
        $plan = $user->currentPlan;

        if (! $plan) {
            return false;
        }

        return $this->adsPostedInWindow($user) < $plan->max_ads_per_day;
    }

    public function remainingAds(User $user): int
    {
        $plan = $user->currentPlan;

        if (! $plan) {
            return 0;
        }

        return max(0, $plan->max_ads_per_day - $this->adsPostedInWindow($user));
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
        if ($this->canPostAd($user)) {
            return;
        }

        $plan = $user->currentPlan;
        $nextSlot = $this->nextSlotAvailableAt($user);

        $message = $nextSlot
            ? "You've reached your {$plan->name} plan limit of {$plan->max_ads_per_day} ads per day. You can post again after {$nextSlot->format('d M, h:i A')}."
            : "You've reached your {$plan->name} plan limit of {$plan->max_ads_per_day} ads per day.";

        abort(422, json_encode(['message' => $message, 'upgrade_required' => true]));
    }
}