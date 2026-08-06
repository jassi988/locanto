@extends('layouts.app')

@section('title', ($props['mode'] ?? 'discover') === 'results' ? 'Search Results – Deep Escorts' : 'Browse Ads – Deep Escorts')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .sv-wrap {
        --sv-primary: #3d1fbd;
        --sv-primary-dark: #2a168a;
        --sv-primary-soft: #bba5ff;
        --sv-primary-light: #ece9ff;
        --sv-muted: #766f8f;
        --sv-surface: #ffffff;
        --sv-border: #ece9f5;
        --sv-shadow-sm: 0 8px 20px rgba(38, 21, 110, 0.06);
        --sv-shadow-md: 0 18px 45px rgba(38, 21, 110, 0.12);
        --sv-radius-sm: 10px;
        --sv-radius-md: 14px;
        --sv-radius-lg: 20px;
        --sv-transition: all 0.2s ease;
        font-family: 'Inter', sans-serif;
        max-width: 1440px;
        margin: 0 auto;
        padding: 14px;
        color: #1e1835;
    }

    .sv-wrap img { max-width: 100%; display: block; height: auto; }
    .sv-wrap a { text-decoration: none; color: inherit; }
    .sv-wrap button { font: inherit; cursor: pointer; border: none; }
    .sv-wrap input, .sv-wrap select { font: inherit; }
    .sv-sr-only {
        position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
        overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0;
    }

    .sv-shell {
        background: var(--sv-surface);
        border-radius: var(--sv-radius-lg);
        overflow: hidden;
        border: 1px solid var(--sv-border);
        box-shadow: var(--sv-shadow-md);
    }

    /* ===== HERO ===== */
    .sv-hero {
        position: relative;
        overflow: hidden;
        padding: 20px 20px;
        color: #fff;
        background: linear-gradient(100deg, #241079 0%, #4b27da 62%, #6c49ff 100%);
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        align-items: center;
        gap: 20px;
        min-height: 300px;
    }
    .sv-hero-content { position: relative; z-index: 2; }
    .sv-hero-image {
        position: relative; z-index: 1; justify-self: end; align-self: stretch;
        width: 100%; max-width: 380px; border-radius: var(--sv-radius-md); overflow: hidden;
        height: 100%; max-height: 260px;
    }
    .sv-hero-image img { width: 100%; height: 100%; object-fit: cover; }

    .sv-hero h1 {
        margin: 0 0 10px;
        font-size: clamp(1.7rem, 3.2vw, 2.5rem);
        line-height: 1.15;
        letter-spacing: -0.02em;
        font-weight: 800;
    }
    .sv-hero p { margin: 0 0 22px; color: rgba(255,255,255,0.85); font-size: 15px; }

    .sv-search-wrap {
        display: grid;
        grid-template-columns: 1.3fr 1fr auto;
        gap: 10px;
        padding: 10px;
        background: rgba(255,255,255,0.98);
        border-radius: var(--sv-radius-sm);
        box-shadow: 0 14px 30px rgba(18,10,69,0.2);
        max-width: 640px;
    }
    .sv-field {
        height: 50px;
        border: 1px solid #ece9f7;
        border-radius: 8px;
        background: #fff;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 14px;
        transition: var(--sv-transition);
    }
    .sv-field:focus-within { border-color: var(--sv-primary); box-shadow: 0 0 0 3px rgba(75,39,218,0.12); }
    .sv-field input, .sv-field select {
        width: 100%; border: 0; outline: 0; background: transparent; color: #1e1835; font-size: 13.5px;
    }
    .sv-field select {
        cursor: pointer;
        appearance: none;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23766f8f' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 6px center;
        padding-right: 24px;
    }
    .sv-search-btn {
        height: 50px;
        min-width: 130px;
        border: 0;
        border-radius: 8px;
        background: linear-gradient(135deg, #5f3bfb, #4b27da);
        color: #fff;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: var(--sv-transition);
        font-size: 14px;
    }
    .sv-search-btn:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(71,32,212,0.3); }
    .sv-search-btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    /* ===== CITY AUTOCOMPLETE ===== */
    .sv-city-suggestions {
        position: absolute; top: calc(100% + 8px); left: 0; right: 0;
        background: #fff; border: 1px solid var(--sv-border); border-radius: 12px;
        box-shadow: 0 20px 45px rgba(38, 21, 110, 0.16), 0 2px 8px rgba(38, 21, 110, 0.06);
        max-height: 280px; overflow-y: auto;
        z-index: 50; display: none; padding: 6px;
        opacity: 0; transform: translateY(-6px);
        transition: opacity 0.15s ease, transform 0.15s ease;
    }
    .sv-city-suggestions.sv-open { display: block; opacity: 1; transform: translateY(0); }

    .sv-city-suggestions::-webkit-scrollbar { width: 6px; }
    .sv-city-suggestions::-webkit-scrollbar-track { background: transparent; }
    .sv-city-suggestions::-webkit-scrollbar-thumb { background: var(--sv-border); border-radius: 6px; }
    .sv-city-suggestions::-webkit-scrollbar-thumb:hover { background: var(--sv-primary-soft); }

    .sv-city-suggestion-item {
        padding: 10px 12px; font-size: 13.5px; font-weight: 600; cursor: pointer;
        display: flex; align-items: center; gap: 10px;
        border-radius: 8px; position: relative;
        transition: background 0.12s ease, color 0.12s ease;
    }
    .sv-city-suggestion-item + .sv-city-suggestion-item { margin-top: 1px; }
    .sv-city-suggestion-item:hover,
    .sv-city-suggestion-item.sv-active { background: var(--sv-primary-light); color: var(--sv-primary-dark); }
    .sv-city-suggestion-item.sv-active { box-shadow: inset 3px 0 0 var(--sv-primary); }

    .sv-city-suggestion-icon {
        flex-shrink: 0; width: 30px; height: 30px; border-radius: 8px;
        background: var(--sv-primary-light); color: var(--sv-primary);
        display: flex; align-items: center; justify-content: center;
        transition: var(--sv-transition);
    }
    .sv-city-suggestion-item:hover .sv-city-suggestion-icon,
    .sv-city-suggestion-item.sv-active .sv-city-suggestion-icon {
        background: var(--sv-primary); color: #fff;
    }
    .sv-city-suggestion-icon svg { width: 15px; height: 15px; }

    .sv-city-suggestion-text { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 1px; }
    .sv-city-suggestion-name { color: #1e1835; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sv-city-suggestion-item:hover .sv-city-suggestion-name,
    .sv-city-suggestion-item.sv-active .sv-city-suggestion-name { color: var(--sv-primary-dark); }
    .sv-city-suggestion-name mark {
        background: none; color: var(--sv-primary); font-weight: 800;
    }
    .sv-city-suggestion-state {
        font-size: 11px; color: var(--sv-muted); font-weight: 500;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }

    .sv-city-suggestion-chevron {
        flex-shrink: 0; opacity: 0; transform: translateX(-4px);
        transition: var(--sv-transition); color: var(--sv-primary);
    }
    .sv-city-suggestion-item:hover .sv-city-suggestion-chevron,
    .sv-city-suggestion-item.sv-active .sv-city-suggestion-chevron {
        opacity: 1; transform: translateX(0);
    }

    .sv-city-suggestions-empty {
        padding: 22px 14px; font-size: 13px; color: var(--sv-muted); text-align: center;
        display: flex; flex-direction: column; align-items: center; gap: 8px;
    }
    .sv-city-suggestions-empty svg { color: var(--sv-primary-soft); }

    /* ===== CHIPS ===== */
    .sv-chips-bar { margin-top: 18px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .sv-chip {
        border-radius: 8px; padding: 8px 14px; font-size: 12.5px; font-weight: 600;
        background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.14);
        color: #fff; transition: var(--sv-transition); cursor: pointer;
    }
    .sv-chip:hover { background: rgba(255,255,255,0.24); }
    .sv-chip.active { background: #fff; color: var(--sv-primary-dark); }
    .sv-chip-extra { display: none; }
    .sv-chips-bar.sv-expanded .sv-chip-extra { display: inline-flex; }
    .sv-more-cities {
        background: rgba(255,255,255,0.9); color: var(--sv-primary-dark); padding: 8px 14px;
        border-radius: 8px; font-size: 12.5px; font-weight: 700;
        display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: var(--sv-transition);
    }
    .sv-more-cities:hover { background: #fff; }

    /* ===== BODY LAYOUT: SIDEBAR + RESULTS ===== */
    .sv-body {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 24px;
        align-items: start;
        padding: 24px 28px 36px;
        background: linear-gradient(180deg, #fcfcff, #f8f8fd);
    }

    /* ===== SIDEBAR FILTERS ===== */
    .sv-sidebar {
        position: sticky;
        top: 84px;
        background: #fff;
        border: 1px solid var(--sv-border);
        border-radius: var(--sv-radius-md);
        padding: 20px;
        box-shadow: var(--sv-shadow-sm);
    }
    .sv-sidebar-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
    .sv-sidebar-head h3 { font-size: 17px; font-weight: 800; margin: 0; }
    .sv-sidebar-reset { background: none; color: var(--sv-primary); font-size: 13px; font-weight: 700; }
    .sv-sidebar-reset:hover { color: var(--sv-primary-dark); }

    .sv-filter-group { margin-bottom: 20px; }
    .sv-filter-group:last-child { margin-bottom: 0; }
    .sv-filter-label { display: block; font-size: 12.5px; font-weight: 700; color: #4a4468; margin-bottom: 8px; }
    .sv-filter-group select {
        width: 100%; height: 42px; border: 1px solid var(--sv-border); border-radius: 8px;
        padding: 0 12px; font-size: 13.5px; color: #1e1835; background: #fff;
        cursor: pointer; appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23766f8f' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 12px center; padding-right: 30px;
    }
    .sv-filter-group select:focus { outline: none; border-color: var(--sv-primary); box-shadow: 0 0 0 3px rgba(75,39,218,0.12); }
    .sv-filter-group select:disabled { background-color: #f7f6fb; color: var(--sv-muted); cursor: not-allowed; }

    .sv-check-row {
        display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 600;
        color: #302a4d; cursor: pointer; user-select: none;
    }
    .sv-check-row input[type="checkbox"] {
        width: 18px; height: 18px; accent-color: var(--sv-primary); cursor: pointer; flex-shrink: 0;
    }

    .sv-age-range { display: flex; align-items: center; gap: 8px; }
    .sv-age-range input[type="number"] {
        width: 100%; height: 38px; border: 1px solid var(--sv-border); border-radius: 8px;
        padding: 0 10px; font-size: 13px; text-align: center;
    }
    .sv-age-range input[type="number"]:focus { outline: none; border-color: var(--sv-primary); }
    .sv-age-range span { color: var(--sv-muted); font-size: 12px; flex-shrink: 0; }

    /* ===== RESULTS ===== */
    .sv-results-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px; }
    .sv-results-count { font-size: 15px; font-weight: 700; color: #1e1835; }
    .sv-results-count span { color: var(--sv-muted); font-weight: 500; }
    .sv-sort-wrap { display: flex; align-items: center; gap: 8px; }
    .sv-sort-wrap label { font-size: 13px; color: var(--sv-muted); font-weight: 600; white-space: nowrap; }
    .sv-sort-wrap select {
        height: 38px; border: 1px solid var(--sv-border); border-radius: 8px; padding: 0 30px 0 12px;
        font-size: 13px; font-weight: 600; color: #1e1835; background: #fff; cursor: pointer; appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23766f8f' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 12px center;
    }
    .sv-sort-wrap select:focus { outline: none; border-color: var(--sv-primary); }

    /* ===== AD LIST ===== */
    .sv-ads-list { display: flex; flex-direction: column; gap: 16px; }
    .sv-ad-card {
        background: #fff; border: 1px solid var(--sv-border); border-radius: var(--sv-radius-md);
        overflow: hidden; display: flex; box-shadow: var(--sv-shadow-sm); transition: var(--sv-transition);
        position: relative;
    }
    .sv-ad-card:hover { box-shadow: var(--sv-shadow-md); transform: translateY(-2px); }

    .sv-thumb-wrap { position: relative; overflow: hidden; background: #ece9f7; flex: 0 0 200px; width: 200px; }
    .sv-thumb-wrap img { width: 100%; height: 100%; object-fit: contain ; transition: var(--sv-transition); }
    .sv-thumb-wrap .sv-noimg {
        width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
        color: var(--sv-muted); font-size: 13px; font-weight: 600; min-height: 150px;
    }
    .sv-ad-card:hover .sv-thumb-wrap img { transform: scale(1.05); }
    .sv-tag {
        position: absolute; top: 10px; left: 10px; border-radius: 6px; background: #5d39ef;
        color: #fff; padding: 4px 10px; font-size: 10.5px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.4px; z-index: 2;
    }

    /* Mobile-only "two images side by side" thumb variant. Hidden on desktop
       (the single big thumbnail above is used there instead) — see the
       max-width:640px block below where the two variants swap visibility. */
    .sv-thumb-double { display: none; gap: 5px; background: transparent; }
    .sv-thumb-cell {
        flex: 1 1 0; height: 100%; min-width: 0; border-radius: var(--sv-radius-sm);
        overflow: hidden; background: #ece9f7; position: relative;
    }
    .sv-thumb-cell img { width: 100%; height: 100%; object-fit: contain; display: block; }
    .sv-thumb-cell .sv-noimg { min-height: 0; font-size: 11px; }

    .sv-ad-body { padding: 16px 18px; display: flex; flex-direction: column; gap: 8px; flex: 1; min-width: 0; }
    .sv-ad-title-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
    .sv-ad-title { font-size: 17px; font-weight: 700; line-height: 1.3; }
    .sv-ad-title:hover { color: var(--sv-primary); }
    .sv-fav-btn {
        flex-shrink: 0; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center;
        justify-content: center; color: #c9c5db; transition: var(--sv-transition); font-size: 16px;
    }
    .sv-fav-btn:hover { color: #ff4757; background: #fff0f1; }

    .sv-meta { font-size: 13px; color: var(--sv-muted); display: flex; align-items: center; gap: 4px; }
    .sv-desc { font-size: 13.5px; color: var(--sv-muted); line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .sv-badges { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 2px; }
    .sv-badge { border-radius: 999px; padding: 4px 10px; font-size: 11px; font-weight: 700; background: #eef9f1; color: #309b5b; }
    .sv-badge.sv-purple { background: #f2edff; color: #7f58ff; }
    .sv-badge.sv-orange { background: #fff3e0; color: #c47a13; }
    .sv-badge.sv-blue { background: #edf3ff; color: #5f88ff; }

    .sv-card-foot { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 6px; gap: 10px; flex-wrap: wrap; }
    .sv-views { display: flex; align-items: center; gap: 5px; font-size: 12.5px; color: var(--sv-muted); font-weight: 600; }
    .sv-view-btn {
        height: 36px; padding: 0 18px; border-radius: 8px; border: 1.5px solid var(--sv-primary);
        color: var(--sv-primary); font-weight: 700; font-size: 12.5px; display: inline-flex; align-items: center;
        transition: var(--sv-transition); white-space: nowrap;
    }
    .sv-view-btn:hover { background: var(--sv-primary); color: #fff; }

    .sv-empty { text-align: center; padding: 60px 20px; color: var(--sv-muted); }
    .sv-empty h3 { color: #1e1835; margin-bottom: 8px; font-size: 20px; }

    /* ===== PAGINATION ===== */
    .sv-pagination { display: flex; justify-content: center; align-items: center; gap: 6px; margin-top: 28px; flex-wrap: wrap; }
    .sv-page-btn {
        min-width: 38px; height: 38px; padding: 0 6px; border-radius: 50%; border: 1px solid var(--sv-border);
        background: #fff; color: #4a4468; font-weight: 700; font-size: 13.5px; display: inline-flex;
        align-items: center; justify-content: center; transition: var(--sv-transition);
    }
    .sv-page-btn:hover:not(.sv-page-active):not(.sv-page-dots) { background: var(--sv-primary-light); border-color: var(--sv-primary); }
    .sv-page-btn.sv-page-active { background: var(--sv-primary); color: #fff; border-color: var(--sv-primary); }
    .sv-page-btn.sv-page-dots { border: none; cursor: default; color: var(--sv-muted); }
    .sv-page-btn:disabled { opacity: .4; cursor: not-allowed; }

    .sv-loading-overlay { opacity: 0.5; pointer-events: none; transition: opacity 0.2s; }

    /* ============================================================ */
    /* RESPONSIVE (baseline only — refined further with mobile design) */
    /* ============================================================ */
    @media (max-width: 992px) {
        .sv-hero { grid-template-columns: 1fr; padding: 30px 22px; }
        .sv-hero-image { display: none; }
        .sv-body { grid-template-columns: 1fr; }
        .sv-sidebar { position: static; }
    }

    @media (max-width: 640px) {
        .sv-wrap { padding: 8px; }
        .sv-search-wrap { grid-template-columns: 1fr; }
        .sv-search-btn { height: 46px; }
        .sv-ad-card { flex-direction: column; }
        .sv-thumb-wrap { width: 100%; height: 180px; }
        .sv-body { padding: 16px 12px 24px; }

        /* Swap to the two-images-side-by-side layout on mobile: the single
           big thumbnail is hidden, the double-image row (10px gap, each
           image properly cropped/filled with object-fit: cover) takes over. */
        .sv-thumb-single { display: none; }
        .sv-thumb-double { display: flex; }
    }
</style>
@endpush

@section('content')
@php
    $filters = $props['filters'] ?? [];
    $mode = $props['mode'] ?? 'discover';
    $states = collect($props['states'] ?? []);
    $serviceCategories = collect($props['service_categories'] ?? []);
    $results = $props['results'] ?? [];
    $initialAds = $mode === 'results' ? ($results['data'] ?? []) : ($props['discover_ads'] ?? []);
    $currentPage = $mode === 'results' ? ($results['current_page'] ?? 1) : 1;
    $lastPage = $mode === 'results' ? ($results['last_page'] ?? 1) : 1;
    $totalResults = $mode === 'results' ? ($results['total'] ?? count($initialAds)) : count($initialAds);

    // Flat, alphabetised list of every district (= "city") across all states,
    // used to drive the primary city selector directly by district_id.
    $allDistricts = $states->flatMap(function ($state) {
        return collect($state['districts'] ?? [])->map(function ($district) use ($state) {
            return [
                'id' => $district['id'],
                'name' => $district['name'],
                'state_id' => $state['id'],
                'state_name' => $state['name'],
            ];
        });
    });

    // Try to match well-known city names to a real district in the data so
    // the quick chips actually filter by that city (district), not a state.
    $popularCityLabels = ['Mumbai', 'Delhi', 'Pune', 'Bangalore', 'Hyderabad', 'Ahmedabad', 'Chennai', 'Kolkata'];
    $popularCityChips = collect($popularCityLabels)
        ->map(function ($label) use ($allDistricts) {
            $match = $allDistricts->first(fn ($d) => str_contains(strtolower($d['name']), strtolower($label)));
            return $match ? ['label' => $label, 'district_id' => $match['id']] : null;
        })
        ->filter()
        ->values();

    // Pre-resolve the currently selected district's name so the text inputs
    // can be pre-filled server-side (e.g. on a shared/bookmarked search URL).
    $svSelectedDistrict = $allDistricts->firstWhere('id', $filters['district_id'] ?? null);
    $svSelectedDistrictName = $svSelectedDistrict['name'] ?? '';
@endphp

<div class="sv-wrap" id="svApp">
    <div class="sv-shell">

        {{-- ===== HERO ===== --}}
        <section class="sv-hero">
            <div class="sv-hero-content">
                <h1>Find the best services<br>in your city</h1>
                <p>Search trusted ads from real listings, updated daily.</p>

                <form class="sv-search-wrap" role="search" id="svSearchForm" action="{{ route('search') }}" method="GET">
                    <label class="sv-field">
                        <span class="sv-sr-only">Search ad</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7b74a3" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" /><path d="m21 21-4.35-4.35" />
                        </svg>
                        <input type="text" id="svQ" name="q" placeholder="Search for services, jobs..." value="{{ $filters['q'] ?? '' }}" autocomplete="off">
                    </label>
                    <label class="sv-field sv-city-autocomplete" style="position:relative;">
                        <span class="sv-sr-only">Select city</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7b74a3" stroke-width="2" aria-hidden="true">
                            <path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z" /><circle cx="12" cy="11" r="2" />
                        </svg>
                        <input type="text" id="svHeroCityInput" placeholder="Type a city..." autocomplete="off" value="{{ $svSelectedDistrictName }}">
                        <input type="hidden" id="svHeroDistrict" name="district_id" value="{{ $filters['district_id'] ?? '' }}">
                        <div class="sv-city-suggestions" id="svHeroCitySuggestions"></div>
                    </label>
                    <button type="submit" class="sv-search-btn" id="svSearchBtn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" /><path d="m21 21-4.35-4.35" />
                        </svg>
                        Search Ads
                    </button>
                </form>

                {{-- <div class="sv-chips-bar" id="svChips">
                    @foreach($popularCityChips as $index => $chip)
                        <span class="sv-chip {{ $index >= 8 ? 'sv-chip-extra' : '' }}" data-district-id="{{ $chip['district_id'] }}">{{ $chip['label'] }}</span>
                    @endforeach
                    @if($popularCityChips->count() > 8)
                        <span class="sv-more-cities" id="svMoreCities">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <circle cx="5" cy="12" r="1.5" /><circle cx="12" cy="12" r="1.5" /><circle cx="19" cy="12" r="1.5" />
                            </svg>
                            <span id="svMoreCitiesLabel">More Cities</span>
                        </span>
                    @endif
                </div> --}}
            </div>

            <div class="sv-hero-image">
                <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=800&q=80" alt="">
            </div>
        </section>

        {{-- ===== BODY: SIDEBAR + RESULTS ===== --}}
        <div class="sv-body">

            {{-- ===== SIDEBAR FILTERS ===== --}}
            <aside class="sv-sidebar" id="svSidebar">
                <div class="sv-sidebar-head">
                    <h3>Filters</h3>
                    <button type="button" class="sv-sidebar-reset" id="svFilterReset">Reset</button>
                </div>

                <div class="sv-filter-group">
                    <label class="sv-filter-label" for="svFilterCategory">Category</label>
                    <select id="svFilterCategory">
                        <option value="">All Categories</option>
                        @foreach($serviceCategories as $category)
                            <option value="{{ $category['id'] }}" @selected((string)($filters['service_category_id'] ?? '') === (string)$category['id'])>{{ $category['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sv-filter-group">
                    <label class="sv-filter-label" for="svFilterService">Service</label>
                    <select id="svFilterService" disabled>
                        <option value="">All Services</option>
                    </select>
                </div>

                {{-- <div class="sv-filter-group sv-city-autocomplete" style="position:relative;">
                    <label class="sv-filter-label" for="svFilterCityInput">City</label>
                    <input type="text" id="svFilterCityInput" placeholder="Type a city..." autocomplete="off"
                           value="{{ $svSelectedDistrictName }}"
                           style="width:100%;height:42px;border:1px solid var(--sv-border);border-radius:8px;padding:0 12px;font-size:13.5px;">
                    <input type="hidden" id="svFilterDistrict" value="{{ $filters['district_id'] ?? '' }}">
                    <div class="sv-city-suggestions" id="svFilterCitySuggestions"></div>
                </div> --}}

                <div class="sv-filter-group">
                    <label class="sv-check-row">
                        <input type="checkbox" id="svFilterFeatured" @checked(!empty($filters['featured']))>
                        Featured Ads Only
                    </label>
                </div>

                <div class="sv-filter-group">
                    <label class="sv-filter-label">Age Range</label>
                    <div class="sv-age-range">
                        <input type="number" id="svAgeMin" placeholder="18" min="18" max="99" value="{{ $filters['age_min'] ?? '' }}">
                        <span>to</span>
                        <input type="number" id="svAgeMax" placeholder="60" min="18" max="99" value="{{ $filters['age_max'] ?? '' }}">
                    </div>
                </div>
            </aside>

            {{-- ===== RESULTS ===== --}}
            <div class="sv-results">
                <div class="sv-results-head">
                    <div class="sv-results-count" id="svResultsCount">
                        <span id="svResultsNumber">{{ number_format($totalResults) }}</span> results found
                    </div>
                    <div class="sv-sort-wrap">
                        <label for="svFilterSort">Sort By:</label>
                        <select id="svFilterSort">
                            <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Latest</option>
                            <option value="promoted" @selected(($filters['sort'] ?? '') === 'promoted')>Featured First</option>
                            <option value="most_viewed" @selected(($filters['sort'] ?? '') === 'most_viewed')>Most Viewed</option>
                        </select>
                    </div>
                </div>

                <div class="sv-ads-list" id="svAdsList">
                    @forelse($initialAds as $ad)
                        @include('app.partials.search-ad-card', ['ad' => $ad])
                    @empty
                        <div class="sv-empty">
                            <h3>No ads found</h3>
                            <p>Try adjusting your filters or search term.</p>
                        </div>
                    @endforelse
                </div>

                <div class="sv-pagination" id="svPagination" data-current="{{ $currentPage }}" data-last="{{ $lastPage }}"></div>
            </div>
        </div>
    </div>
</div>

@php
    $svStatesForJs = $states->map(function ($s) {
        return [
            'id' => $s['id'],
            'name' => $s['name'],
            'districts' => collect($s['districts'] ?? [])->map(function ($d) {
                return ['id' => $d['id'], 'name' => $d['name']];
            })->values(),
        ];
    })->values();

    $svCategoriesForJs = $serviceCategories->map(function ($c) {
        return [
            'id' => $c['id'],
            'name' => $c['name'],
            'services' => collect($c['services'] ?? [])->map(function ($s) {
                return ['id' => $s['id'], 'name' => $s['name']];
            })->values(),
        ];
    })->values();
@endphp

@push('scripts')
<script>
(function () {
    const svStatesJs = @json($svStatesForJs);

    const svCategoriesJs = @json($svCategoriesForJs);

    const initialFilters = @json($filters);
    const initialPage = {{ (int) $currentPage }};
    const initialLastPage = {{ (int) $lastPage }};

    // Flat list of every district across all states, used to power the
    // city text-input autocomplete (name -> id lookups and matching).
    const allDistrictsJs = [];
    svStatesJs.forEach((s) => (s.districts || []).forEach((d) => {
        allDistrictsJs.push({ id: d.id, name: d.name, state: s.name });
    }));

    function findDistrictName(id) {
        if (!id) return '';
        const d = allDistrictsJs.find((x) => String(x.id) === String(id));
        return d ? d.name : '';
    }

    // ---- element refs ----
    const heroForm          = document.getElementById('svSearchForm');
    const heroQ             = document.getElementById('svQ');
    const heroDistrict      = document.getElementById('svHeroDistrict');       // hidden input holding district_id
    const heroCityInput     = document.getElementById('svHeroCityInput');
    const heroCitySuggest   = document.getElementById('svHeroCitySuggestions');
    const searchBtn         = document.getElementById('svSearchBtn');
    const chipsBar          = document.getElementById('svChips');
    const moreCitiesBtn     = document.getElementById('svMoreCities');
    const moreCitiesLbl     = document.getElementById('svMoreCitiesLabel');
    const filterCategory    = document.getElementById('svFilterCategory');
    const filterService     = document.getElementById('svFilterService');
    const filterDistrict    = document.getElementById('svFilterDistrict');    // hidden input holding district_id
    const filterCityInput   = document.getElementById('svFilterCityInput');
    const filterCitySuggest = document.getElementById('svFilterCitySuggestions');
    const filterFeatured    = document.getElementById('svFilterFeatured');
    const ageMin            = document.getElementById('svAgeMin');
    const ageMax            = document.getElementById('svAgeMax');
    const filterSort        = document.getElementById('svFilterSort');
    const filterReset       = document.getElementById('svFilterReset');
    const resultsNumber     = document.getElementById('svResultsNumber');
    const adsList           = document.getElementById('svAdsList');
    const pagination        = document.getElementById('svPagination');

    // Attaches a listener only if the element actually exists — a single
    // missing/renamed element (e.g. stale cached markup) should never take
    // down the rest of the page's interactivity.
    function safeOn(el, event, handler) {
        if (el) el.addEventListener(event, handler);
    }

    // These elements are always rendered unconditionally by the template.
    // If any is missing, the page is most likely serving stale/cached HTML
    // (e.g. an old compiled view) — bail out loudly instead of throwing.
    const missing = ['svSearchForm', 'svAdsList', 'svPagination'].filter((id) => !document.getElementById(id));
    if (missing.length) {
        console.error('[search] Missing expected elements — the page may be showing a stale cached version:', missing);
        return;
    }

    let currentFilters = {
        q: initialFilters.q || '',
        district_id: initialFilters.district_id || '',
        service_category_id: initialFilters.service_category_id || '',
        service_id: initialFilters.service_id || '',
        featured: Boolean(initialFilters.featured),
        age_min: initialFilters.age_min || '',
        age_max: initialFilters.age_max || '',
        sort: initialFilters.sort || 'latest',
    };
    let currentPage = initialPage;

    // ---- helpers ----
    function toResultsEndpoint(url) {
        try {
            const parsed = new URL(url, window.location.origin);
            parsed.pathname = '/search/results';
            return `${parsed.pathname}${parsed.search}`;
        } catch (e) {
            return url;
        }
    }

    // Both the hero and sidebar city inputs represent the same underlying
    // district_id. Keep their visible text and hidden id in sync with
    // each other whenever the value changes from any source (chip click,
    // autocomplete pick, or reset).
    function syncCitySelects(districtId) {
        const name = findDistrictName(districtId);
        if (heroDistrict) heroDistrict.value = districtId || '';
        if (heroCityInput) heroCityInput.value = name;
        if (filterDistrict) filterDistrict.value = districtId || '';
        if (filterCityInput) filterCityInput.value = name;
    }

    function populateServices(select, categoryId, selectedId) {
        if (!select) return;
        select.innerHTML = '<option value="">All Services</option>';
        const category = svCategoriesJs.find((c) => String(c.id) === String(categoryId));
        if (!category) { select.disabled = true; return; }
        select.disabled = false;
        category.services.forEach((s) => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name;
            if (selectedId && String(selectedId) === String(s.id)) opt.selected = true;
            select.appendChild(opt);
        });
    }

    syncCitySelects(currentFilters.district_id);
    populateServices(filterService, currentFilters.service_category_id, currentFilters.service_id);
    if (filterSort) filterSort.value = currentFilters.sort || 'latest';

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function renderAdCard(ad) {
        // Gather up to two images for this ad: prefer the full image_urls
        // list (used for the mobile two-up view), falling back to a single
        // cover image if that's all the API gives us.
        const images = (ad.image_urls && ad.image_urls.length)
            ? ad.image_urls
            : (ad.cover_image_url ? [{ url: ad.cover_image_url, thumbnail_url: ad.cover_image_url }] : []);

        const img1 = images[0] ? (images[0].thumbnail_url || images[0].url) : null;
        const img2 = images[1] ? (images[1].thumbnail_url || images[1].url) : null;

        const publishedRecently = ad.published_at ? ((new Date() - new Date(ad.published_at)) / (1000 * 60 * 60 * 24) <= 3) : false;
        let tag = '';
        if (ad.is_promoted) tag = '<span class="sv-tag">Featured</span>';
        else if (publishedRecently) tag = '<span class="sv-tag">New</span>';

        // Desktop: single large thumbnail (unchanged).
        const singleThumb = img1
            ? `<img src="${escapeHtml(img1)}" alt="${escapeHtml(ad.title)}" loading="lazy" width="400" height="300">`
            : `<div class="sv-noimg">No image</div>`;

        // Mobile: two images side by side, 10px gap, each cropped to fill
        // its box cleanly (object-fit: cover) instead of one big photo.
        function thumbCell(src) {
            return src
                ? `<div class="sv-thumb-cell"><img src="${escapeHtml(src)}" alt="${escapeHtml(ad.title)}" loading="lazy" width="200" height="180"></div>`
                : `<div class="sv-thumb-cell"><div class="sv-noimg">No image</div></div>`;
        }
        const doubleThumb = `${thumbCell(img1)}${thumbCell(img2)}`;

        const badgeClasses = ['sv-purple', 'sv-orange', 'sv-blue'];
        const badges = [];
        if (ad.is_promoted) badges.push('<span class="sv-badge sv-purple">Featured</span>');
        if (ad.age || ad.gender) {
            const g = ad.gender ? ad.gender.charAt(0).toUpperCase() + ad.gender.slice(1) : '';
            badges.push(`<span class="sv-badge sv-blue">${escapeHtml(((ad.age ? ad.age + 'y ' : '') + g).trim())}</span>`);
        }
        (ad.services || []).slice(0, 3).forEach((s, i) => badges.push(`<span class="sv-badge ${badgeClasses[i % badgeClasses.length]}">${escapeHtml(s)}</span>`));

        const waNumber = (ad.whatsapp_number || '').replace(/\D/g, '');
        const fav = waNumber
            ? `<a href="https://wa.me/${waNumber}" target="_blank" rel="noopener" class="sv-fav-btn" aria-label="Contact on WhatsApp" title="Contact on WhatsApp" onclick="event.stopPropagation();">💬</a>`
            : `<span class="sv-fav-btn" role="button" aria-label="Save">♡</span>`;

        const meta = ad.location_label ? `<div class="sv-meta">📍 ${escapeHtml(ad.location_label)}</div>` : '';

        return `
            <article class="sv-ad-card" data-ad-id="${ad.id}">
                <a href="${ad.url}" class="sv-thumb-wrap sv-thumb-single">${tag}${singleThumb}</a>
                <a href="${ad.url}" class="sv-thumb-wrap sv-thumb-double">${tag}${doubleThumb}</a>
                <div class="sv-ad-body">
                    <div class="sv-ad-title-row">
                        <a href="${ad.url}" class="sv-ad-title">${escapeHtml(ad.title || 'Untitled')}</a>
                        ${fav}
                    </div>
                    ${meta}
                    <div class="sv-desc" style="display:none">${escapeHtml(ad.description || 'No description available.')}</div>
                    <div class="sv-badges">${badges.join('')}</div>
                    <div class="sv-card-foot">
                        <span class="sv-views">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z" /><circle cx="12" cy="12" r="3" /></svg>
                            ${(ad.views_count || 0).toLocaleString()} views
                        </span>
                        <a href="${ad.url}" class="sv-view-btn">View Details</a>
                    </div>
                </div>
            </article>
        `;
    }

    function buildPageList(current, last) {
        const delta = 1;
        const range = [];
        for (let i = 1; i <= last; i++) {
            if (i === 1 || i === last || (i >= current - delta && i <= current + delta)) range.push(i);
        }
        const withDots = [];
        let prev = null;
        range.forEach((i) => {
            if (prev !== null) {
                if (i - prev === 2) withDots.push(prev + 1);
                else if (i - prev > 2) withDots.push('...');
            }
            withDots.push(i);
            prev = i;
        });
        return withDots;
    }

    function renderPagination(current, last) {
        if (last <= 1) { pagination.innerHTML = ''; return; }
        const pages = buildPageList(current, last);
        let html = `<button class="sv-page-btn" data-page="${current - 1}" ${current <= 1 ? 'disabled' : ''} aria-label="Previous page">‹</button>`;
        pages.forEach((p) => {
            if (p === '...') {
                html += `<span class="sv-page-btn sv-page-dots">…</span>`;
            } else {
                html += `<button class="sv-page-btn ${p === current ? 'sv-page-active' : ''}" data-page="${p}">${p}</button>`;
            }
        });
        html += `<button class="sv-page-btn" data-page="${current + 1}" ${current >= last ? 'disabled' : ''} aria-label="Next page">›</button>`;
        pagination.innerHTML = html;
    }

    renderPagination(initialPage, initialLastPage);

    // ---- core search ----
    let searchController = null;

    function buildQuery(page) {
        const params = new URLSearchParams();
        if (currentFilters.q) params.set('q', currentFilters.q);
        if (currentFilters.district_id) params.set('district_id', currentFilters.district_id);
        if (currentFilters.service_category_id) params.set('service_category_id', currentFilters.service_category_id);
        if (currentFilters.service_id) params.set('service_id', currentFilters.service_id);
        if (currentFilters.featured) params.set('featured', '1');
        if (currentFilters.age_min) params.set('age_min', currentFilters.age_min);
        if (currentFilters.age_max) params.set('age_max', currentFilters.age_max);
        if (currentFilters.sort && currentFilters.sort !== 'latest') params.set('sort', currentFilters.sort);
        if (page && page > 1) params.set('page', page);
        return params.toString();
    }

    function performSearch(page = 1) {
        if (searchController) searchController.abort();
        searchController = new AbortController();
        currentPage = page;

        const query = buildQuery(page);
        const displayUrl = query ? `/search?${query}` : '/search';
        const target = query ? `/search/results?${query}` : '/search/results';

        if (searchBtn) searchBtn.disabled = true;
        adsList.classList.add('sv-loading-overlay');

        fetch(target, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            signal: searchController.signal,
        })
            .then((r) => {
                if (!r.ok) throw new Error('Search request failed');
                return r.json();
            })
            .then((payload) => {
                const items = payload.mode === 'discover'
                    ? (payload.discover_ads || [])
                    : ((payload.results && payload.results.data) || []);

                adsList.innerHTML = items.map(renderAdCard).join('') ||
                    '<div class="sv-empty"><h3>No ads found</h3><p>Try adjusting your filters or search term.</p></div>';

                const total = payload.mode === 'results' ? ((payload.results && payload.results.total) || items.length) : items.length;
                resultsNumber.textContent = total.toLocaleString();

                const curr = payload.mode === 'results' ? ((payload.results && payload.results.current_page) || 1) : 1;
                const last = payload.mode === 'results' ? ((payload.results && payload.results.last_page) || 1) : 1;
                renderPagination(curr, last);

                window.history.replaceState({}, '', displayUrl);
                document.querySelector('.sv-results')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            })
            .catch((err) => {
                if (err.name !== 'AbortError') console.error(err);
            })
            .finally(() => {
                if (searchBtn) searchBtn.disabled = false;
                adsList.classList.remove('sv-loading-overlay');
            });
    }

    // ---- city autocomplete ----
    const svPinIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z"/><circle cx="12" cy="11" r="2"/></svg>';
    const svSearchIcon = '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>';
    const svChevronIcon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>';

    // Wraps the portion of `name` that matches `term` in <mark> so the typed
    // characters stand out visually in the dropdown.
    function highlightMatch(name, term) {
        const safeName = escapeHtml(name);
        if (!term) return safeName;
        const idx = name.toLowerCase().indexOf(term.toLowerCase());
        if (idx === -1) return safeName;
        const before = escapeHtml(name.slice(0, idx));
        const match = escapeHtml(name.slice(idx, idx + term.length));
        const after = escapeHtml(name.slice(idx + term.length));
        return `${before}<mark>${match}</mark>${after}`;
    }

    function renderCitySuggestions(el, matches, activeIndex, term = '') {
        if (!matches.length) {
            el.innerHTML = `
                <div class="sv-city-suggestions-empty">
                    ${svSearchIcon}
                    <span>No matching city found</span>
                </div>
            `;
            return;
        }
        el.innerHTML = matches.map((d, i) => `
            <div class="sv-city-suggestion-item ${i === activeIndex ? 'sv-active' : ''}" data-id="${d.id}">
                <span class="sv-city-suggestion-icon">${svPinIcon}</span>
                <span class="sv-city-suggestion-text">
                    <span class="sv-city-suggestion-name">${highlightMatch(d.name, term)}</span>
                    <span class="sv-city-suggestion-state">${escapeHtml(d.state)}</span>
                </span>
                <span class="sv-city-suggestion-chevron">${svChevronIcon}</span>
            </div>
        `).join('');
    }

    function setupCityAutocomplete(inputEl, hiddenEl, suggestEl, otherInputEl, otherHiddenEl) {
        if (!inputEl || !hiddenEl || !suggestEl) return;
        let matches = [];
        let activeIndex = -1;
        let activeTerm = '';

        function open(list, term = '') {
            matches = list;
            activeIndex = -1;
            activeTerm = term;
            renderCitySuggestions(suggestEl, list, -1, term);
            suggestEl.classList.add('sv-open');
        }
        function close() {
            suggestEl.classList.remove('sv-open');
            matches = [];
            activeIndex = -1;
            activeTerm = '';
        }

        // Only clicking/selecting a suggestion actually applies the city
        // filter and reloads ads — typing alone never triggers a search.
        function pick(d) {
            inputEl.value = d.name;
            hiddenEl.value = d.id;
            if (otherInputEl) otherInputEl.value = d.name;
            if (otherHiddenEl) otherHiddenEl.value = d.id;
            close();
            currentFilters.district_id = d.id;
            chipsBar.querySelectorAll('.sv-chip').forEach((c) => c.classList.toggle('active', c.dataset.districtId === String(d.id)));
            performSearch(1);
        }

        inputEl.addEventListener('input', () => {
            const term = inputEl.value.trim();
            hiddenEl.value = ''; // typing without picking a suggestion clears the active filter
            if (!term) { close(); return; }
            open(allDistrictsJs.filter((d) => d.name.toLowerCase().includes(term.toLowerCase())).slice(0, 8), term);
        });

        inputEl.addEventListener('focus', () => {
            const term = inputEl.value.trim();
            if (term) open(allDistrictsJs.filter((d) => d.name.toLowerCase().includes(term.toLowerCase())).slice(0, 8), term);
        });

        inputEl.addEventListener('keydown', (e) => {
            if (!suggestEl.classList.contains('sv-open')) return;
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = Math.min(activeIndex + 1, matches.length - 1);
                renderCitySuggestions(suggestEl, matches, activeIndex, activeTerm);
                suggestEl.children[activeIndex]?.scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = Math.max(activeIndex - 1, 0);
                renderCitySuggestions(suggestEl, matches, activeIndex, activeTerm);
                suggestEl.children[activeIndex]?.scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (matches[activeIndex]) pick(matches[activeIndex]);
            } else if (e.key === 'Escape') {
                close();
            }
        });

        // mousedown (not click) so it fires before the input's blur handler
        suggestEl.addEventListener('mousedown', (e) => {
            const item = e.target.closest('.sv-city-suggestion-item');
            if (!item) return;
            const d = matches.find((m) => String(m.id) === item.dataset.id);
            if (d) pick(d);
        });

        document.addEventListener('click', (e) => {
            if (!inputEl.contains(e.target) && !suggestEl.contains(e.target)) close();
        });
    }

    setupCityAutocomplete(heroCityInput, heroDistrict, heroCitySuggest, filterCityInput, filterDistrict);
    setupCityAutocomplete(filterCityInput, filterDistrict, filterCitySuggest, heroCityInput, heroDistrict);

    // ---- event wiring ----
    safeOn(heroForm, 'submit', (e) => {
        e.preventDefault();
        currentFilters.q = heroQ ? heroQ.value.trim() : '';
        currentFilters.district_id = heroDistrict ? heroDistrict.value : '';
        syncCitySelects(currentFilters.district_id);
        performSearch(1);
    });

    safeOn(chipsBar, 'click', (e) => {
        const chip = e.target.closest('.sv-chip');
        if (!chip) return;
        const districtId = chip.dataset.districtId;
        chipsBar.querySelectorAll('.sv-chip').forEach((c) => c.classList.remove('active'));
        chip.classList.add('active');
        currentFilters.district_id = districtId;
        syncCitySelects(districtId);
        performSearch(1);
    });

    safeOn(moreCitiesBtn, 'click', () => {
        const expanded = chipsBar.classList.toggle('sv-expanded');
        if (moreCitiesLbl) moreCitiesLbl.textContent = expanded ? 'Show Less' : 'More Cities';
    });

    safeOn(filterCategory, 'change', () => {
        currentFilters.service_category_id = filterCategory.value;
        currentFilters.service_id = '';
        populateServices(filterService, filterCategory.value, '');
        performSearch(1);
    });

    safeOn(filterService, 'change', () => {
        currentFilters.service_id = filterService.value;
        performSearch(1);
    });

    safeOn(filterFeatured, 'change', () => {
        currentFilters.featured = filterFeatured.checked;
        performSearch(1);
    });

    let ageDebounce;
    function onAgeChange() {
        clearTimeout(ageDebounce);
        ageDebounce = setTimeout(() => {
            currentFilters.age_min = ageMin.value;
            currentFilters.age_max = ageMax.value;
            performSearch(1);
        }, 500);
    }
    safeOn(ageMin, 'input', onAgeChange);
    safeOn(ageMax, 'input', onAgeChange);

    safeOn(filterSort, 'change', () => {
        currentFilters.sort = filterSort.value;
        performSearch(1);
    });

    safeOn(filterReset, 'click', () => {
        currentFilters = { q: '', district_id: '', service_category_id: '', service_id: '', featured: false, age_min: '', age_max: '', sort: 'latest' };
        if (heroQ) heroQ.value = '';
        syncCitySelects('');
        if (filterCategory) filterCategory.value = '';
        if (filterSort) filterSort.value = 'latest';
        if (filterFeatured) filterFeatured.checked = false;
        if (ageMin) ageMin.value = '';
        if (ageMax) ageMax.value = '';
        populateServices(filterService, '', '');
        chipsBar.querySelectorAll('.sv-chip').forEach((c) => c.classList.remove('active'));
        performSearch(1);
    });

    pagination.addEventListener('click', (e) => {
        const btn = e.target.closest('.sv-page-btn:not(.sv-page-dots)');
        if (!btn || btn.disabled) return;
        const page = parseInt(btn.dataset.page, 10);
        if (!page || page < 1) return;
        performSearch(page);
    });

    // mark active chip on load, if the current city matches one of the quick chips
    if (currentFilters.district_id) {
        const match = chipsBar.querySelector(`[data-district-id="${currentFilters.district_id}"]`);
        if (match) match.classList.add('active');
    }
})();
</script>
@endpush
@endsection