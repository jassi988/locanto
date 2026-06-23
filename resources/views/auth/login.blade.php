@extends('layouts.app')

@section('title', 'Log In – Deep')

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
            --deep-border: #e7e4f5;
            --deep-bg: #f4f3fb;
        }

        * {
            box-sizing: border-box;
        }

        .auth-page {
            min-height: 100vh;
            background: var(--deep-bg);
            display: grid;
            place-items: center;
            padding: 28px 16px;
            font-family: 'Inter', 'Nunito', system-ui, sans-serif;
        }

        .auth-shell {
            width: min(1080px, 100%);
            min-height: 720px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(30, 22, 112, .18);
        }

        /* LEFT PURPLE PANEL (desktop) */
        .auth-visual {
            position: relative;
            background:
                radial-gradient(circle at 85% 18%, rgba(255, 255, 255, .10) 0 140px, transparent 141px),
                radial-gradient(circle at 10% 90%, rgba(255, 255, 255, .06) 0 120px, transparent 121px),
                linear-gradient(160deg, #2e22a8 0%, #1e1670 55%, #15105a 100%);
            color: #fff;
            padding: 38px 40px 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .auth-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #fff;
            text-decoration: none;
        }

        .auth-brand svg {
            width: 28px;
            height: 28px;
        }

        .auth-eyebrow {
            margin-top: 42px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #b9b0ff;
            text-transform: uppercase;
        }

        .auth-copy h1 {
            font-size: 40px;
            line-height: 1.1;
            font-weight: 800;
            margin: 14px 0 16px;
            color: #fff;
        }

        .auth-copy p {
            color: #d8d3ff;
            font-size: 15px;
            line-height: 1.6;
            max-width: 340px;
            margin: 0;
        }

        .auth-visual-bottom {
            margin-top: auto;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 28px;
            align-items: end;
            padding-bottom: 32px;
            padding-top: 24px;
        }

        .auth-portrait {
            width: 200px;
            max-width: 100%;
        }

        .auth-portrait img {
            width: 100%;
            height: auto;
            display: block;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, .35));
        }

        .auth-features {
            display: flex;
            flex-direction: column;
            gap: 18px;
            padding-bottom: 10px;
        }

        .feat {
            display: grid;
            grid-template-columns: 40px 1fr;
            gap: 12px;
            align-items: start;
        }

        .feat-ic {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .12);
            display: grid;
            place-items: center;
            color: #fff;
        }

        .feat-ic svg {
            width: 18px;
            height: 18px;
        }

        .feat h4 {
            margin: 0 0 2px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
        }

        .feat p {
            margin: 0;
            font-size: 12px;
            line-height: 1.45;
            color: #c9c3ff;
        }

        /* RIGHT FORM CARD (desktop) */
        .auth-card {
            padding: 56px 52px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        .auth-title {
            font-size: 32px;
            font-weight: 800;
            color: var(--deep-text);
            margin: 0 0 6px;
        }

        .auth-sub {
            font-size: 14px;
            color: var(--deep-muted);
            margin: 0 0 28px;
        }

        .mb-field {
            margin-bottom: 16px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--deep-text);
            margin-bottom: 8px;
            display: block;
        }

        .label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .inp-wrap {
            position: relative;
        }

        .inp-wrap .lead-ic {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9a93b8;
            pointer-events: none;
        }

        .inp-wrap .lead-ic svg {
            width: 18px;
            height: 18px;
        }

        .inp {
            width: 100%;
            height: 48px;
            padding: 0 14px 0 42px;
            border: 1px solid var(--deep-border);
            border-radius: 12px;
            background: #fff;
            font-size: 14px;
            color: var(--deep-text);
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            font-family: inherit;
        }

        .inp::placeholder {
            color: #a8a3c2;
        }

        .inp:focus {
            border-color: var(--deep-accent);
            box-shadow: 0 0 0 4px rgba(90, 61, 240, .12);
        }

        .inp.is-invalid {
            border-color: #e23b5a;
        }

        .pwd-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #9a93b8;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pwd-toggle:hover {
            color: var(--deep-accent);
        }

        .pwd-toggle svg {
            width: 18px;
            height: 18px;
        }

        .forgot-link {
            font-size: 13px;
            color: var(--deep-accent);
            font-weight: 700;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 4px 0 22px;
        }

        .remember-row input[type=checkbox] {
            accent-color: var(--deep-accent);
            width: 16px;
            height: 16px;
        }

        .remember-row label {
            font-size: 13px;
            color: var(--deep-muted);
            font-weight: 500;
            cursor: pointer;
        }

        .btn-primary {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--deep-accent) 0%, var(--deep-accent-2) 100%);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s, opacity .15s;
            box-shadow: 0 10px 24px rgba(90, 61, 240, .35);
            font-family: inherit;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(90, 61, 240, .42);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 22px 0 16px;
            color: var(--deep-muted);
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--deep-border);
        }

        .btn-social {
            width: 100%;
            height: 48px;
            border: 1px solid var(--deep-border);
            border-radius: 12px;
            background: #fff;
            color: var(--deep-text);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
            transition: border-color .15s, background .15s;
            text-decoration: none;
            font-family: inherit;
        }

        .btn-social:hover {
            border-color: #c8c1ee;
            background: #fafaff;
        }

        .btn-social svg {
            width: 18px;
            height: 18px;
        }

        .signup-row {
            text-align: center;
            font-size: 13px;
            color: var(--deep-muted);
            margin-top: 12px;
        }

        .signup-row a {
            color: var(--deep-accent);
            font-weight: 700;
            text-decoration: none;
        }

        .privacy-note {
            font-size: 12px;
            color: #9a95b5;
            text-align: center;
            margin-top: 16px;
            line-height: 1.5;
        }

        .privacy-note a {
            color: var(--deep-accent);
            text-decoration: none;
            font-weight: 600;
        }

        .alert-err {
            background: #fde8ec;
            color: #b1233d;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 14px;
            border: 1px solid #f5c2cc;
        }

        /* ===== MOBILE — match phone mockup exactly ===== */
        @media (max-width: 860px) {
            .auth-page {
                padding: 0;
                background: #15105a;
                /* page bg behind everything */
                display: block;
            }

            .auth-shell {
                grid-template-columns: 1fr;
                border-radius: 0;
                min-height: 100vh;
                box-shadow: none;
                background: transparent;
                display: flex;
                flex-direction: column;
            }

            /* Purple hero on top with soft circles */
            .auth-visual {
                padding: 34px 24px 70px;
                text-align: center;
                align-items: center;
                background:
                    radial-gradient(circle at 100% 0%, rgba(255, 255, 255, .10) 0 160px, transparent 161px),
                    radial-gradient(circle at 0% 100%, rgba(255, 255, 255, .07) 0 140px, transparent 141px),
                    linear-gradient(170deg, #2e22a8 0%, #1e1670 60%, #15105a 100%);
            }

            .auth-brand {
                justify-content: center;
                letter-spacing: 4px;
                font-size: 20px;
            }

            .auth-eyebrow {
                margin-top: 18px;
                font-size: 11px;
                letter-spacing: 3px;
                color: #b9b0ff;
            }

            .auth-copy {
                margin-top: 4px;
            }

            .auth-copy h1 {
                font-size: 28px;
                line-height: 1.2;
                margin: 8px 0 12px;
            }

            .auth-copy p {
                font-size: 13.5px;
                line-height: 1.55;
                max-width: 300px;
                margin: 0 auto;
                color: #d8d3ff;
            }

            .auth-visual-bottom {
                display: none;
            }

            /* White card overlapping the purple, rounded TOP corners only */
            .auth-card {
                margin-top: -40px;
                border-radius: 22px 22px 0 0;
                padding: 26px 22px 32px;
                background: #fff;
                flex: 1;
                box-shadow: 0 -12px 30px rgba(0, 0, 0, .08);
                z-index: 100;
            }

            .auth-title,
            .auth-sub {
                display: none;
            }

            /* headings already in purple hero */

            .field-label {
                font-size: 13px;
            }

            .inp {
                height: 46px;
            }

            .btn-primary {
                height: 48px;
                font-size: 15px;
            }

            .btn-social {
                height: 46px;
                font-size: 13.5px;
            }

            .divider {
                margin: 18px 0 14px;
                font-size: 12.5px;
            }

            .signup-row {
                margin-top: 14px;
            }

            .privacy-note {
                display: none;
            }

            /* not in mockup */
        }

        @media (max-width: 380px) {
            .auth-visual {
                padding: 28px 20px 60px;
            }

            .auth-copy h1 {
                font-size: 25px;
            }

            .auth-card {
                padding: 24px 18px 28px;
            }
        }
    </style>
@endpush
@section('content')
    <div class="auth-page">
        <div class="auth-shell">

            {{-- LEFT / TOP — purple panel --}}
            <aside class="auth-visual">
                <a href="{{ url('/') }}" class="auth-brand">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 7l3 9h12l3-9-5 3-4-6-4 6-5-3zm3 11h12v2H6z" />
                    </svg>
                    DEEP
                </a>

                <div>
                    <div class="auth-eyebrow">Welcome back to Deep</div>
                    <div class="auth-copy">
                        <h1>Sign in to your<br>account</h1>
                        <p>Manage your ads, track contacts, and continue with the Deep experience.</p>
                    </div>
                </div>

                <div class="auth-visual-bottom">
                    <div class="auth-portrait">
                        {{-- Replace with your model image --}}
                        <img src="{{ asset('images/auth-model.png') }}" alt="" onerror="this.style.display='none'">
                    </div>
                    <div class="auth-features">
                        <div class="feat">
                            <div class="feat-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z" />
                                </svg>
                            </div>
                            <div>
                                <h4>Secure &amp; Private</h4>
                                <p>Your data is 100% safe and encrypted</p>
                            </div>
                        </div>
                        <div class="feat">
                            <div class="feat-ic">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z" />
                                </svg>
                            </div>
                            <div>
                                <h4>Quick &amp; Easy</h4>
                                <p>Login in seconds and get back to managing your ads</p>
                            </div>
                        </div>
                        <div class="feat">
                            <div class="feat-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                                </svg>
                            </div>
                            <div>
                                <h4>24/7 Support</h4>
                                <p>Our support team is always here to help you</p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- RIGHT / BOTTOM — login form --}}
            <section class="auth-card">
                <h2 class="auth-title">Log in</h2>
                <p class="auth-sub">Sign in to continue to your account.</p>

                @if ($errors->any())
                    <div class="alert-err">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="mb-field">
                        <label for="email" class="field-label">Email</label>
                        <div class="inp-wrap">
                            <span class="lead-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                    <polyline points="22,6 12,13 2,6" />
                                </svg>
                            </span>
                            <input type="email" id="email" name="email"
                                class="inp @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                placeholder="email@example.com" required autofocus autocomplete="username">
                        </div>
                    </div>

                    <div class="mb-field">
                        <div class="label-row">
                            <label for="password" class="field-label">Password</label>
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                        </div>
                        <div class="inp-wrap">
                            <span class="lead-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <input type="password" id="password" name="password"
                                class="inp @error('password') is-invalid @enderror" placeholder="Your password" required
                                autocomplete="current-password">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('password', this)"
                                aria-label="Show password">
                                <svg class="eye-show" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="eye-hide" style="display:none" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="remember-row">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Keep me signed in</label>
                    </div>

                    <button type="submit" class="btn-primary">Log in</button>
                </form>

                <div class="divider">Or</div>

                <a href="{{ route('auth.google') ?? '#' }}" class="btn-social">
                    <svg viewBox="0 0 48 48">
                        <path fill="#FFC107"
                            d="M43.6 20.5H42V20H24v8h11.3C33.7 32.4 29.2 35.5 24 35.5c-6.4 0-11.5-5.1-11.5-11.5S17.6 12.5 24 12.5c2.9 0 5.6 1.1 7.6 2.9l5.7-5.7C33.6 6.2 29 4.5 24 4.5 13.2 4.5 4.5 13.2 4.5 24S13.2 43.5 24 43.5 43.5 34.8 43.5 24c0-1.2-.1-2.3-.3-3.5z" />
                        <path fill="#FF3D00"
                            d="M6.3 14.7l6.6 4.8C14.7 16 19 13 24 13c2.9 0 5.6 1.1 7.6 2.9l5.7-5.7C33.6 6.7 29 5 24 5 16.3 5 9.7 9.4 6.3 14.7z" />
                        <path fill="#4CAF50"
                            d="M24 43c5 0 9.5-1.6 13-4.5l-6-5.1c-1.9 1.3-4.3 2.1-7 2.1-5.2 0-9.6-3.3-11.2-7.9l-6.5 5C9.5 38.6 16.2 43 24 43z" />
                        <path fill="#1976D2"
                            d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.1-4.1 5.4l6 5.1c-.4.4 6.4-4.7 6.4-14.5 0-1.2-.1-2.3-.4-3.5z" />
                    </svg>
                    Continue with Google
                </a>

                <p class="signup-row">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
                <p class="privacy-note">By continuing, you agree to our <a href="#">Terms of Service</a> and <a
                        href="#">Privacy Policy</a>.</p>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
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
