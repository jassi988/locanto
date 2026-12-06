@extends('layouts.app')
@section('title', $ad->title . ' – ' . config('app.name'))

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .ld {
            --primary: #5B34F2;
            --primary-soft: #E3DDFB;
            --ink: #1B1464;
            --text: #161616;
            --muted: #6B7280;
            --bg: #F4F5F7;
            --card: #fff;
            --green: #46C95A;
            --green-soft: #DCFCE7;
            --warn: #FFF1DD;
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--text);
            background: var(--bg);
            overflow-x: clip;
            -webkit-text-size-adjust: 100%;
            -webkit-tap-highlight-color: transparent;
        }

        .ld * {
            box-sizing: border-box;
        }

        .ld a {
            color: inherit;
            text-decoration: none;
        }

        .ld button {
            font-family: inherit;
            border: 0;
            cursor: pointer;
            touch-action: manipulation;
        }

        .ld img {
            max-width: 100%;
        }

        .ld-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 16px;
        }

        /* breadcrumb pill */
        .ld-crumb {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            border-radius: 20px;
            padding: 10px 18px;
            margin: 16px 0;
            font-size: .85rem;
            color: var(--ink);
            flex-wrap: wrap;
            max-width: 100%;
        }

        .ld-crumb i {
            font-size: .65rem;
            color: #999;
        }

        /* grid: main + sidebar */
        .ld-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            gap: 16px;
            align-items: start;
        }

        .ld-grid>div {
            min-width: 0;
        }

        .ld-card {
            background: var(--card);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 16px;
            min-width: 0;
        }

        .ld-card h2 {
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--ink);
            margin: 0 0 14px;
        }

        /* gallery */
        .ld-gallery {
            display: flex;
            gap: 12px;
            position: relative;
        }

        .ld-main {
            flex: 0 1 400px;
            width: min(100%, 400px);
            min-width: 0;
            height: 430px;
            border-radius: 16px;
            overflow: hidden;
            background: #111;
            position: relative;
            touch-action: pan-y;
        }

        .ld-main img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            -webkit-user-drag: none;
            user-select: none;
        }

        .ld-side-img {
            flex: 1;
            min-width: 0;
            height: 230px;
            border-radius: 16px;
            overflow: hidden;
            border: 2px solid #111;
            align-self: flex-start;
            margin-top: 70px;
        }

        .ld-side-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
        }

        .ld-heart {
            position: absolute;
            top: 12px;
            left: 12px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            z-index: 2;
        }

        .ld-heart.saved {
            color: #ef4444;
        }

        .ld-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: none;
            justify-content: space-between;
            padding: 0 8px;
            pointer-events: none;
            transform: translateY(-50%);
        }

        .ld-nav button {
            pointer-events: auto;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        /* sidebar */
        .ld-side {
            position: sticky;
            top: 16px;
        }

        .ld-side .ld-card {
            padding: 18px;
        }

        .ld-side h3 {
            text-align: center;
            font-size: 1rem;
            font-weight: 600;
            color: var(--ink);
            margin: 0 0 14px;
        }

        .ld-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 50px;
            border-radius: 12px;
            font-weight: 700;
            font-size: .82rem;
            letter-spacing: .02em;
            text-transform: uppercase;
            color: #fff;
            margin-bottom: 10px;
            padding: 0 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ld-btn-primary {
            background: var(--primary);
        }

        .ld-btn-green {
            background: var(--green);
        }

        .ld-fav {
            width: 100%;
            height: 48px;
            border-radius: 12px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: var(--ink);
            font-size: .95rem;
        }

        .ld-fav i {
            color: var(--primary);
        }

        .ld-report-text {
            text-align: center;
            font-size: .8rem;
            color: var(--ink);
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .ld-report {
            width: 100%;
            height: 48px;
            border-radius: 12px;
            background: #FDEBD3;
            color: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: .95rem;
        }

        /* title block */
        .ld-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--ink);
            text-transform: uppercase;
            margin: 0 0 10px;
            overflow-wrap: anywhere;
            line-height: 1.35;
        }

        .ld-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: .82rem;
            color: var(--ink);
        }

        .ld-tag {
            background: var(--primary);
            color: #fff;
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: .72rem;
            text-transform: uppercase;
        }

        .ld-price {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary);
            margin-top: 12px;
        }

        /* chips */
        .ld-chips {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .ld-chip {
            flex: 1;
            min-width: 110px;
            text-align: center;
            padding: 12px 14px;
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--ink);
            font-size: .85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .ld-chip.green {
            background: var(--green-soft);
            color: #15803D;
        }

        /* seller */
        .ld-seller {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            min-width: 0;
        }

        .ld-avatar {
            width: 60px;
            height: 60px;
            flex: 0 0 60px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            object-fit: cover;
        }

        .ld-seller-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--ink);
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .ld-about {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .ld-about strong {
            font-size: 1rem;
            margin-right: 6px;
            overflow-wrap: anywhere;
        }

        .ld-pill {
            background: #F1EFFC;
            color: var(--ink);
            border-radius: 20px;
            padding: 7px 16px;
            font-size: .85rem;
            overflow-wrap: anywhere;
        }

        /* review strip */
        .ld-review {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .ld-review span {
            color: var(--ink);
            font-weight: 500;
        }

        .ld-review button {
            background: var(--primary);
            color: #fff;
            padding: 12px 26px;
            border-radius: 12px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .ld-more {
            margin-top: 12px;
            background: #F1F2F4;
            border-radius: 8px;
            text-align: center;
            padding: 6px;
            font-size: .78rem;
            color: var(--ink);
            text-decoration: underline;
        }

        /* description */
        .ld-desc {
            font-size: .92rem;
            line-height: 1.7;
            color: #222;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .ld-desc p {
            margin: 0 0 14px;
        }

        .ld-desc ul,
        .ld-desc ol {
            padding-left: 22px;
            margin: 0 0 14px;
        }

        .ld-approved {
            margin-top: 8px;
            background: var(--green-soft);
            color: #15803D;
            border-radius: 12px;
            padding: 14px;
            text-align: center;
            font-weight: 500;
        }

        /* tag groups */
        .ld-tags {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .ld-tags .ld-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .ld-tags .ld-pill i {
            color: var(--primary);
        }

        .ld-stats {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .ld-views {
            background: #F1F2F4;
            border-radius: 12px;
            padding: 14px 40px;
            font-weight: 600;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ld-views i {
            color: var(--primary);
        }

        .ld-stats small {
            color: var(--ink);
            text-align: center;
            line-height: 1.5;
            font-size: .82rem;
        }

        /* safety */
        .ld-safety {
            background: var(--warn);
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 16px;
            align-items: center;
        }

        .ld-safety-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.15rem;
            font-weight: 500;
            color: var(--ink);
        }

        .ld-safety-title i {
            color: #F59E0B;
        }

        .ld-safety-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .ld-safety-links a {
            background: #fff6ea;
            border-radius: 12px;
            padding: 12px;
            font-size: .82rem;
            text-decoration: underline;
            color: var(--ink);
            display: flex;
            gap: 10px;
            min-height: 44px;
        }

        /* nearby */
        .ld-nearby h3 {
            color: var(--ink);
            font-weight: 600;
            font-size: 1.05rem;
            margin: 24px 0 14px;
        }

        .ld-nearby .ld-pill {
            background: #fff;
            padding: 10px 18px;
            border-radius: 10px;
        }

        .ld-legal {
            background: #EEF0F6;
            border-radius: 20px;
            padding: 20px;
            margin: 28px 0;
            font-size: .8rem;
            line-height: 1.6;
            color: #333;
        }

        .ld-legal strong {
            display: block;
            margin-bottom: 6px;
            color: var(--ink);
        }

        /* footer */
        .ld-footer {
            background: #141C26;
            color: #fff;
            padding: 40px 0;
            margin-top: 24px;
        }

        .ld-footer p {
            color: #C9D1DC;
            font-size: .85rem;
        }

        .ld-footer-cols {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 32px;
            font-size: .88rem;
        }

        .ld-footer-cols b {
            display: block;
            margin-bottom: 14px;
        }

        .ld-footer-cols a {
            display: block;
            margin-bottom: 14px;
            color: #C9D1DC;
        }

        /* mobile sticky bar */
        .ld-sticky {
            display: none;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 50;
            padding: 10px calc(14px + env(safe-area-inset-right, 0px)) calc(10px + env(safe-area-inset-bottom, 0px)) calc(14px + env(safe-area-inset-left, 0px));
            background: #fff;
            gap: 10px;
            box-shadow: 0 -4px 16px rgba(0, 0, 0, .08);
        }

        .ld-sticky .ld-btn {
            margin: 0;
            flex: 1 1 0;
            min-width: 0;
            height: 48px;
        }

        /* ---------- Large tablet / small laptop ---------- */
        @media (max-width:1100px) {
            .ld-grid {
                grid-template-columns: minmax(0, 1fr) 270px;
            }

            .ld-main {
                flex-basis: 340px;
                width: min(100%, 340px);
                height: 380px;
            }

            .ld-side-img {
                height: 200px;
                margin-top: 60px;
            }
        }

        /* ---------- Tablet & mobile: single column ---------- */
        @media (max-width:900px) {
            .ld {
                padding-bottom: calc(76px + env(safe-area-inset-bottom, 0px));
            }

            .ld-grid {
                grid-template-columns: 1fr;
            }

            .ld-side {
                position: static;
                order: -1;
                display: none;
            }

            .ld-sticky {
                display: flex;
            }

            .ld-crumb {
                margin: 10px 0;
                font-size: .78rem;
                padding: 8px 14px;
            }

            .ld-gallery {
                display: block;
                padding: 0;
            }

            .ld-card.ld-gallery-card {
                padding: 0;
                overflow: hidden;
                border-radius: 0 0 20px 20px;
            }

            .ld-main {
                width: 100%;
                height: clamp(300px, 70vw, 520px);
                border-radius: 0;
            }

            .ld-side-img {
                display: none;
            }

            .ld-nav {
                display: flex;
            }

            .ld-safety {
                grid-template-columns: 1fr;
            }

            .ld-footer-cols {
                grid-template-columns: 1fr 1fr;
            }

            .ld-chip {
                min-width: 46%;
            }

            .ld-footer {
                padding: 32px 0;
            }
        }

        /* ---------- Phones ---------- */
        @media (max-width:600px) {
            .ld-wrap {
                padding: 0 12px;
            }

            .ld-card h2 {
                font-size: 1.2rem;
            }

            .ld-price {
                font-size: 1.4rem;
            }

            .ld-seller {
                gap: 12px;
            }

            .ld-seller-name {
                font-size: 1.15rem;
            }

            .ld-avatar {
                width: 52px;
                height: 52px;
                flex-basis: 52px;
                font-size: 1.2rem;
            }

            .ld-stats {
                justify-content: center;
                flex-direction: column;
                text-align: center;
            }

            .ld-views {
                padding: 12px 28px;
            }

            .ld-footer-cols {
                gap: 20px 16px;
            }
        }

        @media (max-width:480px) {
            .ld-main {
                height: clamp(280px, 95vw, 420px);
            }

            .ld-card {
                padding: 16px;
                border-radius: 16px;
            }

            .ld-card.ld-gallery-card {
                padding: 0;
            }

            .ld-safety-links {
                grid-template-columns: 1fr;
            }

            .ld-views {
                padding: 12px 20px;
            }

            .ld-chip {
                min-width: 100%;
            }

            .ld-review {
                flex-wrap: wrap;
            }

            .ld-review button {
                width: 100%;
            }

            .ld-btn {
                font-size: .76rem;
            }

            .ld-legal {
                padding: 16px;
                border-radius: 16px;
            }
        }

        @media (max-width:360px) {
            .ld-footer-cols {
                grid-template-columns: 1fr;
            }

            .ld-sticky {
                gap: 8px;
            }

            .ld-btn {
                font-size: .7rem;
                gap: 6px;
            }
        }

        /* ---------- multi-photo gallery (more than 2 images) ---------- */
        .ld-thumb {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            background: #111;
            min-height: 0;
        }

        .ld-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            cursor: pointer;
        }

        .ld-showall {
            position: absolute;
            right: 12px;
            bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(40, 40, 40, .85);
            color: #fff;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .85rem;
            font-weight: 500;
            white-space: nowrap;
            z-index: 2;
        }

        .ld-showall-m {
            display: none;
        }

        @media (min-width:901px) {
            .ld-gallery-multi {
                display: grid;
                grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
                gap: 12px;
                height: 430px;
            }

            .ld-gallery-multi .ld-main {
                width: 100%;
                height: 100%;
            }

            .ld-gallery-multi .ld-main img {
                cursor: zoom-in;
            }

            .ld-stack {
                display: grid;
                grid-template-rows: 1fr 1fr;
                gap: 12px;
                min-height: 0;
            }
        }

        @media (min-width:901px) and (max-width:1100px) {
            .ld-gallery-multi {
                height: 380px;
            }
        }

        @media (max-width:900px) {
            .ld-stack {
                display: none;
            }

            .ld-showall-m {
                display: flex;
            }
        }

        /* ---------- lightbox ---------- */
        .ld-lb {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: rgba(10, 10, 15, .96);
            color: #fff;
            display: none;
            flex-direction: column;
        }

        .ld-lb.open {
            display: flex;
        }

        .ld-lb-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: calc(12px + env(safe-area-inset-top, 0px)) 16px 12px;
        }

        .ld-lb-count {
            font-size: .9rem;
            font-weight: 600;
        }

        .ld-lb-close,
        .ld-lb-arrow {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .14);
            color: #fff;
            font-size: 1rem;
        }

        .ld-lb-stage {
            flex: 1;
            min-height: 0;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 62px;
            touch-action: pan-y;
        }

        .ld-lb-stage img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 8px;
            user-select: none;
            -webkit-user-drag: none;
        }

        .ld-lb-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }

        .ld-lb-prev {
            left: 10px;
        }

        .ld-lb-next {
            right: 10px;
        }

        .ld-lb-thumbs {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 12px 16px calc(12px + env(safe-area-inset-bottom, 0px));
            scrollbar-width: none;
        }

        .ld-lb-thumbs::-webkit-scrollbar {
            display: none;
        }

        .ld-lb-thumbs button {
            flex: 0 0 auto;
            width: 62px;
            height: 62px;
            padding: 0;
            border-radius: 8px;
            overflow: hidden;
            background: #222;
            opacity: .55;
            border: 2px solid transparent;
        }

        .ld-lb-thumbs button:first-child {
            margin-left: auto;
        }

        .ld-lb-thumbs button:last-child {
            margin-right: auto;
        }

        .ld-lb-thumbs button.active {
            opacity: 1;
            border-color: #fff;
        }

        .ld-lb-thumbs img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        @media (max-width:600px) {
            .ld-lb-stage {
                padding: 0 8px;
            }

            .ld-lb-arrow {
                width: 38px;
                height: 38px;
                background: rgba(0, 0, 0, .45);
            }

            .ld-lb-prev {
                left: 6px;
            }

            .ld-lb-next {
                right: 6px;
            }

            .ld-lb-thumbs button {
                width: 52px;
                height: 52px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $images = $ad->images->map(fn($i) => ['url' => $i->url, 'thumb' => $i->thumbnail_url])->values();
        $location = trim(
            ($ad->district->name ?? '') . ($ad->district?->state?->name ? ', ' . $ad->district->state->name : ''),
        );
        $postedDate = ($ad->published_at ?? $ad->created_at)?->format('d F Y');
        $safeDescription = trim(strip_tags((string) $ad->description, '<p><br><strong><b><em><i><ul><ol><li>'));
        $safeDescription = preg_replace('/<([a-z]+)\b[^>]*>/i', '<$1>', $safeDescription);

        // Pre-filled WhatsApp message
        $waMessage = 'Hi ' . ($ad->user->name ?? 'there') . ', I saw your ad on Deepescorts and would like to chat.';
    @endphp

    <div class="ld">
        <div class="ld-wrap">

            {{-- Breadcrumb --}}
            <nav class="ld-crumb">
                <a href="{{ route('home') }}"><i class="fas fa-house" style="font-size:.9rem;color:var(--primary)"></i></a>
                <i class="fas fa-chevron-right"></i>
                @if ($ad->category)
                    <a href="{{ route('search', ['category' => $ad->category->id]) }}">{{ $ad->category->name }}</a><i
                        class="fas fa-chevron-right"></i>
                @endif
                @if ($ad->district?->state)
                    <a
                        href="{{ route('search', ['state_id' => $ad->district->state->id]) }}">{{ $ad->district->state->name }}</a><i
                        class="fas fa-chevron-right"></i>
                @endif
                <strong>{{ $ad->district->name ?? 'All areas' }}</strong>
            </nav>

            <div class="ld-grid">
                <div>
                    {{-- Gallery --}}
                    @php $multi = $images->count() > 2; @endphp
                    <div class="ld-card ld-gallery-card">
                        <div class="ld-gallery {{ $multi ? 'ld-gallery-multi' : '' }}">
                            <div class="ld-main" id="ldMainBox">
                                @if ($images->count())
                                    <img id="ldMain" src="{{ $images[0]['url'] }}" alt="{{ $ad->title }}" draggable="false">
                                @endif
                                <button type="button" class="ld-heart" id="ldHeart" aria-label="Save"><i
                                        class="far fa-heart"></i></button>
                                <div class="ld-nav">
                                    <button type="button" id="ldPrev" aria-label="Previous"><i
                                            class="fas fa-chevron-left"></i></button>
                                    <button type="button" id="ldNext" aria-label="Next"><i
                                            class="fas fa-chevron-right"></i></button>
                                </div>
                                @if ($multi)
                                    <button type="button" class="ld-showall ld-showall-m" data-open-current><i
                                            class="fas fa-table-cells-large"></i>Show All Photos</button>
                                @endif
                            </div>
                            @if ($multi)
                                <div class="ld-stack">
                                    <div class="ld-thumb"><img src="{{ $images[1]['url'] }}"
                                            alt="{{ $ad->title }} photo 2" data-open="1"></div>
                                    <div class="ld-thumb">
                                        <img src="{{ $images[2]['url'] }}" alt="{{ $ad->title }} photo 3"
                                            data-open="2">
                                        <button type="button" class="ld-showall" data-open="0"><i
                                                class="fas fa-table-cells-large"></i>Show All Photos</button>
                                    </div>
                                </div>
                            @elseif ($images->count() > 1)
                                <div class="ld-side-img"><img id="ldSecond" src="{{ $images[1]['url'] }}"
                                        alt="{{ $ad->title }} photo 2"></div>
                            @endif
                        </div>
                    </div>

                    {{-- Title --}}
                    <div class="ld-card">
                        <h1 class="ld-title">{{ $ad->title }}</h1>
                        <div class="ld-meta">
                            @if ($ad->is_promoted)
                                <span class="ld-tag">Featured</span>
                            @endif
                            <span>ID: {{ $ad->id }}@if ($postedDate)
                                    | Published on {{ $postedDate }}
                                @endif
                            </span>
                        </div>
                        @if ($ad->price)
                            <div class="ld-price">{{ number_format($ad->price) }}</div>
                        @endif
                    </div>

                    {{-- Chips + seller --}}
                    <div class="ld-card">
                        <div class="ld-chips">
                            @if ($ad->condition)
                                <div class="ld-chip"><i class="fas fa-shield-halved"></i>{{ ucfirst($ad->condition) }}
                                </div>
                            @endif
                            @if ($ad->category)
                                <div class="ld-chip">{{ $ad->category->name }}</div>
                            @endif
                            @if ($ad->user?->isVerified())
                                <div class="ld-chip green"><i class="fas fa-circle-check"></i>ID Verified</div>
                            @endif
                        </div>
                        <div class="ld-seller">
                            @php
                                $sellerName = $ad->user->name ?? 'Seller';
                                $sellerPhoto = $ad->user?->profile_photo;
                                $hasPhoto = $sellerPhoto && \Illuminate\Support\Facades\Storage::disk('public')->exists($sellerPhoto);
                            @endphp

                            @if ($hasPhoto)
                                <img class="ld-avatar" src="{{ asset('storage/' . $sellerPhoto) }}" alt=""
                                    onerror="this.outerHTML='<div class=&quot;ld-avatar&quot;>{{ strtoupper(mb_substr($sellerName, 0, 1)) }}</div>'">
                            @else
                                <div class="ld-avatar">{{ strtoupper(mb_substr($sellerName, 0, 1)) }}</div>
                            @endif
                                <div class="ld-seller-name">{{ $ad->user->name ?? 'Seller' }}</div>
                        </div>
                        @if ($location)
                            <div class="ld-about" style="margin-bottom:16px"><i class="fas fa-location-dot"
                                    style="color:var(--primary)"></i><strong>{{ $location }}</strong></div>
                        @endif
                        @if ($ad->tags?->count())
                            <div class="ld-about">
                                <strong>About</strong>
                                @foreach ($ad->tags as $tag)
                                    <span class="ld-pill">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Review --}}
                    <div class="ld-card">
                        <div class="ld-review">
                            <span><i class="fas fa-star" style="color:var(--primary);margin-right:8px"></i>Be the first to
                                review</span>
                            <button type="button">Review</button>
                        </div>
                        <div class="ld-more">More info about this</div>
                    </div>

                    {{-- Description --}}
                    <div class="ld-card">
                        <div class="ld-desc">{!! $safeDescription !!}</div>
                        <div class="ld-approved"><i class="far fa-circle-check"></i>&nbsp; Checked &amp; approved</div>
                    </div>

                    @if ($ad->features?->count())
                        <div class="ld-card">
                            <h2>Features</h2>
                            <div class="ld-tags">
                                @foreach ($ad->features as $f)
                                    <span class="ld-pill"><i class="fas fa-circle-check"></i>{{ $f->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($ad->meeting_options?->count())
                        <div class="ld-card">
                            <h2>Options</h2>
                            <div class="ld-tags">
                                @foreach ($ad->meeting_options as $o)
                                    <span class="ld-pill"><i class="fas fa-location-dot"></i>{{ $o->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Stats --}}
                    <div class="ld-card ld-stats">
                        <div class="ld-views"><i class="fas fa-chart-simple"></i>{{ number_format($ad->views_count) }}
                            Views</div>
                        <small>Seller active since {{ $ad->user?->created_at?->format('m/y') }} |<br>Updated
                            {{ $ad->updated_at?->diffForHumans() }}</small>
                    </div>

                    {{-- Safety --}}
                    <div class="ld-card ld-safety">
                        <div class="ld-safety-title"><i class="fas fa-shield"></i>Safety Tips</div>
                        <div class="ld-safety-links">
                            <a href="#"><i class="far fa-comment"></i>Never pay upfront</a>
                            <a href="#"><i class="far fa-comment"></i>How to recognize a reliable ad</a>
                            <a href="#"><i class="far fa-comment"></i>Steps you can take to protect your privacy</a>
                            <a href="#"><i class="far fa-comment"></i>What should I do if I'm a victim of scam?</a>
                        </div>
                    </div>
                </div>

                {{-- Sidebar (desktop) --}}
                <aside class="ld-side">
                    <div class="ld-card">
                        <h3>Contact the advertiser</h3>
                        <button type="button" class="ld-btn ld-btn-primary" data-reveal><i
                                class="fas fa-phone"></i>&nbsp; Call Now</button>
                        <button type="button" class="ld-btn ld-btn-green" data-whatsapp><i
                                class="fab fa-whatsapp"></i>&nbsp; WhatsApp</button>
                    </div>
                    <div class="ld-card" style="padding:12px">
                        <button type="button" class="ld-fav" id="ldFavBtn"><i class="far fa-heart"></i>Add to
                            Favorites</button>
                    </div>
                    <div class="ld-card">
                        <p class="ld-report-text">We check all ads, but your help is great. Report it if the ad doesn't
                            look fine. <a href="#" style="text-decoration:underline">Learn more</a></p>
                        <button type="button" class="ld-report" id="ldReport"><i class="far fa-flag"></i>Report this
                            Ad</button>
                    </div>
                </aside>
            </div>

            {{-- Nearby --}}
            @if (isset($nearbyDistricts) && $nearbyDistricts->count())
                <div class="ld-nearby">
                    <h3>Check out our listings in these nearby areas</h3>
                    <div class="ld-tags">
                        @foreach ($nearbyDistricts as $d)
                            <a class="ld-pill"
                                href="{{ route('search', ['district_id' => $d->id]) }}">{{ $d->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="ld-legal">
                <strong>Legal disclaimer</strong>
                All ads are published independently by the advertiser, who is solely responsible for their content.
                {{ config('app.name') }} acts only as a listing platform and does not mediate, broker, or take part in any
                transaction between users.
            </div>
        </div>

        <footer class="ld-footer">
            <div class="ld-wrap">
                <div class="ld-footer-cols">
                    <div><b>Company</b><a href="#">About Us</a><a href="#">Partners</a><a
                            href="#">Contact Us</a></div>
                    <div><b>Help</b><a href="#">Quick Answers</a><a href="#">Report</a><a
                            href="#">Promote your ad</a></div>
                    <div><b>Editorial</b><a href="#">Blog</a><a href="#">Our experts</a></div>
                    <div><b>Legal</b><a href="#">Cookie</a><a href="#">Privacy Policy</a><a
                            href="#">Terms &amp; Conditions</a></div>
                </div>
            </div>
        </footer>

        {{-- Sticky bar (mobile): must stay INSIDE .ld so it gets the colour variables and button reset --}}
        <div class="ld-sticky">
            <button type="button" class="ld-btn ld-btn-primary" data-reveal><i class="fas fa-phone"></i>&nbsp; Call Now</button>
            <button type="button" class="ld-btn ld-btn-green" data-whatsapp><i class="fab fa-whatsapp"></i>&nbsp;
                WhatsApp</button>
        </div>

        {{-- Lightbox (all photos) --}}
        @if ($multi)
            <div class="ld-lb" id="ldLb" role="dialog" aria-modal="true" aria-label="All photos">
                <div class="ld-lb-top">
                    <span class="ld-lb-count" id="ldLbCount"></span>
                    <button type="button" class="ld-lb-close" id="ldLbClose" aria-label="Close"><i
                            class="fas fa-xmark"></i></button>
                </div>
                <div class="ld-lb-stage" id="ldLbStage">
                    <button type="button" class="ld-lb-arrow ld-lb-prev" id="ldLbPrev" aria-label="Previous"><i
                            class="fas fa-chevron-left"></i></button>
                    <img id="ldLbImg" src="" alt="">
                    <button type="button" class="ld-lb-arrow ld-lb-next" id="ldLbNext" aria-label="Next"><i
                            class="fas fa-chevron-right"></i></button>
                </div>
                <div class="ld-lb-thumbs" id="ldLbThumbs"></div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const images = @json($images);
            const waText = @json($waMessage);
            let idx = 0;
            const main = document.getElementById('ldMain');
            const mainBox = document.getElementById('ldMainBox');
            const second = document.getElementById('ldSecond');

            function show(i) {
                if (!main || !images.length) return;
                idx = (i + images.length) % images.length;
                main.src = images[idx].url;
                if (second && images.length > 1) second.src = images[(idx + 1) % images.length].url;
            }
            document.getElementById('ldPrev')?.addEventListener('click', () => show(idx - 1));
            document.getElementById('ldNext')?.addEventListener('click', () => show(idx + 1));
            second?.addEventListener('click', () => show(idx + 1));

            // swipe left/right on the main image (touch devices)
            if (mainBox && images.length > 1) {
                let sx = 0,
                    sy = 0,
                    tracking = false;
                mainBox.addEventListener('touchstart', e => {
                    if (e.touches.length !== 1) return;
                    sx = e.touches[0].clientX;
                    sy = e.touches[0].clientY;
                    tracking = true;
                }, {
                    passive: true
                });
                mainBox.addEventListener('touchend', e => {
                    if (!tracking) return;
                    tracking = false;
                    const t = e.changedTouches[0];
                    const dx = t.clientX - sx,
                        dy = t.clientY - sy;
                    if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) show(idx + (dx < 0 ? 1 : -1));
                }, {
                    passive: true
                });
            }

            // lightbox ("Show All Photos")
            const lb = document.getElementById('ldLb');
            if (lb && images.length) {
                const lbImg = document.getElementById('ldLbImg');
                const lbCount = document.getElementById('ldLbCount');
                const lbThumbs = document.getElementById('ldLbThumbs');
                const lbStage = document.getElementById('ldLbStage');
                let li = 0;

                images.forEach((im, i) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.setAttribute('aria-label', 'Photo ' + (i + 1));
                    const t = document.createElement('img');
                    t.src = im.thumb || im.url;
                    t.alt = '';
                    b.appendChild(t);
                    b.addEventListener('click', () => go(i));
                    lbThumbs.appendChild(b);
                });

                function go(i) {
                    li = (i + images.length) % images.length;
                    lbImg.src = images[li].url;
                    lbCount.textContent = (li + 1) + ' / ' + images.length;
                    [...lbThumbs.children].forEach((b, k) => b.classList.toggle('active', k === li));
                    lbThumbs.children[li]?.scrollIntoView({
                        block: 'nearest',
                        inline: 'center'
                    });
                }

                function openLb(i) {
                    go(i);
                    lb.classList.add('open');
                    document.documentElement.style.overflow = 'hidden';
                }

                function closeLb() {
                    lb.classList.remove('open');
                    document.documentElement.style.overflow = '';
                    if (window.matchMedia('(max-width:900px)').matches) show(li);
                }

                document.querySelectorAll('[data-open]').forEach(el =>
                    el.addEventListener('click', () => openLb(parseInt(el.dataset.open, 10) || 0)));
                document.querySelectorAll('[data-open-current]').forEach(el =>
                    el.addEventListener('click', () => openLb(idx)));
                main?.addEventListener('click', () => openLb(idx));

                document.getElementById('ldLbClose').addEventListener('click', closeLb);
                document.getElementById('ldLbPrev').addEventListener('click', () => go(li - 1));
                document.getElementById('ldLbNext').addEventListener('click', () => go(li + 1));
                lbStage.addEventListener('click', e => {
                    if (e.target === lbStage) closeLb();
                });
                document.addEventListener('keydown', e => {
                    if (!lb.classList.contains('open')) return;
                    if (e.key === 'Escape') closeLb();
                    else if (e.key === 'ArrowLeft') go(li - 1);
                    else if (e.key === 'ArrowRight') go(li + 1);
                });

                // swipe inside lightbox
                let lx = 0,
                    ly = 0,
                    lt = false;
                lbStage.addEventListener('touchstart', e => {
                    if (e.touches.length !== 1) return;
                    lx = e.touches[0].clientX;
                    ly = e.touches[0].clientY;
                    lt = true;
                }, {
                    passive: true
                });
                lbStage.addEventListener('touchend', e => {
                    if (!lt) return;
                    lt = false;
                    const t = e.changedTouches[0];
                    const dx = t.clientX - lx,
                        dy = t.clientY - ly;
                    if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) go(li + (dx < 0 ? 1 : -1));
                }, {
                    passive: true
                });
            }

            // contact
            let cache = null;
            const getContact = () => cache ? Promise.resolve(cache) :
                fetch('{{ route('ads.contact', $ad) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                }).then(r => r.json()).then(d => (cache = d));

            // WhatsApp with pre-filled message
            document.querySelectorAll('[data-whatsapp]').forEach(b => b.addEventListener('click', () =>
                getContact().then(d => {
                    let n = (d.whatsapp || d.phone || '').replace(/\D/g, '');
                    if (!n) {
                        alert('WhatsApp number not available.');
                        return;
                    }
                    if (n.length === 10) n = '91' + n; // add India country code if missing
                    const url = 'https://wa.me/' + n + '?text=' + encodeURIComponent(waText);
                    // On mobile, window.open after an async fetch can be blocked as a popup
                    if (window.matchMedia('(max-width:900px)').matches) {
                        window.location.href = url;
                    } else {
                        window.open(url, '_blank');
                    }
                }).catch(() => alert('Something went wrong.'))));

            // "Show mobile number": first click reveals the number on the button, next click dials it
            document.querySelectorAll('[data-reveal]').forEach(b => b.addEventListener('click', () => {
                if (b.dataset.number) {
                    window.location.href = 'tel:' + b.dataset.number;
                    return;
                }
                b.disabled = true;
                getContact().then(d => {
                    const raw = (d.phone || d.whatsapp || '');
                    const n = raw.replace(/[^\d+]/g, '');
                    if (!n) {
                        alert('Phone number not available.');
                        return;
                    }
                    b.dataset.number = n;
                    b.innerHTML = '<i class="fas fa-phone"></i>&nbsp; ' + raw;
                }).catch(() => alert('Something went wrong.')).finally(() => {
                    b.disabled = false;
                });
            }));

            // favorites (local only)
            const key = 'saved_ad_{{ $ad->id }}';
            const heart = document.getElementById('ldHeart');
            const favBtn = document.getElementById('ldFavBtn');

            function paint(saved) {
                heart?.classList.toggle('saved', saved);
                if (heart) heart.querySelector('i').className = saved ? 'fas fa-heart' : 'far fa-heart';
                if (favBtn) favBtn.innerHTML = saved ?
                    '<i class="fas fa-heart" style="color:#ef4444"></i>Saved' :
                    '<i class="far fa-heart"></i>Add to Favorites';
            }
            let saved = false;
            try {
                saved = localStorage.getItem(key) === '1';
            } catch (e) {}
            paint(saved);

            function toggle() {
                saved = !saved;
                paint(saved);
                try {
                    localStorage.setItem(key, saved ? '1' : '0');
                } catch (e) {}
            }
            heart?.addEventListener('click', toggle);
            favBtn?.addEventListener('click', toggle);

            // report
            document.getElementById('ldReport')?.addEventListener('click', () => {
                const reason = prompt('Why are you reporting this ad?\n(Spam / Fake / Scam / Other)');
                if (!reason) return;
                fetch('{{ route('ads.report', $ad) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            reason
                        }),
                    }).then(r => r.ok ? alert('Report submitted. Thank you.') : alert(
                        'Unable to submit report.'))
                    .catch(() => alert('Something went wrong.'));
            });
        })();
    </script>
@endpush