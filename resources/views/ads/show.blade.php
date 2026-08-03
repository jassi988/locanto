@extends('layouts.app')
@section('title', $ad->title . ' – Deep Escorts')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    .pd-wrap {
        --pd-primary: #5B34F2;
        --pd-text: #161616;
        --pd-muted: #666;
        --pd-border: #ECECEC;
        --pd-bg: #F8F9FC;
        font-family: 'Inter', -apple-system, system-ui, sans-serif;
        color: var(--pd-text);
        line-height: 1.5;
        padding-bottom: 90px;
    }
    .pd-wrap * { box-sizing: border-box; }
    .pd-wrap img { max-width: 100%; display: block; }
    .pd-wrap a { text-decoration: none; color: inherit; }
    .pd-wrap button { background: none; border: none; cursor: pointer; font-family: inherit; }

    /* ----- BREADCRUMB ----- */
    .pd-breadcrumb { display: flex; align-items: center; justify-content: space-between; padding: 20px 0 16px; flex-wrap: wrap; gap: 8px; }
    .pd-breadcrumb-back { display: flex; align-items: center; gap: 8px; font-weight: 500; color: var(--pd-text); font-size: .95rem; }
    .pd-breadcrumb-back svg { color: var(--pd-primary); }
    .pd-breadcrumb-links { display: flex; align-items: center; gap: 6px; font-size: .85rem; color: var(--pd-muted); flex-wrap: wrap; }
    .pd-breadcrumb-links .pd-active { color: var(--pd-primary); font-weight: 600; }
    .pd-breadcrumb-links svg { color: #999; flex-shrink: 0; }

    /* ----- MAIN GRID ----- */
    .pd-container { max-width: 1320px; margin: 0 auto; padding: 0 24px; }
    .pd-main-grid { display: grid; grid-template-columns: 58% 42%; gap: 40px; margin-top: 4px; align-items: start; }

    /* ----- GALLERY ----- */
    .pd-gallery { display: flex; flex-direction: column; gap: 18px; }
    .pd-hero-wrap { position: relative; border-radius: 16px; overflow: hidden; background: #E5E7EB; box-shadow: 0 8px 24px rgba(15,23,42,.06); }
    .pd-hero-wrap img { width: 100%; height: 460px; object-fit: contain; display: block; transition: transform .3s ease; }
    .pd-gallery-nav { position: absolute; top: 50%; transform: translateY(-50%); width: 100%; display: flex; justify-content: space-between; padding: 0 14px; pointer-events: none; }
    .pd-gallery-nav button { pointer-events: auto; background: #fff; border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 16px rgba(0,0,0,.08); transition: .2s; border: 1px solid #F1F5F9; }
    .pd-gallery-nav button:hover { background: #F8FAFC; transform: scale(1.05); }
    .pd-thumbs { display: flex; gap: 12px; overflow-x: auto; padding-bottom: 4px; }
    .pd-thumbs img { width: 72px; height: 72px; object-fit: cover; border-radius: 14px; border: 2px solid transparent; transition: .2s; cursor: pointer; flex-shrink: 0; }
    .pd-thumbs img.pd-active { border-color: var(--pd-primary); }
    .pd-thumbs img:hover { opacity: .8; }
    .pd-thumb-overlay { position: relative; flex-shrink: 0; cursor: pointer; }
    .pd-thumb-overlay img { width: 72px; height: 72px; object-fit: cover; border-radius: 14px; }
    .pd-thumb-overlay .pd-count { position: absolute; inset: 0; background: rgba(0,0,0,.5); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 1rem; }
    .pd-noimg { width: 100%; height: 460px; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-weight: 600; background: #E5E7EB; border-radius: 16px; }

    /* ----- INFO PANEL ----- */
    .pd-info-panel { display: flex; flex-direction: column; gap: 20px; }
    .pd-badge-group { display: flex; gap: 10px; flex-wrap: wrap; }
    .pd-badge { padding: 4px 14px; border-radius: 40px; font-size: .75rem; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
    .pd-badge-verified { background: #DCFCE7; color: #15803D; }
    .pd-badge-featured { background: #EDE9FE; color: var(--pd-primary); }
    .pd-title-large { font-size: 2.25rem; font-weight: 700; line-height: 1.2; letter-spacing: -.02em; color: var(--pd-text); }
    .pd-meta-pills { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 10px; }
    .pd-meta-pill {
        display: inline-flex; align-items: center; gap: 6px; padding: 6px 13px;
        border-radius: 20px; font-size: .82rem; font-weight: 600;
    }
    .pd-pill-purple { background: #EDE9FE; color: #5B34F2; }
    .pd-pill-gray { background: #F3F4F6; color: #4B5563; }
    .pd-posted-date { font-size: .78rem; color: #999; margin-top: 8px; }
    .pd-favorite { display: flex; align-items: center; gap: 6px; cursor: pointer; background: none; border: none; font: inherit; color: inherit; }
    .pd-favorite svg { background: #fff; border-radius: 50%; border: 1px solid #E2E8F0; box-shadow: 0 4px 12px rgba(0,0,0,.05); padding: 8px; box-sizing: content-box; width: 40px; height: 40px; transition: .2s; }
    .pd-favorite.pd-saved svg { color: #ff4757 !important; }
    .pd-divider { border-top: 1px solid var(--pd-border); margin: 4px 0 8px; }
    .pd-short-desc { color: #444; font-size: .95rem; line-height: 1.7; }

    .pd-detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 20px; background: #fff; padding: 12px 0 16px; border-bottom: 1px solid var(--pd-border); border-radius: 10px }
    .pd-detail-item { display: flex; align-items: center; gap: 12px; }
    .pd-detail-item svg { color: var(--pd-primary); width: 22px; flex-shrink: 0; }
    .pd-detail-item div { display: flex; flex-direction: column; }
    .pd-detail-item .pd-label { font-size: .7rem; text-transform: uppercase; letter-spacing: .04em; color: #999; font-weight: 500; }
    .pd-detail-item .pd-value { font-weight: 600; font-size: .95rem; color: var(--pd-text); }

    /* ----- BOTTOM GRID ----- */
    .pd-bottom-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 28px; margin-top: 32px; }
    .pd-card { background: #fff; border-radius: 20px; padding: 24px; border: 1px solid var(--pd-border); box-shadow: 0 8px 24px rgba(15,23,42,.05); transition: .2s; display: flex; flex-direction: column; }
    .pd-card:hover { box-shadow: 0 12px 32px rgba(15,23,42,.08); }
    .pd-card h3 { font-size: 1.15rem; font-weight: 600; margin-bottom: 14px; color: var(--pd-text); }

    /* ----- PROVIDER PROFILE CARD ----- */
    .pd-provider-head { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
    .pd-provider-avatar { width: 58px; height: 58px; border-radius: 50%; object-fit: cover; flex-shrink: 0; background: var(--pd-primary); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; }
    .pd-provider-name { font-size: 1.05rem; font-weight: 700; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .pd-provider-name .pd-badge { padding: 2px 10px; font-size: .68rem; }
    .pd-provider-meta { font-size: .82rem; color: var(--pd-muted); margin-top: 3px; }
    .pd-provider-stats { margin: 2px 0 16px; }
    .pd-provider-link { color: var(--pd-primary); font-weight: 600; font-size: .9rem; display: inline-flex; align-items: center; gap: 6px; margin-top: auto; }
    .pd-provider-link:hover { gap: 10px; }

    .pd-desc-list { list-style: none; margin-top: 6px; }
    .pd-desc-list li { display: flex; align-items: center; gap: 10px; margin-bottom: 6px; font-size: .95rem; color: #333; }
    .pd-desc-list svg { color: var(--pd-primary); flex-shrink: 0; }

    .pd-desc-html { color: #444; font-size: .95rem; line-height: 1.75; }
    .pd-desc-html p { margin: 0 0 12px; }
    .pd-desc-html p:last-child { margin-bottom: 0; }
    .pd-desc-html strong, .pd-desc-html b { font-weight: 700; color: #222; }
    .pd-desc-html ul, .pd-desc-html ol { margin: 0 0 12px; padding-left: 22px; }
    .pd-desc-html li { margin-bottom: 4px; }
    .pd-desc-html br { line-height: 1.75; }

    .pd-services-pills { display: flex; flex-wrap: wrap; gap: 8px; }
    .pd-service-pill {
        background: #F5F3FF; color: #5B34F2; padding: 7px 14px; border-radius: 20px;
        font-size: .82rem; font-weight: 600; border: 1px solid #E4DEFB;
    }

    .pd-map-placeholder {
        position: relative; overflow: hidden; height: 150px; border-radius: 16px; margin: 0 0 12px;
        background-color: #EEF0FB;
        background-image: radial-gradient(#D6D9F0 1.5px, transparent 1.5px);
        background-size: 16px 16px;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }
    .pd-map-pin {
        display: flex; flex-direction: column; align-items: center; gap: 6px; position: relative; z-index: 1;
    }
    .pd-map-pin .pd-pin-icon {
        width: 40px; height: 40px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg);
        background: var(--pd-primary); display: flex; align-items: center; justify-content: center;
        box-shadow: 0 6px 14px rgba(91,52,242,.35);
    }
    .pd-map-pin .pd-pin-icon svg { transform: rotate(45deg); color: #fff; width: 18px; height: 18px; }
    .pd-map-pin .pd-pin-label {
        background: #fff; padding: 5px 14px; border-radius: 20px; font-weight: 700; font-size: .85rem;
        color: var(--pd-text); box-shadow: 0 4px 10px rgba(15,23,42,.08); white-space: nowrap;
    }
    .pd-map-address { display: flex; align-items: center; gap: 8px; margin: 4px 0 6px; color: #333; font-size: .9rem; }
    .pd-map-address svg { color: var(--pd-primary); flex-shrink: 0; }
    .pd-map-link { color: var(--pd-primary); font-weight: 500; display: inline-flex; align-items: center; gap: 6px; font-size: .9rem; }

    .pd-contact-row { display: flex; flex-direction: column; gap: 10px; margin: 4px 0 12px; }
    .pd-btn-call, .pd-btn-whatsapp {
        width: 100%; padding: 13px 10px; border-radius: 12px; font-weight: 700; font-size: .92rem;
        text-align: center; transition: .2s; border: none;
        display: flex; align-items: center; justify-content: center; gap: 9px; height: 48px;
    }
    .pd-btn-call { background: #EDE9FE !important; color: var(--pd-primary); }
    .pd-btn-call:hover { background: #E1D9FD; transform: translateY(-1px); }
    .pd-btn-whatsapp { background: #DCFCE7 !important; color: #15803D; }
    .pd-btn-whatsapp:hover { background: #C9F7DA; transform: translateY(-1px); }
    .pd-btn-whatsapp i, .pd-btn-whatsapp svg { color: #15803D !important; }
    .pd-response-time { display: flex; align-items: center; gap: 8px; font-size: .82rem; color: var(--pd-muted); margin-top: 2px; }
    .pd-response-time svg { color: var(--pd-primary); flex-shrink: 0; }

    .pd-share-icons { display: flex; gap: 12px; margin-top: 10px; }
    .pd-share-icons button { width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: .2s; border: none; color: #fff; font-size: 1.2rem; }
    .pd-share-icons button:nth-child(1) { background: #1877F2; }
    .pd-share-icons button:nth-child(2) { background: #000; }
    .pd-share-icons button:nth-child(3) { background: #25D366; }
    .pd-share-icons button:nth-child(4) { background: #6B7280; }
    .pd-share-icons button:hover { transform: scale(1.08); }

    /* ----- CTA BANNER ----- */
    .pd-cta-gradient {
        background: linear-gradient(135deg, #EDE9FE, #E0D7FC); border-radius: 20px; padding: 28px 36px;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px;
        margin: 40px 0 20px; box-shadow: 0 4px 16px rgba(91,52,242,.06); border: 1px solid #E4DCFA; min-height: 120px;
    }
    .pd-cta-left { display: flex; align-items: center; gap: 20px; }
    .pd-cta-icon svg { width: 44px; height: 44px; color: var(--pd-primary); }
    .pd-cta-gradient h3 { font-size: 1.4rem; font-weight: 700; }
    .pd-cta-gradient p { opacity: .75; max-width: 400px; font-size: .95rem; }
    .pd-btn-white {
        background: var(--pd-primary); color: #fff; padding: 12px 32px; border-radius: 40px; font-weight: 700;
        transition: .2s; border: none; font-size: .95rem; display: flex; align-items: center; gap: 8px;
        box-shadow: 0 4px 12px rgba(91,52,242,.25);
    }
    .pd-btn-white:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(91,52,242,.3); }

    /* ----- STICKY BOTTOM (mobile) ----- */
    .pd-sticky-bottom {
        display: none; position: fixed; bottom: 10%; left: 0; right: 0;
        background: rgba(255,255,255,.96); padding: 14px 20px; box-shadow: 0 -4px 20px rgba(0,0,0,.04);
        border-top: 1px solid var(--pd-border); gap: 12px; z-index: 999; backdrop-filter: blur(8px);
    }
    .pd-sticky-bottom .pd-btn-call, .pd-sticky-bottom .pd-btn-whatsapp { flex: 1; padding: 14px 8px; font-size: .95rem; border-radius: 12px; height: 56px; }

    /* ----- RESPONSIVE ----- */
    @media (max-width: 1280px) { .pd-hero-wrap img, .pd-noimg { height: 400px; } .pd-main-grid { gap: 32px; } }
    @media (max-width: 1024px) { .pd-hero-wrap img, .pd-noimg { height: 360px; } }
    @media (max-width: 992px) {
        .pd-main-grid { grid-template-columns: 1fr; gap: 10px; }
        .pd-hero-wrap img, .pd-noimg { height: 340px; }
    }
    @media (max-width: 768px) {
        .pd-container { padding: 0 18px; }
        .pd-breadcrumb-links { display: none; }
        .pd-breadcrumb { padding: 12px 0 8px; font-size: .88rem; }
        .pd-bottom-grid { grid-template-columns: 1fr; gap: 14px; margin-top: 20px; }
        .pd-sticky-bottom { display: flex; }
        .pd-cta-gradient { flex-direction: column; align-items: flex-start; padding: 20px; margin: 24px 0 12px; gap: 16px; }
        .pd-cta-left { width: 100%; gap: 14px; }
        .pd-title-large { font-size: 1.5rem; }
        .pd-detail-grid { grid-template-columns: 1fr 1fr; gap: 8px; padding: 10px;}
        .pd-hero-wrap img, .pd-noimg { height: 280px; }
        .pd-gallery { gap: 12px; }
        .pd-info-panel { gap: 12px; }
        .pd-short-desc { font-size: .88rem; }
        .pd-card { padding: 16px; border-radius: 16px; }
        .pd-card h3 { font-size: 1rem; margin-bottom: 10px; }
        .pd-provider-avatar { width: 46px; height: 46px; font-size: 1.05rem; }
        .pd-provider-head { gap: 10px; margin-bottom: 12px; }
        .pd-share-icons button { width: 38px; height: 38px; font-size: 1rem; }
    }
    @media (max-width: 576px) { .pd-hero-wrap img, .pd-noimg { height: 240px; } }
    @media (max-width: 480px) {
        .pd-hero-wrap img, .pd-noimg { height: 200px; }
        .pd-thumbs img, .pd-thumb-overlay img { width: 56px; height: 56px; }
        .pd-card { padding: 14px; }
        .pd-title-large { font-size: 1.3rem; }
        .pd-container { padding: 0 14px; }
    }
    @media (max-width: 390px) { .pd-hero-wrap img, .pd-noimg { height: 180px; } }
    @media (max-width: 360px) {
        .pd-btn-call, .pd-btn-whatsapp { font-size: .8rem; padding: 12px 6px; }
        .pd-hero-wrap img, .pd-noimg { height: 160px; }
        .pd-detail-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
@php
    $primaryCategory = optional($ad->services->pluck('category')->filter()->unique('id')->first())->name;
    $locationLabel = trim(($ad->district->name ?? '') . ($ad->district?->state?->name ? ', ' . $ad->district->state->name : ''));
    $postedDate = ($ad->published_at ?? $ad->created_at)?->format('d M Y');
    $bodyDetailRows = $ad->bodyDetail
        ? collect($ad->bodyDetail->toArray())->except(['id', 'ad_id', 'created_at', 'updated_at'])->filter()
        : collect();
    $imagesForJs = $ad->images->map(function ($img) {
        return ['url' => $img->url, 'thumb' => $img->thumbnail_url];
    })->values();

    // Description is stored as sanitized HTML (see AdController::sanitizeDescription),
    // but this second pass is cheap insurance — it re-applies the exact same
    // whitelist before ever echoing it raw, in case older rows were saved
    // before sanitization existed.
    $safeDescriptionHtml = strip_tags((string) $ad->description, '<p><br><strong><b><em><i><u><ul><ol><li>');
    $safeDescriptionHtml = preg_replace('/<([a-z]+)\b[^>]*>/i', '<$1>', $safeDescriptionHtml);
    $safeDescriptionHtml = trim($safeDescriptionHtml);
@endphp

<div class="pd-wrap">
    <div class="pd-container">

        {{-- ===== BREADCRUMB ===== --}}
        <div class="pd-breadcrumb">
            <a href="{{ url()->previous() === url()->current() ? route('search') : url()->previous() }}" class="pd-breadcrumb-back">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Results
            </a>
            <div class="pd-breadcrumb-links">
                <a href="{{ route('home') }}">Home</a>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><polyline points="9 18 15 12 9 6"/></svg>
                @if($ad->district?->state)
                    <a href="{{ route('search', ['state_id' => $ad->district->state->id]) }}">{{ $ad->district->state->name }}</a>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><polyline points="9 18 15 12 9 6"/></svg>
                @endif
                @if($primaryCategory)
                    <span>{{ $primaryCategory }}</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><polyline points="9 18 15 12 9 6"/></svg>
                @endif
                <span class="pd-active">{{ $ad->title }}</span>
            </div>
        </div>

        {{-- ===== MAIN GRID: GALLERY | INFO ===== --}}
        <div class="pd-main-grid">

            {{-- GALLERY --}}
            <div class="pd-gallery">
                @if($ad->images->count())
                    <div class="pd-hero-wrap">
                        <img src="{{ $ad->images->first()->url }}" id="pdMainImg" alt="{{ $ad->title }}" loading="lazy">
                        @if($ad->images->count() > 1)
                        <div class="pd-gallery-nav">
                            <button type="button" id="pdPrevBtn" aria-label="Previous">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#161616" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                            </button>
                            <button type="button" id="pdNextBtn" aria-label="Next">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#161616" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                            </button>
                        </div>
                        @endif
                    </div>
                    @if($ad->images->count() > 1)
                    <div class="pd-thumbs" id="pdThumbs">
                        @foreach($ad->images->take(4) as $i => $img)
                            <img src="{{ $img->thumbnail_url }}" data-full="{{ $img->url }}" data-index="{{ $i }}" alt="{{ $ad->title }} image {{ $i + 1 }}" loading="lazy" class="{{ $i === 0 ? 'pd-active' : '' }}">
                        @endforeach
                        @if($ad->images->count() > 5)
                            <div class="pd-thumb-overlay" data-index="4" data-full="{{ $ad->images[4]->url }}">
                                <img src="{{ $ad->images[4]->thumbnail_url }}" alt="more photos">
                                <div class="pd-count">+{{ $ad->images->count() - 4 }}</div>
                            </div>
                        @elseif($ad->images->count() === 5)
                            <img src="{{ $ad->images[4]->thumbnail_url }}" data-full="{{ $ad->images[4]->url }}" data-index="4" alt="{{ $ad->title }} image 5" loading="lazy">
                        @endif
                    </div>
                    @endif
                @else
                    <div class="pd-noimg">No photos available</div>
                @endif
            </div>

            {{-- INFO PANEL --}}
            <div class="pd-info-panel">
                <div class="pd-badge-group" style="display:none">
                    @if($ad->user?->isVerified())
                        <span class="pd-badge pd-badge-verified">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="#15803D" stroke="#15803D" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 8" stroke="white" stroke-width="2"/></svg>
                            Verified
                        </span>
                    @endif
                    @if($ad->is_promoted)
                        <span class="pd-badge pd-badge-featured">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="#5B34F2" stroke="#5B34F2" stroke-width="1.5"><path d="M12 2L13.5 9.5L21 11L13.5 12.5L12 20L10.5 12.5L3 11L10.5 9.5L12 2Z"/></svg>
                            Featured
                        </span>
                    @endif
                </div>

                <h1 class="pd-title-large">{{ $ad->title }}</h1>

                <p class="pd-short-desc" style="display: none">{{ \Illuminate\Support\Str::limit(strip_tags($ad->description), 220) }}</p>

                <div class="pd-meta-pills">
                    @if($locationLabel)
                    <span class="pd-meta-pill pd-pill-purple">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5" fill="white" stroke="currentColor"/></svg>
                        {{ $locationLabel }}
                    </span>
                    @endif
                    <span class="pd-meta-pill pd-pill-gray">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        {{ number_format($ad->views_count) }} views
                    </span>
                    <button type="button" class="pd-favorite" id="pdFavBtn" style="display: none">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#5B34F2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <span id="pdFavLabel">Save</span>
                    </button>
                </div>
                @if($postedDate)
                <div class="pd-posted-date" style="display: none">Posted {{ $postedDate }}</div>
                @endif

                <div class="pd-divider"></div>

                {{-- DETAIL GRID --}}
                <div class="pd-detail-grid">
                    @if($primaryCategory)
                    <div class="pd-detail-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        <div><span class="pd-label">Service Type</span><span class="pd-value">{{ $primaryCategory }}</span></div>
                    </div>
                    @endif
                    @if($ad->age)
                    <div class="pd-detail-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        <div><span class="pd-label">Age</span><span class="pd-value">{{ $ad->age }} yrs</span></div>
                    </div>
                    @endif
                    @if($ad->gender)
                    <div class="pd-detail-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                        <div><span class="pd-label">Gender</span><span class="pd-value">{{ ucfirst($ad->gender) }}</span></div>
                    </div>
                    @endif
                    @if($locationLabel)
                    <div class="pd-detail-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <div><span class="pd-label">Location</span><span class="pd-value">{{ $ad->district->name ?? '—' }}</span></div>
                    </div>
                    @endif
                    @if($ad->nationality)
                    <div class="pd-detail-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20z"/></svg>
                        <div><span class="pd-label">Nationality</span><span class="pd-value">{{ $ad->nationality }}</span></div>
                    </div>
                    @endif
                    @if($ad->ethnicity)
                    <div class="pd-detail-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <div><span class="pd-label">Ethnicity</span><span class="pd-value">{{ $ad->ethnicity }}</span></div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ===== BOTTOM GRID ===== --}}
        <div class="pd-bottom-grid">

            {{-- PROVIDER PROFILE CARD --}}
            <div class="pd-card">
                <h3>About the Provider</h3>
                <div class="pd-provider-head">
                    @if($ad->user?->profile_photo)
                        <img src="{{ asset('storage/' . $ad->user->profile_photo) }}" alt="{{ $ad->user->name }}" class="pd-provider-avatar">
                    @else
                        <div class="pd-provider-avatar">{{ strtoupper(substr($ad->user->name ?? 'U', 0, 1)) }}</div>
                    @endif
                    <div>
                        <div class="pd-provider-name">
                            {{ $ad->user->name ?? 'Provider' }}
                            @if($ad->user?->isVerified())
                                <span class="pd-badge pd-badge-verified">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="#15803D" stroke="#15803D" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 8" stroke="white" stroke-width="2"/></svg>
                                    Verified
                                </span>
                            @endif
                        </div>
                        <div class="pd-provider-meta">Member since {{ $ad->user?->created_at?->format('M Y') }}</div>
                    </div>
                </div>

                <div class="pd-provider-stats">
                    <span class="pd-meta-pill pd-pill-purple">{{ $providerActiveAdsCount }} Active {{ Str::plural('Ad', $providerActiveAdsCount) }}</span>
                </div>

                @if($ad->user)
                <a href="{{ route('search', ['user_id' => $ad->user_id]) }}" class="pd-provider-link">
                    View All Ads 
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
                @endif
            </div>

            {{-- DESCRIPTION CARD --}}
            <div class="pd-card">
                <h3>Description</h3>
                <div class="pd-desc-html">{!! $safeDescriptionHtml !!}</div>

                @if($bodyDetailRows->isNotEmpty())
                <div style="margin-top:14px;border-top:1px solid #ECECEC;padding-top:14px;display:grid;grid-template-columns:1fr 1fr;gap:8px 16px;">
                    @foreach($bodyDetailRows as $key => $value)
                        <div>
                            <div style="font-size:.68rem;text-transform:uppercase;letter-spacing:.03em;color:#999;font-weight:600;">{{ str_replace('_', ' ', $key) }}</div>
                            <div style="font-size:.85rem;font-weight:600;color:#161616;">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>

            @if($ad->services->count())
            {{-- SERVICES CARD --}}
            <div class="pd-card">
                <h3>Services Offered</h3>
                <div class="pd-services-pills">
                    @foreach($ad->services as $service)
                        <span class="pd-service-pill">{{ $service->name }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- LOCATION CARD --}}
            <div class="pd-card">
                <h3>Location</h3>
                <div class="pd-map-placeholder">
                    <div class="pd-map-pin">
                        <span class="pd-pin-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                        <span class="pd-pin-label">{{ $locationLabel ?: 'Location not specified' }}</span>
                    </div>
                </div>
                @if($locationLabel)
                <a href="https://www.google.com/maps/search/{{ urlencode($locationLabel) }}" target="_blank" rel="noopener" class="pd-map-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#5B34F2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    View on Google Maps
                </a>
                @endif
            </div>

            {{-- CONTACT + SHARE CARD --}}
            <div class="pd-card">
                <h3>Contact</h3>
                <div class="pd-contact-row">
                    <button type="button" class="pd-btn-call" id="pdCallBtn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        Call Now
                    </button>
                    <button type="button" class="pd-btn-whatsapp" id="pdWhatsappBtn">
                        <i class="fab fa-whatsapp" style="font-size:1.3rem;"></i>
                        Chat on WhatsApp
                    </button>
                </div>
                <div class="pd-response-time">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#5B34F2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Usually responds within a few minutes
                </div>

                <div style="margin-top:16px;border-top:1px solid #ECECEC;padding-top:16px;">
                    <h3 style="font-size:1rem;margin-bottom:8px;">Share This Ad</h3>
                    <div class="pd-share-icons">
                        <button type="button" aria-label="Facebook" data-share="facebook"><i class="fab fa-facebook-f"></i></button>
                        <button type="button" aria-label="Twitter" data-share="twitter"><i class="fab fa-x-twitter"></i></button>
                        <button type="button" aria-label="WhatsApp" data-share="whatsapp"><i class="fab fa-whatsapp"></i></button>
                        <button type="button" aria-label="Copy link" id="pdCopyLinkBtn"><i class="fas fa-link"></i></button>
                    </div>
                </div>

                <button type="button" id="pdReportBtn" style="margin-top:14px;font-size:.8rem;color:#999;text-decoration:underline;text-align:left;">🚩 Report this ad</button>
            </div>
        </div>

        {{-- ===== CTA BANNER ===== --}}
        <div class="pd-cta-gradient">
            <div class="pd-cta-left">
                <div class="pd-cta-icon">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#5B34F2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v2a1 1 0 0 0 1 1h1l5 5V6l-5 5H4a1 1 0 0 0-1 1z"/><path d="M13 10v4"/><path d="M16 8v8"/><path d="M19 6v12"/><circle cx="19" cy="12" r="1" fill="#5B34F2" stroke="none"/></svg>
                </div>
                <div>
                    <h3>Want More Visibility?</h3>
                    <p>Post your ad today and reach thousands of potential customers.</p>
                </div>
            </div>
            <a href="{{ route('ads.create') }}" class="pd-btn-white">
                Post Your Ad
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </a>
        </div>
    </div>
</div>

{{-- ===== STICKY BOTTOM (mobile) ===== --}}
<div class="pd-sticky-bottom">
    <button type="button" class="pd-btn-call" id="pdCallBtnMobile">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        Call Now
    </button>
    <button type="button" class="pd-btn-whatsapp" id="pdWhatsappBtnMobile">
        <i class="fab fa-whatsapp" style="font-size:1.3rem;"></i>
        WhatsApp
    </button>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const images = @json($imagesForJs);
    let currentIndex = 0;

    const mainImg = document.getElementById('pdMainImg');
    const thumbs = document.getElementById('pdThumbs');
    const prevBtn = document.getElementById('pdPrevBtn');
    const nextBtn = document.getElementById('pdNextBtn');

    function showImageAt(index) {
        if (!images.length || !mainImg) return;
        currentIndex = ((index % images.length) + images.length) % images.length;
        mainImg.src = images[currentIndex].url;
        if (thumbs) {
            thumbs.querySelectorAll('[data-index]').forEach((el) => {
                el.classList.toggle('pd-active', Number(el.dataset.index) === currentIndex);
            });
        }
    }

    if (thumbs) {
        thumbs.querySelectorAll('[data-index]').forEach((el) => {
            el.addEventListener('click', () => showImageAt(Number(el.dataset.index)));
        });
    }
    if (prevBtn) prevBtn.addEventListener('click', () => showImageAt(currentIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => showImageAt(currentIndex + 1));

    // ---- contact tracking (whatsapp + call) ----
    let contactCache = null;
    function fetchContact() {
        if (contactCache) return Promise.resolve(contactCache);
        return fetch('{{ route('ads.contact', $ad) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        })
            .then((r) => r.json())
            .then((data) => { contactCache = data; return data; });
    }

    function openWhatsapp() {
        fetchContact().then((data) => {
            const num = (data.whatsapp || '').replace(/\D/g, '');
            if (num) window.open('https://wa.me/' + num, '_blank');
            else alert('WhatsApp number not available.');
        });
    }

    function openCall() {
        fetchContact().then((data) => {
            const num = (data.alt_contact || data.whatsapp || '').replace(/[^\d+]/g, '');
            if (num) window.location.href = 'tel:' + num;
            else alert('Phone number not available.');
        });
    }

    ['pdWhatsappBtn', 'pdWhatsappBtnMobile'].forEach((id) => {
        document.getElementById(id)?.addEventListener('click', openWhatsapp);
    });
    ['pdCallBtn', 'pdCallBtnMobile'].forEach((id) => {
        document.getElementById(id)?.addEventListener('click', openCall);
    });

    // ---- favorite (local, visual only — no account-wide favorites system yet) ----
    const favBtn = document.getElementById('pdFavBtn');
    const favLabel = document.getElementById('pdFavLabel');
    const favKey = 'saved_ad_{{ $ad->id }}';
    if (favBtn && localStorage.getItem(favKey) === '1') {
        favBtn.classList.add('pd-saved');
        favLabel.textContent = 'Saved';
    }
    favBtn?.addEventListener('click', () => {
        const saved = favBtn.classList.toggle('pd-saved');
        favLabel.textContent = saved ? 'Saved' : 'Save';
        localStorage.setItem(favKey, saved ? '1' : '0');
    });

    // ---- report ----
    document.getElementById('pdReportBtn')?.addEventListener('click', () => {
        const reason = prompt('Why are you reporting this ad?\n(Spam / Fake / Underage / Illegal / Other)');
        if (!reason) return;
        fetch('{{ route('ads.report', $ad) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ reason }),
        }).then(async (response) => {
            if (!response.ok) {
                const payload = await response.json().catch(() => ({}));
                throw new Error(payload.message || 'Unable to submit report.');
            }
            alert('Report submitted. Thank you.');
        }).catch((err) => alert(err.message || 'Something went wrong.'));
    });

    // ---- share ----
    const pageUrl = window.location.href;
    const pageTitle = {!! json_encode($ad->title) !!};

    document.querySelectorAll('[data-share]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.share;
            let shareUrl = '';
            if (type === 'facebook') shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(pageUrl)}`;
            if (type === 'twitter') shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(pageUrl)}&text=${encodeURIComponent(pageTitle)}`;
            if (type === 'whatsapp') shareUrl = `https://wa.me/?text=${encodeURIComponent(pageTitle + ' - ' + pageUrl)}`;
            if (shareUrl) window.open(shareUrl, '_blank', 'noopener,width=600,height=500');
        });
    });

    document.getElementById('pdCopyLinkBtn')?.addEventListener('click', function () {
        navigator.clipboard.writeText(pageUrl).then(() => {
            const original = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => { this.innerHTML = original; }, 1500);
        });
    });
})();
</script>
@endpush