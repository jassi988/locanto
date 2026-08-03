@extends('layouts.app')
@section('title', 'Post New Ad – Deep Escorts')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .pa-wrap {
        --pa-primary: #4b27da;
        --pa-primary-dark: #2a168a;
        --pa-primary-light: #ece9ff;
        --pa-primary-soft: #bba5ff;
        --pa-muted: #766f8f;
        --pa-border: #e7e4f2;
        --pa-text: #1e1835;
        --pa-green: #1fae5f;
        --pa-green-bg: #e8f9ef;
        --pa-orange: #c47a13;
        --pa-orange-bg: #fff3e0;
        --pa-red: #e53e3e;
        --pa-radius-sm: 8px;
        --pa-radius-md: 14px;
        --pa-radius-lg: 20px;
        --pa-shadow-sm: 0 8px 20px rgba(38, 21, 110, 0.06);
        --pa-shadow-md: 0 18px 45px rgba(38, 21, 110, 0.12);
        --pa-transition: all 0.2s ease;
        font-family: 'Inter', sans-serif;
        color: var(--pa-text);
    }
    .pa-wrap * { box-sizing: border-box; }
    .pa-wrap img { max-width: 100%; display: block; }
    .pa-wrap button { font: inherit; cursor: pointer; border: none; }
    .pa-wrap input, .pa-wrap select, .pa-wrap textarea { font: inherit; }
    .pa-wrap a { text-decoration: none; color: inherit; }
    .pa-sr-only {
        position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
        overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0;
    }

    /* Tom Select overrides, scoped */
    .pa-wrap .ts-wrapper .ts-control {
        border: 1.5px solid var(--pa-border) !important;
        border-radius: var(--pa-radius-sm) !important;
        padding: 9px 14px !important;
        font-size: 13.5px !important;
        font-family: 'Inter', sans-serif !important;
        box-shadow: none !important;
        min-height: 44px;
        cursor: pointer;
    }
    .pa-wrap .ts-wrapper.focus .ts-control { border-color: var(--pa-primary) !important; box-shadow: 0 0 0 3px rgba(75,39,218,0.12) !important; }
    .pa-wrap .ts-wrapper .ts-dropdown { border-radius: var(--pa-radius-sm) !important; border: 1.5px solid var(--pa-border) !important; box-shadow: var(--pa-shadow-md) !important; font-family: 'Inter', sans-serif !important; }
    .pa-wrap .ts-wrapper .ts-dropdown .option { font-size: 13.5px; padding: 9px 14px; }
    .pa-wrap .ts-wrapper .ts-dropdown .option:hover,
    .pa-wrap .ts-wrapper .ts-dropdown .option.active { background: var(--pa-primary-light) !important; color: var(--pa-primary) !important; }
    .pa-wrap .ts-wrapper.disabled .ts-control { background: #f9f9f9 !important; opacity: .6; cursor: not-allowed; }

    /* ================= HERO ================= */
    .pa-hero {
        position: relative; overflow: hidden;
        background: linear-gradient(110deg, #2a1073 0%, #4b27da 55%, #6c49ff 100%);
        color: #fff; padding: 42px 36px; display: flex; align-items: center; gap: 30px;
        border-radius: var(--pa-radius-lg);
        margin-bottom: 22px;
    }
    .pa-hero::after {
        content: ''; position: absolute; right: -60px; top: -60px; width: 340px; height: 340px;
        border-radius: 50%; background: rgba(255,255,255,0.06); pointer-events: none;
    }
    .pa-hero-content { position: relative; z-index: 2; max-width: 560px; }
    .pa-hero h1 { margin: 0 0 10px; font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; letter-spacing: -0.02em; }
    .pa-hero p { margin: 0; font-size: 15px; color: rgba(255,255,255,0.85); line-height: 1.5; }
    .pa-hero-image {
        position: relative; z-index: 1; margin-left: auto; flex-shrink: 0;
        width: 280px; height: 160px; border-radius: var(--pa-radius-md); overflow: hidden;
    }
    .pa-hero-image img { width: 100%; height: 100%; object-fit: cover; }

    /* ================= STEPPER ================= */
    .pa-stepper {
        display: flex; align-items: flex-start; justify-content: center;
        gap: 0; padding: 6px 20px 26px; max-width: 900px; margin: 0 auto;
    }
    .pa-step { display: flex; flex-direction: column; align-items: center; gap: 8px; position: relative; }
    .pa-step-circle {
        width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-size: 14px; font-weight: 700; border: 2px solid #d6d2ea; color: var(--pa-muted); background: #fff;
        transition: var(--pa-transition); flex-shrink: 0;
    }
    .pa-step.pa-active .pa-step-circle { background: var(--pa-primary); border-color: var(--pa-primary); color: #fff; }
    .pa-step.pa-done .pa-step-circle { background: var(--pa-primary); border-color: var(--pa-primary); color: #fff; }
    .pa-step-label { font-size: 12.5px; font-weight: 600; color: var(--pa-muted); white-space: nowrap; }
    .pa-step.pa-active .pa-step-label { color: var(--pa-primary); font-weight: 700; }
    .pa-step-line { width: 70px; height: 2px; background: #d6d2ea; margin: 0 6px; align-self: flex-start; margin-top: 17px; flex-shrink: 0; }
    .pa-step-line.pa-done { background: var(--pa-primary); }

    /* ================= BODY GRID ================= */
    .pa-body { display: grid; grid-template-columns: 1.75fr 1fr; gap: 22px; align-items: start; }

    .pa-card {
        background: #fff; border: 1px solid var(--pa-border); border-radius: var(--pa-radius-md);
        box-shadow: var(--pa-shadow-sm); padding: 26px;
    }
    .pa-card-head { display: flex; align-items: center; gap: 10px; margin-bottom: 22px; }
    .pa-card-head-icon {
        width: 32px; height: 32px; border-radius: 9px; background: var(--pa-primary-light); color: var(--pa-primary);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .pa-card-head-icon svg { width: 17px; height: 17px; }
    .pa-card-head h2 { font-size: 18px; font-weight: 800; margin: 0; }

    .pa-field { margin-bottom: 20px; }
    .pa-field label { display: block; font-size: 13.5px; font-weight: 700; color: #302a4d; margin-bottom: 8px; }
    .pa-required { color: var(--pa-red); }
    .pa-field input[type="text"],
    .pa-field input[type="number"],
    .pa-field input[type="tel"],
    .pa-field select,
    .pa-field textarea {
        width: 100%; border: 1px solid var(--pa-border); border-radius: var(--pa-radius-sm);
        padding: 12px 14px; font-size: 13.5px; color: var(--pa-text); background: #fff; transition: var(--pa-transition);
    }
    .pa-field input::placeholder, .pa-field textarea::placeholder { color: #a29cba; }
    .pa-field input:focus, .pa-field select:focus, .pa-field textarea:focus {
        outline: none; border-color: var(--pa-primary); box-shadow: 0 0 0 3px rgba(75,39,218,0.12);
    }
    .pa-field select {
        cursor: pointer; appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23766f8f' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 14px center; padding-right: 34px;
    }
    .pa-field textarea { resize: vertical; min-height: 110px; font-family: inherit; }
    .pa-char-count { text-align: right; font-size: 11.5px; color: var(--pa-muted); margin-top: 6px; }

    /* ---- rich text editor (description) ---- */
    .pa-editor-wrap { border: 1px solid var(--pa-border); border-radius: var(--pa-radius-sm); overflow: hidden; transition: var(--pa-transition); }
    .pa-editor-wrap.pa-editor-focus { border-color: var(--pa-primary); box-shadow: 0 0 0 3px rgba(75,39,218,0.12); }
    .pa-editor-wrap .ql-toolbar.ql-snow {
        border: none; border-bottom: 1px solid var(--pa-border); background: #faf9fd;
        padding: 8px 10px; font-family: inherit;
    }
    .pa-editor-wrap .ql-container.ql-snow { border: none; font-family: inherit; font-size: 13.5px; }
    .pa-editor-wrap .ql-editor { min-height: 140px; padding: 12px 14px; color: var(--pa-text); line-height: 1.6; }
    .pa-editor-wrap .ql-editor.ql-blank::before { color: #a29cba; font-style: normal; font-family: inherit; font-size: 13.5px; left: 14px; right: 14px; }
    .pa-editor-wrap .ql-snow.ql-toolbar button:hover,
    .pa-editor-wrap .ql-snow.ql-toolbar button.ql-active { color: var(--pa-primary); }
    .pa-editor-wrap .ql-snow.ql-toolbar button:hover .ql-stroke,
    .pa-editor-wrap .ql-snow.ql-toolbar button.ql-active .ql-stroke { stroke: var(--pa-primary); }
    .pa-editor-wrap .ql-snow.ql-toolbar button:hover .ql-fill,
    .pa-editor-wrap .ql-snow.ql-toolbar button.ql-active .ql-fill { fill: var(--pa-primary); }

    .pa-hint { font-size: 12px; color: var(--pa-muted); margin-top: -12px; margin-bottom: 18px; }
    .pa-invalid-feedback { font-size: 12px; color: var(--pa-red); margin-top: 6px; display: none; }
    .pa-field.pa-has-error input,
    .pa-field.pa-has-error select,
    .pa-field.pa-has-error textarea,
    .pa-field.pa-has-error .pa-editor-wrap { border-color: var(--pa-red); }
    .pa-field.pa-has-error .pa-invalid-feedback { display: block; }

    .pa-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .pa-row-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }

    /* ---- step panels ---- */
    .pa-step-panel { display: none; }
    .pa-step-panel.pa-panel-active { display: block; }

    .pa-step-actions { display: flex; justify-content: center; align-items: center; margin-top: 6px; gap: 10px; }
    .pa-btn {
        display: inline-flex; align-items: center; gap: 8px;
        font-weight: 700; font-size: 14px; padding: 13px 24px; border-radius: var(--pa-radius-sm);
        transition: var(--pa-transition);
    }
    .pa-btn svg { width: 16px; height: 16px; }
    .pa-btn-primary { background: var(--pa-primary) !important; color: #fff; margin-left: auto; }
    .pa-btn-primary:hover { background: var(--pa-primary-dark); transform: translateY(-1px); }
    .pa-btn-ghost { background: #f4f3fb; color: #4a4468; }
    .pa-btn-ghost:hover { background: #ece9f7; }
    .pa-btn-publish { background: var(--pa-green); color: #fff; }
    .pa-btn-publish:hover { background: #178f4d; transform: translateY(-1px); }

    /* ---- images ---- */
    .pa-img-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 10px; margin-bottom: 10px; }
    .pa-img-slot {
        aspect-ratio: 1; border-radius: var(--pa-radius-sm); border: 2px dashed #d9d5ec;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; position: relative; overflow: hidden;
        background: #faf9fd; transition: var(--pa-transition);
    }
    .pa-img-slot:hover { border-color: var(--pa-primary); }
    .pa-img-slot img { width: 100%; height: 100%; object-fit: cover; }
    .pa-img-slot .pa-add-icon { font-size: 28px; color: var(--pa-primary-soft); line-height: 1; }
    .pa-img-slot .pa-remove-btn {
        position: absolute; top: 4px; right: 4px;
        background: rgba(20,10,60,.65); color: #fff;
        width: 22px; height: 22px; border-radius: 50%;
        font-size: 14px; display: flex; align-items: center; justify-content: center;
    }
    .pa-img-slot .pa-cover-badge {
        position: absolute; bottom: 4px; left: 4px;
        background: var(--pa-primary); color: #fff;
        font-size: 9.5px; font-weight: 800; padding: 3px 7px; border-radius: 5px;
    }
    .pa-img-hint { font-size: 12px; color: var(--pa-muted); }

    /* ---- services ---- */
    .pa-services-search {
        width: 100%; padding: 11px 14px; border: 1.5px solid var(--pa-border); border-radius: var(--pa-radius-sm);
        font-size: 13.5px; margin-bottom: 16px;
    }
    .pa-services-search:focus { outline: none; border-color: var(--pa-primary); }
    .pa-category-block { margin-bottom: 18px; }
    .pa-category-name { font-size: 11px; font-weight: 800; color: #a9a2c4; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 9px; }
    .pa-service-pills { display: flex; flex-wrap: wrap; gap: 7px; }
    .pa-service-pill {
        padding: 8px 15px; border-radius: 999px; border: 1.5px solid var(--pa-border);
        font-size: 12.5px; font-weight: 700; cursor: pointer; transition: var(--pa-transition);
        background: #fff; color: #57506f; user-select: none;
    }
    .pa-service-pill:hover { border-color: var(--pa-primary); color: var(--pa-primary); }
    .pa-service-pill.pa-selected { background: var(--pa-primary); border-color: var(--pa-primary); color: #fff; }
    .pa-selected-count { font-size: 12.5px; color: var(--pa-primary); font-weight: 700; margin-top: 12px; }

    /* ---- selected service tags (shown right under Category/Sub Category/City) ---- */
    .pa-service-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 4px; }
    .pa-service-tags:empty { display: none; }
    .pa-tag-chip {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--pa-primary-light); color: var(--pa-primary-dark);
        padding: 7px 8px 7px 14px; border-radius: 999px; font-size: 12.5px; font-weight: 700;
    }
    .pa-tag-chip .pa-tag-remove {
        width: 18px; height: 18px; border-radius: 50%; background: rgba(75,39,218,0.14);
        display: flex; align-items: center; justify-content: center; font-size: 13px; line-height: 1;
        color: var(--pa-primary-dark); flex-shrink: 0;
    }
    .pa-tag-chip .pa-tag-remove:hover { background: var(--pa-primary); color: #fff; }

    /* ---- optional badge ---- */
    .pa-badge { background: var(--pa-primary-light); color: var(--pa-primary); font-size: 10.5px; padding: 3px 10px; border-radius: 20px; font-weight: 800; margin-left: 8px; vertical-align: middle; }
    .pa-badge-optional { background: #f4f4f4; color: var(--pa-muted); }

    /* ---- sidebar ---- */
    .pa-sidebar { display: flex; flex-direction: column; gap: 18px; position: sticky; top: 84px; }
    .pa-tips-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 14px; }
    .pa-tips-list li { display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 600; color: #322c4d; }
    .pa-tip-check {
        width: 20px; height: 20px; border-radius: 50%; background: var(--pa-green-bg); color: var(--pa-green);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .pa-tip-check svg { width: 11px; height: 11px; }

    .pa-preview-image {
        width: 100%; aspect-ratio: 16/10; background: #ece9f5; border-radius: var(--pa-radius-sm);
        display: flex; align-items: center; justify-content: center; color: #c3bcdb; margin-bottom: 16px; overflow: hidden;
    }
    .pa-preview-image svg { width: 34px; height: 34px; }
    .pa-preview-image img { width: 100%; height: 100%; object-fit: cover; }
    .pa-preview-title-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 8px; }
    .pa-preview-title {
        display: inline-block; background: var(--pa-primary-light); color: var(--pa-primary-dark);
        font-size: 14px; font-weight: 700; padding: 4px 8px; border-radius: 4px;
    }
    .pa-preview-fav { color: #c9c5db; flex-shrink: 0; }
    .pa-preview-location { display: flex; align-items: center; gap: 5px; font-size: 12.5px; color: var(--pa-muted); margin-bottom: 8px; }
    .pa-preview-location svg { width: 13px; height: 13px; flex-shrink: 0; }
    .pa-preview-desc { font-size: 12.5px; color: var(--pa-muted); margin-bottom: 14px; line-height: 1.5; }
    .pa-preview-badge {
        display: inline-block; background: var(--pa-orange-bg); color: var(--pa-orange);
        font-size: 11.5px; font-weight: 700; padding: 5px 12px; border-radius: 999px;
    }

    /* ---- review step ---- */
    .pa-review-group { margin-bottom: 20px; }
    .pa-review-group h4 { font-size: 12.5px; font-weight: 800; color: #a9a2c4; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 10px; }
    .pa-review-rows { display: flex; flex-direction: column; gap: 8px; }
    .pa-review-row { display: flex; justify-content: space-between; gap: 12px; font-size: 13.5px; padding: 8px 0; border-bottom: 1px solid #f1eff9; }
    .pa-review-row span:first-child { color: var(--pa-muted); font-weight: 600; flex-shrink: 0; }
    .pa-review-row span:last-child { color: var(--pa-text); font-weight: 700; text-align: right; }
    .pa-review-edit { color: var(--pa-primary); font-size: 12px; font-weight: 700; }

    /* ================= FEATURES BAR ================= */
    .pa-features-inner {
        display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;
        background: #fff; border: 1px solid var(--pa-border); border-radius: var(--pa-radius-md);
        padding: 22px 26px; box-shadow: var(--pa-shadow-sm); margin-top: 26px;
    }
    .pa-feature { display: flex; align-items: center; gap: 12px; }
    .pa-feature-icon { width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .pa-feature-icon svg { width: 19px; height: 19px; }
    .pa-feature-icon.pa-icon-purple { background: #ece5ff; color: #7c4dff; }
    .pa-feature-icon.pa-icon-blue { background: #e3edff; color: #3b7bff; }
    .pa-feature-icon.pa-icon-green { background: var(--pa-green-bg); color: var(--pa-green); }
    .pa-feature-icon.pa-icon-orange { background: var(--pa-orange-bg); color: #e0961a; }
    .pa-feature-title { font-size: 14px; font-weight: 800; margin: 0 0 2px; }
    .pa-feature-title.pa-t-purple { color: #7c4dff; }
    .pa-feature-title.pa-t-blue { color: #3b7bff; }
    .pa-feature-title.pa-t-green { color: var(--pa-green); }
    .pa-feature-title.pa-t-orange { color: #e0961a; }
    .pa-feature-sub { font-size: 12px; color: var(--pa-muted); margin: 0; }

    /* ============================================================ */
    /* RESPONSIVE */
    /* ============================================================ */
    @media (max-width: 980px) {
        .pa-body { grid-template-columns: 1fr; }
        .pa-hero-image { display: none; }
    }
    @media (max-width: 640px) {
        .pa-hero { padding: 28px 20px; border-radius: var(--pa-radius-md); }
        .pa-card { padding: 18px; }
        .pa-row-2, .pa-row-3 { grid-template-columns: 1fr; gap: 0; }
        .pa-row-2 .pa-field, .pa-row-3 .pa-field { margin-bottom: 20px; }
        .pa-stepper { padding: 4px 10px 18px; justify-content: space-between; }
        .pa-step { flex: 0 0 auto; gap: 5px; }
        .pa-step-circle { width: 26px; height: 26px; font-size: 11px; }
        .pa-step-label { display: block; font-size: 9px; white-space: normal; text-align: center; max-width: 46px; line-height: 1.2; }
        .pa-step-line { flex: 1 1 auto; width: auto; min-width: 6px; margin: 0 2px; align-self: center; margin-top: -14px; }
        .pa-btn { padding: 13px 18px; font-size: 13.5px; }
        .pa-step-actions { flex-wrap: wrap; }
        .pa-btn-primary { width: 100%; margin-left: 0; justify-content: center; }
        .pa-btn-ghost { flex: 1; justify-content: center; }
        .pa-features-inner { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

@section('content')
<div class="pa-wrap" id="paApp">

    {{-- ===== HERO ===== --}}
    <section class="pa-hero">
        <div class="pa-hero-content">
            <h1>Post Your Ad</h1>
            <p>Reach thousands of people by posting your ad in just a few simple steps.</p>
        </div>
        <div class="pa-hero-image">
            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=700&q=80" alt="">
        </div>
    </section>

    {{-- ===== STEPPER ===== --}}
    <div class="pa-stepper" id="paStepper"></div>

    @if($errors->any())
        <div style="background:#fdecea;border:1.5px solid #f5c6c6;color:#c62828;padding:13px 18px;border-radius:12px;font-size:13.5px;margin-bottom:18px;max-width:1140px;margin-left:auto;margin-right:auto;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('ads.store') }}" enctype="multipart/form-data" id="paForm" novalidate>
        @csrf
        <input type="hidden" name="action" id="paFormAction" value="draft">

        <div class="pa-body">
            <div>

                {{-- ============ STEP 1: BASIC INFO ============ --}}
                <div class="pa-step-panel pa-panel-active" data-step="1">
                    <div class="pa-card">
                        <div class="pa-card-head">
                            <span class="pa-card-head-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Z"/><path d="M14 2v6h6"/></svg>
                            </span>
                            <h2>Basic Information</h2>
                        </div>

                        <div class="pa-field" data-field="title">
                            <label for="paTitle">Ad Title <span class="pa-required">*</span></label>
                            <input type="text" id="paTitle" name="title" placeholder="Enter a clear and catchy title for your ad" maxlength="150" value="{{ old('title') }}" required minlength="5">
                            <div class="pa-char-count"><span id="paTitleCount">0</span>/150</div>
                            <div class="pa-invalid-feedback">@error('title'){{ $message }}@else Please enter a title (at least 5 characters). @enderror</div>
                        </div>

                        <div class="pa-field" data-field="district_id">
                            <label for="paCity">City <span class="pa-required">*</span></label>
                            <select id="paCity" name="district_id" required>
                                <option value="">Select City</option>
                                @foreach($states as $state)
                                    <optgroup label="{{ $state->name }}">
                                        @foreach($state->districts as $district)
                                            <option value="{{ $district->id }}" @selected(old('district_id') == $district->id)>{{ $district->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <div class="pa-invalid-feedback">@error('district_id'){{ $message }}@else Please select a city. @enderror</div>
                        </div>

                        <div class="pa-service-tags" id="paCategoryTags"></div>

                        <div class="pa-field" data-field="description">
                            <label for="paDescription">Description <span class="pa-required">*</span></label>
                            <div class="pa-editor-wrap" id="paEditorWrap">
                                <div id="paDescriptionEditor"></div>
                            </div>
                            <textarea id="paDescription" name="description" required style="display:none">{{ old('description') }}</textarea>
                            <div class="pa-char-count"><span id="paDescCount">0</span> characters</div>
                            <div class="pa-invalid-feedback">@error('description'){{ $message }}@else Please enter a description (at least 20 characters). @enderror</div>
                        </div>

                        <div class="pa-step-actions">
                            <button type="button" class="pa-btn pa-btn-primary" data-next>
                                Save &amp; Continue
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ============ STEP 2: DETAILS ============ --}}
                <div class="pa-step-panel" data-step="2">
                    <div class="pa-card">
                        <div class="pa-card-head">
                            <span class="pa-card-head-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <h2>Personal &amp; Contact Details</h2>
                        </div>

                        <div class="pa-row-2">
                            <div class="pa-field" data-field="name">
                                <label for="paName">Display Name <span class="pa-required">*</span></label>
                                <input type="text" id="paName" name="name" placeholder="Name shown on ad" maxlength="100" value="{{ old('name') }}" required>
                                <div class="pa-invalid-feedback">@error('name'){{ $message }}@else Please enter a display name. @enderror</div>
                            </div>
                            <div class="pa-field" data-field="age">
                                <label for="paAge">Age <span class="pa-required">*</span></label>
                                <input type="number" id="paAge" name="age" placeholder="18–99" min="18" max="99" value="{{ old('age') }}" required>
                                <div class="pa-invalid-feedback">@error('age'){{ $message }}@else Age must be between 18 and 99. @enderror</div>
                            </div>
                        </div>

                        <div class="pa-row-3">
                            <div class="pa-field" data-field="gender">
                                <label for="paGender">Gender <span class="pa-required">*</span></label>
                                <select id="paGender" name="gender" required>
                                    <option value="">Select</option>
                                    @foreach(['female'=>'Female','male'=>'Male','transgender'=>'Transgender','other'=>'Other'] as $v => $l)
                                        <option value="{{ $v }}" @selected(old('gender') == $v)>{{ $l }}</option>
                                    @endforeach
                                </select>
                                <div class="pa-invalid-feedback">@error('gender'){{ $message }}@else Please select a gender. @enderror</div>
                            </div>
                            <div class="pa-field" data-field="nationality">
                                <label for="paNationality">Nationality <span class="pa-required">*</span></label>
                                <select id="paNationality" name="nationality" required>
                                    <option value="">Select</option>
                                    @foreach(['Indian','Russian','Thai','Filipino','Colombian','Brazilian','European','American','African','Other'] as $n)
                                        <option value="{{ $n }}" @selected(old('nationality') == $n)>{{ $n }}</option>
                                    @endforeach
                                </select>
                                <div class="pa-invalid-feedback">@error('nationality'){{ $message }}@else Please select a nationality. @enderror</div>
                            </div>
                            <div class="pa-field" data-field="ethnicity">
                                <label for="paEthnicity">Ethnicity <span class="pa-required">*</span></label>
                                <select id="paEthnicity" name="ethnicity" required>
                                    <option value="">Select</option>
                                    @foreach(['Asian','South Asian','East Asian','European','Latin','African','Middle Eastern','Mixed','Other'] as $e)
                                        <option value="{{ $e }}" @selected(old('ethnicity') == $e)>{{ $e }}</option>
                                    @endforeach
                                </select>
                                <div class="pa-invalid-feedback">@error('ethnicity'){{ $message }}@else Please select an ethnicity. @enderror</div>
                            </div>
                        </div>

                        <div class="pa-row-2">
                            <div class="pa-field" data-field="whatsapp_number">
                                <label for="paWhatsapp">WhatsApp Number <span class="pa-required">*</span></label>
                                <input type="tel" id="paWhatsapp" name="whatsapp_number" placeholder="+91 98765 43210" value="{{ old('whatsapp_number') }}" required>
                                <div class="pa-invalid-feedback">@error('whatsapp_number'){{ $message }}@else Please enter a valid WhatsApp number. @enderror</div>
                            </div>
                            <div class="pa-field">
                                <label for="paAltContact">Alt. Contact <span class="pa-badge pa-badge-optional">Optional</span></label>
                                <input type="tel" id="paAltContact" name="alt_contact" placeholder="+91 98765 43210" value="{{ old('alt_contact') }}">
                            </div>
                        </div>

                        <div class="pa-step-actions">
                            <button type="button" class="pa-btn pa-btn-ghost" data-back>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 5l-7 7 7 7"/></svg>
                                Back
                            </button>
                            <button type="button" class="pa-btn pa-btn-primary" data-next>
                                Save &amp; Continue
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ============ STEP 3: IMAGES ============ --}}
                <div class="pa-step-panel" data-step="3">
                    <div class="pa-card">
                        <div class="pa-card-head">
                            <span class="pa-card-head-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                            </span>
                            <h2>Photos <span class="pa-badge">Min {{ $settings->min_images }} · Max {{ $settings->max_images }}</span></h2>
                        </div>

                        <div class="pa-img-grid" id="paImageGrid"></div>
                        <input type="file" id="paImageInput" name="images[]" multiple accept="image/*" style="display:none">
                        <div class="pa-img-hint">First photo = cover. JPG/PNG/WEBP, max 5MB each.</div>
                        <div class="pa-invalid-feedback" id="paImagesError">@error('images'){{ $message }}@enderror</div>

                        <div class="pa-step-actions">
                            <button type="button" class="pa-btn pa-btn-ghost" data-back>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 5l-7 7 7 7"/></svg>
                                Back
                            </button>
                            <button type="button" class="pa-btn pa-btn-primary" data-next>
                                Save &amp; Continue
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ============ STEP 4: ADDITIONAL (Services + Body Details) ============ --}}
                <div class="pa-step-panel" data-step="4">
                    <div class="pa-card" style="margin-bottom: 16px;">
                        <div class="pa-card-head">
                            <span class="pa-card-head-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                            </span>
                            <h2>Services <span class="pa-badge">Select one or more</span></h2>
                        </div>
                        <input type="text" class="pa-services-search" id="paServiceSearch" placeholder="🔍 Search services…">
                        <div id="paServicesContainer">
                            @foreach($categories as $category)
                                @php $activeServices = $category->services->where('is_active', true); @endphp
                                @if($activeServices->count())
                                <div class="pa-category-block" data-cat="{{ strtolower($category->name) }}">
                                    <div class="pa-category-name">{{ $category->name }}</div>
                                    <div class="pa-service-pills">
                                        @foreach($activeServices as $service)
                                            <div class="pa-service-pill" data-id="{{ $service->id }}" data-name="{{ strtolower($service->name) }}">{{ $service->name }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="pa-selected-count" id="paServiceCount">0 services selected</div>
                        <div id="paServiceInputs"></div>
                        <div class="pa-invalid-feedback" id="paServicesError">@error('services'){{ $message }}@enderror</div>
                    </div>

                    <div class="pa-card">
                        <div class="pa-card-head">
                            <span class="pa-card-head-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.3 1 2.3h6c0-1 .4-1.8 1-2.3A7 7 0 0 0 12 2Z"/></svg>
                            </span>
                            <h2>Body Details <span class="pa-badge pa-badge-optional">Optional</span></h2>
                        </div>
                        <div class="pa-row-2">
                            <div class="pa-field">
                                <label for="paBodyType">Body Type</label>
                                <select id="paBodyType" name="body_type">
                                    <option value="">Select</option>
                                    @foreach(['Slim','Athletic','Average','Curvy','Plus-size'] as $b)
                                        <option value="{{ $b }}" @selected(old('body_type') == $b)>{{ $b }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="pa-field">
                                <label for="paHairColor">Hair Color</label>
                                <select id="paHairColor" name="hair_color">
                                    <option value="">Select</option>
                                    @foreach(['Black','Dark Brown','Brown','Blonde','Red','Auburn','Grey','Dyed'] as $h)
                                        <option value="{{ $h }}" @selected(old('hair_color') == $h)>{{ $h }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="pa-field">
                                <label for="paBreastSize">Breast Size</label>
                                <input type="text" id="paBreastSize" name="breast_size" placeholder="e.g. 34C" maxlength="10" value="{{ old('breast_size') }}">
                            </div>
                            <div class="pa-field">
                                <label for="paBreastType">Breast Type</label>
                                <select id="paBreastType" name="breast_type">
                                    <option value="">Select</option>
                                    <option value="Natural" @selected(old('breast_type') == 'Natural')>Natural</option>
                                    <option value="Implants" @selected(old('breast_type') == 'Implants')>Implants</option>
                                </select>
                            </div>
                            <div class="pa-field">
                                <label for="paHeight">Height</label>
                                <input type="text" id="paHeight" name="height" placeholder="e.g. 5ft 4in" maxlength="20" value="{{ old('height') }}">
                            </div>
                            <div class="pa-field">
                                <label for="paWeight">Weight</label>
                                <input type="text" id="paWeight" name="weight" placeholder="e.g. 55 kg" maxlength="20" value="{{ old('weight') }}">
                            </div>
                            <div class="pa-field">
                                <label for="paEyeColor">Eye Color</label>
                                <select id="paEyeColor" name="eye_color">
                                    <option value="">Select</option>
                                    @foreach(['Brown','Black','Blue','Green','Grey','Hazel'] as $e)
                                        <option value="{{ $e }}" @selected(old('eye_color') == $e)>{{ $e }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="pa-field">
                                <label for="paSkinTone">Skin Tone</label>
                                <select id="paSkinTone" name="skin_tone">
                                    <option value="">Select</option>
                                    @foreach(['Fair','Light','Wheatish','Medium','Olive','Dark'] as $s)
                                        <option value="{{ $s }}" @selected(old('skin_tone') == $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="pa-step-actions">
                            <button type="button" class="pa-btn pa-btn-ghost" data-back>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 5l-7 7 7 7"/></svg>
                                Back
                            </button>
                            <button type="button" class="pa-btn pa-btn-primary" data-next>
                                Save &amp; Continue
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ============ STEP 5: REVIEW ============ --}}
                <div class="pa-step-panel" data-step="5">
                    <div class="pa-card">
                        <div class="pa-card-head">
                            <span class="pa-card-head-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            </span>
                            <h2>Review &amp; Publish</h2>
                        </div>

                        <div class="pa-review-group">
                            <h4>Basic Information</h4>
                            <div class="pa-review-rows">
                                <div class="pa-review-row"><span>Title</span><span id="paReviewTitle">—</span></div>
                                <div class="pa-review-row"><span>City</span><span id="paReviewLocation">—</span></div>
                                <div class="pa-review-row"><span>Description</span><span id="paReviewDescription">—</span></div>
                            </div>
                        </div>

                        <div class="pa-review-group">
                            <h4>Personal &amp; Contact</h4>
                            <div class="pa-review-rows">
                                <div class="pa-review-row"><span>Name</span><span id="paReviewName">—</span></div>
                                <div class="pa-review-row"><span>Age / Gender</span><span id="paReviewAgeGender">—</span></div>
                                <div class="pa-review-row"><span>Nationality / Ethnicity</span><span id="paReviewNatEth">—</span></div>
                                <div class="pa-review-row"><span>WhatsApp</span><span id="paReviewWhatsapp">—</span></div>
                            </div>
                        </div>

                        <div class="pa-review-group">
                            <h4>Photos &amp; Services</h4>
                            <div class="pa-review-rows">
                                <div class="pa-review-row"><span>Photos uploaded</span><span id="paReviewImageCount">0</span></div>
                                <div class="pa-review-row"><span>Services selected</span><span id="paReviewServiceCount">0</span></div>
                            </div>
                        </div>

                        <div class="pa-hint" style="margin-top: 0;">Choose "Save as Draft" to finish this later, or "Publish Ad" to make it live now.</div>

                        <div class="pa-step-actions">
                            <button type="button" class="pa-btn pa-btn-ghost" data-back>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 5l-7 7 7 7"/></svg>
                                Back
                            </button>
                            <button type="button" class="pa-btn pa-btn-ghost" id="paSaveDraftBtn">Save as Draft</button>
                            <button type="button" class="pa-btn pa-btn-publish" id="paPublishBtn">
                                Publish Ad
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h7l-1 8 10-12h-7l1-8Z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ===== SIDEBAR ===== --}}
            <div class="pa-sidebar" style=" display:none">
                <div class="pa-card">
                    <div class="pa-card-head" style="margin-bottom:16px;">
                        <span class="pa-card-head-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.3 1 2.3h6c0-1 .4-1.8 1-2.3A7 7 0 0 0 12 2Z"/></svg>
                        </span>
                        <h2 style="font-size:16px;">Tips for better results</h2>
                    </div>
                    <ul class="pa-tips-list">
                        <li><span class="pa-tip-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Use a clear and relevant title</li>
                        <li><span class="pa-tip-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Add high quality images</li>
                        <li><span class="pa-tip-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Provide detailed information</li>
                        <li><span class="pa-tip-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Add your contact details</li>
                    </ul>
                </div>

                <div class="pa-card">
                    <h2 style="font-size:16px; margin:0 0 16px;">Preview</h2>
                    <div class="pa-preview-image" id="paPreviewImageWrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    </div>
                    <div class="pa-preview-title-row">
                        <span class="pa-preview-title" id="paPreviewTitle">Ad Title</span>
                        <span class="pa-preview-fav">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                        </span>
                    </div>
                    <div class="pa-preview-location">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z"/><circle cx="12" cy="11" r="2"/></svg>
                        <span id="paPreviewCity">City</span>
                    </div>
                    <div class="pa-preview-desc" id="paPreviewDesc">Short description will appear here...</div>
                    <span class="pa-preview-badge" id="paPreviewServices">0 services</span>
                </div>
            </div>
        </div>
    </form>

    {{-- ===== FEATURES BAR ===== --}}
    <div class="pa-features-inner">
        <div class="pa-feature">
            <span class="pa-feature-icon pa-icon-purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></span>
            <div><p class="pa-feature-title pa-t-purple">100% Free</p><p class="pa-feature-sub">Post your ad for free</p></div>
        </div>
        <div class="pa-feature">
            <span class="pa-feature-icon pa-icon-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m-1 4h1m4-4h1m-1 4h1M9 21v-4h6v4"/></svg></span>
            <div><p class="pa-feature-title pa-t-blue">Wide Reach</p><p class="pa-feature-sub">Get more visibility</p></div>
        </div>
        <div class="pa-feature">
            <span class="pa-feature-icon pa-icon-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></span>
            <div><p class="pa-feature-title pa-t-green">Trusted Platform</p><p class="pa-feature-sub">Verified and secure</p></div>
        </div>
        <div class="pa-feature">
            <span class="pa-feature-icon pa-icon-orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h7l-1 8 10-12h-7l1-8Z"/></svg></span>
            <div><p class="pa-feature-title pa-t-orange">Quick &amp; Easy</p><p class="pa-feature-sub">Post in just 5 minutes</p></div>
        </div>
    </div>

</div>
@endsection

@php
    $categoriesForJs = $categories->map(function ($c) {
        return [
            'id' => $c->id,
            'name' => $c->name,
            'services' => $c->services->where('is_active', true)->values()->map(function ($s) {
                return ['id' => $s->id, 'name' => $s->name];
            }),
        ];
    })->values();
@endphp

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
(function () {
    // Declared first: several functions below (service pills, validation)
    // call updatePreview()/validatePanel() synchronously during setup, and
    // both read these — they must exist before anything else runs.
    const MAX_IMAGES = {{ (int) $settings->max_images }};
    const MIN_IMAGES = {{ (int) $settings->min_images }};
    let imageFiles = [];

    const steps = [
        { label: 'Basic Info' },
        { label: 'Details' },
        { label: 'Images' },
        { label: 'Additional' },
        { label: 'Review' },
    ];
    let currentStep = 1;

    const stepperEl = document.getElementById('paStepper');
    const panels = Array.from(document.querySelectorAll('.pa-step-panel'));
    const form = document.getElementById('paForm');

    function renderStepper() {
        if (!stepperEl) return;
        stepperEl.innerHTML = steps.map((s, i) => {
            const num = i + 1;
            const isActive = num === currentStep;
            const isDone = num < currentStep;
            const circleContent = isDone
                ? '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>'
                : num;
            const line = num < steps.length ? `<div class="pa-step-line ${num < currentStep ? 'pa-done' : ''}"></div>` : '';
            return `
                <div class="pa-step ${isActive ? 'pa-active' : ''} ${isDone ? 'pa-done' : ''}" data-goto="${num}">
                    <div class="pa-step-circle">${circleContent}</div>
                    <div class="pa-step-label">${s.label}</div>
                </div>
                ${line}
            `;
        }).join('');

        stepperEl.querySelectorAll('.pa-step').forEach((el) => {
            el.style.cursor = 'pointer';
            el.addEventListener('click', () => {
                const target = parseInt(el.dataset.goto, 10);
                if (target < currentStep) goToStep(target);
            });
        });
    }

    function showPanel(step) {
        panels.forEach((p) => p.classList.toggle('pa-panel-active', parseInt(p.dataset.step, 10) === step));
    }

    function validatePanel(step) {
        const panel = panels.find((p) => parseInt(p.dataset.step, 10) === step);
        if (!panel) return true;

        let valid = true;
        panel.querySelectorAll('[data-field]').forEach((fieldWrap) => {
            const input = fieldWrap.querySelector('input, select, textarea');
            if (!input) return;
            fieldWrap.classList.remove('pa-has-error');
            if (!input.checkValidity()) {
                fieldWrap.classList.add('pa-has-error');
                valid = false;
            }
        });

        // Step-specific extra checks not covered by native validation
        if (step === 1) {
            const descWrap = panel.querySelector('[data-field="description"]');
            const descErr = descWrap?.querySelector('.pa-invalid-feedback');
            if (descriptionPlainLength() < 20) {
                descWrap?.classList.add('pa-has-error');
                if (descErr) descErr.textContent = 'Please enter a description (at least 20 characters).';
                valid = false;
            } else {
                descWrap?.classList.remove('pa-has-error');
            }
        }

        if (step === 3) {
            const err = document.getElementById('paImagesError');
            if (imageFiles.length < MIN_IMAGES) {
                if (err) { err.textContent = `Please upload at least ${MIN_IMAGES} photo${MIN_IMAGES !== 1 ? 's' : ''}.`; err.style.display = 'block'; }
                valid = false;
            } else if (err) {
                err.style.display = 'none';
            }
        }

        if (step === 4) {
            const err = document.getElementById('paServicesError');
            if (selectedServices.size < 1) {
                if (err) { err.textContent = 'Please select at least 1 service.'; err.style.display = 'block'; }
                valid = false;
            } else if (err) {
                err.style.display = 'none';
            }
        }

        if (!valid) {
            const firstError = panel.querySelector('.pa-has-error, #paImagesError, #paServicesError');
            firstError?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        return valid;
    }

    function goToStep(step) {
        currentStep = Math.min(Math.max(step, 1), steps.length);
        showPanel(currentStep);
        renderStepper();
        if (currentStep === steps.length) updateReview();
        window.scrollTo({ top: stepperEl.getBoundingClientRect().top + window.scrollY - 90, behavior: 'smooth' });
    }

    document.querySelectorAll('[data-next]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (validatePanel(currentStep)) goToStep(currentStep + 1);
        });
    });
    document.querySelectorAll('[data-back]').forEach((btn) => {
        btn.addEventListener('click', () => goToStep(currentStep - 1));
    });

    renderStepper();
    showPanel(currentStep);

    // ---- character counters ----
    function bindCounter(inputId, countId) {
        const input = document.getElementById(inputId);
        const count = document.getElementById(countId);
        if (!input || !count) return;
        const update = () => { count.textContent = input.value.length; };
        input.addEventListener('input', update);
        update();
    }
    bindCounter('paTitle', 'paTitleCount');

    // ---- description rich text editor (Quill) ----
    const descHidden = document.getElementById('paDescription');
    const descCount = document.getElementById('paDescCount');
    const descEditorWrap = document.getElementById('paEditorWrap');

    const descQuill = new Quill('#paDescriptionEditor', {
        theme: 'snow',
        placeholder: 'Describe your services in detail…',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['clean'],
            ],
        },
    });

    // Seed the editor from any previously submitted value (validation
    // failure round-trip) or from an existing ad's saved description.
    if (descHidden.value.trim()) {
        descQuill.clipboard.dangerouslyPasteHTML(descHidden.value);
    }

    function syncDescription() {
        const html = descQuill.getSemanticHTML().trim();
        descHidden.value = html === '<p></p>' ? '' : html;
        if (descCount) descCount.textContent = Math.max(descQuill.getLength() - 1, 0);
    }

    descQuill.on('text-change', syncDescription);
    descQuill.on('selection-change', (range) => {
        descEditorWrap.classList.toggle('pa-editor-focus', Boolean(range));
    });
    syncDescription();

    function descriptionPlainLength() {
        return descQuill.getText().trim().length;
    }

    // ---- city (flat, searchable, grouped by state via optgroup already in the HTML) ----
    const tsCity = new TomSelect('#paCity', { placeholder: 'Search city…', allowEmptyOption: true });
    tsCity.on('change', () => { updatePreview(); });

    // ---- services (real Service Category / Service data) ----
    const categoriesData = @json($categoriesForJs);

    // Flat id -> name lookup, used to render the selected-service tags shown
    // in Step 1 as a live summary of whatever is picked in the Additional step.
    const serviceNameById = {};
    categoriesData.forEach((c) => c.services.forEach((s) => { serviceNameById[s.id] = s.name; }));

    // ---- services ----
    const oldServices = @json(old('services', []));
    const selectedServices = new Set((Array.isArray(oldServices) ? oldServices : Object.values(oldServices)).map(Number));

    function toggleService(pill) {
        const id = Number(pill.dataset.id);
        if (selectedServices.has(id)) {
            selectedServices.delete(id);
            pill.classList.remove('pa-selected');
        } else {
            selectedServices.add(id);
            pill.classList.add('pa-selected');
        }
        syncServiceInputs();
    }

    function syncServiceInputs() {
        const container = document.getElementById('paServiceInputs');
        container.innerHTML = '';
        selectedServices.forEach((id) => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'services[]';
            inp.value = id;
            container.appendChild(inp);
        });
        const n = selectedServices.size;
        document.getElementById('paServiceCount').textContent = n === 0 ? '0 services selected' : `${n} service${n !== 1 ? 's' : ''} selected`;
        renderCategoryTags();
        updatePreview();
    }

    function removeSelectedService(id) {
        selectedServices.delete(id);
        const pill = document.querySelector(`.pa-service-pill[data-id="${id}"]`);
        if (pill) pill.classList.remove('pa-selected');
        syncServiceInputs();
    }

    function renderCategoryTags() {
        const wrap = document.getElementById('paCategoryTags');
        if (!wrap) return;
        wrap.innerHTML = Array.from(selectedServices)
            .map((id) => {
                const name = serviceNameById[id];
                if (!name) return '';
                return `<span class="pa-tag-chip">${name}<span class="pa-tag-remove" data-remove-service="${id}">×</span></span>`;
            })
            .join('');

        wrap.querySelectorAll('[data-remove-service]').forEach((btn) => {
            btn.addEventListener('click', () => removeSelectedService(Number(btn.dataset.removeService)));
        });
    }

    document.querySelectorAll('.pa-service-pill').forEach((pill) => {
        const id = Number(pill.dataset.id);
        if (selectedServices.has(id)) pill.classList.add('pa-selected');
        pill.addEventListener('click', () => toggleService(pill));
    });
    syncServiceInputs();

    const serviceSearch = document.getElementById('paServiceSearch');
    serviceSearch?.addEventListener('input', () => {
        const q = serviceSearch.value.toLowerCase().trim();
        document.querySelectorAll('.pa-service-pill').forEach((pill) => {
            pill.style.display = (q === '' || (pill.dataset.name || '').includes(q)) ? '' : 'none';
        });
        document.querySelectorAll('.pa-category-block').forEach((block) => {
            const anyVisible = [...block.querySelectorAll('.pa-service-pill')].some((p) => p.style.display !== 'none');
            block.style.display = anyVisible ? '' : 'none';
        });
    });

    // ---- images ----
    function renderImageGrid() {
        const grid = document.getElementById('paImageGrid');
        grid.innerHTML = '';
        imageFiles.forEach((file, i) => {
            const slot = document.createElement('div');
            slot.className = 'pa-img-slot';
            slot.innerHTML = `
                <img src="${URL.createObjectURL(file)}" alt="">
                ${i === 0 ? '<div class="pa-cover-badge">Cover</div>' : ''}
                <button type="button" class="pa-remove-btn" data-remove="${i}">×</button>`;
            grid.appendChild(slot);
        });
        if (imageFiles.length < MAX_IMAGES) {
            const add = document.createElement('div');
            add.className = 'pa-img-slot';
            add.innerHTML = '<div class="pa-add-icon">+</div>';
            add.addEventListener('click', () => document.getElementById('paImageInput').click());
            grid.appendChild(add);
        }
        grid.querySelectorAll('[data-remove]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                imageFiles.splice(parseInt(btn.dataset.remove, 10), 1);
                renderImageGrid();
                updatePreview();
            });
        });
        updatePreview();
    }

    document.getElementById('paImageInput').addEventListener('change', function () {
        const remaining = MAX_IMAGES - imageFiles.length;
        imageFiles = [...imageFiles, ...Array.from(this.files).slice(0, remaining)];
        renderImageGrid();
        this.value = '';
    });

    renderImageGrid();

    // ---- live preview (sidebar) ----
    function updatePreview() {
        const title = document.getElementById('paTitle')?.value.trim();
        const desc = descQuill.getText().trim();
        const cityText = tsCity.getValue() ? tsCity.options[tsCity.getValue()]?.text : '';
        const location = cityText || '';

        document.getElementById('paPreviewTitle').textContent = title || 'Ad Title';
        document.getElementById('paPreviewCity').textContent = location || 'City';
        document.getElementById('paPreviewDesc').textContent = desc || 'Short description will appear here...';
        document.getElementById('paPreviewServices').textContent = `${selectedServices.size} service${selectedServices.size !== 1 ? 's' : ''}`;

        const imgWrap = document.getElementById('paPreviewImageWrap');
        if (imageFiles.length) {
            imgWrap.innerHTML = `<img src="${URL.createObjectURL(imageFiles[0])}" alt="">`;
        } else {
            imgWrap.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>';
        }
    }

    document.getElementById('paTitle')?.addEventListener('input', updatePreview);
    descQuill.on('text-change', updatePreview);
    updatePreview();

    // ---- review step ----
    function updateReview() {
        const title = document.getElementById('paTitle')?.value.trim() || '—';
        const desc = descQuill.getText().trim() || '—';
        const cityText = tsCity.getValue() ? tsCity.options[tsCity.getValue()]?.text : '';
        const location = cityText || '—';

        const name = document.getElementById('paName')?.value.trim() || '—';
        const age = document.getElementById('paAge')?.value || '—';
        const gender = document.getElementById('paGender')?.value || '—';
        const nationality = document.getElementById('paNationality')?.value || '—';
        const ethnicity = document.getElementById('paEthnicity')?.value || '—';
        const whatsapp = document.getElementById('paWhatsapp')?.value.trim() || '—';

        document.getElementById('paReviewTitle').textContent = title;
        document.getElementById('paReviewLocation').textContent = location;
        document.getElementById('paReviewDescription').textContent = desc.length > 60 ? desc.slice(0, 60) + '…' : desc;
        document.getElementById('paReviewName').textContent = name;
        document.getElementById('paReviewAgeGender').textContent = `${age} / ${gender ? gender.charAt(0).toUpperCase() + gender.slice(1) : '—'}`;
        document.getElementById('paReviewNatEth').textContent = `${nationality} / ${ethnicity}`;
        document.getElementById('paReviewWhatsapp').textContent = whatsapp;
        document.getElementById('paReviewImageCount').textContent = imageFiles.length;
        document.getElementById('paReviewServiceCount').textContent = selectedServices.size;
    }

    // ---- submit ----
    function attachImagesToForm() {
        const dt = new DataTransfer();
        imageFiles.forEach((f) => dt.items.add(f));
        document.getElementById('paImageInput').files = dt.files;
    }

    function submitForm(action) {
        if (!validatePanel(1) || !validatePanel(2) || !validatePanel(3) || !validatePanel(4)) {
            alert('Please complete all required fields before continuing.');
            return;
        }
        document.getElementById('paFormAction').value = action;
        attachImagesToForm();
        form.requestSubmit();
    }

    document.getElementById('paSaveDraftBtn')?.addEventListener('click', () => submitForm('draft'));
    document.getElementById('paPublishBtn')?.addEventListener('click', () => submitForm('publish'));
})();
</script>
@endpush