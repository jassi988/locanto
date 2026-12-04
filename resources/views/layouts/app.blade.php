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
        }

        html,
        body {
            height: 100%;
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        /* lets the sticky header stay on top for the whole page */
        body {
            height: auto;
            min-height: 100%;
        }

        /* stops the page behind the drawer from scrolling */
        html.sb-lock,
        html.sb-lock body {
            overflow: hidden;
        }

        /* ===================================================================
           HEADER
           desktop: logo + Log in / Post your ad
           mobile : logo + menu button (everything else lives in the drawer)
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
            max-width: 1500px;
            min-height: 92px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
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

        .ah-nav {
            display: flex;
            align-items: center;
            gap: 26px;
            margin-left: auto;
        }

        .ah-login {
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            color: #27187e;
        }

        .ah-post {
            height: 50px;
            padding: 0 24px;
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
        }

        .ah-post:hover {
            background: #4929d8;
        }

        /* menu button (mobile only) */
        .ah-burger {
            display: none;
            width: 46px;
            height: 46px;
            margin-left: auto;
            border: 0;
            border-radius: 14px;
            background: #f1f4f9;
            color: #27187e;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            transition: background .2s, transform .2s;
            -webkit-tap-highlight-color: transparent;
        }

        .ah-burger:active {
            transform: scale(.92);
            background: #e6e9f4;
        }

        .ah-burger span {
            display: block;
            width: 20px;
            height: 14px;
            position: relative;
        }

        .ah-burger span::before,
        .ah-burger span::after,
        .ah-burger span i {
            content: '';
            position: absolute;
            left: 0;
            height: 2.4px;
            border-radius: 2px;
            background: currentColor;
        }

        .ah-burger span::before {
            top: 0;
            width: 20px;
        }

        .ah-burger span i {
            top: 6px;
            width: 14px;
        }

        .ah-burger span::after {
            bottom: 0;
            width: 20px;
        }

        /* ── Shared buttons ── */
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

        .header-btn:hover {
            background: rgba(255, 255, 255, 0.15);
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

        /* ── Layout ── */
        .app-wrapper {
            display: flex;
            min-height: calc(100vh - 92px);
        }

        .main-area {
            flex: 1;
            min-width: 0;
            position: relative;
        }

        /* ===================================================================
           SIDEBAR / DRAWER
           desktop (dashboard pages): static column
           mobile: slide-in drawer with backdrop, staggered items, swipe-to-close
        =================================================================== */
        .global-sidebar {
            width: 276px;
            background: #fff;
            border-right: 1.5px solid #e7e3f5;
            flex-shrink: 0;
            position: sticky;
            top: 92px;
            height: calc(100vh - 92px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 900;
            font-family: 'Urbanist', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        /* hidden on desktop unless we're in an account area */
        .no-sidebar .global-sidebar {
            display: none;
        }

        .sb-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9998;
            background: rgba(24, 14, 70, .5);
            -webkit-backdrop-filter: blur(4px);
            backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: opacity .35s ease, visibility 0s linear .35s;
        }

        .sb-backdrop.active {
            opacity: 1;
            visibility: visible;
            transition-delay: 0s;
        }

        .sb-top {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 18px 18px 10px 22px;
            flex-shrink: 0;
        }

        .sb-logo {
            font-size: 23px;
            font-weight: 500;
            letter-spacing: .02em;
            text-transform: uppercase;
            text-decoration: none;
            color: #27187e;
            white-space: nowrap;
        }

        .sb-logo b {
            font-weight: 500;
            color: #5a3df0;
        }

        .sb-logo i {
            font-style: normal;
            margin-left: 8px;
            padding-left: 8px;
            border-left: 1px solid #bdb7de;
        }

        .sb-close {
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 50%;
            background: #f1f4f9;
            color: #27187e;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background .2s, transform .2s;
            -webkit-tap-highlight-color: transparent;
        }

        .sb-close:hover {
            background: #e6e9f4;
        }

        .sb-close:active {
            transform: scale(.9);
        }

        .sb-scroll {
            flex: 1;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: 14px 16px 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        /* rows must keep their height; the list scrolls instead of squashing */
        .sb-scroll>* {
            flex-shrink: 0;
        }

        /* no focus ring on the close button after a tap (keyboard focus still shows) */
        .sb-close:focus:not(:focus-visible) {
            outline: none;
        }

        /* user card / guest card */
        .sb-card {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 18px;
            margin-bottom: 10px;
            color: #fff;
            background: linear-gradient(135deg, #27187e 0%, #4b2ee0 60%, #6b48ff 100%);
            box-shadow: 0 14px 30px rgba(75, 46, 224, .28);
        }

        .sb-card::after {
            content: '';
            position: absolute;
            right: -40px;
            top: -50px;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
        }

        @media (max-width: 860px) and (max-height: 760px) {
            .sb-top {
                padding: 12px 14px 6px 20px;
            }

            .sb-scroll {
                padding: 8px 14px;
                gap: 4px;
            }

            .sb-card {
                padding: 14px;
                margin-bottom: 4px;
            }

            .sb-avatar {
                width: 42px;
                height: 42px;
                font-size: 18px;
            }

            .sb-label {
                padding: 10px 8px 2px;
            }

            .sb-link {
                min-height: 48px;
            }

            .sb-ic {
                width: 34px;
                height: 34px;
            }

            .sb-foot {
                padding-top: 8px;
            }

            .sb-logout {
                height: 46px;
            }
        }

        .sb-user {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 1;
        }

        .sb-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .2);
            border: 2px solid rgba(255, 255, 255, .5);
            font-size: 20px;
            font-weight: 800;
        }

        .sb-user div {
            min-width: 0;
        }

        .sb-user b {
            display: block;
            font-size: 17px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sb-user small {
            display: block;
            margin-top: 2px;
            font-size: 12.5px;
            opacity: .8;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sb-guest-t {
            position: relative;
            z-index: 1;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.25;
        }

        .sb-guest-s {
            position: relative;
            z-index: 1;
            margin: 4px 0 14px;
            font-size: 13px;
            opacity: .85;
        }

        .sb-btns {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .sb-btn {
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: .02em;
            text-transform: uppercase;
            transition: transform .15s, background .2s;
        }

        .sb-btn:active {
            transform: scale(.96);
        }

        .sb-btn.ghost {
            border: 1.5px solid rgba(255, 255, 255, .7);
            color: #fff;
        }

        .sb-btn.ghost:hover {
            background: rgba(255, 255, 255, .15);
        }

        .sb-btn.solid {
            background: #fff;
            color: #4b2ee0;
        }

        .sb-label {
            padding: 14px 8px 4px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #9a94b8;
        }

        .sb-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 54px;
            padding: 8px 12px 8px 10px;
            border-radius: 16px;
            color: #1b1550;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s, color .2s;
            -webkit-tap-highlight-color: transparent;
        }

        .sb-link:hover {
            background: #f4f1ff;
        }

        .sb-link:active {
            background: #ece9ff;
        }

        .sb-ic {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #f1f0fb;
            color: #5a3df0;
            transition: background .2s, color .2s, transform .25s;
        }

        .sb-link:hover .sb-ic {
            transform: scale(1.08) rotate(-4deg);
        }

        .sb-chev {
            margin-left: auto;
            color: #b4aed3;
            opacity: 0;
            transform: translateX(-6px);
            transition: opacity .2s, transform .2s;
        }

        .sb-link:hover .sb-chev {
            opacity: 1;
            transform: none;
        }

        .sb-link.active {
            background: #ece9ff;
            color: #3a22b8;
            font-weight: 800;
        }

        .sb-link.active .sb-ic {
            background: #5a3df0;
            color: #fff;
            box-shadow: 0 6px 14px rgba(90, 61, 240, .35);
        }

        .sb-link.active::before {
            content: '';
            position: absolute;
            left: -16px;
            top: 12px;
            bottom: 12px;
            width: 5px;
            border-radius: 0 6px 6px 0;
            background: #5a3df0;
        }

        .sb-link.cta {
            margin-top: 6px;
            background: #5a3df0;
            color: #fff;
            font-weight: 800;
        }

        .sb-link.cta .sb-ic {
            background: rgba(255, 255, 255, .2);
            color: #fff;
        }

        .sb-link.cta:hover {
            background: #4929d8;
        }

        .sb-foot {
            flex-shrink: 0;
            padding: 12px 16px calc(18px + env(safe-area-inset-bottom, 0px));
            border-top: 1px solid #efecf8;
        }

        .sb-logout {
            width: 100%;
            height: 50px;
            border: 0;
            border-radius: 16px;
            background: #fdecf0;
            color: var(--danger);
            font: inherit;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background .2s, transform .15s;
        }

        .sb-logout:hover {
            background: #fadbe4;
        }

        .sb-logout:active {
            transform: scale(.97);
        }

        .sb-copy {
            text-align: center;
            font-size: 12px;
            color: #9a94b8;
            font-weight: 600;
        }

        /* desktop static sidebar: no drawer chrome, no entrance animation */
        @media (min-width: 861px) {
            .sb-card.is-guest {
                display: none;
            }

            .sb-link.active::before {
                left: -16px;
            }
        }

        /* ── Search Overlay (kept as before) ── */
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

        /* ===== MEDIUM SCREENS ===== */
        @media (max-width: 1180px) {
            .ah-logo {
                font-size: 26px;
            }

            .ah-nav {
                gap: 16px;
            }
        }

        /* ===== MOBILE: compact header + drawer ===== */
        @media (max-width: 860px) {
            .ah-in {
                min-height: 64px;
                padding: 8px 14px;
            }

            .ah-logo {
                font-size: 22px;
            }

            .ah-logo i {
                margin-left: 7px;
                padding-left: 7px;
            }

            .ah-nav {
                display: none;
            }

            .ah-burger {
                display: inline-flex;
            }

            .app-wrapper {
                min-height: calc(100vh - 64px);
            }

            .sb-top {
                display: flex;
            }

            .global-sidebar,
            .no-sidebar .global-sidebar {
                display: flex !important;
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                height: 100vh;
                height: 100dvh;
                width: min(86vw, 336px);
                border: 0;
                border-radius: 0 30px 30px 0;
                z-index: 9999;
                transform: translateX(-104%);
                visibility: hidden;
                box-shadow: none;
                transition: transform .45s cubic-bezier(.22, 1, .36, 1), box-shadow .45s ease, visibility 0s linear .45s;
                will-change: transform;
            }

            .global-sidebar.active {
                transform: translateX(0);
                visibility: visible;
                box-shadow: 28px 0 70px rgba(24, 14, 70, .4);
                transition-delay: 0s;
            }

            /* staggered entrance for every row */
            .sb-item {
                opacity: 0;
                transform: translateX(-18px);
            }

            .global-sidebar.active .sb-item {
                opacity: 1;
                transform: none;
                transition: opacity .45s ease, transform .6s cubic-bezier(.22, 1, .36, 1);
                transition-delay: calc(var(--i, 0) * 45ms + 140ms);
            }

            .global-sidebar.active .sb-close svg {
                animation: sbSpin .6s cubic-bezier(.22, 1, .36, 1) .2s both;
            }

            .sb-link.active::before {
                left: -16px;
            }
        }

        @keyframes sbSpin {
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

            .global-sidebar,
            .sb-backdrop,
            .sb-item,
            .global-sidebar.active .sb-item,
            .global-sidebar.active .sb-close svg {
                transition-duration: .01s !important;
                transition-delay: 0s !important;
                animation: none !important;
            }
        }
    </style>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @stack('styles')
</head>

<body
    class="{{ (request()->is('dashboard') || request()->is('private/*') || request()->is('ads/create') || request()->is('ads/*/edit')) && auth()->check() ? 'has-sidebar' : 'no-sidebar' }}">

    <header class="main-header">
        <div class="ah-in">
            <a href="{{ route('home') }}" class="ah-logo">Deep<b>Escorts</b><i>IN</i></a>

            <nav class="ah-nav">
                @auth
                    <a class="ah-login" href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a class="ah-login" href="{{ route('login') }}">Log in</a>
                @endauth
                <a class="ah-post" href="{{ route('ads.create') }}">Post your ad</a>
            </nav>

            <button type="button" class="ah-burger" id="openSidebarBtn" aria-label="Open menu"
                aria-controls="globalSidebar" aria-expanded="false">
                <span><i></i></span>
            </button>
        </div>
    </header>

    <div class="app-wrapper">
        <div class="sb-backdrop" id="sidebarOverlay"></div>

        <aside class="global-sidebar" id="globalSidebar" aria-label="Main menu">
            <div class="sb-top">
                <a href="{{ route('home') }}" class="sb-logo">Deep<b>Escorts</b><i>IN</i></a>
                <button type="button" class="sb-close" id="closeSidebar" aria-label="Close menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.4" stroke-linecap="round">
                        <path d="M5 5l14 14M19 5 5 19" />
                    </svg>
                </button>
            </div>

            <div class="sb-scroll">
                @auth
                    <div class="sb-card sb-item" style="--i:0">
                        <div class="sb-user">
                            <span class="sb-avatar">{{ strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                            <div>
                                <b>{{ auth()->user()->name }}</b>
                                <small>{{ auth()->user()->email }}</small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="sb-card is-guest sb-item" style="--i:0">
                        <div class="sb-guest-t">Welcome to Deep Escorts</div>
                        <p class="sb-guest-s">Log in or create a free account to post your ads.</p>
                        <div class="sb-btns">
                            <a href="{{ route('login') }}" class="sb-btn ghost">Log in</a>
                            <a href="{{ route('register') }}" class="sb-btn solid">Sign up</a>
                        </div>
                    </div>
                @endauth

                <div class="sb-label sb-item" style="--i:1">Menu</div>

                <a href="{{ route('home') }}" class="sb-link sb-item {{ request()->routeIs('home') ? 'active' : '' }}"
                    style="--i:2">
                    <span class="sb-ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                            <path d="M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8.5Z" />
                        </svg></span>
                    <span>Home</span>
                    <svg class="sb-chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <path d="m9 6 6 6-6 6" />
                    </svg>
                </a>

                <a href="{{ route('search') }}"
                    class="sb-link sb-item {{ request()->routeIs('search') ? 'active' : '' }}" style="--i:3">
                    <span class="sb-ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.35-4.35" />
                        </svg></span>
                    <span>Browse Ads</span>
                    <svg class="sb-chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <path d="m9 6 6 6-6 6" />
                    </svg>
                </a>

                @auth
                    <div class="sb-label sb-item" style="--i:4">My account</div>

                    <a href="{{ route('dashboard') }}"
                        class="sb-link sb-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="--i:5">
                        <span class="sb-ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="9" rx="1.5" />
                                <rect x="14" y="3" width="7" height="5" rx="1.5" />
                                <rect x="14" y="12" width="7" height="9" rx="1.5" />
                                <rect x="3" y="16" width="7" height="5" rx="1.5" />
                            </svg></span>
                        <span>Dashboard</span>
                        <svg class="sb-chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                            <path d="m9 6 6 6-6 6" />
                        </svg>
                    </a>

                    <a href="{{ route('ads.index') }}"
                        class="sb-link sb-item {{ request()->routeIs('ads.index') ? 'active' : '' }}" style="--i:6">
                        <span class="sb-ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <path d="M8 6h12M8 12h12M8 18h12" />
                                <path d="M4 6h.01M4 12h.01M4 18h.01" />
                            </svg></span>
                        <span>My Ads</span>
                        <svg class="sb-chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                            <path d="m9 6 6 6-6 6" />
                        </svg>
                    </a>

                    <a href="{{ route('profile.billing') }}"
                        class="sb-link sb-item {{ request()->routeIs('profile.billing') ? 'active' : '' }}"
                        style="--i:7">
                        <span class="sb-ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" />
                                <path d="M9 8h6M9 12h6" />
                            </svg></span>
                        <span>Billing History</span>
                        <svg class="sb-chev" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                            <path d="m9 6 6 6-6 6" />
                        </svg>
                    </a>
                @endauth

                <a href="{{ route('ads.create') }}"
                    class="sb-link cta sb-item {{ request()->routeIs('ads.create') ? 'active' : '' }}"
                    style="--i:8">
                    <span class="sb-ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 2 11 13" />
                            <path d="M22 2 15 22l-4-9-9-4Z" />
                        </svg></span>
                    <span>Post your ad</span>
                </a>
            </div>

            <div class="sb-foot sb-item" style="--i:9">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sb-logout">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <path d="m16 17 5-5-5-5M21 12H9" />
                            </svg>
                            Log out
                        </button>
                    </form>
                @else
                    <div class="sb-copy">© {{ date('Y') }} Deep Escorts</div>
                @endauth
            </div>
        </aside>

        <main class="main-area">
            @if (session('success'))
                <div
                    style="position:fixed;top:100px;left:50%;transform:translateX(-50%);z-index:9999;min-width:280px;max-width:90vw">
                    <div class="alert alert-success">{{ session('success') }}</div>
                </div>
                <script>
                    setTimeout(() => document.querySelector('.alert-success')?.remove(), 3500)
                </script>
            @endif

            @yield('content')
        </main>
    </div>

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
            var sidebar = document.getElementById('globalSidebar');
            var backdrop = document.getElementById('sidebarOverlay');
            var burger = document.getElementById('openSidebarBtn');
            var closeBtn = document.getElementById('closeSidebar');
            var searchOverlay = document.getElementById('searchOverlay');
            var closeSearch = document.getElementById('closeSearch');
            var mobile = window.matchMedia('(max-width: 860px)');
            var lastFocus = null;

            /* ---------- drawer ---------- */
            function openDrawer() {
                if (!mobile.matches) return;
                lastFocus = document.activeElement;
                sidebar.style.transform = '';
                sidebar.classList.add('active');
                backdrop.classList.add('active');
                document.documentElement.classList.add('sb-lock');
                if (burger) burger.setAttribute('aria-expanded', 'true');
                setTimeout(function() {
                    if (closeBtn) closeBtn.focus({
                        preventScroll: true
                    });
                }, 380);
            }

            function closeDrawer() {
                sidebar.classList.remove('active');
                backdrop.classList.remove('active');
                backdrop.style.opacity = '';
                document.documentElement.classList.remove('sb-lock');
                if (burger) burger.setAttribute('aria-expanded', 'false');
                if (lastFocus && lastFocus.focus) lastFocus.focus({
                    preventScroll: true
                });
            }

            // kept for any page that calls them directly
            window.openSidebar = function(e) {
                if (e && e.preventDefault) e.preventDefault();
                openDrawer();
            };
            window.closeSidebar = closeDrawer;

            if (burger) burger.addEventListener('click', openDrawer);
            if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
            if (backdrop) backdrop.addEventListener('click', closeDrawer);

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('active')) closeDrawer();
            });

            // close after tapping a link (page is about to change)
            sidebar.addEventListener('click', function(e) {
                var a = e.target.closest('a[href]');
                if (a && sidebar.classList.contains('active')) {
                    backdrop.classList.remove('active');
                    document.documentElement.classList.remove('sb-lock');
                }
            });

            // leaving mobile width resets everything
            function onBreakpoint() {
                if (!mobile.matches) {
                    sidebar.classList.remove('active');
                    backdrop.classList.remove('active');
                    sidebar.style.transform = '';
                    document.documentElement.classList.remove('sb-lock');
                }
            }
            if (mobile.addEventListener) mobile.addEventListener('change', onBreakpoint);
            else mobile.addListener(onBreakpoint);

            /* ---------- swipe left to close (drawer follows the finger) ---------- */
            var startX = 0,
                dx = 0,
                dragging = false;

            sidebar.addEventListener('touchstart', function(e) {
                if (!sidebar.classList.contains('active')) return;
                startX = e.touches[0].clientX;
                dx = 0;
                dragging = true;
                sidebar.style.transition = 'none';
            }, {
                passive: true
            });

            sidebar.addEventListener('touchmove', function(e) {
                if (!dragging) return;
                dx = Math.min(0, e.touches[0].clientX - startX);
                sidebar.style.transform = 'translateX(' + dx + 'px)';
                backdrop.style.opacity = String(Math.max(0, 1 + dx / sidebar.offsetWidth));
            }, {
                passive: true
            });

            sidebar.addEventListener('touchend', function() {
                if (!dragging) return;
                dragging = false;
                sidebar.style.transition = '';
                if (dx < -70) {
                    sidebar.style.transform = 'translateX(-104%)';
                    closeDrawer();
                    setTimeout(function() {
                        sidebar.style.transform = '';
                    }, 480);
                } else {
                    sidebar.style.transform = '';
                    backdrop.style.opacity = '';
                }
            });

            /* ---------- search overlay (unchanged) ---------- */
            window.openSearch = function(e) {
                if (e) e.preventDefault();
                searchOverlay.classList.add('active');
            };

            function closeSearchOverlay() {
                searchOverlay.classList.remove('active');
            }
            if (closeSearch) closeSearch.addEventListener('click', closeSearchOverlay);
        });
    </script>
    @stack('scripts')
</body>

</html>
