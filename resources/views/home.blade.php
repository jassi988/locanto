@extends('layouts.app')
@section('title', 'Your Brand – Find What You Need In Your City')

@section('content')
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        :root {
            --purple: #2b0b63;
            --purple-deep: #6c4ef5;
            --amber: #ffd6a6;
            --dark: #0e0f1a;
            --muted: #7b7f9a;
            --cream: #faf8fb;
        }

        body {
            font-family: Montserrat, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
            color: var(--dark);
            background: #fff
        }

        /* ── NAV ── */
        nav.site-nav-wrap {
            position: absolute;
            inset: 0 0 auto;
            z-index: 120;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 48px;
        }

        .site-logo {
            color: #fff;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
            font-size: 1.2rem
        }

        .site-logo span {
            color: var(--purple-deep)
        }

        .site-nav-right {
            display: flex;
            gap: 18px;
            align-items: center
        }

        .site-nav-login {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: .95rem
        }

        .site-btn-cta {
            background: var(--purple-deep);
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: .95rem;
        }

        .site-mobile-nav {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            background: var(--purple);
            position: relative;
            z-index: 120;
        }

        /* ── HERO ── */
        .site-hero {
            position: relative;
            min-height: 580px;
            overflow: hidden;
            background: #1a0438;
            display: flex;
            align-items: center;
        }

        /* Right side photo — placed via pseudo so gradient can overlay independently */
        .site-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 1;
            background-image: url('/assets/images/hero-image-2.png');
            background-size: contain;
            background-position: right center;
            /* fade the left half to dark so text is readable */
            -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, .05) 38%, black 62%);
            mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, .05) 38%, black 62%);
        }

        /* dark purple wash over the whole thing */
        .site-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 2;
            background: linear-gradient(to right,
                    rgba(26, 4, 56, .97) 0%,
                    rgba(26, 4, 56, .93) 40%,
                    rgba(26, 4, 56, .55) 65%,
                    rgba(26, 4, 56, .15) 100%);
        }

        .site-hero-inner {
            position: relative;
            z-index: 3;
            padding: 130px 60px 80px;
            max-width: 680px;
            color: #fff;
        }

        .site-hero-inner h1 {
            font-size: clamp(32px, 4.5vw, 52px);
            line-height: 1.04;
            font-weight: 900;
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        .site-hero-inner h1 em {
            font-style: normal;
            color: var(--purple-deep)
        }

        .site-hero-inner p.lead {
            font-size: 17px;
            margin-bottom: 28px;
            opacity: .92;
            max-width: 500px;
            line-height: 1.55
        }

        /* search card */
        .site-search-card {
            background: rgba(15, 5, 38, .7);
            backdrop-filter: blur(6px);
            border-radius: 16px;
            padding: 18px 20px;
            max-width: 640px;
            border: 1px solid rgba(108, 78, 245, .3);
        }

        .site-search-card .card-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-weight: 700;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 12px;
            opacity: .9;
        }

        .site-search-card .card-label svg {
            color: var(--purple-deep)
        }

        .site-search-inputs {
            display: flex;
            gap: 10px;
            align-items: center
        }

        .site-search-inputs .input-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            border-radius: 10px;
            padding: 12px 16px;
        }

        .site-search-inputs .input-wrap svg {
            flex: none;
            color: var(--muted)
        }

        .site-search-inputs input {
            border: none;
            background: transparent;
            font-size: .93rem;
            color: #222;
            width: 100%;
            font-family: inherit;
            outline: none;
        }

        .site-search-inputs input::placeholder {
            color: var(--muted)
        }

        .site-search-btn {
            background: var(--purple-deep);
            color: #fff;
            border: none;
            padding: 14px 28px;
            border-radius: 10px;
            font-weight: 800;
            font-size: .95rem;
            cursor: pointer;
            white-space: nowrap;
            letter-spacing: .04em;
        }

        /* trust badges */
        .trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
            margin-top: 22px;
            color: #fff;
        }

        .trust-row .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .82rem;
            font-weight: 600;
            opacity: .9;
        }

        .trust-row .badge .ic {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, .35);
            display: flex;
            align-items: center;
            justify-content: center;
            flex: none;
            color: #fff;
        }

        /* wave at hero bottom */
        .site-hero-wave {
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            z-index: 4;
            line-height: 0;
        }

        .site-hero-wave svg {
            display: block;
            width: 100%;
            height: auto
        }

        /* ── FEATURED ── */
        .site-featured {
            padding: 56px 60px;
            background: var(--cream)
        }

        .section-head {
            text-align: center;
            margin-bottom: 30px
        }

        .section-head h2 {
            font-size: clamp(16px, 2vw, 22px);
            font-weight: 800;
            color: var(--dark)
        }

        .section-head .crown {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 6px
        }

        .section-head .crown::before,
        .section-head .crown::after {
            content: '';
            flex: 1;
            max-width: 80px;
            height: 1.5px;
            background: var(--purple-deep);
            opacity: .35;
        }

        .section-head .crown svg {
            color: var(--purple-deep)
        }

        .site-locations-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            max-width: 1100px;
            margin: 0 auto
        }

        .site-location-card {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            height: 160px;
            display: block;
            text-decoration: none;
        }

        .site-location-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            inset: 0;
            z-index: 1;
            transition: transform .4s ease;
        }

        .site-location-card:hover img {
            transform: scale(1.06)
        }

        .site-location-card .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, .12), rgba(0, 0, 0, .52));
            z-index: 2
        }

        .site-location-card .name {
            position: absolute;
            left: 14px;
            bottom: 14px;
            color: #fff;
            font-weight: 800;
            text-transform: uppercase;
            z-index: 3;
            font-size: .92rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .site-location-card .name svg {
            width: 13px;
            height: 13px;
            opacity: .8
        }

        .site-see-more {
            text-align: center;
            display: block;
            margin-top: 18px;
            color: var(--muted);
            text-decoration: underline;
            font-size: .9rem;
        }

        /* ── TAGS ── */
        .site-top-searches {
            padding: 42px 60px;
            background: #fff
        }

        .site-top-searches h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 800;
            font-size: clamp(16px, 2vw, 22px)
        }

        .site-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center
        }

        .site-tag {
            background: #f3e8ff;
            color: var(--purple-deep);
            padding: 10px 16px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
            font-size: .88rem;
        }

        /* ── CTA ── */
        .site-cta {
            padding: 0 60px 70px;
            background: #fff
        }

        .site-cta .inner {
            max-width: 1100px;
            margin: 0 auto;
            background: var(--purple);
            border-radius: 18px;
            overflow: hidden;
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            color: #fff;
        }

        .site-cta .img-side {
            min-height: 260px
        }

        .site-cta .img-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }

        .site-cta .text-side {
            padding: 44px;
            display: flex;
            flex-direction: column;
            justify-content: center
        }

        .site-cta h3 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 12px
        }

        .site-cta p {
            opacity: .9;
            margin-bottom: 24px;
            max-width: 440px;
            line-height: 1.6
        }

        .site-cta-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap
        }

        .site-cta-actions a {
            padding: 12px 22px;
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none
        }

        .site-cta-primary {
            background: var(--purple-deep);
            color: #fff
        }

        .site-cta-ghost {
            border: 1px solid rgba(255, 255, 255, .4);
            color: #fff
        }

        /* ── FOOTER ── */
        footer.site-footer {
            background: #130921;
            color: #bdbbd1;
            padding: 48px 60px
        }

        .site-footer-top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            gap: 28px;
            margin-bottom: 28px;
        }

        .site-footer-brand .site-logo-footer {
            color: #fff;
            font-weight: 800;
            margin-bottom: 8px;
            display: block
        }

        .site-footer-brand p {
            font-size: .9rem;
            line-height: 1.6;
            margin-top: 8px;
            max-width: 260px
        }

        .site-footer-col h4 {
            color: #fff;
            margin-bottom: 10px;
            font-size: .92rem
        }

        .site-footer-col ul {
            list-style: none
        }

        .site-footer-col li {
            margin-bottom: 8px
        }

        .site-footer-col a {
            color: #bdbbd1;
            text-decoration: none;
            font-size: .88rem
        }

        .site-footer-col a:hover {
            color: #fff
        }

        .site-footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, .08);
            padding-top: 18px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .site-social-icons {
            display: flex;
            gap: 14px
        }

        .site-social-icons a {
            color: #bdbbd1;
            text-decoration: none;
            font-size: .85rem
        }

        /* ── RESPONSIVE ── */
        @media(max-width:1000px) {
            nav.site-nav-wrap {
                display: none
            }

            .site-mobile-nav {
                display: flex
            }

            .site-hero-inner {
                padding: 100px 28px 80px;
                max-width: 100%
            }

            .site-hero::before {
                -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, .03) 20%, black 55%);
                mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, .03) 20%, black 55%);
            }

            .site-locations-grid {
                grid-template-columns: repeat(2, 1fr)
            }

            .site-featured,
            .site-top-searches,
            .site-cta {
                padding-left: 24px;
                padding-right: 24px
            }

            .site-cta .inner {
                grid-template-columns: 1fr
            }

            .site-cta .img-side {
                order: -1;
                min-height: 200px
            }

            .site-footer-top {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:640px) {
            .site-hero-inner h1 {
                font-size: 28px
            }

            .site-search-inputs {
                flex-direction: column
            }

            .site-search-btn {
                width: 100%
            }

            .site-locations-grid {
                grid-template-columns: 1fr
            }

            .site-footer-top {
                grid-template-columns: 1fr
            }

            .site-footer-bottom {
                flex-direction: column;
                align-items: flex-start
            }
        }
    </style>

    {{-- Desktop Nav --}}
    {{-- <nav class="site-nav-wrap" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="site-logo">YOUR<span>BRAND</span></a>
        <div class="site-nav-right">
            <a href="{{ route('login') }}" class="site-nav-login">LOG IN</a>
            <a href="{{ route('register') }}" class="site-btn-cta">GET STARTED</a>
        </div>
    </nav> --}}

    {{-- Mobile Nav --}}
    <div class="site-mobile-nav">
        <a href="{{ route('home') }}" class="site-logo">YOUR<span>BRAND</span></a>
        <div style="display:flex;gap:12px;align-items:center">
            <a href="{{ route('login') }}" style="color:#fff;text-decoration:none;font-weight:600;font-size:.9rem">LOG
                IN</a>
            <a href="{{ route('register') }}" class="site-btn-cta" style="padding:8px 14px;font-size:.85rem">GET STARTED</a>
        </div>
    </div>

    {{-- HERO --}}
    <section class="site-hero" role="banner">
        <div class="site-hero-inner">
            <h1>FIND WHAT YOU NEED<br><em>ACROSS MAJOR CITIES</em></h1>
            <p class="lead">A short, clear sentence describing what your platform offers and who it's for. Replace this
                with your own value proposition.</p>

            <div class="site-search-card">
                <div class="card-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 2l2.09 6.26L21 9.27l-5 4.87 1.18 6.88L12 17.77l-5.18 3.25L8 14.14 3 9.27l6.91-1.01L12 2z" />
                    </svg>
                    SEARCH
                </div>
                <form action="{{ route('search') }}" method="GET">
                    <div class="site-search-inputs">
                        <div class="input-wrap">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                            <input type="search" name="q" placeholder="Search by keyword..."
                                value="{{ request('q') }}" aria-label="Search query">
                        </div>
                        <div class="input-wrap">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <input type="text" name="state" placeholder="Enter city" list="stateOptions"
                                value="{{ request('state') }}" aria-label="City">
                            <datalist id="stateOptions">
                                @foreach ($states as $state)
                                    <option value="{{ $state->name }}">
                                @endforeach
                            </datalist>
                        </div>
                        <button type="submit" class="site-search-btn">SEARCH</button>
                    </div>
                </form>
            </div>

            <div class="trust-row">
                <span class="badge">
                    <span class="ic"><svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg></span>
                    Verified Listings
                </span>
                <span class="badge">
                    <span class="ic"><svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <rect x="4" y="11" width="16" height="9" rx="2" />
                            <path d="M8 11V7a4 4 0 018 0v4" />
                        </svg></span>
                    Secure &amp; Private
                </span>
                <span class="badge">
                    <span class="ic"><svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M9 12l2 2 4-4" />
                            <circle cx="12" cy="12" r="9" />
                        </svg></span>
                    Fast &amp; Easy
                </span>
                <span class="badge">
                    <span class="ic"><svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path
                                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
                        </svg></span>
                    24/7 Support
                </span>
            </div>
        </div>

        {{-- Wave bottom --}}
        <div class="site-hero-wave">
            <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,40 C360,80 1080,0 1440,40 L1440,60 L0,60 Z" fill="#ffffff" />
            </svg>
        </div>
    </section>

    {{-- FEATURED LOCATIONS --}}
    <section class="site-featured" aria-labelledby="featured-heading">
        <div class="section-head">
            <div class="crown">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm2.7 2a1 1 0 000 2h8.6a1 1 0 000-2H7.7z" />
                </svg>
            </div>
            <h2 id="featured-heading">TOP CITIES</h2>
        </div>
        <div class="site-locations-grid">
            @php
                $featuredStates = $states->take(8);
                $gradients = [
                    'linear-gradient(135deg,#6b2fb2,#9b5cff)',
                    'linear-gradient(135deg,#7b4eff,#c06aff)',
                    'linear-gradient(135deg,#3b1b6b,#7a4ef5)',
                    'linear-gradient(135deg,#6b2fb2,#c04b6b)',
                    'linear-gradient(135deg,#2d2b8a,#6b4ef5)',
                    'linear-gradient(135deg,#3d1f63,#5c3de8)',
                    'linear-gradient(135deg,#41245f,#7b3fe8)',
                    'linear-gradient(135deg,#4a2b8d,#7b5cff)',
                ];
            @endphp

            @foreach ($featuredStates as $i => $s)
                <a href="{{ route('search', ['state_id' => $s->id]) }}" class="site-location-card"
                    style="background:{{ $gradients[$i % count($gradients)] }}">
                    <div class="overlay"></div>
                    <div class="name">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                            <circle cx="12" cy="10" r="3" fill="white" opacity=".7" />
                        </svg>
                        {{ $s->name }}
                    </div>
                </a>
            @endforeach
        </div>
        <a class="site-see-more" href="{{ route('search') }}">View all cities</a>
    </section>

    {{-- POPULAR CATEGORIES --}}
    <section class="site-top-searches">
        <h2>POPULAR CATEGORIES</h2>
        <div class="site-tags">
            @foreach ($serviceCategories as $cat)
                @foreach ($cat->services->take(3) as $service)
                    <a href="{{ route('search', ['item_id' => $service->id]) }}"
                        class="site-tag">{{ $service->name }}</a>
                @endforeach
            @endforeach
        </div>
    </section>

    {{-- CTA BANNER --}}
    <section class="site-cta">
        <div class="inner">
            <div class="img-side">
                <img src="https://placehold.co/700x500/1b0632/ffffff?text=CTA+Image" alt="CTA artwork">
            </div>
            <div class="text-side">
                <h3>Ready to get started?</h3>
                <p>One or two sentences telling the visitor exactly what happens when they click. Customize this for your
                    own offer.</p>
                <div class="site-cta-actions">
                    <a href="{{ route('register') }}" class="site-cta-primary">GET STARTED</a>
                    <a href="#" class="site-cta-ghost">LEARN MORE →</a>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="site-footer">
        <div class="site-footer-top">
            <div class="site-footer-brand">
                <span class="site-logo-footer">YOURBRAND<span style="color:var(--amber)">|CO</span></span>
                <p>One short line about who you are and what you offer. Edit to match your business.</p>
            </div>
            <div class="site-footer-col">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Partners</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="site-footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Promote your listing</a></li>
                </ul>
            </div>
            <div class="site-footer-col">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Privacy</a></li>
                    <li><a href="#">Terms</a></li>
                </ul>
            </div>
            <div class="site-footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><a href="#">support@yourbrand.com</a></li>
                    <li><a href="#">+91 00000 00000</a></li>
                </ul>
            </div>
        </div>
        <div class="site-footer-bottom">
            <p>&copy; 2026 Your Brand - All rights reserved</p>
            <div class="site-social-icons">
                <a href="#">Twitter</a>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
            </div>
        </div>
    </footer>

    @push('scripts')
        <script>
            // Mobile nav toggle / extras here
        </script>
    @endpush

@endsection
