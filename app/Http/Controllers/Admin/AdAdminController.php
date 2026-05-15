<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\AdRenewal;
use App\Models\AdSetting;
use Illuminate\Http\Request;

class AdAdminController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(function ($request, $next) {
    //         abort_if(!auth()->user()->isAdmin(), 403);
    //         return $next($request);
    //     });
    // }

    // ── Admin: list all ads with filters ─────────────────────────────────────
    public function index(Request $request)
    {
        $ads = Ad::with(['user', 'district.state'])
            ->when($request->status,  fn($q) => $q->where('status', $request->status))
            ->when($request->district_id, fn($q) => $q->where('district_id', $request->district_id))
            ->when($request->state_id, fn($q) => $q->whereHas('district', fn($d) => $d->where('state_id', $request->state_id)))
            ->when($request->search,  fn($q) => $q->where('title', 'like', "%{$request->search}%")
                                                    ->orWhere('name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(20);

        $counts = [
            'all'      => Ad::count(),
            'pending'  => Ad::pending()->count(),
            'active'   => Ad::active()->count(),
            'paused'   => Ad::where('status','paused')->count(),
            'promoted' => Ad::where('status','promoted')->count(),
            'expired'  => Ad::expired()->count(),
            'rejected' => Ad::where('status','rejected')->count(),
            'draft'    => Ad::draft()->count(),
        ];

        return view('ads.index', compact('ads', 'counts'));
    }

    // ── Admin: approve ad ─────────────────────────────────────────────────────
    public function approve(Ad $ad)
    {
        abort_if($ad->status !== 'pending', 403);
        $ad->update([
            'status'      => 'active',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return back()->with('success', "Ad #{$ad->id} approved.");
    }

    // ── Admin: reject ad ──────────────────────────────────────────────────────
    public function reject(Request $request, Ad $ad)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $ad->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->reason,
        ]);
        return back()->with('success', "Ad #{$ad->id} rejected.");
    }

    // ── Admin: renew / extend ad days ─────────────────────────────────────────
    public function renew(Request $request, Ad $ad)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365',
            'note' => 'nullable|string|max:255',
        ]);

        AdRenewal::create([
            'ad_id'      => $ad->id,
            'user_id'    => $ad->user_id,
            'renewed_by' => auth()->id(),
            'added_days' => $request->days,
            'note'       => $request->note,
        ]);

        $newExpiry = ($ad->expires_at ?? now())->addDays($request->days);
        $ad->update([
            'expires_at'  => $newExpiry,
            'active_days' => $ad->active_days + $request->days,
            'status'      => $ad->status === 'expired' ? 'active' : $ad->status,
        ]);

        return back()->with('success', "Ad renewed by {$request->days} days. New expiry: {$newExpiry->format('d M Y')}");
    }

    // ── Admin: promote ad ─────────────────────────────────────────────────────
    public function promote(Request $request, Ad $ad)
    {
        $settings = AdSetting::get();
        $days     = $request->input('days', $settings->promotion_days);

        $ad->update([
            'is_promoted'    => true,
            'promoted_at'    => now(),
            'promoted_until' => now()->addDays($days),
            'status'         => 'promoted',
        ]);

        return back()->with('success', "Ad promoted for {$days} days.");
    }

    // ── Admin: force expire ───────────────────────────────────────────────────
    public function forceExpire(Ad $ad)
    {
        $ad->expire();
        return back()->with('success', "Ad #{$ad->id} expired.");
    }

    // ── Admin: update global settings ─────────────────────────────────────────
    public function settings()
    {
        $settings = AdSetting::get();
        return view('admin.ads.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'default_active_days' => 'required|integer|min:1|max:365',
            'min_images'          => 'required|integer|min:1|max:5',
            'max_images'          => 'required|integer|min:2|max:20',
            'max_ads_per_user'    => 'required|integer|min:1|max:50',
            'promotion_days'      => 'required|integer|min:1|max:90',
            'promotion_price'     => 'required|numeric|min:0',
            'require_approval'    => 'boolean',
        ]);

        AdSetting::get()->update($request->validated());

        return back()->with('success', 'Settings updated.');
    }

    // app/Http/Controllers/Admin/AdAdminController.php

    public function createads()
    {
        $settings   = AdSetting::get();
        $states     = \App\Models\State::where('is_active', true)
                        ->with(['districts' => function($q) {
                            $q->where('is_active', true)->orderBy('name');
                        }])
                        ->orderBy('name')
                        ->get();
        $categories = \App\Models\ServiceCategory::with(['services' => function($q) {
                            $q->where('is_active', true)->orderBy('sort_order');
                        }])
                        ->orderBy('sort_order')
                        ->get();

        return view('ads.create', compact('settings', 'states', 'categories'));
    }
}

