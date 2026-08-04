@php
    $images = collect($ad['image_urls'] ?? []);
    $img1 = $ad['cover_image_url'] ?? ($images->get(0)['thumbnail_url'] ?? $images->get(0)['url'] ?? null);
    $img2 = $images->get(1)['thumbnail_url'] ?? $images->get(1)['url'] ?? null;
    $isPromoted = $ad['is_promoted'] ?? false;
    $isNew = !$isPromoted && !empty($ad['published_at']) && \Illuminate\Support\Carbon::parse($ad['published_at'])->diffInDays(now()) <= 3;
    $waNumber = preg_replace('/\D/', '', (string) ($ad['whatsapp_number'] ?? ''));
    $waLink = $waNumber ? "https://wa.me/{$waNumber}" : null;
    $services = collect($ad['services'] ?? [])->take(3);
    $badgeClasses = ['sv-purple', 'sv-orange', 'sv-blue'];
@endphp
<article class="sv-ad-card" data-ad-id="{{ $ad['id'] ?? '' }}">
    {{-- Desktop: single big thumbnail --}}
    <a href="{{ $ad['url'] ?? '#' }}" class="sv-thumb-wrap sv-thumb-single">
        @if($isPromoted)
            <span class="sv-tag">Featured</span>
        @elseif($isNew)
            <span class="sv-tag">New</span>
        @endif
        @if($img1)
            <img src="{{ $img1 }}" alt="{{ $ad['title'] ?? '' }}" loading="lazy" width="400" height="300">
        @else
            <div class="sv-noimg">No image</div>
        @endif
    </a>

    {{-- Mobile: two images side by side, 10px gap, each cropped to fill its box --}}
    <a href="{{ $ad['url'] ?? '#' }}" class="sv-thumb-wrap sv-thumb-double">
        @if($isPromoted)
            <span class="sv-tag">Featured</span>
        @elseif($isNew)
            <span class="sv-tag">New</span>
        @endif
        <div class="sv-thumb-cell">
            @if($img1)
                <img src="{{ $img1 }}" alt="{{ $ad['title'] ?? '' }}" loading="lazy" width="200" height="180">
            @else
                <div class="sv-noimg">No image</div>
            @endif
        </div>
        <div class="sv-thumb-cell">
            @if($img2)
                <img src="{{ $img2 }}" alt="{{ $ad['title'] ?? '' }}" loading="lazy" width="200" height="180">
            @else
                <div class="sv-noimg">No image</div>
            @endif
        </div>
    </a>

    <div class="sv-ad-body">
        <div class="sv-ad-title-row">
            <a href="{{ $ad['url'] ?? '#' }}" class="sv-ad-title">{{ $ad['title'] ?? 'Untitled' }}</a>
            @if($waLink)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="sv-fav-btn" aria-label="Contact on WhatsApp" title="Contact on WhatsApp" onclick="event.stopPropagation();">💬</a>
            @else
                <span class="sv-fav-btn" role="button" aria-label="Save">♡</span>
            @endif
        </div>

        @if(!empty($ad['location_label']))
            <div class="sv-meta">📍 {{ $ad['location_label'] }}</div>
        @endif

        <div class="sv-desc" style="display: none">{{ $ad['description'] ?? 'No description available.' }}</div>

        <div class="sv-badges">
            @if($isPromoted)
                <span class="sv-badge sv-purple">Featured</span>
            @endif
            @if(!empty($ad['age']) || !empty($ad['gender']))
                <span class="sv-badge sv-blue">{{ trim(($ad['age'] ?? '') . 'y ' . ucfirst($ad['gender'] ?? '')) }}</span>
            @endif
            @foreach($services as $i => $service)
                <span class="sv-badge {{ $badgeClasses[$i % count($badgeClasses)] }}">{{ $service }}</span>
            @endforeach
        </div>

        <div class="sv-card-foot">
            <span class="sv-views">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                {{ number_format($ad['views_count'] ?? 0) }} views
            </span>
            <a href="{{ $ad['url'] ?? '#' }}" class="sv-view-btn">View Details</a>
        </div>
    </div>
</article>