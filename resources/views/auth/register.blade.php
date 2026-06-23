@extends('layouts.app')

@section('title', 'Create Account – Deep Escorts')

@push('styles')
    <style>
        :root {
            --deep-purple-1: #2b1f96;
            --deep-purple-2: #1e1670;
            --deep-purple-3: #15105a;
            --deep-accent: #5a3df0;
            --deep-accent-2: #6f55ff;
            --deep-text: #1b1550;
            --deep-muted: #6f6a8f;
            --deep-border: #e6e3f5;
            --deep-bg: #f7f7fb;
        }

        * {
            box-sizing: border-box;
        }

        .auth-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #f7f7ff 0%, #ece9ff 100%);
            display: grid;
            place-items: center;
            padding: 28px 16px;
            font-family: 'Nunito', system-ui, sans-serif;
        }

        .auth-shell {
            width: min(1080px, 100%);
            min-height: 720px;
            display: grid;
            grid-template-columns: 1fr 480px;
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 28px 80px rgba(39, 24, 126, .18);
        }

        /* ---------- LEFT PURPLE PANEL (desktop) ---------- */
        .auth-visual {
            position: relative;
            background: radial-gradient(circle at 70% 28%, #7b66ff 0%, #5a3df0 36%, #27187E 100%);
            color: #fff;
            padding: 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .auth-visual::before {
            content: '';
            position: absolute;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            right: -110px;
            top: -70px;
        }

        .auth-visual::after {
            content: '';
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 44% 56% 50% 50%;
            background: rgba(143, 131, 247, .48);
            left: -70px;
            bottom: 54px;
        }

        .auth-brand {
            position: relative;
            z-index: 1;
            color: #fff;
            text-decoration: none;
            font-size: 32px;
            font-weight: 900;
            letter-spacing: .8px;
        }

        .auth-brand span {
            color: #bdb5ff;
        }

        .auth-copy {
            position: relative;
            z-index: 1;
            max-width: 430px;
        }

        .auth-copy h1 {
            font-size: 52px;
            line-height: .98;
            margin-bottom: 18px;
            font-weight: 900;
        }

        .auth-copy p {
            color: #ebe8ff;
            font-size: 18px;
            line-height: 1.6;
            font-weight: 700;
        }

        /* ---------- RIGHT FORM CARD ---------- */
        .auth-card {
            padding: 40px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        .auth-title {
            font-size: 30px;
            font-weight: 900;
            color: var(--deep-text);
            margin-bottom: 6px;
        }

        .auth-sub {
            font-size: 14px;
            color: var(--deep-muted);
            margin-bottom: 22px;
            line-height: 1.55;
            font-weight: 700;
        }

        .field-label {
            font-size: 13px;
            font-weight: 800;
            color: #352a78;
            margin-bottom: 7px;
            display: block;
        }

        .mb-field {
            margin-bottom: 14px;
        }

        .inp {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid var(--deep-border);
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            color: var(--deep-text);
            background: #fff;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .inp:focus {
            border-color: var(--deep-accent);
            box-shadow: 0 0 0 3px rgba(90, 61, 240, .15);
        }

        .inp.is-invalid {
            border-color: #e53935;
        }

        .invalid-feedback {
            color: #e53935;
            font-size: 12px;
            margin-top: 4px;
            font-weight: 700;
        }

        .pwd-wrapper {
            position: relative;
        }

        .pwd-wrapper .inp {
            padding-right: 42px;
        }

        .pwd-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #8b86a8;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color .2s;
        }

        .pwd-toggle:hover {
            color: var(--deep-accent);
        }

        .pwd-toggle svg {
            width: 18px;
            height: 18px;
        }

        .strength-bar {
            height: 3px;
            border-radius: 2px;
            margin-top: 6px;
            background: #e0e0e0;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0;
            border-radius: 2px;
            transition: width .3s, background .3s;
        }

        .btn-primary-deep {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--deep-accent), var(--deep-accent-2));
            color: #fff;
            font-weight: 900;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(90, 61, 240, .28);
            transition: transform .12s, box-shadow .15s;
        }

        .btn-primary-deep:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(90, 61, 240, .34);
        }

        .or-divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 16px 0 12px;
            color: var(--deep-muted);
            font-size: 12px;
            font-weight: 800;
        }

        .or-divider::before,
        .or-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--deep-border);
        }

        .btn-social {
            width: 100%;
            height: 46px;
            border-radius: 12px;
            border: 1px solid var(--deep-border);
            background: #fff;
            color: var(--deep-text);
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            margin-bottom: 10px;
            transition: background .15s, border-color .15s;
        }

        .btn-social:hover {
            background: var(--deep-bg);
            border-color: #d6d2ee;
        }

        .btn-social svg {
            width: 18px;
            height: 18px;
        }

        .privacy-note {
            font-size: 11px;
            color: #8b86a8;
            text-align: center;
            margin-top: 12px;
            line-height: 1.6;
        }

        .privacy-note a,
        .footer-link a {
            color: var(--deep-accent);
            text-decoration: none;
            font-weight: 900;
        }

        .footer-link {
            font-size: 13px;
            color: #8b86a8;
            text-align: center;
            margin-top: 16px;
            font-weight: 700;
        }

        .alert-err {
            background: #fde8e8;
            color: #a01919;
            border: 1px solid #f5b5b5;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        /* ---------- MOBILE HERO (matches login page) ---------- */
        .mobile-hero {
            display: none;
        }

        @media (max-width: 860px) {
            .auth-page {
                display: block;
                padding: 0;
                background: #fff;
            }

            .auth-shell {
                min-height: 100vh;
                display: block;
                border-radius: 0;
                box-shadow: none;
                background: transparent;
            }

            .auth-visual {
                display: none;
            }

            .mobile-hero {
                display: block;
                position: relative;
                background: radial-gradient(circle at 78% 22%, #7b66ff 0%, #5a3df0 38%, #27187E 100%);
                color: #fff;
                padding: 26px 22px 70px;
                overflow: hidden;
            }

            .mobile-hero::before {
                content: '';
                position: absolute;
                width: 220px;
                height: 220px;
                border-radius: 50%;
                background: rgba(255, 255, 255, .12);
                right: -80px;
                top: -60px;
            }

            .mobile-hero::after {
                content: '';
                position: absolute;
                width: 160px;
                height: 160px;
                border-radius: 44% 56% 50% 50%;
                background: rgba(143, 131, 247, .42);
                left: -50px;
                bottom: -40px;
            }

            .mobile-hero .auth-brand {
                display: block;
                font-size: 22px;
                margin-bottom: 18px;
            }

            .mobile-hero .eyebrow {
                position: relative;
                z-index: 1;
                font-size: 11px;
                font-weight: 900;
                letter-spacing: 1.5px;
                color: #d8d1ff;
                text-transform: uppercase;
                margin-bottom: 8px;
            }

            .mobile-hero h1 {
                position: relative;
                z-index: 1;
                font-size: 28px;
                line-height: 1.1;
                font-weight: 900;
                margin: 0 0 10px;
            }

            .mobile-hero p {
                position: relative;
                z-index: 1;
                font-size: 13.5px;
                line-height: 1.55;
                color: #ebe8ff;
                font-weight: 700;
                margin: 0;
                max-width: 320px;
            }

            .auth-card {
                position: relative;
                margin-top: -40px;
                border-radius: 22px 22px 0 0;
                padding: 26px 22px 34px;
                background: #fff;
                box-shadow: 0 -8px 24px rgba(39, 24, 126, .08);
                justify-content: flex-start;
            }

            .auth-title,
            .auth-sub {
                display: none;
            }

            .privacy-note {
                display: none;
            }
        }

        @media (max-width: 380px) {
            .mobile-hero {
                padding: 22px 18px 60px;
            }

            .mobile-hero h1 {
                font-size: 25px;
            }

            .auth-card {
                padding: 24px 18px 30px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="auth-page">
        <div class="auth-shell">

            {{-- ===== Desktop purple panel ===== --}}
            <aside class="auth-visual">
                <a href="{{ url('/') }}" class="auth-brand">Deep Escorts<span>IN</span></a>
                <div class="auth-copy">
                    <h1>Create your account</h1>
                    <p>Join Deep Escorts with the same purple theme and start posting, managing, and growing your ads
                        faster.</p>
                </div>
            </aside>

            {{-- ===== Form side ===== --}}
            <section class="auth-card">

                {{-- Mobile-only purple hero --}}
                <div class="mobile-hero">
                    <a href="{{ url('/') }}" class="auth-brand">Deep Escorts<span>IN</span></a>
                    <div class="eyebrow">GET STARTED</div>
                    <h1>Create your account</h1>
                    <p>Join Deep Escorts and start posting, managing, and growing your ads in seconds.</p>
                </div>

                <h2 class="auth-title">Create account</h2>
                <p class="auth-sub">Join Deep Escorts and start using your account in seconds.</p>

                @if ($errors->any())
                    <div class="alert-err">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-field">
                        <label for="name" class="field-label">Full name</label>
                        <input id="name" name="name" type="text" class="inp @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Jane Doe" required autofocus autocomplete="name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-field">
                        <label for="email" class="field-label">Email</label>
                        <input id="email" name="email" type="email" class="inp @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="email@example.com" required autocomplete="email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-field">
                        <label for="password" class="field-label">Password</label>
                        <div class="pwd-wrapper">
                            <input id="password" name="password" type="password"
                                class="inp @error('password') is-invalid @enderror" placeholder="Min. 8 characters" required
                                autocomplete="new-password" oninput="checkStrength(this.value)">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('password', this)"
                                aria-label="Show password">
                                <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="eye-hide" style="display:none" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strength-fill"></div>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-field">
                        <label for="password_confirmation" class="field-label">Confirm password</label>
                        <div class="pwd-wrapper">
                            <input id="password_confirmation" name="password_confirmation" type="password" class="inp"
                                placeholder="Re-enter password" required autocomplete="new-password">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('password_confirmation', this)"
                                aria-label="Show password">
                                <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="eye-hide" style="display:none" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-deep">Create account</button>
                </form>

                <div class="or-divider">Or</div>

                <a href="{{-- route('login.google') ?? '#' --}}" class="btn-social">
                    <svg viewBox="0 0 24 24">
                        <path fill="#4285F4"
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.56c2.08-1.92 3.28-4.74 3.28-8.1z" />
                        <path fill="#34A853"
                            d="M12 23c2.97 0 5.46-.98 7.28-2.65l-3.56-2.77c-.99.66-2.25 1.06-3.72 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84A11 11 0 0 0 12 23z" />
                        <path fill="#FBBC05"
                            d="M5.84 14.11A6.6 6.6 0 0 1 5.5 12c0-.73.13-1.44.34-2.11V7.05H2.18A11 11 0 0 0 1 12c0 1.78.43 3.46 1.18 4.95l3.66-2.84z" />
                        <path fill="#EA4335"
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1A11 11 0 0 0 2.18 7.05l3.66 2.84C6.71 7.31 9.14 5.38 12 5.38z" />
                    </svg>
                    Sign up with Google
                </a>

                <p class="privacy-note">For more information, please see our <a href="{{ url('/privacy') }}">Privacy
                        policy</a>.</p>

                <p class="footer-link">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function checkStrength(val) {
            var fill = document.getElementById('strength-fill');
            var score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            var map = {
                0: '0%',
                1: '25%',
                2: '50%',
                3: '75%',
                4: '100%'
            };
            var col = {
                0: '#e0e0e0',
                1: '#e53935',
                2: '#fb8c00',
                3: '#fdd835',
                4: '#43a047'
            };
            fill.style.width = map[score];
            fill.style.background = col[score];
        }

        function togglePwd(id, btn) {
            const inp = document.getElementById(id);
            const show = btn.querySelector('.eye-show');
            const hide = btn.querySelector('.eye-hide');
            if (inp.type === 'password') {
                inp.type = 'text';
                show.style.display = 'none';
                hide.style.display = 'block';
                btn.setAttribute('aria-label', 'Hide password');
            } else {
                inp.type = 'password';
                show.style.display = 'block';
                hide.style.display = 'none';
                btn.setAttribute('aria-label', 'Show password');
            }
        }
    </script>
@endpush
