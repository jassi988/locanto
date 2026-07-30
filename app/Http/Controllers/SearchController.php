<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdSetting;
use App\Models\ServiceCategory;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $settings = AdSetting::get();
        $defaultSort = $settings->promoted_first_in_search ? 'promoted' : 'latest';
        $stateId = $request->query('state_id');

        if (! $stateId && $request->filled('state')) {
            $stateId = State::query()
                ->where('name', $request->query('state'))
                ->value('id');
        }

        $filters = [
            'q' => (string) $request->query('q', ''),
            'state' => (string) $request->query('state', ''),
            'state_id' => $stateId,
            'district_id' => $request->query('district_id'),
            'service_category_id' => $request->query('service_category_id'),
            'service_id' => $request->query('service_id'),
            'featured' => $request->boolean('featured'),
            'age_min' => $request->query('age_min'),
            'age_max' => $request->query('age_max'),
            'user_id' => $request->query('user_id'),
            'sort' => (string) $request->query('sort', $defaultSort),
        ];

        $isDiscoverMode = ! $request->filled('q')
            && ! $filters['state_id']
            && ! $request->filled('district_id')
            && ! $request->filled('service_category_id')
            && ! $request->filled('service_id')
            && ! $filters['featured']
            && ! $request->filled('age_min')
            && ! $request->filled('age_max')
            && ! $request->filled('user_id');

        $query = Ad::query()
            ->with(['district.state', 'coverImage', 'images', 'services.category'])
            ->searchable()
            ->when($request->filled('q'), function ($builder) use ($request) {
                $term = trim((string) $request->string('q'));

                $builder->where(function ($query) use ($term) {
                    $query->where('title', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->when($filters['state_id'], function ($builder) use ($filters) {
                $builder->whereHas('district.state', fn ($query) => $query->whereKey((int) $filters['state_id']));
            })
            ->when($request->filled('district_id'), function ($builder) use ($request) {
                $builder->where('district_id', $request->integer('district_id'));
            })
            ->when($request->filled('service_category_id'), function ($builder) use ($request) {
                $builder->whereHas('services', fn ($query) => $query->where('category_id', $request->integer('service_category_id')));
            })
            ->when($request->filled('service_id'), function ($builder) use ($request) {
                $builder->whereHas('services', fn ($query) => $query->whereKey($request->integer('service_id')));
            })
            ->when($filters['featured'], function ($builder) {
                $builder->where('is_promoted', true);
            })
            ->when($request->filled('age_min'), function ($builder) use ($request) {
                $builder->where('age', '>=', $request->integer('age_min'));
            })
            ->when($request->filled('age_max'), function ($builder) use ($request) {
                $builder->where('age', '<=', $request->integer('age_max'));
            })
            ->when($request->filled('user_id'), function ($builder) use ($request) {
                $builder->where('user_id', $request->integer('user_id'));
            });

        if ($filters['sort'] === 'most_viewed') {
            $query->orderByDesc('views_count')->orderByDesc('published_at');
        } elseif ($filters['sort'] === 'promoted') {
            $query->promotedFirst();
        } else {
            $query->latest('published_at');
        }

        $results = $query->paginate($settings->search_page_size)->withQueryString();

        $discoverAds = collect();

        if ($isDiscoverMode) {
            $discoverAds = Ad::query()
                ->with(['district.state', 'coverImage', 'images', 'services.category'])
                ->searchable()
                ->inRandomOrder()
                ->limit(12)
                ->get();
        }

        $payload = [
            'mode' => $isDiscoverMode ? 'discover' : 'results',
            'filters' => $filters,
            'discover_ads' => $discoverAds->map(fn (Ad $ad) => $this->transformAdCard($ad))->values(),
            'results' => $this->transformPaginator($results),
            'states' => Cache::remember('all_active_states', 3600, fn() => State::query()
                ->where('is_active', true)
                ->with(['districts' => fn ($query) => $query->where('is_active', true)->orderBy('name')])
                ->orderBy('name')
                ->get()),
            'service_categories' => Cache::remember('all_service_categories', 3600, fn() => ServiceCategory::query()
                ->with(['services' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->get()),
        ];

        if ($request->ajax()) {
            return response()->json($payload)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Vary', 'X-Requested-With, Accept');
        }

        $props = $payload;

        return view('app.search', compact('props'));
    }

    private function transformPaginator(LengthAwarePaginator $paginator): array
    {
        return [
            'data' => $paginator->getCollection()->map(fn (Ad $ad) => $this->transformAdCard($ad))->values(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
            'next_page_url' => $paginator->nextPageUrl(),
            'prev_page_url' => $paginator->previousPageUrl(),
        ];
    }

    private function transformAdCard(Ad $ad): array
    {
        $primaryCategory = $ad->services
            ->pluck('category')
            ->filter()
            ->unique('id')
            ->first();

        $locationLabel = collect([$ad->district?->name, $ad->district?->state?->name])
            ->filter()
            ->implode(', ');

        return [
            'id' => $ad->id,
            'title' => $ad->title,
            'slug' => $ad->slug,
            'description' => $ad->description,
            'status' => $ad->status,
            'ad_type' => $primaryCategory?->name,
            'is_promoted' => $ad->isPromoted(),
            'published_at' => optional($ad->published_at)?->toIso8601String(),
            'views_count' => $ad->views_count,
            'district' => $ad->district?->name,
            'state' => $ad->district?->state?->name,
            'location_label' => $locationLabel,
            'cover_image_url' => $ad->coverImage?->thumbnail_url,
            'image_urls' => $ad->images->map(fn ($image) => [
                'url' => $image->url,
                'thumbnail_url' => $image->thumbnail_url,
            ])->values(),
            'image_count' => $ad->images->count(),
            'days_left' => $ad->daysLeft(),
            'name' => $ad->name,
            'age' => $ad->age,
            'gender' => $ad->gender,
            'whatsapp_number' => $ad->whatsapp_number,
            'alt_contact' => $ad->alt_contact,
            'url' => route('ads.show', $ad),
            'services' => $ad->services->pluck('name')->values(),
            'service_count' => $ad->services->count(),
        ];
    }
}