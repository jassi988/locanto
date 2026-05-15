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
            --orange:      #27187E;
            --orange-dark: #1d1260;
            --orange-bg:   #ece9ff;
            --bg:          #F7F7FF;
            --white:       #ffffff;
            --text:        #1b1550;
            --muted:       #6f6a8f;
            --border:      #d8d5ea;
            --danger:      #cc355d;
            --radius:      14px;
        }

        html, body {
            height: 100%;
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        /* ── Input base ── */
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
            box-shadow: 0 0 0 3px rgba(39,24,126,.16);
        }
        .inp.is-invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(229,57,53,.1);
        }
        .inp::placeholder { color: #c0c0c0; }

        /* ── Orange button ── */
        .btn-orange {
            width: 100%;
            padding: 14px;
            background: var(--orange);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 800;
            font-family: 'Nunito', sans-serif;
            cursor: pointer;
            transition: background .2s, transform .1s;
            letter-spacing: .3px;
        }
        .btn-orange:hover  { background: var(--orange-dark); }
        .btn-orange:active { transform: scale(.98); }

        /* ── Divider ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }
        .divider-line { flex: 1; height: 1px; background: #ddd; }
        .divider-text { font-size: 12px; color: #bbb; font-weight: 700; white-space: nowrap; }

        /* ── Social button ── */
        .social-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Nunito', sans-serif;
            color: var(--text);
            cursor: pointer;
            margin-bottom: 10px;
            transition: background .2s, border-color .2s;
            text-decoration: none;
        }
        .social-btn:hover { background: #fafafa; border-color: #ccc; }

        /* Google icon */
        .g-icon {
            width: 20px; height: 20px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'%3E%3Cpath fill='%23EA4335' d='M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z'/%3E%3Cpath fill='%234285F4' d='M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z'/%3E%3Cpath fill='%23FBBC05' d='M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z'/%3E%3Cpath fill='%2334A853' d='M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z'/%3E%3C/svg%3E") center/contain no-repeat;
        }

        /* Facebook icon */
        .fb-icon {
            width: 20px; height: 20px;
            background: #1877f2;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 13px;
            font-weight: 900;
        }

        /* ── Validation error ── */
        .invalid-feedback {
            display: block;
            font-size: 11px;
            color: var(--danger);
            margin-top: 5px;
            font-weight: 700;
        }

        /* ── Alert flash ── */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .alert-success { background: #e6f9f0; color: #1a7a4a; border: 1px solid #b2dfce; }
        .alert-error   { background: #fdecea; color: #c62828; border: 1px solid #f5c6c6; }

        /* ── Global Sidebar ── */
        .global-sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .global-sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .global-sidebar {
            position: fixed;
            top: 0;
            left: -300px;
            width: 300px;
            height: 100%;
            background: var(--white);
            z-index: 9999;
            box-shadow: 2px 0 12px rgba(0,0,0,0.1);
            transition: left 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .global-sidebar.active {
            left: 0;
        }
        .global-sidebar-header {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .global-sidebar-close {
            background: none;
            border: none;
            font-size: 24px;
            color: var(--text);
            cursor: pointer;
            line-height: 1;
        }
        .global-sidebar-content {
            padding: 20px;
            flex: 1;
            overflow-y: auto;
        }
        .sidebar-link {
            display: block;
            padding: 12px 0;
            color: var(--text);
            text-decoration: none;
            font-weight: 700;
            border-bottom: 1px solid var(--border);
        }
    </style>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @stack('styles')
</head>
<body>

    @if(session('success'))
        <div style="position:fixed;top:16px;left:50%;transform:translateX(-50%);z-index:9999;min-width:280px;max-width:90vw">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
        <script>setTimeout(()=>document.querySelector('.alert-success')?.remove(), 3500)</script>
    @endif

    <!-- Global Sidebar -->
    <div class="global-sidebar-overlay" id="sidebarOverlay"></div>
    <div class="global-sidebar" id="globalSidebar">
        <div class="global-sidebar-header">
            <a href="{{ route('home') }}" style="color: var(--orange); text-decoration: none; font-size: 20px; font-weight: 900; letter-spacing: 0.5px;">Deep Escorts<span style="color: #8f83f7;">IN</span></a>
            <button class="global-sidebar-close" id="closeSidebar">&times;</button>
        </div>
        <div class="global-sidebar-content">
            <div style="margin-bottom: 30px;">
                <a href="{{ route('login') }}" class="btn-orange" style="display: block; text-align: center; margin-bottom: 12px; text-decoration: none; background: #fff; color: var(--orange); border: 2px solid var(--orange);">LOG IN</a>
                <a href="{{ route('ads.create') }}" class="btn-orange" style="display: block; text-align: center; text-decoration: none;">POST YOUR AD</a>
            </div>
            <a href="{{ route('home') }}" class="sidebar-link">Home</a>
            @auth
                <a href="{{ url('/dashboard') }}" class="sidebar-link">Dashboard</a>
            @endauth
        </div>
    </div>

    @yield('content')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('globalSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const closeBtn = document.getElementById('closeSidebar');

            window.openSidebar = function(e) {
                if (e) e.preventDefault();
                sidebar.classList.add('active');
                overlay.classList.add('active');
            };

            function closeSidebar() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }

            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay) overlay.addEventListener('click', closeSidebar);
        });
    </script>
    @stack('scripts')
</body>
</html>