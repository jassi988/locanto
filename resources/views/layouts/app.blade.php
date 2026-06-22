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
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand-purple: #3d1fbd;
            --purple:       #3d1fbd;
            --purple-dark:  #2a168a;
            --purple-bg:    #ece9ff;
            --orange:       #3d1fbd;
            --orange-dark:  #2a168a;
            --orange-bg:    #ece9ff;
            --bg:           #F7F7FF;
            --white:        #ffffff;
            --text:         #1b1550;
            --muted:        #6f6a8f;
            --border:       #d8d5ea;
            --danger:       #cc355d;
            --radius:       14px;
        }

        html, body {
            height: 100%;
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        .main-header {
    height: 68px;
    background: var(--white);               /* White background */
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 32px;
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1.5px solid var(--border);
    box-shadow: 0 2px 12px rgba(61, 31, 189, 0.06);
}   
        .header-logo {
    font-size: 1.4rem;
    font-weight: 900;
    color: var(--brand-purple);
    text-decoration: none;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 10px;
}
        .header-logo span { color: rgba(255,255,255,0.7); }

        .header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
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
}
.btn-post:hover {
    background: var(--purple-dark);
}

        .header-btn:hover { background: rgba(255,255,255,0.15); }

        .mobile-hamburger { display: none; }

        /* ── Layout ── */
        .app-wrapper {
            display: flex;
            min-height: calc(100vh - 64px);
        }

        /* ── Sidebar ── */
        .global-sidebar {
            width: 260px;
            background: var(--white);
            border-right: 1.5px solid var(--border);
            flex-shrink: 0;
            position: sticky;
            top: 64px;
            height: calc(100vh - 64px);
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
            background: rgba(0,0,0,0.5);
            z-index: 9998;
        }
        .sidebar-content { padding: 20px; }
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
        .sidebar-link:hover { background: var(--orange-bg); color: var(--orange); }
        .sidebar-link.active { background: var(--orange); color: #fff; }

        /* ── Main Area ── */
        .main-area {
            flex: 1;
            min-width: 0;
            position: relative;
        }

        @media (max-width: 900px) {
            .mobile-hamburger { display: flex; }
            .desktop-logo { display: none; }
            .global-sidebar {
                display: block !important;
                position: fixed;
                top: 0; left: 0;
                height: 100vh;
                z-index: 9999;
                transform: translateX(-100%);
                box-shadow: 4px 0 24px rgba(0,0,0,0.15);
            }
            .global-sidebar.active { transform: translateX(0); }
            .global-sidebar-overlay.active { display: block; }
            .sidebar-header-mobile { display: flex; }
            .no-sidebar .global-sidebar { display: block; } /* Still need it for hamburger menu */
        }

        /* ── Search Overlay ── */
        .search-overlay {
            position: fixed;
            top: -100%; left: 0;
            width: 100%; height: 100%;
            background: var(--white);
            z-index: 10001;
            transition: top 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            padding: 24px;
            display: flex;
            flex-direction: column;
        }
        .search-overlay.active { top: 0; }
        .search-field { position: relative; margin-bottom: 16px; }
        .search-field svg { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--muted); }
        .search-field .inp { padding-left: 48px; height: 56px; font-size: 16px; border-radius: 16px; }
        .search-tag { padding: 8px 16px; background: var(--orange-bg); color: var(--orange); border-radius: 50px; font-weight: 700; text-decoration: none; font-size: 13px; }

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
        .inp:focus { border-color: var(--orange); box-shadow: 0 0 0 3px rgba(240,90,0,.1); }

        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; margin-bottom: 16px; }
        .alert-success { background: #e6f9f0; color: #1a7a4a; border: 1px solid #b2dfce; }
        .alert-error   { background: #fdecea; color: #c62828; border: 1px solid #f5c6c6; }
    </style>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @stack('styles')
</head>
<body class="{{ (request()->is('dashboard') || request()->is('private/*') || request()->is('ads/create') || request()->is('ads/*/edit')) && auth()->check() ? 'has-sidebar' : 'no-sidebar' }}">

    <!-- Replace your existing <header> with this -->
<header class="main-header">
    <a href="{{ route('home') }}" class="header-logo">
        <svg width="26" height="22" viewBox="0 0 26 22" fill="var(--brand-purple)" xmlns="http://www.w3.org/2000/svg">
            <path d="M1 18L4 7L9 12L13 2L17 12L22 7L25 18H1Z"/>
            <rect x="1" y="19" width="24" height="3" rx="1.5"/>
        </svg>
        DEEP
    </a>

    <div class="header-actions">
        @auth
            <a href="{{ url('/dashboard') }}" class="btn-login">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                DASHBOARD
            </a>
        @else
            <a href="{{ route('login') }}" class="btn-login">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                LOGIN
            </a>
        @endauth
        <a href="{{ route('ads.create') }}" class="btn-post">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            POST YOUR ADS
        </a>
    </div>
</header>

    <div class="app-wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <aside class="global-sidebar" id="globalSidebar">
            <div class="sidebar-header-mobile">
                <a href="{{ route('home') }}" style="color: var(--orange); text-decoration: none; font-size: 20px; font-weight: 900;">Deep Escorts</a>
                <button class="global-sidebar-close" id="closeSidebar">&times;</button>
            </div>
            <div class="sidebar-content">
                @auth
                    <div style="padding: 0 16px 20px; border-bottom: 1.5px solid var(--border); margin-bottom: 20px;">
                        <div style="font-size: 14px; font-weight: 900; color: var(--text);">{{ auth()->user()->name }}</div>
                        <div style="font-size: 11px; color: var(--muted); margin-top: 2px;">{{ auth()->user()->email }}</div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
                    <a href="{{ route('ads.index') }}" class="sidebar-link {{ request()->routeIs('ads.index') ? 'active' : '' }}">📋 My Ads</a>
                    <a href="{{ route('profile.billing') }}" class="sidebar-link {{ request()->routeIs('profile.billing') ? 'active' : '' }}">🧾 Billing History</a>
                    <a href="{{ route('ads.create') }}" class="sidebar-link {{ request()->routeIs('ads.create') ? 'active' : '' }}">➕ Post New Ad</a>
                    <div style="height: 1.5px; background: var(--border); margin: 20px 0;"></div>
                @endauth

                <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">🏠 Home</a>
                <a href="{{ route('search') }}" class="sidebar-link {{ request()->routeIs('search') ? 'active' : '' }}">🔍 Browse Ads</a>

                @guest
                    <div style="height: 1.5px; background: var(--border); margin: 20px 0;"></div>
                    <a href="{{ route('login') }}" class="sidebar-link">🔑 Login</a>
                    <a href="{{ route('register') }}" class="sidebar-link">📝 Register</a>
                @endguest

                @auth
                    <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px;">
                        @csrf
                        <button type="submit" class="sidebar-link" style="width: 100%; background: none; border: none; cursor: pointer; color: var(--danger); text-align: left;">🚪 Logout</button>
                    </form>
                @endauth
            </div>
        </aside>

        <main class="main-area">
            @if(session('success'))
                <div style="position:fixed;top:80px;left:50%;transform:translateX(-50%);z-index:9999;min-width:280px;max-width:90vw">
                    <div class="alert alert-success">{{ session('success') }}</div>
                </div>
                <script>setTimeout(()=>document.querySelector('.alert-success')?.remove(), 3500)</script>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Search Overlay -->
    <div class="search-overlay" id="searchOverlay">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:30px;">
            <button class="header-btn" style="color: var(--text); padding: 0;" id="closeSearch">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <span style="font-weight: 900; font-size: 16px;">SEARCH</span>
            <div style="width: 32px;"></div>
        </div>
        <form action="{{ route('search') }}" method="GET">
            <div class="search-field">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="7"/><line x1="17" y1="17" x2="22" y2="22"/></svg>
                <input type="text" name="q" class="inp" placeholder="Looking for?" autocomplete="off" value="{{ request('q') }}">
            </div>
            <div class="search-field">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <input type="text" name="state" class="inp" placeholder="Where?" autocomplete="off" value="{{ request('state') }}">
            </div>
            <button type="submit" class="btn-orange" style="height: 56px; border-radius: 16px;">SEARCH</button>
        </form>

        <div style="margin-top: 30px;">
            <h4 style="font-size: 12px; color: var(--muted); text-transform: uppercase; margin-bottom: 12px; font-weight: 800;">Popular Cities</h4>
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
        });
    </script>
    @stack('scripts')
</body>
</html>
