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
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            /* global header height — pages can use var(--hd) to size themselves */
            --hd: 76px;
        }

        @media (max-width: 860px) {
            :root { --hd: 60px; }
        }

        html,
        body {
            height: 100%;
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        /* ═════════ GLOBAL HEADER (single header for every page) ═════════ */
        .sv-head {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fff;
            box-shadow: 0 1px 0 #e7e3f5;
            font-family: 'Urbanist', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        .sv-head a { text-decoration: none; }

        .sv-head-in {
            max-width: 1500px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .sv-head-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            height: var(--hd);
        }

        .sv-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 3px;
            line-height: 1;
            color: #27187e;
        }

        .sv-logo svg {
            width: 30px;
            height: 30px;
            color: #5a3df0;
            flex-shrink: 0;
        }

        .sv-nav {
            display: flex;
            align-items: center;
            gap: 26px;
        }

        .sv-nav a.sv-link {
            font-size: 16px;
            font-weight: 700;
            color: #27187e;
            transition: color .15s;
        }

        .sv-nav a.sv-link:hover { color: #5a3df0; }

        .sv-post {
            height: 46px;
            padding: 0 22px;
            border-radius: 12px;
            background: #5a3df0;
            color: #fff !important;
            display: inline-flex;
            align-items: center;
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            white-space: nowrap;
            transition: background .15s, transform .15s;
        }

        .sv-post:hover {
            background: #4929d8;
            transform: translateY(-1px);
        }

        @media (max-width: 860px) {
            .sv-head-in { padding: 0 16px; }
            .sv-logo { font-size: 21px; letter-spacing: 2.5px; gap: 8px; }
            .sv-logo svg { width: 25px; height: 25px; }
            .sv-nav { gap: 14px; }
            .sv-nav a.sv-link.hide-sm { display: none; }
            .sv-nav a.sv-link { font-size: 14px; }
            .sv-post { height: 38px; padding: 0 14px; font-size: 12.5px; border-radius: 10px; }
        }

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

        .mobile-hamburger {
            display: none;
        }

        /* ── Layout ── */
        .app-wrapper {
            display: flex;
            min-height: calc(100vh - var(--hd));
        }

        /* ── Sidebar ── */
        .global-sidebar {
            width: 260px;
            background: var(--white);
            border-right: 1.5px solid var(--border);
            flex-shrink: 0;
            position: sticky;
            top: var(--hd);
            height: calc(100vh - var(--hd));
            overflow-y: auto;
            z-index: 900;
            transition: transform 0.3s ease;
        }

        /* Hide sidebar on desktop by default unless in account areas */
        .no-sidebar .global-sidebar {
            display: none;
        }

        .global-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9998;
        }

        .sidebar-content {
            padding: 20px;
        }

        .sidebar-header-mobile {
            display: none;
            padding: 20px;
            border-bottom: 1px solid var(--border);
            justify-content: space-between;
            align-items: center;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--text);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            border-radius: 10px;
            margin-bottom: 4px;
            transition: 0.2s;
        }

        .sidebar-link:hover {
            background: var(--orange-bg);
            color: var(--orange);
        }

        .sidebar-link.active {
            background: var(--orange);
            color: #fff;
        }

        /* ── Main Area ── */
        .main-area {
            flex: 1;
            min-width: 0;
            position: relative;
        }

        @media (max-width: 900px) {
            .mobile-hamburger {
                display: flex;
            }

            .desktop-logo {
                display: none;
            }

            .global-sidebar {
                display: block !important;
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 9999;
                transform: translateX(-100%);
                box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
            }

            .global-sidebar.active {
                transform: translateX(0);
            }

            .global-sidebar-overlay.active {
                display: block;
            }

            .sidebar-header-mobile {
                display: flex;
            }

            .no-sidebar .global-sidebar {
                display: block;
            }

            /* Still need it for hamburger menu */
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

        /* ===== BOTTOM NAV (MOBILE) ===== */
        .sv-bottom-nav {
            display: none;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 10000;
            grid-template-columns: repeat(5, 1fr);
            align-items: end;
            padding: 6px 8px calc(10px + env(safe-area-inset-bottom, 0px));
            background: #fff;
            border-top: 1px solid #ede8f8;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.06);
            transform: translateY(0);
            transition: transform 0.25s ease;
            will-change: transform;
        }

        .sv-bottom-nav.sv-nav-hidden {
            transform: translateY(110%);
        }

        .sv-bottom-nav.sv-nav-guest {
            grid-template-columns: repeat(3, 1fr);
        }

        .sv-nav-item {
            text-align: center;
            color: #9b94af;
            font-size: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 4px 0;
            text-decoration: none;
        }

        .sv-nav-item svg {
            margin: 0 auto 4px;
            display: block;
        }

        .sv-nav-item.active {
            color: var(--brand-purple);
        }

        .sv-nav-item:hover {
            color: var(--brand-purple);
        }

        .sv-nav-item-elevated {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sv-tab-fab {
            width: 60px;
            height: 60px;
            margin: -35px 0 4px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(135deg, #6c49ff, #4a27da);
            box-shadow: 0 14px 28px rgba(74, 39, 218, 0.28);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .sv-tab-fab:hover {
            transform: scale(1.12);
            box-shadow: 0 18px 36px rgba(74, 39, 218, 0.35);
        }

        .sv-tab-fab svg {
            margin: 0;
        }

        @media (max-width: 768px) {
            .sv-bottom-nav {
                display: grid;
            }

            .app-wrapper {
                padding-bottom: 76px;
            }

            .main-area {
                padding-bottom: 76px;
            }
        }

        @media (min-width: 769px) {
            .sv-bottom-nav {
                display: none !important;
            }
        }
    </style>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @stack('styles')
</head>

<body
    class="{{ (request()->is('dashboard') || request()->is('private/*') || request()->is('ads/create') || request()->is('ads/*/edit')) && auth()->check() ? 'has-sidebar' : 'no-sidebar' }}">

    {{-- ═════════ GLOBAL HEADER ═════════
         Shown on every page. A page that ships its own header (e.g. the search
         page with its search bar) can opt out with: @section('custom_header', '1') --}}
    @hasSection('custom_header')
    @else
        <header class="sv-head" id="svHead">
            <div class="sv-head-in">
                <div class="sv-head-row">
                    <a href="{{ route('home') }}" class="sv-logo" aria-label="Deep home">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M3 7l3 9h12l3-9-5 3-4-6-4 6-5-3zm3 11h12v2H6z" />
                        </svg>
                        DEEP
                    </a>

                    <nav class="sv-nav">
                        <a class="sv-link hide-sm" href="{{ route('search') }}">Browse ads</a>
                        @auth
                            <a class="sv-link" href="{{ url('/dashboard') }}">Dashboard</a>
                        @else
                            <a class="sv-link" href="{{ route('login') }}">Log in</a>
                        @endauth
                        <a class="sv-post" href="{{ route('ads.create') }}">Post your ad</a>
                    </nav>
                </div>
            </div>
        </header>
    @endif

    <div class="app-wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <aside class="global-sidebar" id="globalSidebar">
            <div class="sidebar-header-mobile">
                <a href="{{ route('home') }}"
                    style="color: var(--orange); text-decoration: none; font-size: 20px; font-weight: 900;">Deep
                    Escorts</a>
                <button class="global-sidebar-close" id="closeSidebar">&times;</button>
            </div>
            <div class="sidebar-content">
                @auth
                    <div style="padding: 0 16px 20px; border-bottom: 1.5px solid var(--border); margin-bottom: 20px;">
                        <div style="font-size: 14px; font-weight: 900; color: var(--text);">{{ auth()->user()->name }}
                        </div>
                        <div style="font-size: 11px; color: var(--muted); margin-top: 2px;">{{ auth()->user()->email }}
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
                    <a href="{{ route('ads.index') }}"
                        class="sidebar-link {{ request()->routeIs('ads.index') ? 'active' : '' }}">📋 My Ads</a>
                    <a href="{{ route('profile.billing') }}"
                        class="sidebar-link {{ request()->routeIs('profile.billing') ? 'active' : '' }}">🧾 Billing
                        History</a>
                    <a href="{{ route('ads.create') }}"
                        class="sidebar-link {{ request()->routeIs('ads.create') ? 'active' : '' }}">➕ Post New Ad</a>
                    <div style="height: 1.5px; background: var(--border); margin: 20px 0;"></div>
                @endauth

                <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">🏠
                    Home</a>
                <a href="{{ route('search') }}"
                    class="sidebar-link {{ request()->routeIs('search') ? 'active' : '' }}">🔍 Browse Ads</a>

                @guest
                    <div style="height: 1.5px; background: var(--border); margin: 20px 0;"></div>
                    <a href="{{ route('login') }}" class="sidebar-link">🔑 Login</a>
                    <a href="{{ route('register') }}" class="sidebar-link">📝 Register</a>
                @endguest

                @auth
                    <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px;">
                        @csrf
                        <button type="submit" class="sidebar-link"
                            style="width: 100%; background: none; border: none; cursor: pointer; color: var(--danger); text-align: left;">🚪
                            Logout</button>
                    </form>
                @endauth
            </div>
        </aside>

        <main class="main-area">
            @if (session('success'))
                <div
                    style="position:fixed;top:80px;left:50%;transform:translateX(-50%);z-index:9999;min-width:280px;max-width:90vw">
                    <div class="alert alert-success">{{ session('success') }}</div>
                </div>
                <script>
                    setTimeout(() => document.querySelector('.alert-success')?.remove(), 3500)
                </script>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- ===== BOTTOM NAVIGATION (Mobile) ===== --}}
    <nav class="sv-bottom-nav {{ auth()->check() ? '' : 'sv-nav-guest' }}" id="svBottomNav" aria-label="Bottom mobile navigation">
        <a class="sv-nav-item {{ request()->routeIs('home') ? 'active sv-nav-item-elevated' : '' }}"
            href="{{ route('home') }}">
            @if (request()->routeIs('home'))
                <div class="sv-tab-fab" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M3 11.5 12 4l9 7.5V21h-6v-5H9v5H3z" />
                    </svg>
                </div>
            @else
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 11.5 12 4l9 7.5V21h-6v-5H9v5H3z" />
                </svg>
            @endif
            Home
        </a>
        <a class="sv-nav-item {{ request()->routeIs('search') ? 'active sv-nav-item-elevated' : '' }}"
            href="{{ route('search') }}">
            @if (request()->routeIs('search'))
                <div class="sv-tab-fab" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                </div>
            @else
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m21 21-4.35-4.35" />
                </svg>
            @endif
            Search
        </a>

        @auth
            <a class="sv-nav-item {{ request()->routeIs('ads.create') ? 'active sv-nav-item-elevated' : '' }}"
                href="{{ route('ads.create') }}">
                @if (request()->routeIs('ads.create'))
                    <div class="sv-tab-fab" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M22 2 11 13" />
                            <path d="M22 2 15 22l-4-9-9-4Z" />
                        </svg>
                    </div>
                @else
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <path d="M22 2 11 13" />
                        <path d="M22 2 15 22l-4-9-9-4Z" />
                    </svg>
                @endif
                Post Ad
            </a>
            <a class="sv-nav-item {{ request()->routeIs('ads.index') ? 'active sv-nav-item-elevated' : '' }}"
                href="{{ route('ads.index') }}">
                @if (request()->routeIs('ads.index'))
                    <div class="sv-tab-fab" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" aria-hidden="true">
                            <path d="M8 6h12M8 12h12M8 18h12" />
                            <path d="M4 6h.01M4 12h.01M4 18h.01" />
                        </svg>
                    </div>
                @else
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <path d="M8 6h12M8 12h12M8 18h12" />
                        <path d="M4 6h.01M4 12h.01M4 18h.01" />
                    </svg>
                @endif
                My Ads
            </a>
            <a class="sv-nav-item {{ request()->routeIs('dashboard') ? 'active sv-nav-item-elevated' : '' }}"
                href="{{ route('dashboard') }}">
                @if (request()->routeIs('dashboard'))
                    <div class="sv-tab-fab" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" aria-hidden="true">
                            <path d="M20 21a8 8 0 0 0-16 0" />
                            <circle cx="12" cy="8" r="4" />
                        </svg>
                    </div>
                @else
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <path d="M20 21a8 8 0 0 0-16 0" />
                        <circle cx="12" cy="8" r="4" />
                    </svg>
                @endif
                Profile
            </a>
        @else
            <a class="sv-nav-item {{ request()->routeIs('login') ? 'active sv-nav-item-elevated' : '' }}"
                href="{{ route('login') }}">
                @if (request()->routeIs('login'))
                    <div class="sv-tab-fab" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" aria-hidden="true">
                            <path d="M20 21a8 8 0 0 0-16 0" />
                            <circle cx="12" cy="8" r="4" />
                        </svg>
                    </div>
                @else
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <path d="M20 21a8 8 0 0 0-16 0" />
                        <circle cx="12" cy="8" r="4" />
                    </svg>
                @endif
                Login
            </a>
        @endauth
    </nav>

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
            const sidebar = document.getElementById('globalSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const searchOverlay = document.getElementById('searchOverlay');
            const closeSearch = document.getElementById('closeSearch');

            window.openSidebar = function(e) {
                if (e) e.preventDefault();
                sidebar.classList.add('active');
                overlay.classList.add('active');
            };

            window.openSearch = function(e) {
                if (e) e.preventDefault();
                searchOverlay.classList.add('active');
            };

            function closeSidebar() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }

            function closeSearchOverlay() {
                searchOverlay.classList.remove('active');
            }

            if (overlay) overlay.addEventListener('click', closeSidebar);
            if (closeSearch) closeSearch.addEventListener('click', closeSearchOverlay);

            const closeSidebarBtn = document.getElementById('closeSidebar');
            if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', closeSidebar);

            // Hide the bottom nav while the mobile keyboard is open
            const bottomNav = document.getElementById('svBottomNav');

            function isTextInput(el) {
                if (!el) return false;
                const tag = el.tagName;
                if (tag === 'TEXTAREA') return true;
                if (el.isContentEditable) return true;
                if (tag === 'INPUT') {
                    const type = (el.getAttribute('type') || 'text').toLowerCase();
                    return !['button', 'submit', 'checkbox', 'radio', 'range', 'file', 'color', 'reset'].includes(type);
                }
                return false;
            }

            if (bottomNav) {
                document.addEventListener('focusin', function(e) {
                    if (isTextInput(e.target)) {
                        bottomNav.classList.add('sv-nav-hidden');
                    }
                });

                document.addEventListener('focusout', function(e) {
                    if (isTextInput(e.target)) {
                        setTimeout(() => {
                            const active = document.activeElement;
                            if (!isTextInput(active)) {
                                bottomNav.classList.remove('sv-nav-hidden');
                            }
                        }, 50);
                    }
                });

                if (window.visualViewport) {
                    let baseHeight = window.visualViewport.height;
                    window.visualViewport.addEventListener('resize', function() {
                        const shrink = baseHeight - window.visualViewport.height;
                        if (shrink > 150) {
                            bottomNav.classList.add('sv-nav-hidden');
                        } else if (!isTextInput(document.activeElement)) {
                            bottomNav.classList.remove('sv-nav-hidden');
                            baseHeight = window.visualViewport.height;
                        }
                    });
                }
            }
        });
    </script>
    @stack('scripts')
</body>

</html>