<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Deep Escorts')</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('assets/images/site.webmanifest') }}">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <meta name="google-site-verification" content="Ux3LQvIX_oZu6OCUBJQ_9JfljykyvAdVB-E9OaWGu68" />
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --brand-purple: #3d1fbd;
            --purple: #3d1fbd;
            --purple-dark: #2a168a;
            --purple-bg: #ece9ff;
            --orange: #3d1fbd;
            --orange-dark: #2a168a;
            --orange-bg: #ece9ff;
            --bg: #F7F7FF;
            --white: #ffffff;
            --text: #1b1550;
            --muted: #6f6a8f;
            --border: #d8d5ea;
            --danger: #cc355d;
            --radius: 14px;
            --hd: 84px;
        }

        html,
        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        body {
            min-height: 100%;
        }

        a {
            -webkit-tap-highlight-color: transparent;
        }

        /* ===================================================================
           HEADER  (desktop: logo + Post your ad + Account | mobile: logo + search + account icon)
        =================================================================== */
        .main-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fff;
            box-shadow: 0 1px 0 #e7e3f5;
            font-family: 'Urbanist', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        .ah-in {
            position: relative;
            max-width: 1500px;
            min-height: var(--hd);
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .ah-logo {
            font-size: 32px;
            font-weight: 500;
            line-height: 1;
            letter-spacing: .02em;
            text-transform: uppercase;
            text-decoration: none;
            white-space: nowrap;
            color: #27187e;
        }

        .ah-logo b {
            font-weight: 500;
            color: #5a3df0;
        }

        .ah-logo i {
            font-style: normal;
            margin-left: 10px;
            padding-left: 10px;
            border-left: 1px solid #bdb7de;
        }

        .ah-right {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-left: auto;
        }

        .ah-login {
            margin-right: 10px;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            color: #27187e;
        }

        .ah-post {
            height: 50px;
            padding: 0 26px;
            display: inline-flex;
            align-items: center;
            border-radius: 12px;
            background: #5a3df0;
            color: #fff;
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            text-decoration: none;
            white-space: nowrap;
            transition: background .15s;
        }

        .ah-post:hover {
            background: #4929d8;
        }

        .ah-search {
            display: none;
        }

        .ah-acct {
            height: 50px;
            padding: 0 20px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 1.5px solid #e7e3f5;
            border-radius: 999px;
            background: #fff;
            color: #5a3df0;
            font: inherit;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, border-color .15s;
        }

        .ah-acct:hover,
        .ah-acct[aria-expanded="true"] {
            background: #f4f1ff;
            border-color: #cfc6f6;
        }

        .ah-acct svg {
            flex-shrink: 0;
        }

        /* guests on desktop use the Log in link instead of the Account pill */
        .is-guest-hdr .ah-acct {
            display: none;
        }

        /* ---- account menu: hover dropdown on desktop, slide-in drawer on mobile ---- */
        .acc-wrap {
            position: relative;
        }

        .acc-backdrop {
            display: none;
        }

        .acc-menu {
            position: absolute;
            top: 100%;
            right: 0;
            width: 330px;
            margin-top: 10px;
            max-height: calc(100vh - var(--hd) - 20px);
            overflow-y: auto;
            padding: 10px;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 24px 60px rgba(24, 14, 70, .28);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: opacity .2s, transform .2s, visibility 0s linear .2s;
            z-index: 2;
        }

        /* invisible bridge so the menu stays open while the mouse travels to it */
        .acc-menu::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: -16px;
            height: 16px;
        }

        .acc-menu.on {
            opacity: 1;
            visibility: visible;
            transform: none;
            transition-delay: 0s;
        }

        @media (hover: hover) and (min-width: 861px) {

            .acc-wrap:hover .acc-menu,
            .acc-wrap:focus-within .acc-menu {
                opacity: 1;
                visibility: visible;
                transform: none;
                transition-delay: 0s;
            }
        }

        .acc-top,
        .acc-big,
        .m-only {
            display: none;
        }

        .acc-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 6px;
            border-radius: 16px;
            background: #f4f1ff;
        }

        .acc-av {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #5a3df0;
            color: #fff;
            font-size: 18px;
            font-weight: 800;
        }

        .acc-user div {
            min-width: 0;
        }

        .acc-user b {
            display: block;
            font-size: 16px;
            font-weight: 700;
            color: #27187e;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .acc-user small {
            display: block;
            font-size: 12.5px;
            color: #6a6590;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .acc-link {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            min-height: 54px;
            padding: 8px 12px;
            border: 0;
            border-radius: 14px;
            background: none;
            color: #27187e;
            font: inherit;
            font-size: 17px;
            font-weight: 600;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s;
        }

        .acc-link:hover {
            background: #f4f1ff;
        }

        .acc-link.active {
            background: #ece9ff;
            font-weight: 800;
        }

        .acc-link>svg:first-child {
            flex-shrink: 0;
            color: #5a3df0;
        }

        .acc-link .chev {
            margin-left: auto;
            color: #8f89b3;
            transition: transform .25s;
        }

        .acc-tg[aria-expanded="true"] .chev {
            transform: rotate(90deg);
        }

        /* My Ads sub-links (mobile) */
        .acc-sub {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows .3s ease;
        }

        .acc-sub.open {
            grid-template-rows: 1fr;
        }

        .acc-sub>div {
            overflow: hidden;
        }

        .acc-sub a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 2px 0 2px 38px;
            padding: 11px 14px;
            border-radius: 12px;
            color: #6a6590;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
        }

        .acc-sub a:active {
            background: #f4f1ff;
        }

        .acc-sub a.on {
            background: #f4f1ff;
            color: #27187e;
            font-weight: 800;
        }

        .acc-sub a em {
            font-style: normal;
            min-width: 26px;
            padding: 1px 9px;
            border-radius: 999px;
            background: #eeebf8;
            color: #5a3df0;
            font-size: 13px;
            font-weight: 800;
            text-align: center;
        }

        .acc-sub a.on em {
            background: #5a3df0;
            color: #fff;
        }

        .acc-sep {
            height: 1px;
            margin: 8px 6px;
            background: #eeebf8;
        }

        .acc-out {
            color: #6a6590;
        }

        .acc-out>svg:first-child {
            color: #6a6590;
        }

        .acc-out:hover {
            background: #fdecf0;
            color: var(--danger);
        }

        .acc-out:hover>svg:first-child {
            color: var(--danger);
        }

        /* ===================================================================
           ACCOUNT AREA (desktop): left link card + content
        =================================================================== */
        .acct-shell {
            max-width: 1320px;
            margin: 0 auto;
            padding: 28px 24px 40px;
            display: grid;
            grid-template-columns: 300px minmax(0, 1fr);
            gap: 28px;
            align-items: start;
            font-family: 'Urbanist', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        .acct-side {
            position: sticky;
            top: calc(var(--hd) + 20px);
        }

        .as-card {
            padding: 12px;
            border-radius: 22px;
            background: #fff;
            border: 1px solid #e7e3f5;
            box-shadow: 0 8px 26px rgba(60, 40, 160, .07);
        }

        .as-group summary {
            list-style: none;
            cursor: pointer;
        }

        .as-group summary::-webkit-details-marker {
            display: none;
        }

        .as-row {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 58px;
            padding: 8px 14px;
            border-radius: 16px;
            color: #27187e;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            transition: background .15s;
        }

        .as-row:hover {
            background: #f4f1ff;
        }

        .as-row.active {
            background: #ece9ff;
            font-weight: 800;
        }

        .as-row svg:first-child {
            flex-shrink: 0;
            color: #5a3df0;
        }

        .as-row .chev {
            margin-left: auto;
            color: #8f89b3;
            transition: transform .2s;
        }

        .as-group[open] .as-row .chev {
            transform: rotate(180deg);
        }

        .as-sub {
            margin: 2px 0 8px;
            padding: 6px 6px 6px 54px;
        }

        .as-sub a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 10px;
            color: #6a6590;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            transition: background .15s, color .15s;
        }

        .as-sub a:hover {
            background: #f4f1ff;
            color: #27187e;
        }

        .as-sub a.on {
            color: #27187e;
            font-weight: 800;
        }

        .as-sub a em {
            font-style: normal;
            min-width: 24px;
            padding: 1px 8px;
            border-radius: 999px;
            background: #eeebf8;
            color: #5a3df0;
            font-size: 12.5px;
            font-weight: 800;
            text-align: center;
        }

        .as-sub a.on em {
            background: #5a3df0;
            color: #fff;
        }

        .as-post {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 60px;
            margin-top: 10px;
            border-radius: 14px;
            background: #1f1470;
            color: #fff;
            font-size: 17px;
            font-weight: 800;
            text-transform: uppercase;
            text-decoration: none;
            transition: background .15s;
        }

        .as-post:hover {
            background: #2d1d9a;
        }

        .main-area {
            min-width: 0;
            position: relative;
        }

        /* ── Shared helpers kept for other pages ── */
        .header-btn {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .btn-login {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: 1.5px solid var(--brand-purple);
            border-radius: 8px;
            color: var(--brand-purple);
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.5px;
            transition: background 0.2s, color 0.2s;
            font-family: 'Nunito', sans-serif;
        }

        .btn-login:hover {
            background: var(--purple-bg);
        }

        .btn-post {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: var(--brand-purple);
            border: none;
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 0.5px;
            transition: background 0.2s;
            font-family: 'Nunito', sans-serif;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-post:hover {
            background: var(--purple-dark);
        }

        /* ── Search Overlay ── */
        .search-overlay {
            position: fixed;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--white);
            z-index: 10001;
            transition: top 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            padding: 24px;
            display: flex;
            flex-direction: column;
        }

        .search-overlay.active {
            top: 0;
        }

        .search-field {
            position: relative;
            margin-bottom: 16px;
        }

        .search-field svg {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
        }

        .search-field .inp {
            padding-left: 48px;
            height: 56px;
            font-size: 16px;
            border-radius: 16px;
        }

        .search-tag {
            padding: 8px 16px;
            background: var(--orange-bg);
            color: var(--orange);
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            font-size: 13px;
        }

        .inp {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Nunito', sans-serif;
            background: var(--white);
            color: var(--text);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            -webkit-appearance: none;
        }

        .inp:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(240, 90, 0, .1);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .alert-success {
            background: #e6f9f0;
            color: #1a7a4a;
            border: 1px solid #b2dfce;
        }

        .alert-error {
            background: #fdecea;
            color: #c62828;
            border: 1px solid #f5c6c6;
        }

        /* ===== MEDIUM ===== */
        @media (max-width: 1180px) {
            .ah-logo {
                font-size: 26px;
            }

            .acct-shell {
                grid-template-columns: 260px minmax(0, 1fr);
                gap: 20px;
            }
        }

        /* ===== MOBILE ===== */
        @media (max-width: 860px) {
            :root {
                --hd: 64px;
            }

            .ah-in {
                padding: 8px 14px;
            }

            .ah-logo {
                font-size: 22px;
            }

            .ah-logo i {
                margin-left: 7px;
                padding-left: 7px;
            }

            .ah-right {
                gap: 4px;
            }

            .ah-post,
            .ah-login,
            .ah-acct span {
                display: none;
            }

            .ah-search,
            .ah-acct {
                display: inline-flex;
                width: 44px;
                height: 44px;
                padding: 0;
                align-items: center;
                justify-content: center;
                border: 0;
                border-radius: 50%;
                background: none;
                color: #27187e;
                cursor: pointer;
            }

            .ah-search:active,
            .ah-acct:active {
                background: #f1f4f9;
            }

            .is-guest-hdr .ah-acct {
                display: inline-flex;
            }

            /* ---- account drawer (slides in from the right) ---- */
            .acc-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1;
                background: rgba(24, 14, 70, .5);
                -webkit-backdrop-filter: blur(4px);
                backdrop-filter: blur(4px);
                opacity: 0;
                visibility: hidden;
                transition: opacity .35s ease, visibility 0s linear .35s;
            }

            .acc-backdrop.on {
                opacity: 1;
                visibility: visible;
                transition-delay: 0s;
            }

            .acc-menu {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                left: auto;
                width: min(86vw, 340px);
                height: 100vh;
                height: 100dvh;
                max-height: none;
                margin: 0;
                padding: 6px 14px calc(24px + env(safe-area-inset-bottom, 0px));
                border-radius: 30px 0 0 30px;
                opacity: 1;
                transform: translateX(104%);
                box-shadow: none;
                overscroll-behavior: contain;
                transition: transform .45s cubic-bezier(.22, 1, .36, 1), box-shadow .45s ease, visibility 0s linear .45s;
                will-change: transform;
            }

            .acc-menu.on {
                transform: none;
                box-shadow: -28px 0 70px rgba(24, 14, 70, .4);
            }

            .acc-menu::before {
                display: none;
            }

            .acc-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 12px 2px 12px 6px;
            }

            .acc-logo {
                font-size: 22px;
                font-weight: 500;
                letter-spacing: .02em;
                text-transform: uppercase;
                text-decoration: none;
                color: #27187e;
                white-space: nowrap;
            }

            .acc-logo b {
                font-weight: 500;
                color: #5a3df0;
            }

            .acc-logo i {
                font-style: normal;
                margin-left: 7px;
                padding-left: 7px;
                border-left: 1px solid #bdb7de;
            }

            .acc-close {
                width: 42px;
                height: 42px;
                border: 0;
                border-radius: 50%;
                background: #f1f4f9;
                color: #27187e;
                display: grid;
                place-items: center;
                cursor: pointer;
            }

            .acc-close:active {
                background: #e6e9f4;
            }

            .acc-menu.on .acc-close svg {
                animation: accSpin .6s cubic-bezier(.22, 1, .36, 1) .2s both;
            }

            .acc-big {
                display: flex;
                height: 56px;
                margin-bottom: 10px;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                background: #1f1470;
                color: #fff;
                font-size: 17px;
                font-weight: 800;
                text-transform: uppercase;
                text-decoration: none;
            }

            .m-only {
                display: block;
            }

            .d-only {
                display: none !important;
            }

            /* staggered entrance */
            .sb-i {
                opacity: 0;
                transform: translateX(22px);
            }

            .acc-menu.on .sb-i {
                opacity: 1;
                transform: none;
                transition: opacity .45s ease, transform .6s cubic-bezier(.22, 1, .36, 1);
                transition-delay: calc(var(--i, 0) * 45ms + 140ms);
            }

            .acct-shell {
                display: block;
                padding: 0;
            }

            .acct-side {
                display: none;
            }
        }

        @keyframes accSpin {
            from {
                opacity: 0;
                transform: rotate(-120deg) scale(.4);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .acc-menu,
            .sb-i,
            .acc-backdrop {
                transition-duration: .01s !important;
            }
        }
    </style>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @stack('styles')
</head>

@php
    // pages that get the account link card on the left
    $acct =
        auth()->check() &&
        (request()->is('dashboard') ||
            request()->is('private/*'));

    if (auth()->check()) {
        $adCounts = \App\Models\Ad::where('user_id', auth()->id())
            ->selectRaw('status, count(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');
        $promotedCount = \App\Models\Ad::where('user_id', auth()->id())->where('is_promoted', true)->count();
        $curStatus = request()->routeIs('ads.index') ? request('status', 'active') : null;
        if ($curStatus === 'all') {
            $curStatus = 'active';
        }
    }

    $uName = auth()->check() ? auth()->user()->name : '';
    $uInit = strtoupper(mb_substr($uName ?: 'U', 0, 1));
@endphp

<body class="{{ $acct ? 'has-sidebar' : 'no-sidebar' }}">

    <header class="main-header {{ auth()->check() ? '' : 'is-guest-hdr' }}">
        <div class="ah-in">
            <a href="{{ route('home') }}" class="ah-logo">Deep<b>Escorts</b><i>IN</i></a>

            <div class="ah-right">
                @guest
                    <a class="ah-login" href="{{ route('login') }}">Log in</a>
                @endguest
                <a class="ah-post" href="{{ route('ads.create') }}">Post your ad</a>

                <button type="button" class="ah-search" id="hdrSearch" aria-label="Search">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                </button>

                <div class="acc-wrap">
                    <button type="button" class="ah-acct" id="acctBtn" aria-label="Account" aria-haspopup="true"
                        aria-expanded="false" aria-controls="acctMenu">
                        @auth
                        {{-- Logged-in: User icon --}}
                        <span>Account</span>
                        <svg width="28" height="28" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round">
                            <circle cx="12" cy="12" r="9.5"/>
                            <circle cx="12" cy="10" r="3.2"/>
                            <path d="M5.6 18.6c1.4-2.4 3.7-3.6 6.4-3.6s5 1.2 6.4 3.6"/>
                        </svg>
                    @else
                        {{-- Guest: Hamburger icon --}}
                        <svg width="28" height="28" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    @endauth
                    </button>

                    <div class="acc-backdrop" id="acctBackdrop"></div>

                    <div class="acc-menu" id="acctMenu" role="menu" aria-label="Account menu">
                        <div class="acc-top sb-i" style="--i:0">
                            <a href="{{ route('home') }}" class="acc-logo">Deep<b>Escorts</b><i>IN</i></a>
                            <button type="button" class="acc-close" id="acctClose" aria-label="Close menu">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.4" stroke-linecap="round">
                                    <path d="M5 5l14 14M19 5 5 19" />
                                </svg>
                            </button>
                        </div>

                        <a class="acc-big sb-i" style="--i:1" href="{{ route('ads.create') }}">Post your ad</a>

                        @auth
                            <div class="acc-user sb-i" style="--i:2">
                                <span class="acc-av">{{ $uInit }}</span>
                                <div><b>{{ $uName }}</b><small>{{ auth()->user()->email }}</small></div>
                            </div>

                            {{-- desktop: plain link --}}
                            <a class="acc-link d-only {{ request()->routeIs('ads.index') ? 'active' : '' }}"
                                href="{{ route('ads.index') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z" />
                                    <path d="m3 13 9 5 9-5" />
                                    <path d="m3 17.5 9 5 9-5" />
                                </svg>
                                <span>My Ads</span>
                                <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                    <path d="m9 6 6 6-6 6" />
                                </svg>
                            </a>

                            {{-- mobile: expandable group with status links --}}
                            <div class="acc-grp m-only sb-i" style="--i:3">
                                <button type="button" class="acc-link acc-tg"
                                    aria-expanded="{{ request()->routeIs('ads.index') ? 'true' : 'false' }}">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m12 3 9 5-9 5-9-5 9-5Z" />
                                        <path d="m3 13 9 5 9-5" />
                                        <path d="m3 17.5 9 5 9-5" />
                                    </svg>
                                    <span>My Ads</span>
                                    <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                        <path d="m9 6 6 6-6 6" />
                                    </svg>
                                </button>
                                <div class="acc-sub {{ request()->routeIs('ads.index') ? 'open' : '' }}">
                                    <div>
                                        <a href="{{ route('ads.index', ['status' => 'active']) }}"
                                            class="{{ ($curStatus ?? null) === 'active' ? 'on' : '' }}">Active
                                            <em>{{ $adCounts['active'] ?? 0 }}</em></a>
                                        <a href="{{ route('ads.index', ['status' => 'draft']) }}"
                                            class="{{ ($curStatus ?? null) === 'draft' ? 'on' : '' }}">Draft
                                            <em>{{ $adCounts['draft'] ?? 0 }}</em></a>
                                        <a href="{{ route('ads.index', ['status' => 'promoted']) }}"
                                            class="{{ ($curStatus ?? null) === 'promoted' ? 'on' : '' }}">Promoted
                                            <em>{{ $promotedCount ?? 0 }}</em></a>
                                        <a href="{{ route('ads.index', ['status' => 'paused']) }}"
                                            class="{{ ($curStatus ?? null) === 'paused' ? 'on' : '' }}">Paused
                                            <em>{{ $adCounts['paused'] ?? 0 }}</em></a>
                                        <a href="{{ route('ads.index', ['status' => 'expired']) }}"
                                            class="{{ ($curStatus ?? null) === 'expired' ? 'on' : '' }}">Expired
                                            <em>{{ $adCounts['expired'] ?? 0 }}</em></a>
                                    </div>
                                </div>
                            </div>

                            <a class="acc-link d-only sb-i {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                style="--i:4" href="{{ route('dashboard') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="9" rx="1.5" />
                                    <rect x="14" y="3" width="7" height="5" rx="1.5" />
                                    <rect x="14" y="12" width="7" height="9" rx="1.5" />
                                    <rect x="3" y="16" width="7" height="5" rx="1.5" />
                                </svg>
                                <span>Dashboard</span>
                                <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                    <path d="m9 6 6 6-6 6" />
                                </svg>
                            </a>
                            <a class="acc-link sb-i {{ request()->routeIs('profile.billing') ? 'active' : '' }}"
                                style="--i:4" href="{{ route('profile.billing') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" />
                                    <path d="M9 8h6M9 12h6" />
                                </svg>
                                <span>Billing History</span>
                                <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                    <path d="m9 6 6 6-6 6" />
                                </svg>
                            </a>

                            <div class="acc-sep sb-i" style="--i:5"></div>

                            <a class="acc-link sb-i" style="--i:6" href="{{ route('home') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round">
                                    <path d="M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8.5Z" />
                                </svg>
                                <span>Home</span>
                            </a>
                            <a class="acc-link sb-i" style="--i:7" href="{{ route('search') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m21 21-4.35-4.35" />
                                </svg>
                                <span>Browse Ads</span>
                            </a>

                            <div class="acc-sep sb-i" style="--i:8"></div>

                            <form method="POST" action="{{ route('logout') }}" class="sb-i" style="--i:9">
                                @csrf
                                <button type="submit" class="acc-link acc-out">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <path d="m16 17 5-5-5-5M21 12H9" />
                                    </svg>
                                    <span>Log out</span>
                                </button>
                            </form>
                        @else
                            <a class="acc-link sb-i" style="--i:2" href="{{ route('login') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                                    <path d="m10 17-5-5 5-5M5 12h12" />
                                </svg>
                                <span>Log in</span>
                            </a>
                            <a class="acc-link sb-i" style="--i:3" href="{{ route('register') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7" />
                                </svg>
                                <span>Sign up</span>
                            </a>
                            <div class="acc-sep sb-i" style="--i:4"></div>
                            <a class="acc-link sb-i" style="--i:5" href="{{ route('home') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round">
                                    <path d="M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8.5Z" />
                                </svg>
                                <span>Home</span>
                            </a>
                            <a class="acc-link sb-i" style="--i:6" href="{{ route('search') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m21 21-4.35-4.35" />
                                </svg>
                                <span>Browse Ads</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div
            style="position:fixed;top:100px;left:50%;transform:translateX(-50%);z-index:9999;min-width:280px;max-width:90vw">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
        <script>
            setTimeout(() => document.querySelector('.alert-success')?.remove(), 3500)
        </script>
    @endif

    @if ($acct)
        <div class="acct-shell">
            <aside class="acct-side" aria-label="Account">
                <div class="as-card">
                    <details class="as-group" {{ request()->routeIs('ads.index') ? 'open' : '' }}>
                        <summary class="as-row {{ request()->routeIs('ads.index') ? 'active' : '' }}">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 3 9 5-9 5-9-5 9-5Z" />
                                <path d="m3 13 9 5 9-5" />
                                <path d="m3 17.5 9 5 9-5" />
                            </svg>
                            <span>My Ads</span>
                            <svg class="chev" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </summary>
                        <div class="as-sub">
                            <a href="{{ route('ads.index', ['status' => 'active']) }}"
                                class="{{ $curStatus === 'active' ? 'on' : '' }}">Active
                                <em>{{ $adCounts['active'] ?? 0 }}</em></a>
                            <a href="{{ route('ads.index', ['status' => 'draft']) }}"
                                class="{{ $curStatus === 'draft' ? 'on' : '' }}">Draft
                                <em>{{ $adCounts['draft'] ?? 0 }}</em></a>
                            <a href="{{ route('ads.index', ['status' => 'promoted']) }}"
                                class="{{ $curStatus === 'promoted' ? 'on' : '' }}">Promoted
                                <em>{{ $promotedCount }}</em></a>
                            <a href="{{ route('ads.index', ['status' => 'paused']) }}"
                                class="{{ $curStatus === 'paused' ? 'on' : '' }}">Paused
                                <em>{{ $adCounts['paused'] ?? 0 }}</em></a>
                            <a href="{{ route('ads.index', ['status' => 'expired']) }}"
                                class="{{ $curStatus === 'expired' ? 'on' : '' }}">Expired
                                <em>{{ $adCounts['expired'] ?? 0 }}</em></a>
                        </div>
                    </details>

                    <a class="as-row {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="9" rx="1.5" />
                            <rect x="14" y="3" width="7" height="5" rx="1.5" />
                            <rect x="14" y="12" width="7" height="9" rx="1.5" />
                            <rect x="3" y="16" width="7" height="5" rx="1.5" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a class="as-row {{ request()->routeIs('profile.billing') ? 'active' : '' }}"
                        href="{{ route('profile.billing') }}">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" />
                            <path d="M9 8h6M9 12h6" />
                        </svg>
                        <span>Billing History</span>
                    </a>

                    <a class="as-post" href="{{ route('ads.create') }}">Post your ad</a>
                </div>
            </aside>

            <main class="main-area">
                @yield('content')
            </main>
        </div>
    @else
        <main class="main-area">
            @yield('content')
        </main>
    @endif

    <!-- Search Overlay -->
    <div class="search-overlay" id="searchOverlay">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:30px;">
            <button class="header-btn" style="color: var(--text); padding: 0;" id="closeSearch">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
            <span style="font-weight: 900; font-size: 16px;">SEARCH</span>
            <div style="width: 32px;"></div>
        </div>
        <form action="{{ route('search') }}" method="GET">
            <div class="search-field">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5">
                    <circle cx="11" cy="11" r="7" />
                    <line x1="17" y1="17" x2="22" y2="22" />
                </svg>
                <input type="text" name="q" class="inp" placeholder="Looking for?" autocomplete="off"
                    value="{{ request('q') }}">
            </div>
            <div class="search-field">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <input type="text" name="state" class="inp" placeholder="Where?" autocomplete="off"
                    value="{{ request('state') }}">
            </div>
            <button type="submit" class="btn-orange" style="height: 56px; border-radius: 16px;">SEARCH</button>
        </form>

        <div style="margin-top: 30px;">
            <h4
                style="font-size: 12px; color: var(--muted); text-transform: uppercase; margin-bottom: 12px; font-weight: 800;">
                Popular Cities</h4>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <a href="{{ route('search', ['q' => 'Mumbai']) }}" class="search-tag">Mumbai</a>
                <a href="{{ route('search', ['q' => 'Delhi']) }}" class="search-tag">Delhi</a>
                <a href="{{ route('search', ['q' => 'Bangalore']) }}" class="search-tag">Bangalore</a>
                <a href="{{ route('search', ['q' => 'Hyderabad']) }}" class="search-tag">Hyderabad</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById('acctBtn');
            var menu = document.getElementById('acctMenu');
            var back = document.getElementById('acctBackdrop');
            var searchOverlay = document.getElementById('searchOverlay');

            var closeBtn = document.getElementById('acctClose');
            var mobile = window.matchMedia('(max-width: 860px)');

            function setMenu(on) {
                menu.classList.toggle('on', on);
                back.classList.toggle('on', on);
                btn.setAttribute('aria-expanded', on ? 'true' : 'false');
                // stop the page behind the drawer from scrolling (phones only)
                document.documentElement.style.overflow = (on && mobile.matches) ? 'hidden' : '';
            }
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                setMenu(!menu.classList.contains('on'));
            });
            if (closeBtn) closeBtn.addEventListener('click', function() {
                setMenu(false);
            });
            back.addEventListener('click', function() {
                setMenu(false);
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    setMenu(false);
                    searchOverlay.classList.remove('active');
                }
            });
            menu.addEventListener('click', function(e) {
                if (e.target.closest('a[href]')) setMenu(false);
            });
            document.addEventListener('click', function(e) {
                if (!menu.contains(e.target) && !btn.contains(e.target)) setMenu(false);
            });

            // My Ads group (mobile): expand / collapse the status links
            var tg = menu.querySelector('.acc-tg');
            if (tg) tg.addEventListener('click', function() {
                var open = tg.getAttribute('aria-expanded') !== 'true';
                tg.setAttribute('aria-expanded', open ? 'true' : 'false');
                tg.nextElementSibling.classList.toggle('open', open);
            });

            // swipe right to close the drawer
            var sx = 0, sdx = 0, sdrag = false;
            menu.addEventListener('touchstart', function(e) {
                if (!mobile.matches || !menu.classList.contains('on')) return;
                sx = e.touches[0].clientX; sdx = 0; sdrag = true;
                menu.style.transition = 'none';
            }, {passive: true});
            menu.addEventListener('touchmove', function(e) {
                if (!sdrag) return;
                sdx = Math.max(0, e.touches[0].clientX - sx);
                menu.style.transform = 'translateX(' + sdx + 'px)';
            }, {passive: true});
            menu.addEventListener('touchend', function() {
                if (!sdrag) return;
                sdrag = false;
                menu.style.transition = '';
                menu.style.transform = '';
                if (sdx > 70) setMenu(false);
            });

            // leaving mobile width resets everything
            var onBp = function() { if (!mobile.matches) setMenu(false); };
            if (mobile.addEventListener) mobile.addEventListener('change', onBp);
            else mobile.addListener(onBp);

            // pages that used the old drawer still work
            window.openSidebar = function(e) {
                if (e && e.preventDefault) e.preventDefault();
                setMenu(true);
            };
            window.closeSidebar = function() {
                setMenu(false);
            };

            // search overlay
            window.openSearch = function(e) {
                if (e) e.preventDefault();
                searchOverlay.classList.add('active');
            };
            var hs = document.getElementById('hdrSearch');
            if (hs) hs.addEventListener('click', window.openSearch);
            var cs = document.getElementById('closeSearch');
            if (cs) cs.addEventListener('click', function() {
                searchOverlay.classList.remove('active');
            });

            @if (auth()->check() && request()->routeIs('dashboard'))
                // on phones the account area opens on My Ads instead of the dashboard
                if (window.matchMedia('(max-width: 860px)').matches) {
                    window.location.replace(@json(route('ads.index')));
                }
            @endif
        });
    </script>
    @stack('scripts')
</body>

</html>