<?php

namespace App\Http\Controllers\Ad;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ad\StoreAdRequest;
use App\Http\Requests\Ad\UpdateAdRequest;
use App\Models\Ad;
use App\Models\AdImage;
use App\Models\AdSetting;
use App\Models\ServiceCategory;
use App\Models\State;
use App\Services\Plans\PlanUsageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdController extends Controller
{
    public function __construct(private readonly PlanUsageService $planUsageService)
    {
    }

    // ── List user's own ads ───────────────────────────────────────────────────
    public function index(Request $request)
    {
        $status = $request->get('status', 'active');

        $ads = Ad::where('user_id', auth()->id())
            ->with(['district.state', 'coverImage'])
            ->when($status === 'promoted', fn($q) => $q->where('is_promoted', true))
            ->when($status !== 'promoted' && $status !== 'all', fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10);

        return view('ads.index', compact('ads', 'status'));
    }

    // ── Show create form ──────────────────────────────────────────────────────
    public function create()
    {
        $this->planUsageService->ensureCanPostAd(auth()->user());

        $settings   = AdSetting::get();
        $states     = State::where('is_active', true)
                        ->with(['districts' => fn($q) => $q->where('is_active', true)->orderBy('name')])
                        ->orderBy('name')
                        ->get();
        $categories = ServiceCategory::with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
                        ->orderBy('sort_order')
                        ->get();

        return view('ads.create', compact('settings', 'states', 'categories'));
    }

    // ── Store new ad ──────────────────────────────────────────────────────────
    public function store(StoreAdRequest $request)
    {
        if ($request->action === 'publish') {
            $this->planUsageService->ensureCanPostAd(auth()->user());
        }

        $ad = null;
        $publishedNow = false;

        DB::transaction(function () use ($request, &$ad, &$publishedNow) {
            $settings = AdSetting::get();
            $plan = auth()->user()->currentPlan;

            // ── 1. Create ad ──────────────────────────────────────────────────
            $ad = Ad::create([
                'user_id'         => auth()->id(),
                'district_id'     => $request->integer('district_id'),
                'title'           => $request->title,
                'description'     => $this->sanitizeDescription($request->description),
                'name'            => $request->name,
                'gender'          => $request->gender,
                'nationality'     => $request->nationality,
                'ethnicity'       => $request->ethnicity,
                'age'             => $request->age,
                'whatsapp_number' => $request->whatsapp_number,
                'alt_contact'     => $request->alt_contact,
                'plan_id'         => $plan?->id,
                'active_days'     => $plan?->ad_duration_days,
                'status'          => 'draft',
            ]);

            // ── 2. Upload images ──────────────────────────────────────────────
            if ($request->hasFile('images')) {
                $this->handleImageUpload($ad, $request->file('images'), $settings->max_images);
            }

            // ── 3. Attach services ────────────────────────────────────────────
            if ($request->filled('services')) {
                $ad->services()->sync($request->services);
            }

            // ── 4. Optional body details ──────────────────────────────────────
            $bodyFields = ['body_type','hair_color','breast_size','breast_type','height','weight','eye_color','skin_tone'];
            $bodyData   = array_filter($request->only($bodyFields));
            if (!empty($bodyData)) {
                $ad->bodyDetail()->create($bodyData);
            }

            // ── 5. Publish or keep as draft ───────────────────────────────────
            if ($request->action === 'publish') {
                $ad->publish();
                $publishedNow = true;
            }
        });

        if ($publishedNow) {
            $this->planUsageService->recordPublishedAd(auth()->user());
        }

        return redirect()->route('ads.show', $ad)
            ->with('success', $request->action === 'publish'
                ? 'Ad published successfully!'
                : 'Ad saved as draft.');
    }

    // ── Show single ad (public) ───────────────────────────────────────────────
    public function show(Ad $ad)
    {
        abort_unless($ad->status === 'active' && !$ad->isExpired(), 404);

        $ad->incrementView();
        $ad->load(['district.state', 'images', 'services.category', 'bodyDetail', 'user']);

        $providerActiveAdsCount = Ad::where('user_id', $ad->user_id)
            ->where('status', 'active')
            ->count();

        return view('ads.show', compact('ad', 'providerActiveAdsCount'));
    }

    // ── Show edit form ────────────────────────────────────────────────────────
    public function edit(Ad $ad)
    {
        $this->authorizeAd($ad);
        abort_if($ad->status === 'expired', 403, 'Expired ads cannot be edited.');

        $settings   = AdSetting::get();
        $states     = State::where('is_active', true)
                        ->with(['districts' => fn($q) => $q->where('is_active', true)->orderBy('name')])
                        ->orderBy('name')
                        ->get();
        $categories = ServiceCategory::with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
                        ->orderBy('sort_order')
                        ->get();
        $selected   = $ad->services->pluck('id')->toArray();

        $ad->load(['images', 'bodyDetail', 'district.state']);

        return view('ads.edit', compact('ad', 'settings', 'states', 'categories', 'selected'));
    }

    // ── Update ad ─────────────────────────────────────────────────────────────
    public function update(UpdateAdRequest $request, Ad $ad)
    {
        $this->authorizeAd($ad);

        DB::transaction(function () use ($request, $ad) {
            $settings = AdSetting::get();

            $ad->update([
                'district_id'     => $request->integer('district_id'),
                'title'           => $request->title,
                'description'     => $this->sanitizeDescription($request->description),
                'name'            => $request->name,
                'gender'          => $request->gender,
                'nationality'     => $request->nationality,
                'ethnicity'       => $request->ethnicity,
                'age'             => $request->age,
                'whatsapp_number' => $request->whatsapp_number,
                'alt_contact'     => $request->alt_contact,
            ]);

            // Remove deleted images
            $keepIds = $request->input('existing_images', []);
            $ad->images()->whereNotIn('id', $keepIds)->each(function (AdImage $img) {
                Storage::disk('public')->delete($img->path);
                Storage::disk('public')->delete($img->thumbnail_path);
                $img->delete();
            });

            // Upload new images
            if ($request->hasFile('images')) {
                $currentCount = $ad->images()->count();
                $remaining    = $settings->max_images - $currentCount;
                if ($remaining > 0) {
                    $this->handleImageUpload($ad, $request->file('images'), $remaining);
                }
            }

            // Sync services
            if ($request->filled('services')) {
                $ad->services()->sync($request->services);
            }

            // Update body details
            $bodyFields = ['body_type','hair_color','breast_size','breast_type','height','weight','eye_color','skin_tone'];
            $bodyData   = array_filter($request->only($bodyFields));
            if (!empty($bodyData)) {
                $ad->bodyDetail()->updateOrCreate(['ad_id' => $ad->id], $bodyData);
            }

            if ($request->action === 'publish' && $ad->isDraft()) {
                $this->planUsageService->ensureCanPostAd(auth()->user());
                $ad->publish();
                $this->planUsageService->recordPublishedAd(auth()->user());
            }
        });

        return redirect()->route('ads.show', $ad)->with('success', 'Ad updated successfully!');
    }

    // ── Delete ad ─────────────────────────────────────────────────────────────
    public function destroy(Ad $ad)
    {
        $this->authorizeAd($ad);

        $ad->images->each(function (AdImage $img) {
            Storage::disk('public')->delete($img->path);
            Storage::disk('public')->delete($img->thumbnail_path);
        });

        $ad->delete();

        return redirect()->route('ads.index')->with('success', 'Ad deleted.');
    }

    // ── Pause / Resume ────────────────────────────────────────────────────────
    public function pause(Ad $ad)
    {
        $this->authorizeAd($ad);
        abort_if($ad->status !== 'active', 403);
        $ad->pause();
        return back()->with('success', 'Ad paused.');
    }

    public function resume(Ad $ad)
    {
        $this->authorizeAd($ad);
        abort_if($ad->status !== 'paused', 403);
        $ad->resume();
        return back()->with('success', 'Ad resumed.');
    }

    // ── Track WhatsApp click ──────────────────────────────────────────────────
    public function trackContact(Ad $ad)
    {
        $ad->incrementContactClick();
        return response()->json([
            'whatsapp' => $ad->whatsapp_number,
            'alt_contact' => $ad->alt_contact,
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════════════
    //  PRIVATE HELPERS
    // ═══════════════════════════════════════════════════════════════════════════

    private function handleImageUpload(Ad $ad, array $files, int $max): void
    {
        $files   = array_slice($files, 0, $max);
        $isFirst = $ad->images()->count() === 0;

        foreach ($files as $index => $file) {
            $extension = strtolower((string) $file->getClientOriginalExtension());
            $extension = $extension !== '' ? $extension : 'jpg';
            $filename  = Str::uuid() . '.' . $extension;

            // Store original
            $file->storeAs('ads/original', $filename, 'public');

            $storedPath = 'ads/original/' . $filename;

            $ad->images()->create([
                'path'           => $storedPath,
                'thumbnail_path' => $storedPath,
                'sort_order'     => $ad->images()->count() + $index,
                'is_cover'       => $isFirst && $index === 0,
            ]);
        }
    }

    private function authorizeAd(Ad $ad): void
    {
        abort_if($ad->user_id !== auth()->id() && !auth()->user()->isAdmin(), 403);
    }

    /**
     * The description field now stores rich-text HTML from the ad wizard's
     * editor. Since this is user-submitted content (and the endpoint can be
     * hit directly, bypassing the client-side editor), it must be sanitized
     * before it's ever saved — never trust HTML from the request.
     *
     * Only a small whitelist of pure formatting tags is allowed, and no tag
     * is permitted to carry any attributes at all (this also removes the
     * javascript: URL / onclick-handler vectors without needing a full HTML
     * purifier library).
     */
    private function sanitizeDescription(?string $html): string
    {
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li>';
        $clean = strip_tags((string) $html, $allowedTags);

        // Strip every attribute from the remaining allowed tags.
        $clean = preg_replace('/<([a-z]+)\b[^>]*>/i', '<$1>', $clean);

        return trim($clean);
    }

}