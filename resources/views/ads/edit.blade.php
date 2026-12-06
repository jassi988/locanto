@extends('layouts.app')
@section('title', 'Edit Ad – Deep Escorts')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .pa-split {
            --p: #5a3df0;
            --p-dark: #4929d8;
            --navy: #27187e;
            --ink: #1c1650;
            --muted: #6a6590;
            --card: #efebff;
            --line: #e7e3f5;
            --field: #cfd8e6;
            --red: #e53e3e;
            --top: var(--hd, 84px);
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            width: 100%;
            margin: 0;
            min-height: calc(100vh - var(--top));
            background: #fff;
            font-family: 'Urbanist', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            overflow-x: clip;
        }

        .pa-split *,
        .pa-split *::before,
        .pa-split *::after {
            box-sizing: border-box;
        }

        .pa-split a {
            color: inherit;
            text-decoration: none;
        }

        .pa-split button {
            font: inherit;
            color: inherit;
            background: none;
            border: 0;
            cursor: pointer;
            padding: 0;
        }

        .pa-split input,
        .pa-split select,
        .pa-split textarea {
            font: inherit;
            color: inherit;
        }

        /* ═════════ LEFT: fixed image panel (sits under the site header) ═════════ */
        .pa-side {
            position: sticky;
            top: var(--top);
            align-self: start;
            height: calc(100vh - var(--top));
            overflow: hidden;
            color: #fff;
            background: #0b0630;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 36px;
            padding: 40px 56px;
        }

        .pa-side-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .pa-side-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 70% 20%;
        }

        .pa-side-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(8, 4, 40, .55) 0%, rgba(20, 12, 82, .25) 40%, rgba(12, 6, 60, .92) 100%),
                linear-gradient(90deg, rgba(8, 4, 40, .5), transparent 70%);
        }

        .pa-side>*:not(.pa-side-bg) {
            position: relative;
            z-index: 1;
        }

        .pa-side-mid h1 {
            margin: 0 0 14px;
            font-size: clamp(34px, 3.4vw, 52px);
            line-height: 1.05;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .pa-side-mid p {
            margin: 0;
            max-width: 420px;
            font-size: 18px;
            line-height: 1.6;
            font-weight: 500;
            color: rgba(255, 255, 255, .85);
        }

        .pa-side-points {
            list-style: none;
            margin: 26px 0 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pa-side-points li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            font-weight: 600;
        }

        .pa-side-points svg {
            flex: none;
            width: 22px;
            height: 22px;
            padding: 4px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .16);
        }

        .pa-side-foot {
            font-size: 14px;
            color: rgba(255, 255, 255, .7);
        }

        /* ═════════ RIGHT: scrollable form ═════════ */
        .pa-main {
            min-width: 0;
            padding: 0 40px;
            display: flex;
            flex-direction: column;
        }

        .pa-form {
            width: 100%;
            max-width: 760px;
            margin: 0 auto;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* back arrow (only addition to the page chrome) */
        .pa-backrow {
            width: 100%;
            max-width: 760px;
            margin: 0 auto;
            padding: 18px 0 0;
        }

        .pa-split .pa-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 44px;
            padding: 0 16px 0 10px;
            border-radius: 999px;
            background: #f1f4f9;
            color: var(--navy);
            font-size: 15px;
            font-weight: 700;
        }

        .pa-split .pa-back:hover {
            background: #e6ebf4;
        }

        .pa-err-top {
            background: #fdecea;
            border: 1.5px solid #f5c6c6;
            color: #c62828;
            padding: 13px 18px;
            border-radius: 14px;
            font-size: 15px;
            margin: 10px 0 0;
        }

        .pa-sec {
            padding: 36px 0;
            border-bottom: 1px solid var(--line);
        }

        .pa-sec:last-of-type {
            border-bottom: 0;
        }

        .pa-sec h2 {
            margin: 0 0 24px;
            font-size: 24px;
            font-weight: 700;
            color: var(--navy);
        }

        .pa-sec h2 small {
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
            margin-left: 8px;
        }

        .pa-field {
            margin-bottom: 16px;
        }

        .pa-field:last-child {
            margin-bottom: 0;
        }

        .pa-in,
        .pa-sel,
        .pa-split .ts-wrapper .ts-control {
            width: 100%;
            height: 56px;
            border: 1.5px solid var(--field) !important;
            border-radius: 14px !important;
            padding: 0 20px;
            font-size: 17px;
            font-weight: 500;
            background: #fff;
            outline: 0;
            box-shadow: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .pa-in[readonly] {
            background: #f5f7fb;
            color: var(--muted);
            cursor: not-allowed;
        }

        .pa-in::placeholder {
            color: #a7b3c6;
        }

        .pa-in:focus,
        .pa-sel:focus {
            border-color: var(--p) !important;
            box-shadow: 0 0 0 3px rgba(90, 61, 240, .14);
        }

        .pa-sel {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            padding-right: 44px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='9' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2327187e' stroke-width='1.8' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
        }

        .pa-sel:invalid {
            color: #a7b3c6;
        }

        .pa-sel option {
            color: var(--ink);
        }

        .pa-split .ts-wrapper .ts-control {
            display: flex;
            align-items: center;
            padding: 0 20px !important;
            cursor: pointer;
        }

        .pa-split .ts-wrapper .ts-control input {
            font-size: 17px !important;
            font-weight: 500;
        }

        .pa-split .ts-wrapper .ts-control input::placeholder,
        .pa-split .ts-wrapper .ts-control .item {
            font-size: 17px;
            font-weight: 500;
        }

        .pa-split .ts-wrapper.focus .ts-control {
            border-color: var(--p) !important;
            box-shadow: 0 0 0 3px rgba(90, 61, 240, .14) !important;
        }

        .pa-split .ts-wrapper.disabled .ts-control {
            background: #f5f7fb !important;
            opacity: .7;
            cursor: not-allowed;
        }

        .pa-split .ts-wrapper .ts-dropdown {
            border-radius: 14px !important;
            border: 1.5px solid var(--line) !important;
            box-shadow: 0 18px 45px rgba(38, 21, 110, .16) !important;
            font-size: 16px;
            overflow: hidden;
        }

        .pa-split .ts-wrapper .ts-dropdown .option {
            padding: 11px 18px;
        }

        .pa-split .ts-wrapper .ts-dropdown .option:hover,
        .pa-split .ts-wrapper .ts-dropdown .active {
            background: var(--card) !important;
            color: var(--p) !important;
        }

        .pa-count {
            text-align: right;
            font-size: 13px;
            color: var(--muted);
            margin-top: 6px;
        }

        .pa-feedback {
            display: none;
            margin-top: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--red);
        }

        .pa-has-error .pa-feedback {
            display: block;
        }

        .pa-has-error .pa-in,
        .pa-has-error .pa-sel,
        .pa-has-error .ts-control,
        .pa-has-error .pa-editor {
            border-color: var(--red) !important;
        }

        .pa-grid2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .pa-grid2>.pa-field {
            margin-bottom: 0;
        }

        /* editor */
        .pa-editor {
            border: 1.5px solid var(--field);
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
        }

        .pa-editor.focus {
            border-color: var(--p);
            box-shadow: 0 0 0 3px rgba(90, 61, 240, .14);
        }

        .pa-editor .ql-toolbar.ql-snow {
            border: 0;
            border-bottom: 1px solid var(--line);
            padding: 12px 16px;
            font-family: inherit;
        }

        .pa-editor .ql-container.ql-snow {
            border: 0;
            font-family: inherit;
            font-size: 17px;
        }

        .pa-editor .ql-editor {
            min-height: 260px;
            padding: 18px 20px;
            line-height: 1.6;
        }

        .pa-editor .ql-editor.ql-blank::before {
            color: #a7b3c6;
            font-style: normal;
            left: 20px;
            right: 20px;
        }

        .pa-editor .ql-snow.ql-toolbar button:hover,
        .pa-editor .ql-snow.ql-toolbar button.ql-active {
            color: var(--p);
        }

        .pa-editor .ql-snow.ql-toolbar button:hover .ql-stroke,
        .pa-editor .ql-snow.ql-toolbar button.ql-active .ql-stroke {
            stroke: var(--p);
        }

        /* photos */
        .pa-photo-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .pa-photo-head h2 {
            margin: 0;
            font-size: 22px;
            line-height: 1.35;
        }

        .pa-split .pa-upload {
            flex: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 24px;
            border-radius: 12px;
            background: #eaf0f7;
            color: var(--navy);
            font-size: 15px;
            font-weight: 600;
        }

        .pa-split .pa-upload:hover {
            background: #dfe7f2;
        }

        .pa-drop {
            border: 2px dashed #c9c1ee;
            border-radius: 16px;
            padding: 18px;
            background: #faf9ff;
            transition: background .15s, border-color .15s;
        }

        .pa-drop.over {
            background: var(--card);
            border-color: var(--p);
        }

        .pa-thumbs {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 12px;
        }

        .pa-thumb {
            position: relative;
            aspect-ratio: 3 / 4;
            border-radius: 14px;
            overflow: hidden;
            background: #eee9ff;
            display: grid;
            place-items: center;
        }

        .pa-thumb img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .pa-thumb.add {
            border: 1.5px dashed #bfb5ee;
            background: #f3f0ff;
            color: var(--p);
            cursor: pointer;
            font-size: 34px;
        }

        .pa-thumb.add:hover {
            background: var(--card);
        }

        .pa-thumb .rm {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: rgba(20, 10, 60, .7);
            color: #fff;
            font-size: 16px;
            display: grid;
            place-items: center;
        }

        .pa-thumb .cv {
            position: absolute;
            left: 6px;
            bottom: 6px;
            padding: 4px 9px;
            border-radius: 7px;
            background: var(--p);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        /* edit page: photo marked for removal */
        .pa-thumb.removed img {
            opacity: .35;
            filter: grayscale(1);
        }

        .pa-thumb .undo {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            background: rgba(229, 62, 62, .6);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.35;
            text-align: center;
        }

        .pa-drop-hint {
            margin: 16px 0 0;
            text-align: center;
            font-size: 15px;
            font-weight: 600;
            color: var(--navy);
        }

        .pa-drop-hint button {
            text-decoration: underline;
        }

        .pa-photo-note {
            margin: 10px 0 0;
            font-size: 13px;
            color: var(--muted);
        }

        /* services */
        .pa-sv-search {
            margin-bottom: 18px;
        }

        .pa-cat {
            margin-bottom: 26px;
        }

        .pa-cat:last-child {
            margin-bottom: 0;
        }

        .pa-cat-name {
            margin-bottom: 10px;
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #9a93bd;
        }

        .pa-chips {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .pa-sel-count {
            margin-top: 14px;
            font-size: 14px;
            font-weight: 700;
            color: var(--p);
        }

        .pa-split .pa-chip {
            min-height: 56px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid var(--field);
            border-radius: 12px;
            background: #fff;
            font-size: 16px;
            font-weight: 500;
            line-height: 1.25;
            text-align: center;
            color: var(--ink);
            outline: 0;
            box-shadow: none;
            user-select: none;
            transition: border-color .12s, color .12s, background .12s;
        }

        .pa-split .pa-chip:hover {
            border-color: var(--p);
            color: var(--p);
        }

        .pa-split .pa-chip.sel {
            background: var(--p);
            border-color: var(--p);
            color: #fff;
            font-weight: 600;
        }

        .pa-split .pa-chip:focus-visible {
            box-shadow: 0 0 0 3px rgba(90, 61, 240, .25);
        }

        .pa-split #paServicesField.pa-has-error .pa-chip {
            border-color: var(--red);
        }

        /* bottom bar */
        .pa-bar {
            position: sticky;
            bottom: 0;
            z-index: 20;
            margin: 20px -40px 0;
            padding: 16px 40px calc(16px + env(safe-area-inset-bottom, 0px));
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-top: 1px solid var(--line);
            box-shadow: 0 -10px 30px rgba(30, 20, 90, .06);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .pa-split .pa-bar .pa-btn {
            height: 58px;
            padding: 0 34px;
            border: 0;
            outline: 0;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            appearance: none;
            -webkit-appearance: none;
            transition: transform .15s, background .15s;
        }

        .pa-split .pa-bar .pa-btn:hover {
            transform: translateY(-1px);
        }

        .pa-split .pa-bar .pa-btn.ghost {
            min-width: 150px;
            background: #eef1f8;
            color: var(--navy);
        }

        .pa-split .pa-bar .pa-btn.ghost:hover {
            background: #e2e7f2;
        }

        .pa-split .pa-bar .pa-btn.main {
            min-width: 240px;
            background: var(--p);
            color: #fff;
            box-shadow: 0 8px 20px rgba(90, 61, 240, .28);
        }

        .pa-split .pa-bar .pa-btn.main:hover {
            background: var(--p-dark);
        }

        .pa-split .pa-bar .pa-btn:focus-visible {
            box-shadow: 0 0 0 3px rgba(90, 61, 240, .3);
        }

        .pa-split .pa-bar .pa-btn:disabled {
            opacity: .55;
            cursor: not-allowed;
            transform: none;
        }

        /* ═════════ TABLET + MOBILE ═════════ */
        @media (max-width: 960px) {
            .pa-split {
                display: block;
            }

            .pa-side {
                display: none;
            }

            .pa-main {
                padding: 0 16px;
            }

            .pa-backrow {
                padding-top: 12px;
            }

            .pa-sec {
                padding: 28px 0;
            }

            .pa-sec h2 {
                font-size: 20px;
                margin-bottom: 18px;
            }

            .pa-in,
            .pa-sel,
            .pa-split .ts-wrapper .ts-control {
                height: 54px;
                font-size: 16px;
            }

            .pa-editor .ql-editor {
                min-height: 220px;
            }

            .pa-photo-head {
                flex-direction: column;
                align-items: stretch;
            }

            .pa-photo-head h2 {
                font-size: 19px;
            }

            .pa-split .pa-upload {
                justify-content: center;
            }

            .pa-thumbs {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pa-bar {
                margin: 12px -16px 0;
                padding: 12px 16px calc(12px + env(safe-area-inset-bottom, 0px));
            }

            .pa-split .pa-bar .pa-btn {
                height: 54px;
                padding: 0 20px;
                font-size: 14px;
            }

            .pa-split .pa-bar .pa-btn.ghost {
                flex: 0 0 auto;
                min-width: 0;
            }

            .pa-split .pa-bar .pa-btn.main {
                flex: 1;
                min-width: 0;
            }
        }

        @media (max-width: 420px) {
            .pa-grid2 {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        @media (min-width: 961px) and (max-height: 760px) {
            .pa-side {
                padding: 28px 44px;
                gap: 24px;
            }

            .pa-side-points {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .pa-split * {
                transition: none !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        // existing photos (after a failed submit, respect which ones were kept)
        $paHasOld = session()->hasOldInput();
        $paKeep = $paHasOld ? collect(old('keep_images', []))->map(fn($v) => (int) $v)->all() : null;
        $paExisting = $ad->images
            ->sortBy('sort_order')
            ->values()
            ->map(
                fn($i) => [
                    'id' => $i->id,
                    'url' => asset('storage/' . $i->path),
                    'keep' => $paKeep === null ? true : in_array($i->id, $paKeep),
                ],
            )
            ->values();

        $body = $ad->bodyDetail;
    @endphp

    <div class="pa-split" id="paApp">

        {{-- ═════════ LEFT: fixed image panel (desktop) ═════════ --}}
        <aside class="pa-side">
            <div class="pa-side-bg"><img src="{{ asset('assets/images/hero-desktop.png') }}" alt=""></div>

            <div class="pa-side-mid">
                <h1>Update your ad<br>anytime</h1>
                <p>Keep your details fresh. Edit your text, photos and services &mdash; changes will be reviewed before
                    going live.</p>
                <ul class="pa-side-points">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>Edit text, photos and services</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>Add or remove photos any time</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>Save as draft and finish later</li>
                </ul>
            </div>

            <div class="pa-side-foot">&copy; {{ date('Y') }} Deep Escorts – All rights reserved</div>
        </aside>

        {{-- ═════════ RIGHT: scrollable form ═════════ --}}
        <main class="pa-main">
            <div class="pa-backrow">
                <button type="button" class="pa-back" id="paBack" aria-label="Go back">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 6-6 6 6 6" />
                    </svg>
                    Back
                </button>
            </div>

            <form class="pa-form" method="POST" action="{{ route('ads.update', $ad) }}" enctype="multipart/form-data"
                id="paForm" novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" name="action" id="paFormAction" value="draft">

                @if ($errors->any())
                    <div class="pa-err-top">{{ $errors->first() }}</div>
                @endif

                {{-- ───── Location (locked on edit) ───── --}}
                <section class="pa-sec">
                    <h2>Location </h2>

                    <div class="pa-field">
                        <input class="pa-in" type="text" value="{{ $ad->district?->state?->name }}" placeholder="State"
                            readonly tabindex="-1" aria-label="State">
                    </div>
                    <div class="pa-field">
                        <input class="pa-in" type="text" value="{{ $ad->district?->name }}" placeholder="City"
                            readonly tabindex="-1" aria-label="City">
                    </div>
                    <input type="hidden" name="state_id" value="{{ $ad->district?->state?->id }}">
                    <input type="hidden" name="district_id" value="{{ $ad->district_id }}">
                </section>

                {{-- ───── Ad text ───── --}}
                <section class="pa-sec">
                    <h2>Ad Text</h2>

                    <div class="pa-field" data-field="title">
                        <input class="pa-in" type="text" id="paTitle" name="title" placeholder="Ad Title"
                            maxlength="150" minlength="5" value="{{ old('title', $ad->title) }}" required>
                        <div class="pa-count"><span id="paTitleCount">0</span>/150</div>
                        <div class="pa-feedback">
                            @error('title')
                                {{ $message }}
                            @else
                                Please enter a title (at least 5 characters).
                            @enderror
                        </div>
                    </div>

                    <div class="pa-field" data-field="description">
                        <div class="pa-editor" id="paEditorWrap">
                            <div id="paDescriptionEditor"></div>
                        </div>
                        <textarea id="paDescription" name="description" required style="display:none">{{ old('description', $ad->description) }}</textarea>
                        <div class="pa-count"><span id="paDescCount">0</span> characters</div>
                        <div class="pa-feedback" id="paDescErr">
                            @error('description')
                                {{ $message }}
                            @else
                                Please enter a description (at least 20 characters).
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- ───── Photos ───── --}}
                <section class="pa-sec">
                    <div class="pa-field" id="paImagesField">
                        <div class="pa-photo-head">
                            <h2>Keep at least {{ $settings->min_images }}
                                picture{{ $settings->min_images != 1 ? 's' : '' }} (up to {{ $settings->max_images }})
                            </h2>
                            <button type="button" class="pa-upload" id="paPick">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" stroke-dasharray="3 3" />
                                    <path d="M12 16V8M8.5 11.5 12 8l3.5 3.5" />
                                </svg>
                                Upload Image
                            </button>
                        </div>
                        <div class="pa-drop" id="paDrop">
                            <div class="pa-thumbs" id="paThumbs"></div>
                            <p class="pa-drop-hint">Drag and drop or <button type="button" id="paPick2">select from
                                    your device</button></p>
                        </div>
                        <p class="pa-photo-note">First photo is the cover. Tap × to remove a photo. JPG / PNG / WEBP,
                            max 5 MB each.</p>
                        <input type="file" id="paImageInput" name="images[]" multiple accept="image/*"
                            style="display:none">
                        <div id="paKeepInputs"></div>
                        <div class="pa-feedback" id="paImagesErr">
                            @error('images')
                                {{ $message }}
                            @else
                                Please keep at least {{ $settings->min_images }}
                                photo{{ $settings->min_images != 1 ? 's' : '' }}.
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- ───── Mandatory info ───── --}}
                <section class="pa-sec">
                    <h2>Mandatory info</h2>

                    <div class="pa-field" data-field="name">
                        <input class="pa-in" type="text" id="paName" name="name" placeholder="Name"
                            maxlength="100" value="{{ old('name', $ad->name) }}" required>
                        <div class="pa-feedback">
                            @error('name')
                                {{ $message }}
                            @else
                                Please enter a display name.
                            @enderror
                        </div>
                    </div>
                    <div class="pa-field" data-field="gender">
                        <select class="pa-sel" id="paGender" name="gender" required>
                            <option value="">Gender</option>
                            @foreach (['female' => 'Female', 'male' => 'Male', 'transgender' => 'Transgender', 'other' => 'Other'] as $v => $l)
                                <option value="{{ $v }}" @selected(old('gender', $ad->gender) == $v)>{{ $l }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pa-feedback">
                            @error('gender')
                                {{ $message }}
                            @else
                                Please select a gender.
                            @enderror
                        </div>
                    </div>
                    <div class="pa-field" data-field="nationality">
                        <select class="pa-sel" id="paNationality" name="nationality" required>
                            <option value="">Nationality</option>
                            @foreach (['Indian', 'Russian', 'Thai', 'Filipino', 'Colombian', 'Brazilian', 'European', 'American', 'African', 'Other'] as $n)
                                <option value="{{ $n }}" @selected(old('nationality', $ad->nationality) == $n)>{{ $n }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pa-feedback">
                            @error('nationality')
                                {{ $message }}
                            @else
                                Please select a nationality.
                            @enderror
                        </div>
                    </div>
                    <div class="pa-field" data-field="ethnicity">
                        <select class="pa-sel" id="paEthnicity" name="ethnicity" required>
                            <option value="">Ethnicity</option>
                            @foreach (['Asian', 'South Asian', 'East Asian', 'European', 'Latin', 'African', 'Middle Eastern', 'Mixed', 'Other'] as $e)
                                <option value="{{ $e }}" @selected(old('ethnicity', $ad->ethnicity) == $e)>{{ $e }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pa-feedback">
                            @error('ethnicity')
                                {{ $message }}
                            @else
                                Please select an ethnicity.
                            @enderror
                        </div>
                    </div>
                    <div class="pa-field" data-field="age">
                        <input class="pa-in" type="number" inputmode="numeric" id="paAge" name="age"
                            placeholder="Age (18–99)" min="18" max="99" value="{{ old('age', $ad->age) }}"
                            required>
                        <div class="pa-feedback">
                            @error('age')
                                {{ $message }}
                            @else
                                Age must be between 18 and 99.
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- ───── Contact ───── --}}
                <section class="pa-sec">
                    <h2>Contact Information</h2>

                    <div class="pa-field" data-field="whatsapp_number">
                        <input class="pa-in" type="tel" id="paWhatsapp" name="whatsapp_number"
                            placeholder="WhatsApp number, e.g. +91 98765 43210"
                            value="{{ old('whatsapp_number', $ad->whatsapp_number) }}" required>
                        <div class="pa-feedback">
                            @error('whatsapp_number')
                                {{ $message }}
                            @else
                                Please enter a valid WhatsApp number.
                            @enderror
                        </div>
                    </div>
                    <div class="pa-field">
                        <input class="pa-in" type="tel" id="paAltContact" name="alt_contact"
                            placeholder="Alternative contact (optional)"
                            value="{{ old('alt_contact', $ad->alt_contact) }}">
                    </div>
                </section>

                {{-- ───── Services ───── --}}
                <section class="pa-sec">
                    <div class="pa-field" id="paServicesField">
                        <h2>Services <small>Select one or more</small></h2>
                        <input class="pa-in pa-sv-search" type="text" id="paServiceSearch"
                            placeholder="Search services…">
                        <div id="paServicesBox">
                            @foreach ($categories as $category)
                                @php $activeServices = $category->services->where('is_active', true); @endphp
                                @if ($activeServices->count())
                                    <div class="pa-cat">
                                        <div class="pa-cat-name">{{ $category->name }}</div>
                                        <div class="pa-chips">
                                            @foreach ($activeServices as $service)
                                                <button type="button" class="pa-chip" data-id="{{ $service->id }}"
                                                    data-name="{{ strtolower($service->name) }}">{{ $service->name }}</button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="pa-sel-count" id="paServiceCount">0 services selected</div>
                        <div id="paServiceInputs"></div>
                        <div class="pa-feedback" id="paServicesErr">
                            @error('services')
                                {{ $message }}
                            @else
                                Please select at least 1 service.
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- ───── Optional ───── --}}
                <section class="pa-sec">
                    <h2>Optional Information</h2>

                    <div class="pa-grid2">
                        <div class="pa-field">
                            <select class="pa-sel" name="body_type" aria-label="Body type">
                                <option value="">Body Type</option>
                                @foreach (['Slim', 'Athletic', 'Average', 'Curvy', 'Plus-size'] as $b)
                                    <option value="{{ $b }}" @selected(old('body_type', $body->body_type ?? '') == $b)>{{ $b }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pa-field">
                            <select class="pa-sel" name="hair_color" aria-label="Hair color">
                                <option value="">Hair Color</option>
                                @foreach (['Black', 'Dark Brown', 'Brown', 'Blonde', 'Red', 'Auburn', 'Grey', 'Dyed'] as $h)
                                    <option value="{{ $h }}" @selected(old('hair_color', $body->hair_color ?? '') == $h)>{{ $h }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pa-field">
                            <input class="pa-in" type="text" name="breast_size" placeholder="Breast Size, e.g. 34C"
                                maxlength="10" value="{{ old('breast_size', $body->breast_size ?? '') }}">
                        </div>
                        <div class="pa-field">
                            <select class="pa-sel" name="breast_type" aria-label="Breast type">
                                <option value="">Breast Type</option>
                                <option value="Natural" @selected(old('breast_type', $body->breast_type ?? '') == 'Natural')>Natural</option>
                                <option value="Implants" @selected(old('breast_type', $body->breast_type ?? '') == 'Implants')>Implants</option>
                            </select>
                        </div>
                        <div class="pa-field">
                            <input class="pa-in" type="text" name="height" placeholder="Height, e.g. 5ft 4in"
                                maxlength="20" value="{{ old('height', $body->height ?? '') }}">
                        </div>
                        <div class="pa-field">
                            <input class="pa-in" type="text" name="weight" placeholder="Weight, e.g. 55 kg"
                                maxlength="20" value="{{ old('weight', $body->weight ?? '') }}">
                        </div>
                        <div class="pa-field">
                            <select class="pa-sel" name="eye_color" aria-label="Eye color">
                                <option value="">Eye Color</option>
                                @foreach (['Brown', 'Black', 'Blue', 'Green', 'Grey', 'Hazel'] as $e)
                                    <option value="{{ $e }}" @selected(old('eye_color', $body->eye_color ?? '') == $e)>{{ $e }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pa-field">
                            <select class="pa-sel" name="skin_tone" aria-label="Skin tone">
                                <option value="">Skin Tone</option>
                                @foreach (['Fair', 'Light', 'Wheatish', 'Medium', 'Olive', 'Dark'] as $s)
                                    <option value="{{ $s }}" @selected(old('skin_tone', $body->skin_tone ?? '') == $s)>{{ $s }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>

                {{-- ───── Sticky action bar ───── --}}
                <div class="pa-bar">
                    <button type="button" class="pa-btn ghost" id="paSaveDraftBtn">Save draft</button>
                    <button type="button" class="pa-btn main" id="paPublishBtn">Update ad</button>
                </div>
            </form>
        </main>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <script>
        (function() {
            'use strict';

            var MAX_IMAGES = {{ (int) $settings->max_images }};
            var MIN_IMAGES = {{ (int) $settings->min_images }};
            var MAX_SIZE = 5 * 1024 * 1024;
            var EXISTING = @json($paExisting); // [{id, url, keep}]
            var oldServices = @json(old('services', $selected ?? []));
            var HOME = @json(route('home'));

            var $ = function(id) {
                return document.getElementById(id);
            };
            var form = $('paForm');
            var newFiles = [];
            var selected = new Set((Array.isArray(oldServices) ? oldServices : Object.values(oldServices || {})).map(
                Number));

            /* ───── back arrow ───── */
            $('paBack').addEventListener('click', function() {
                var sameSite = document.referrer && document.referrer.indexOf(location.origin) === 0;
                if (sameSite && history.length > 1) history.back();
                else location.href = HOME;
            });

            /* ───── title counter ───── */
            var title = $('paTitle');

            function titleCount() {
                $('paTitleCount').textContent = title.value.length;
            }
            title.addEventListener('input', titleCount);
            titleCount();

            /* ───── description (Quill) ───── */
            var descHidden = $('paDescription');
            var quill = new Quill('#paDescriptionEditor', {
                theme: 'snow',
                placeholder: 'Use this space to describe yourself, your body, talk about your skills, what you like…',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        [{
                            list: 'ordered'
                        }, {
                            list: 'bullet'
                        }],
                        ['clean']
                    ]
                }
            });

            function escapeHtml(t) {
                return t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }
            var initialDesc = descHidden.value.trim();
            if (initialDesc) {
                // older ads may be plain text: turn line breaks into paragraphs
                if (!/<[a-z][\s\S]*>/i.test(initialDesc)) {
                    initialDesc = initialDesc.split(/\r?\n/).map(function(l) {
                        return '<p>' + (escapeHtml(l) || '<br>') + '</p>';
                    }).join('');
                }
                quill.clipboard.dangerouslyPasteHTML(initialDesc);
            }

            function syncDesc() {
                var html = quill.getSemanticHTML().trim();
                descHidden.value = html === '<p></p>' ? '' : html;
                $('paDescCount').textContent = Math.max(quill.getLength() - 1, 0);
            }
            quill.on('text-change', syncDesc);
            quill.on('selection-change', function(r) {
                $('paEditorWrap').classList.toggle('focus', !!r);
            });
            syncDesc();

            /* ───── images (existing + new) ───── */
            var urls = new WeakMap();

            function urlOf(f) {
                if (!urls.has(f)) urls.set(f, URL.createObjectURL(f));
                return urls.get(f);
            }

            function keptCount() {
                return EXISTING.filter(function(e) {
                    return e.keep;
                }).length;
            }

            function totalCount() {
                return keptCount() + newFiles.length;
            }

            function syncKeep() {
                var box = $('paKeepInputs');
                box.innerHTML = '';
                EXISTING.forEach(function(e) {
                    if (!e.keep) return;
                    var i = document.createElement('input');
                    i.type = 'hidden';
                    i.name = 'keep_images[]';
                    i.value = e.id;
                    box.appendChild(i);
                });
            }

            function renderThumbs() {
                var box = $('paThumbs');
                box.innerHTML = '';
                var coverDone = false;

                EXISTING.forEach(function(e) {
                    var t = document.createElement('div');
                    t.className = 'pa-thumb' + (e.keep ? '' : ' removed');
                    var html = '<img src="' + e.url + '" alt="">';
                    if (e.keep) {
                        if (!coverDone) {
                            html += '<span class="cv">Cover</span>';
                            coverDone = true;
                        }
                        html += '<button type="button" class="rm" aria-label="Remove" data-kind="old" data-id="' +
                            e.id + '">×</button>';
                    } else {
                        html += '<button type="button" class="undo" data-undo="' + e.id +
                            '">Removed<br>Tap to undo</button>';
                    }
                    t.innerHTML = html;
                    box.appendChild(t);
                });

                newFiles.forEach(function(f, i) {
                    var t = document.createElement('div');
                    t.className = 'pa-thumb';
                    var html = '<img src="' + urlOf(f) + '" alt="">';
                    if (!coverDone) {
                        html += '<span class="cv">Cover</span>';
                        coverDone = true;
                    }
                    html += '<button type="button" class="rm" aria-label="Remove" data-kind="new" data-i="' + i +
                        '">×</button>';
                    t.innerHTML = html;
                    box.appendChild(t);
                });

                var total = totalCount();
                var empties = Math.max(0, Math.min(MAX_IMAGES - total, Math.max(2 - total, 1)));
                for (var k = 0; k < empties; k++) {
                    var a = document.createElement('div');
                    a.className = 'pa-thumb add';
                    a.textContent = '+';
                    a.addEventListener('click', openPicker);
                    box.appendChild(a);
                }

                syncKeep();
                if (total >= MIN_IMAGES) $('paImagesField').classList.remove('pa-has-error');
            }

            function addFiles(list) {
                var arr = Array.prototype.slice.call(list).filter(function(f) {
                    return /^image\//.test(f.type) && f.size <= MAX_SIZE;
                });
                var room = Math.max(MAX_IMAGES - totalCount(), 0);
                newFiles = newFiles.concat(arr.slice(0, room));
                renderThumbs();
            }

            function openPicker() {
                $('paImageInput').click();
            }
            $('paPick').addEventListener('click', openPicker);
            $('paPick2').addEventListener('click', openPicker);
            $('paImageInput').addEventListener('change', function() {
                addFiles(this.files);
                this.value = '';
            });
            $('paThumbs').addEventListener('click', function(e) {
                var rm = e.target.closest('.rm');
                if (rm) {
                    if (rm.dataset.kind === 'new') {
                        newFiles.splice(parseInt(rm.dataset.i, 10), 1);
                    } else {
                        var id = parseInt(rm.dataset.id, 10);
                        EXISTING.forEach(function(x) {
                            if (x.id === id) x.keep = false;
                        });
                    }
                    renderThumbs();
                    return;
                }
                var un = e.target.closest('.undo');
                if (un) {
                    if (totalCount() >= MAX_IMAGES) return; // no room to restore
                    var uid = parseInt(un.dataset.undo, 10);
                    EXISTING.forEach(function(x) {
                        if (x.id === uid) x.keep = true;
                    });
                    renderThumbs();
                }
            });
            var drop = $('paDrop');
            ['dragenter', 'dragover'].forEach(function(ev) {
                drop.addEventListener(ev, function(e) {
                    e.preventDefault();
                    drop.classList.add('over');
                });
            });
            ['dragleave', 'drop'].forEach(function(ev) {
                drop.addEventListener(ev, function(e) {
                    e.preventDefault();
                    drop.classList.remove('over');
                });
            });
            drop.addEventListener('drop', function(e) {
                addFiles(e.dataTransfer.files);
            });
            renderThumbs();

            /* ───── services ───── */
            function syncServices() {
                var box = $('paServiceInputs');
                box.innerHTML = '';
                selected.forEach(function(id) {
                    var i = document.createElement('input');
                    i.type = 'hidden';
                    i.name = 'services[]';
                    i.value = id;
                    box.appendChild(i);
                });
                var n = selected.size;
                $('paServiceCount').textContent = n + ' service' + (n !== 1 ? 's' : '') + ' selected';
                if (n) $('paServicesField').classList.remove('pa-has-error');
            }
            document.querySelectorAll('.pa-chip').forEach(function(c) {
                var id = Number(c.dataset.id);
                if (selected.has(id)) c.classList.add('sel');
                c.addEventListener('click', function() {
                    if (selected.has(id)) {
                        selected.delete(id);
                        c.classList.remove('sel');
                    } else {
                        selected.add(id);
                        c.classList.add('sel');
                    }
                    syncServices();
                });
            });
            syncServices();

            $('paServiceSearch').addEventListener('input', function() {
                var q = this.value.toLowerCase().trim();
                document.querySelectorAll('.pa-chip').forEach(function(c) {
                    c.style.display = (!q || c.dataset.name.indexOf(q) > -1) ? '' : 'none';
                });
                document.querySelectorAll('.pa-cat').forEach(function(cat) {
                    var any = [].some.call(cat.querySelectorAll('.pa-chip'), function(c) {
                        return c.style.display !== 'none';
                    });
                    cat.style.display = any ? '' : 'none';
                });
            });

            /* ───── validation ───── */
            function validate() {
                form.querySelectorAll('[data-field]').forEach(function(w) {
                    var inp = w.querySelector('input, select, textarea');
                    if (!inp) return;
                    var bad = !inp.checkValidity();
                    w.classList.toggle('pa-has-error', bad);
                });

                var descWrap = form.querySelector('[data-field="description"]');
                if (quill.getText().trim().length < 20) {
                    descWrap.classList.add('pa-has-error');
                    $('paDescErr').textContent = 'Please enter a description (at least 20 characters).';
                }

                $('paImagesField').classList.toggle('pa-has-error', totalCount() < MIN_IMAGES);
                $('paServicesField').classList.toggle('pa-has-error', selected.size < 1);

                var first = form.querySelector('.pa-has-error');
                if (first) {
                    first.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    return false;
                }
                return true;
            }
            form.addEventListener('input', function(e) {
                var w = e.target.closest('[data-field]');
                if (w && e.target.checkValidity()) w.classList.remove('pa-has-error');
            });
            form.addEventListener('change', function(e) {
                var w = e.target.closest('[data-field]');
                if (w && e.target.checkValidity()) w.classList.remove('pa-has-error');
            });
            quill.on('text-change', function() {
                if (quill.getText().trim().length >= 20) form.querySelector('[data-field="description"]')
                    .classList.remove('pa-has-error');
            });

            /* ───── submit ───── */
            function submit(action) {
                if (!validate()) return;
                $('paFormAction').value = action;
                syncKeep();
                var dt = new DataTransfer();
                newFiles.forEach(function(f) {
                    dt.items.add(f);
                });
                $('paImageInput').files = dt.files;
                $('paPublishBtn').disabled = true;
                $('paSaveDraftBtn').disabled = true;
                form.requestSubmit();
            }
            $('paSaveDraftBtn').addEventListener('click', function() {
                submit('draft');
            });
            $('paPublishBtn').addEventListener('click', function() {
                submit('publish');
            });
        })();
    </script>
@endpush