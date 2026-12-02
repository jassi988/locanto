<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\JsonResponse;

class PlansController extends Controller
{
    public function index(): JsonResponse
    {
        $plans = Plan::active()
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'description', 'price', 'currency',
                   'max_ads_per_day', 'ad_duration_days', 'can_promote', 'features',
                   'is_default', 'sort_order']);

        $currentPlanId = auth()->user()?->current_plan_id;

        return response()->json([
            'plans'          => $plans,
            'current_plan_id' => $currentPlanId,
        ]);
    }
}
