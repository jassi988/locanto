{{-- ─────────────────────────────────────────────────────────────────────────
     resources/views/ads/show.blade.php  — Public ad detail page
     ───────────────────────────────────────────────────────────────────────── --}}
@extends('layouts.app')
@section('title', $ad->title . ' – Deep Escorts')

@push('styles')
<style>
.page { max-width: 680px; margin: 0 auto; padding: 0 0 60px; }

/* Image gallery */
.gallery { background: #111; }
.gallery-main-wrap { position: relative; }
.gallery-main { width: 100%; max-height: 72vh; object-fit: contain; display: block; background: #111; }
.gallery-thumbs {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding: 10px;
    background: #171717;
}
.gallery-thumb {
    border: 2px solid transparent;
    border-radius: 10px;
    padding: 0;
    background: transparent;
    cursor: pointer;
    flex: 0 0 auto;
    width: 72px;
    height: 72px;
    overflow: hidden;
}
.gallery-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.gallery-thumb.active { border-color: #27187E; }
.gallery-empty {
    width: 100%;
    aspect-ratio: 4/3;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #bdbdbd;
    font-weight: 700;
    background: #1d1d1d;
}
.type-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #111;
    color: #fff;
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 8px;
}

/* Content */
.content { padding: 20px 16px; }
.ad-title { font-size: 20px; font-weight: 800; color: #111; margin-bottom: 6px; }
.ad-location { font-size: 13px; color: #999; margin-bottom: 14px; display: flex; align-items: center; gap: 5px; }

.info-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
.info-chip {
    padding: 6px 14px; border-radius: 20px;
    background: #f5f5f5; font-size: 12px; font-weight: 700; color: #555;
}

.section-title { font-size: 13px; font-weight: 800; color: #111; margin-bottom: 8px; margin-top: 20px; }
.description    { font-size: 14px; color: #444; line-height: 1.7; white-space: pre-line; }

.services-wrap  { display: flex; flex-wrap: wrap; gap: 6px; }
.service-tag {
    padding: 5px 12px; border-radius: 20px;
    background: #ece9ff; color: #27187E;
    font-size: 12px; font-weight: 700; border: 1px solid #ffdac4;
}

.body-grid {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;
}
.body-item { background: #fafafa; border-radius: 10px; padding: 10px 14px; }
.body-label { font-size: 11px; color: #999; font-weight: 700; }
.body-val   { font-size: 14px; font-weight: 700; color: #111; }

/* Sticky CTA */
.cta-bar {
    position: sticky; bottom: 0;
    background: #fff; border-top: 1.5px solid #ebebeb;
    padding: 14px 16px; display: flex; gap: 10px; z-index: 10;
}
.btn-whatsapp {
    flex: 1; padding: 14px; background: #25d366; color: #fff;
    border: none; border-radius: 12px; font-size: 15px; font-weight: 800;
    font-family: 'Nunito', sans-serif; cursor: pointer; display: flex;
    align-items: center; justify-content: center; gap: 8px;
    text-decoration: none;
}
.btn-report {
    width: 48px; height: 48px; border: 1.5px solid #e0e0e0;
    border-radius: 12px; background: #fff; font-size: 20px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; flex-shrink: 0;
}

.days-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: #ece9ff; color: #27187E; padding: 5px 12px;
    border-radius: 20px; font-size: 12px; font-weight: 700;
    margin-bottom: 12px;
}
</style>
@endpush

@section('content')
<div class="page">

    {{-- Gallery --}}
    <div class="gallery" id="gallery">
        @if($ad->images->count())
            <div class="gallery-main-wrap">
                <img src="{{ $ad->images->first()->url }}"
                     id="mainImg" class="gallery-main" alt="{{ $ad->title }}">
            </div>
            @if($ad->images->count() > 1)
                <div class="gallery-thumbs" aria-label="Ad gallery thumbnails">
                    @foreach($ad->images as $i => $img)
                        <button
                            type="button"
                            class="gallery-thumb {{ $i===0?'active':'' }}"
                            onclick="showImage('{{ $img->url }}', {{ $i }})"
                            aria-label="Show image {{ $i + 1 }}"
                        >
                            <img src="{{ $img->thumbnail_url }}" alt="{{ $ad->title }} image {{ $i + 1 }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif
        @else
            <div class="gallery-empty">No photos uploaded yet</div>
        @endif
    </div>


    <div class="content">

        @php $adType = optional($ad->services->pluck('category')->filter()->unique('id')->first())->name; @endphp

        @if($ad->is_promoted)
            <div style="font-size:11px;font-weight:700;color:#ad1457;margin-bottom:8px">⭐ Featured</div>
        @endif

        @if($adType)
            <div class="type-badge">Type: {{ $adType }}</div>
        @endif

        <div class="ad-title">{{ $ad->title }}</div>
        <div class="ad-location">📍 {{ $ad->district?->name }}, {{ $ad->district?->state?->name }}</div>

        <div class="days-badge">🕐 {{ $ad->daysLeft() }} days left</div>

        {{-- Mandatory info chips --}}
        <div class="info-row">
            <div class="info-chip">{{ $ad->name }}</div>
            <div class="info-chip">{{ ucfirst($ad->gender) }}</div>
            <div class="info-chip">Age {{ $ad->age }}</div>
            <div class="info-chip">{{ $ad->nationality }}</div>
            <div class="info-chip">{{ $ad->ethnicity }}</div>
        </div>

        {{-- Description --}}
        <div class="section-title">About</div>
        <div class="description">{{ $ad->description }}</div>

        {{-- Services --}}
        @if($ad->services->count())
            <div class="section-title">Services ({{ $ad->services->count() }})</div>
            <div class="services-wrap">
                @foreach($ad->services as $service)
                    <span class="service-tag">{{ $service->name }}</span>
                @endforeach
            </div>
        @endif

        {{-- Optional body details --}}
        @if($ad->bodyDetail && collect($ad->bodyDetail->toArray())->except(['id','ad_id','created_at','updated_at'])->filter()->isNotEmpty())
            <div class="section-title">Details</div>
            <div class="body-grid">
                @foreach(['body_type'=>'Body Type','hair_color'=>'Hair','breast_size'=>'Bust','breast_type'=>'Bust Type','height'=>'Height','weight'=>'Weight','eye_color'=>'Eyes','skin_tone'=>'Skin'] as $key => $label)
                    @if($ad->bodyDetail->$key)
                        <div class="body-item">
                            <div class="body-label">{{ $label }}</div>
                            <div class="body-val">{{ $ad->bodyDetail->$key }}</div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

    </div>

    {{-- Sticky CTA --}}
    <div class="cta-bar">
        <a href="#" id="whatsappBtn" class="btn-whatsapp" onclick="contactAd(event)">
            <span>💬</span> WhatsApp
        </a>
        <button class="btn-report" title="Report this ad" onclick="reportAd()">🚩</button>
    </div>

</div>
@endsection

@push('scripts')
<script>
// Gallery
function showImage(url, index) {
    const mainImg = document.getElementById('mainImg');

    if (mainImg) {
        mainImg.src = url;
    }

    document.querySelectorAll('.gallery-thumb').forEach((thumb, i) => thumb.classList.toggle('active', i === index));
}

// WhatsApp contact tracking
function contactAd(e) {
    e.preventDefault();
    fetch('{{ route('ads.contact', $ad) }}', { method:'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} })
        .then(r => r.json())
        .then(d => {
            const num = d.whatsapp.replace(/\D/g,'');
            window.open('https://wa.me/' + num, '_blank');
        });
}

// Report
function reportAd() {
    const reason = prompt('Why are you reporting this ad?\n(Spam / Fake / Underage / Illegal / Other)');
    if (!reason) return;
    fetch('{{ route('ads.report', $ad) }}', {
        method: 'POST',
        headers: {
            'Content-Type':'application/json',
            'Accept':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        body: JSON.stringify({ reason })
    }).then(async (response) => {
        if (!response.ok) {
            const payload = await response.json().catch(() => ({}));
            throw new Error(payload.message || 'Unable to submit report.');
        }

        alert('Report submitted. Thank you.');
    }).catch((error) => {
        alert(error.message);
    });
}
</script>
@endpush