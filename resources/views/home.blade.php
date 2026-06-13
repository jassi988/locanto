@extends('layouts.app')
@section('title', 'Deep Escorts – Find Services in Your City')

@section('content')
<style>
    /* CSS from index.html applied here */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --purple: #3d1fbd;
      --purple-light: #5b3de8;
      --purple-btn: #6c4ef5;
      --purple-tag: #d5ccf9;
      --purple-tag-text: #3d1fbd;
      --dark: #111827;
      --dark2: #1a2233;
      --white: #ffffff;
      --gray-bg: #f3f4f6;
    }

    body {
      font-family: 'Montserrat', sans-serif;
      color: var(--dark);
      overflow-x: hidden;
      background: var(--white);
    }

    /* ===== NAVBAR ===== */
    nav.ww-home-nav-wrap {
      position: absolute;
      top: 0; left: 0; right: 0;
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 60px;
    }

    .ww-home-logo {
      font-size: 1.3rem;
      font-weight: 800;
      color: var(--white);
      letter-spacing: 1px;
      text-decoration: none;
    }
    .ww-home-logo span { color: #7c5cfc; }

    .ww-home-nav-right {
      display: flex;
      align-items: center;
      gap: 28px;
    }

    .ww-home-nav-login {
      color: var(--white);
      font-size: 0.9rem;
      font-weight: 600;
      text-decoration: none;
      letter-spacing: 0.5px;
    }

    .ww-home-btn-post {
      background: var(--purple-btn);
      color: var(--white);
      font-size: 0.85rem;
      font-weight: 700;
      padding: 10px 22px;
      border-radius: 6px;
      text-decoration: none;
      letter-spacing: 0.5px;
      transition: background 0.2s;
    }
    .ww-home-btn-post:hover { background: #5a3de0; }

    /* ===== HERO ===== */
    .ww-home-hero {
      background: var(--purple);
      min-height: 420px;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
      padding: 100px 60px 60px 60px;
    }

    .ww-home-hero-text {
      flex: 1;
      z-index: 2;
    }

    .ww-home-hero-text h1 {
      font-size: 3.6rem;
      font-weight: 900;
      color: var(--white);
      line-height: 1.08;
      text-transform: uppercase;
      letter-spacing: -1px;
      margin-bottom: 22px;
    }

    .ww-home-hero-text p {
      font-size: 1.25rem;
      font-weight: 600;
      color: var(--white);
      margin-bottom: 36px;
    }
    .ww-home-hero-text p span { color: #a78bfa; }

    .ww-home-hero-image {
      position: absolute;
      right: 0;
      bottom: 0;
      height: 100%;
      max-height: 420px;
      z-index: 1;
      pointer-events: none;
    }
    .ww-home-hero-image svg {
      height: 100%;
      display: block;
    }

    /* Search bar (visible on desktop by default) */
    .ww-home-search-bar {
      display: flex;
      align-items: center;
      background: var(--white);
      border-radius: 50px;
      overflow: hidden;
      max-width: 580px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.18);
      margin-top: 20px;
    }

    /* Main purple search trigger button (hidden on desktop) */
    .btn-search-trigger {
      display: none;
      background: #6c4ef5;
      color: var(--white);
      border: none;
      padding: 16px 60px;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 700;
      font-family: 'Montserrat', sans-serif;
      cursor: pointer;
      margin-top: 24px;
      transition: background 0.2s, transform 0.1s;
      box-shadow: 0 8px 20px rgba(108, 78, 245, 0.3);
    }
    .btn-search-trigger:hover { background: #5a3de0; transform: translateY(-2px); }
    .btn-search-trigger:active { transform: translateY(0); }

    .ww-home-search-bar input {
      flex: 1;
      border: none;
      outline: none;
      padding: 16px 24px;
      font-size: 0.95rem;
      font-family: 'Montserrat', sans-serif;
      color: #555;
      background: transparent;
    }

    .ww-home-search-divider {
      width: 1px;
      height: 28px;
      background: #ddd;
    }

    .ww-home-search-bar button {
      background: var(--purple-btn);
      color: var(--white);
      border: none;
      cursor: pointer;
      padding: 16px 32px;
      font-size: 0.9rem;
      font-weight: 700;
      font-family: 'Montserrat', sans-serif;
      letter-spacing: 1px;
      border-radius: 50px;
      margin: 4px;
      transition: background 0.2s;
    }
    .ww-home-search-bar button:hover { background: #5a3de0; }

    /* ===== FEATURED LOCATIONS ===== */
    .ww-home-featured {
      padding: 60px 60px 40px;
      background: var(--white);
    }

    .ww-home-featured h2 {
      text-align: center;
      font-size: 1.7rem;
      font-weight: 800;
      margin-bottom: 40px;
      color: var(--dark);
    }

    .ww-home-locations-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      max-width: 1100px;
      margin: 0 auto;
    }

    .ww-home-location-card {
      position: relative;
      border-radius: 12px;
      overflow: hidden;
      cursor: pointer;
      height: 180px;
      text-decoration: none;
      display: block;
    }

    .ww-home-location-card .overlay {
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.3);
      transition: background 0.3s ease;
    }
    .ww-home-location-card:hover .overlay { background: rgba(0,0,0,0.5); }

    .ww-home-location-name {
      position: absolute;
      bottom: 16px;
      left: 18px;
      color: var(--white);
      font-size: 1.2rem;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 1px;
      text-shadow: 0 2px 8px rgba(0,0,0,0.5);
      z-index: 2;
    }

    .ww-home-see-more {
      display: block;
      text-align: center;
      margin: 30px auto 0;
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--dark);
      text-decoration: underline;
      cursor: pointer;
    }

    /* ===== TOP SEARCHES ===== */
    .ww-home-top-searches {
      background: var(--gray-bg);
      padding: 60px 60px;
    }

    .ww-home-top-searches h2 {
      text-align: center;
      font-size: 1.7rem;
      font-weight: 800;
      margin-bottom: 36px;
      color: var(--dark);
    }

    .ww-home-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: center;
      max-width: 1000px;
      margin: 0 auto;
    }

    .ww-home-tag {
      background: var(--purple-tag);
      color: var(--purple-tag-text);
      font-size: 0.85rem;
      font-weight: 600;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
      font-family: 'Montserrat', sans-serif;
      text-decoration: none;
    }
    .ww-home-tag:hover {
      background: var(--purple-btn);
      color: var(--white);
    }

    /* ===== FOOTER ===== */
    footer.ww-home-footer {
      background: var(--dark2);
      color: #aaa;
      padding: 50px 60px 24px;
    }

    .ww-home-footer-top {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
      gap: 40px;
      margin-bottom: 40px;
    }

    .ww-home-footer-brand .ww-home-logo-footer {
      font-size: 1.1rem;
      font-weight: 800;
      color: var(--white);
      letter-spacing: 1px;
      display: block;
      margin-bottom: 10px;
    }
    .ww-home-footer-brand .ww-home-logo-footer span { color: #7c5cfc; }

    .ww-home-footer-brand p {
      font-size: 0.82rem;
      color: #aaa;
      line-height: 1.6;
      margin-bottom: 14px;
    }

    .ww-home-rta-badge {
      background: var(--white);
      color: #000;
      font-size: 1rem;
      font-weight: 900;
      padding: 6px 12px;
      display: inline-block;
      margin-bottom: 12px;
      border-radius: 2px;
      letter-spacing: 2px;
    }
    .ww-home-rta-sub { font-size: 0.55rem; display: block; letter-spacing: 1px; font-weight: 700; }

    .ww-home-payment-icons {
      display: flex;
      gap: 10px;
      margin-top: 14px;
    }
    .ww-home-payment-icons .card {
      background: var(--white);
      border-radius: 6px;
      padding: 6px 14px;
      font-size: 0.8rem;
      font-weight: 800;
      color: #1a1a6e;
      letter-spacing: 0.5px;
    }
    .card.mc {
      background: var(--white);
      display: flex;
      align-items: center;
      gap: 2px;
    }
    .mc-circle {
      width: 20px; height: 20px;
      border-radius: 50%;
      display: inline-block;
    }
    .mc-red { background: #eb001b; }
    .mc-orange { background: #f79e1b; margin-left: -8px; }

    .ww-home-footer-col h4 {
      color: var(--white);
      font-size: 0.92rem;
      font-weight: 700;
      margin-bottom: 16px;
    }
    .ww-home-footer-col ul { list-style: none; }
    .ww-home-footer-col ul li { margin-bottom: 10px; }
    .ww-home-footer-col ul li a {
      color: #aaa;
      text-decoration: none;
      font-size: 0.85rem;
      transition: color 0.2s;
    }
    .ww-home-footer-col ul li a:hover { color: var(--white); }

    .ww-home-footer-bottom {
      border-top: 1px solid #2d3748;
      padding-top: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }

    .ww-home-footer-bottom p {
      font-size: 0.78rem;
      color: #6b7280;
      line-height: 1.6;
    }

    .ww-home-social-icons {
      display: flex;
      gap: 18px;
    }
    .ww-home-social-icons a {
      color: #aaa;
      font-size: 1rem;
      text-decoration: none;
      transition: color 0.2s;
    }
    .ww-home-social-icons a:hover { color: var(--white); }

    /* SVG social icons */
    .ww-home-social-icons svg { width: 18px; height: 18px; fill: currentColor; }

    /* ===== MOBILE NAV ===== */
    .ww-home-mobile-nav {
      display: none;
      position: absolute;
      top: 0; left: 0; right: 0;
      z-index: 100;
      padding: 16px 20px;
      align-items: center;
      justify-content: space-between;
    }

    .ww-home-hamburger { color: var(--white); cursor: pointer; }
    .ww-home-hamburger svg { width: 28px; height: 28px; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 900px) {
      nav.ww-home-nav-wrap { display: none; }
      .ww-home-mobile-nav { display: flex; }

      .ww-home-hero {
        padding: 90px 20px 40px;
        min-height: 520px;
        align-items: flex-end;
      }

      .ww-home-hero-text h1 { font-size: 2rem; }
      .ww-home-hero-text p { font-size: 1rem; }

      .ww-home-hero-image {
        height: 80%;
        max-height: 380px;
        right: -10px;
        bottom: 0;
        opacity: 0.6;
      }

      .ww-home-search-bar {
        max-width: 100%;
        display: none; /* Hidden on phone by default */
      }
      .ww-home-search-bar.active {
        display: flex; /* Show when button clicked on phone */
      }
      .btn-search-trigger {
        display: inline-block; /* Show only on phone */
      }
      .ww-home-search-bar input { padding: 12px 14px; font-size: 0.85rem; }
      .ww-home-search-bar button { padding: 12px 20px; }

      .ww-home-featured { padding: 40px 20px; }
      .ww-home-locations-grid { grid-template-columns: 1fr; gap: 12px; }
      .ww-home-location-card { height: 200px; }

      .ww-home-top-searches { padding: 40px 20px; }
      .ww-home-tags { gap: 8px; }

      footer.ww-home-footer { padding: 40px 20px 20px; }
      .ww-home-footer-top { grid-template-columns: 1fr 1fr; gap: 28px; }
      .ww-home-footer-brand { grid-column: 1 / -1; }
      .ww-home-footer-bottom { flex-direction: column; align-items: flex-start; }
    }

    @media (max-width: 480px) {
      .ww-home-hero-text h1 { font-size: 1.7rem; }
      .ww-home-footer-top { grid-template-columns: 1fr 1fr; }
    }

    @media (min-width: 901px) {
      .ww-home-search-bar {
        display: flex !important;
      }
      .btn-search-trigger {
        display: none !important;
      }
    }
</style>

<!-- Desktop Nav -->
<nav class="ww-home-nav-wrap">
    <a href="{{ route('home') }}" class="ww-home-logo">DEEPESCORTS<span>|IN</span></a>
    <div class="ww-home-nav-right">
        <a href="{{ route('login') }}" class="ww-home-nav-login">LOG IN</a>
        <a href="{{ route('ads.create') }}" class="ww-home-btn-post">POST YOUR AD</a>
    </div>
</nav>

<!-- Mobile Nav -->
<div class="ww-home-mobile-nav">
    <a href="{{ route('home') }}" class="ww-home-logo">DEEPESCORTS<span>|IN</span></a>
    <div style="display:flex;gap:18px;align-items:center;">
        <span style="color:#fff;cursor:pointer;" onclick="openSidebar(event)">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><line x1="17" y1="17" x2="22" y2="22"/></svg>
        </span>
        <span class="ww-home-hamburger" onclick="openSidebar(event)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </span>
    </div>
</div>

<!-- Hero -->
<section class="ww-home-hero">
    <div class="ww-home-hero-text">
        <h1>SIMPLE,<br>RELIABLE,<br>VERIFIED</h1>
        <p>Find <span>ESCORTS</span> in your city</p>

        <button class="btn-search-trigger" id="searchTrigger">Search</button>

        <form action="{{ route('search') }}" method="GET" class="ww-home-search-bar" id="searchForm">
            <input type="text" name="q" placeholder="Looking for?" value="{{ request('q') }}" />
            <div class="ww-home-search-divider"></div>
            <input type="text" name="state" placeholder="Where?" autocomplete="off" list="stateOptions" value="{{ request('state') }}" />
            <datalist id="stateOptions">
                @foreach($states as $state)
                    <option value="{{ $state->name }}">
                @endforeach
            </datalist>
            <button type="submit">SEARCH</button>
        </form>
    </div>
    <div class="ww-home-hero-image">
        <svg viewBox="0 0 300 420" xmlns="http://www.w3.org/2000/svg" height="100%" style="opacity:0.18;">
            <ellipse cx="150" cy="90" rx="55" ry="65" fill="white"/>
            <path d="M60,420 Q80,260 150,240 Q220,260 240,420Z" fill="white"/>
        </svg>
    </div>
</section>

@push('scripts')
<script>
    document.getElementById('searchTrigger').addEventListener('click', function() {
        this.style.display = 'none';
        document.getElementById('searchForm').classList.add('active');
    });
</script>
@endpush

<!-- Featured Locations -->
<section class="ww-home-featured">
    <h2>Featured locations</h2>
    <div class="ww-home-locations-grid">
        @php
            $featuredStates = $states->whereIn('name', ['Maharashtra', 'Delhi', 'Karnataka', 'Telangana', 'Gujarat', 'Tamil Nadu', 'West Bengal', 'Uttar Pradesh', 'Punjab'])->take(9);
            $gradients = [
                'linear-gradient(135deg,#1a1a2e,#2d2d4e)',
                'linear-gradient(135deg,#0f2027,#203a43,#2c5364)',
                'linear-gradient(135deg,#1a1a2e,#4a4e69)',
                'linear-gradient(135deg,#7b1113,#c0392b)',
                'linear-gradient(135deg,#1c2b3a,#3d5a73)',
                'linear-gradient(135deg,#1a1a2e,#3d3d5c)',
                'linear-gradient(135deg,#2d2d2d,#555)',
                'linear-gradient(135deg,#c9b99a,#e5d5bb)',
                'linear-gradient(135deg,#2a2a2a,#555)'
            ];
        @endphp

        @foreach($featuredStates as $index => $state)
            <a href="{{ route('search', ['state_id' => $state->id]) }}" class="ww-home-location-card" style="background: {{ $gradients[$index % count($gradients)] }};">
                <div class="overlay"></div>
                <span class="ww-home-location-name">{{ strtoupper($state->name) }}</span>
            </a>
        @endforeach
    </div>
    <a class="ww-home-see-more" href="{{ route('search') }}">See more cities</a>
</section>

<!-- Top Searches -->
<section class="ww-home-top-searches">
    <h2>Top Searches in India</h2>
    <div class="ww-home-tags">
        @foreach($serviceCategories as $category)
            @foreach($category->services->take(3) as $service)
                <a href="{{ route('search', ['service_id' => $service->id]) }}" class="ww-home-tag">{{ $service->name }} in India</a>
            @endforeach
        @endforeach
    </div>
</section>

<!-- Footer -->
<footer class="ww-home-footer">
    <div class="ww-home-footer-top">
        <div class="ww-home-footer-brand">
            <span class="ww-home-logo-footer">DEEPESCORTS<span>|IN</span></span>
            <p>The International Platform where escorts publish their own ads independently</p>
            <div class="ww-home-rta-badge">RTA<span class="ww-home-rta-sub">RESTRICTED TO ADULTS</span></div>
            <p style="margin-top:10px;font-size:0.8rem;">Ease of use, quality and reliability of content, thanks to AI and human review.<br>
                DeepEscorts is not an escort agency and doesn't manage or facilitate meetings between users</p>
            <div class="ww-home-payment-icons">
                <div class="card">VISA</div>
                <div class="card mc">
                    <span class="mc-circle mc-red"></span>
                    <span class="mc-circle mc-orange"></span>
                </div>
            </div>
        </div>

        <div class="ww-home-footer-col">
            <h4>Company</h4>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Partners</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>

        <div class="ww-home-footer-col">
            <h4>Help</h4>
            <ul>
                <li><a href="#">Quick Answers</a></li>
                <li><a href="#">Promote your ad</a></li>
            </ul>
        </div>

        <div class="ww-home-footer-col">
            <h4>Editorial</h4>
            <ul>
                <li><a href="#">DeepMEDIA</a></li>
                <li><a href="#">Our experts</a></li>
            </ul>
        </div>

        <div class="ww-home-footer-col">
            <h4>Legal</h4>
            <ul>
                <li><a href="#">Cookie</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">T&amp;C</a></li>
                <li><a href="#">Legal Framework</a></li>
            </ul>
        </div>
    </div>

    <div class="ww-home-footer-bottom">
        <p>
            © 2026 - Deep Escorts - International Classifieds Platform
        </p>
        <div class="ww-home-social-icons">
            <a href="#">
                <svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.74l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
            <a href="#">
                <svg viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
            </a>
            <a href="#">
                <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4" style="fill:none;stroke:#aaa;stroke-width:1.5"/><circle cx="17.5" cy="6.5" r="1.5" style="fill:#aaa"/></svg>
            </a>
        </div>
    </div>
</footer>
@endsection
