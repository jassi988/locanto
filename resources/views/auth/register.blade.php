@extends('layouts.app')

@section('title', 'Create Account – Deep')

@push('styles')
<style>
    /* ───────── one-screen layout: no page scroll (same as login) ───────── */
    .app-wrapper { min-height: 0 !important; padding-bottom: 0 !important; }
    .main-area { padding-bottom: 0 !important; }

    .lg-root {
        --hd: 76px;
        --p: #5a3df0; --p2: #6f55ff; --navy: #27187e; --ink: #1c1650; --muted: #6a6590;
        --line: #e4e0f4; --field: #f5f4fc;
        font-family: 'Urbanist', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--ink);
    }
    .lg-root *, .lg-root *::before, .lg-root *::after { box-sizing: border-box; }
    .lg-root h1, .lg-root h2, .lg-root p, .lg-root h4 { margin: 0; }

    .lg-stage {
        min-height: calc(100dvh - var(--hd));
        display: grid; place-items: center;
        padding: 20px 24px;
        background: #f4f3fb;
    }
    .lg-shell {
        width: min(1100px, 100%);
        height: min(calc(100dvh - var(--hd) - 40px), 700px);
        min-height: 540px;
        display: grid; grid-template-columns: 1.05fr 1fr;
        background: #fff; border-radius: 28px; overflow: hidden;
        box-shadow: 0 24px 70px rgba(30, 22, 112, .16);
    }

    /* ───────── left: brand panel ───────── */
    .lg-visual {
        position: relative; overflow: hidden; color: #fff;
        padding: 44px 44px 40px;
        display: flex; flex-direction: column; justify-content: space-between;
        background: linear-gradient(155deg, #3a2bc4 0%, #251a8a 55%, #170f5c 100%);
    }
    .lg-visual::before, .lg-visual::after {
        content: ''; position: absolute; border-radius: 50%; pointer-events: none;
        border: 1px solid rgba(255, 255, 255, .10);
    }
    .lg-visual::before { width: 520px; height: 520px; right: -200px; top: -180px; box-shadow: 0 0 0 60px rgba(255,255,255,.03), 0 0 0 120px rgba(255,255,255,.02); }
    .lg-visual::after  { width: 300px; height: 300px; left: -120px; bottom: -110px; background: rgba(255,255,255,.04); }

    .lg-copy { position: relative; z-index: 1; }
    .lg-copy h1 { font-size: 46px; line-height: 1.05; font-weight: 800; letter-spacing: -.02em; }
    .lg-copy p { margin-top: 16px; max-width: 340px; font-size: 16px; line-height: 1.6; font-weight: 500; color: #d6d0ff; }

    .lg-portrait { position: absolute; z-index: 0; right: 0; bottom: 0; width: 46%; max-width: 260px; }
    .lg-portrait img { width: 100%; height: auto; display: block; filter: drop-shadow(0 20px 30px rgba(0, 0, 0, .35)); }

    .lg-feats { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 12px; max-width: 330px; }
    .lg-feat { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 16px; background: rgba(255, 255, 255, .09); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
    .lg-feat-ic { width: 38px; height: 38px; flex-shrink: 0; border-radius: 11px; background: rgba(255, 255, 255, .16); display: grid; place-items: center; }
    .lg-feat-ic svg { width: 18px; height: 18px; }
    .lg-feat h4 { font-size: 15px; font-weight: 700; }
    .lg-feat p { margin-top: 1px; font-size: 12.5px; line-height: 1.4; color: #cfc9ff; font-weight: 500; }

    /* ───────── right: form ───────── */
    .lg-card { padding: 32px 56px; display: flex; flex-direction: column; justify-content: center; min-height: 0; }
    .lg-title { font-size: 34px; font-weight: 800; letter-spacing: -.01em; color: var(--navy); }
    .lg-sub { margin: 6px 0 18px; font-size: 15px; font-weight: 500; color: var(--muted); }

    .lg-err { margin-bottom: 12px; padding: 10px 14px; border-radius: 12px; background: #fde8ec; border: 1px solid #f5c2cc; color: #b1233d; font-size: 13.5px; font-weight: 600; }

    .lg-field { margin-bottom: 12px; }
    .lg-label { display: block; margin-bottom: 6px; font-size: 13.5px; font-weight: 700; color: var(--navy); }
    .lg-inp-wrap { position: relative; }
    .lg-lead { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #9a93b8; display: flex; pointer-events: none; }
    .lg-lead svg { width: 18px; height: 18px; }
    .lg-inp {
        width: 100%; height: 48px; padding: 0 14px 0 44px;
        border: 1.5px solid transparent; border-radius: 14px; background: var(--field);
        font: inherit; font-size: 15px; font-weight: 500; color: var(--ink); outline: none;
        transition: border-color .15s, box-shadow .15s, background .15s;
    }
    .lg-inp.has-eye { padding-right: 48px; }
    .lg-inp::placeholder { color: #a8a3c2; }
    .lg-inp:focus { background: #fff; border-color: var(--p); box-shadow: 0 0 0 4px rgba(90, 61, 240, .12); }
    .lg-inp.is-invalid { border-color: #e23b5a; background: #fff; }
    .lg-eye { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; display: grid; place-items: center; border: 0; background: none; color: #9a93b8; border-radius: 10px; cursor: pointer; }
    .lg-eye:hover { color: var(--p); background: rgba(90, 61, 240, .08); }
    .lg-eye svg { width: 18px; height: 18px; }
    .lg-fb { margin-top: 4px; font-size: 12px; font-weight: 600; color: #e23b5a; }

    .lg-strength { height: 3px; margin-top: 7px; border-radius: 2px; background: #e6e3f2; overflow: hidden; }
    .lg-strength i { display: block; height: 100%; width: 0; border-radius: 2px; transition: width .25s, background .25s; }

    .lg-btn {
        width: 100%; height: 52px; margin-top: 6px; border: 0; border-radius: 14px; cursor: pointer;
        background: linear-gradient(135deg, var(--p), var(--p2)); color: #fff;
        font: inherit; font-size: 16px; font-weight: 800;
        box-shadow: 0 10px 24px rgba(90, 61, 240, .32);
        transition: transform .15s, box-shadow .15s;
    }
    .lg-btn:hover { transform: translateY(-1px); box-shadow: 0 14px 28px rgba(90, 61, 240, .4); }
    .lg-btn:focus-visible, .lg-social:focus-visible, .lg-inp:focus-visible { outline: 3px solid rgba(90, 61, 240, .4); outline-offset: 2px; }

    .lg-or { display: flex; align-items: center; gap: 14px; margin: 14px 0 12px; font-size: 13px; font-weight: 600; color: var(--muted); }
    .lg-or::before, .lg-or::after { content: ''; flex: 1; height: 1px; background: var(--line); }

    .lg-social {
        width: 100%; height: 48px; display: flex; align-items: center; justify-content: center; gap: 10px;
        border: 1.5px solid var(--line); border-radius: 14px; background: #fff; color: var(--ink);
        font: inherit; font-size: 15px; font-weight: 700; text-decoration: none; transition: border-color .15s, background .15s;
    }
    .lg-social:hover { border-color: #c8c1ee; background: #fafaff; }
    .lg-social svg { width: 20px; height: 20px; }

    .lg-signup { margin-top: 14px; text-align: center; font-size: 14px; font-weight: 500; color: var(--muted); }
    .lg-signup a { color: var(--p); font-weight: 800; text-decoration: none; }
    .lg-signup a:hover { text-decoration: underline; }
    .lg-terms { margin-top: 8px; text-align: center; font-size: 12px; line-height: 1.5; color: #9a95b5; }
    .lg-terms a { color: var(--p); font-weight: 600; text-decoration: none; }

    /* short laptop screens: tighten so it still fits */
    @media (min-width: 861px) and (max-height: 760px) {
        .lg-stage { padding: 14px 24px; }
        .lg-shell { height: calc(100dvh - var(--hd) - 28px); min-height: 500px; }
        .lg-card { padding: 22px 52px; }
        .lg-sub { margin-bottom: 12px; }
        .lg-field { margin-bottom: 9px; }
        .lg-inp { height: 44px; }
        .lg-btn { height: 48px; }
        .lg-social { height: 44px; }
        .lg-or { margin: 10px 0 10px; }
        .lg-signup { margin-top: 10px; }
        .lg-terms { display: none; }
        .lg-visual { padding: 34px 40px 30px; }
        .lg-copy h1 { font-size: 40px; }
        .lg-feat { padding: 9px 14px; }
    }

    /* ───────── mobile: short purple hero + white sheet (heading only) ───────── */
    @media (max-width: 860px) {
        .lg-root { --hd: 60px; }
        .lg-stage { display: block; padding: 0; background: linear-gradient(170deg, #3a2bc4 0%, #251a8a 60%, #170f5c 100%); }
        .lg-shell { display: flex; flex-direction: column; width: 100%; height: auto; min-height: calc(100dvh - var(--hd)); border-radius: 0; box-shadow: none; background: transparent; }
        .lg-visual { background: none; padding: 22px 24px 46px; text-align: center; }
        .lg-visual::before { width: 340px; height: 340px; right: -140px; top: -150px; box-shadow: 0 0 0 40px rgba(255,255,255,.03); }
        .lg-visual::after { width: 200px; height: 200px; left: -90px; bottom: -80px; }
        .lg-copy h1 { font-size: 28px; }
        .lg-copy p, .lg-feats, .lg-portrait { display: none; }

        .lg-card {
            flex: 1; margin-top: -26px; position: relative; z-index: 2;
            border-radius: 26px 26px 0 0; background: #fff;
            padding: 22px 20px calc(88px + env(safe-area-inset-bottom, 0px));
            box-shadow: 0 -12px 30px rgba(0, 0, 0, .08);
            justify-content: flex-start;
        }
        .lg-title, .lg-sub, .lg-terms, .lg-label { display: none; }
        .lg-field { margin-bottom: 10px; }
        .lg-inp { height: 48px; }
        .lg-btn { height: 50px; margin-top: 4px; }
        .lg-or { margin: 12px 0 10px; }
        .lg-social { height: 48px; }
        .lg-signup { margin-top: 12px; }
    }
    @media (max-width: 860px) and (max-height: 700px) {
        .lg-visual { padding: 16px 24px 42px; }
        .lg-copy h1 { font-size: 24px; }
        .lg-card { padding-top: 18px; }
        .lg-field { margin-bottom: 8px; }
        .lg-inp { height: 44px; }
    }
    @media (prefers-reduced-motion: reduce) { .lg-root * { transition: none !important; } }
</style>
@endpush

@section('content')

    <div class="lg-root">
        <div class="lg-stage">
            <div class="lg-shell">

                {{-- LEFT / TOP — brand panel --}}
                <aside class="lg-visual">
                    <div class="lg-copy">
                        <h1>Create your account</h1>
                        <p>Join and start posting, managing and growing your ads in seconds.</p>
                    </div>

                    <div class="lg-portrait">
                        <img src="{{ asset('images/auth-model.png') }}" alt="" onerror="this.parentNode.style.display='none'">
                    </div>

                    <div class="lg-feats">
                        <div class="lg-feat">
                            <div class="lg-feat-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z" /></svg>
                            </div>
                            <div><h4>Secure &amp; private</h4><p>Your data is encrypted</p></div>
                        </div>
                        <div class="lg-feat">
                            <div class="lg-feat-ic">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z" /></svg>
                            </div>
                            <div><h4>Quick &amp; easy</h4><p>Sign up in seconds</p></div>
                        </div>
                        <div class="lg-feat">
                            <div class="lg-feat-ic">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" /></svg>
                            </div>
                            <div><h4>24/7 support</h4><p>We're always here to help</p></div>
                        </div>
                    </div>
                </aside>

                {{-- RIGHT / BOTTOM — form --}}
                <section class="lg-card">
                    <h2 class="lg-title">Create account</h2>
                    <p class="lg-sub">Enter your details to get started.</p>

                    @if ($errors->any())
                        <div class="lg-err" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" novalidate>
                        @csrf

                        {{-- Full name --}}
                        <div class="lg-field">
                            <label for="name" class="lg-label">Full name</label>
                            <div class="lg-inp-wrap">
                                <span class="lg-lead">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" /></svg>
                                </span>
                                <input type="text" id="name" name="name" class="lg-inp @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Full name" required autofocus autocomplete="name">
                            </div>
                            @error('name') <div class="lg-fb">{{ $message }}</div> @enderror
                        </div>

                        {{-- Email --}}
                        <div class="lg-field">
                            <label for="email" class="lg-label">Email</label>
                            <div class="lg-inp-wrap">
                                <span class="lg-lead">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" /><polyline points="22,6 12,13 2,6" /></svg>
                                </span>
                                <input type="email" id="email" name="email" class="lg-inp @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@example.com" required autocomplete="email">
                            </div>
                            @error('email') <div class="lg-fb">{{ $message }}</div> @enderror
                        </div>

                        {{-- Password --}}
                        <div class="lg-field">
                            <label for="password" class="lg-label">Password</label>
                            <div class="lg-inp-wrap">
                                <span class="lg-lead">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /></svg>
                                </span>
                                <input type="password" id="password" name="password" class="lg-inp has-eye @error('password') is-invalid @enderror" placeholder="Password (min. 8 characters)" required autocomplete="new-password" oninput="checkStrength(this.value)">
                                <button type="button" class="lg-eye" onclick="togglePwd('password', this)" aria-label="Show password">
                                    <svg class="eye-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" /><circle cx="12" cy="12" r="3" /></svg>
                                    <svg class="eye-hide" style="display:none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" /><line x1="1" y1="1" x2="23" y2="23" /></svg>
                                </button>
                            </div>
                            <div class="lg-strength"><i id="strength-fill"></i></div>
                            @error('password') <div class="lg-fb">{{ $message }}</div> @enderror
                        </div>

                        {{-- Confirm password --}}
                        <div class="lg-field">
                            <label for="password_confirmation" class="lg-label">Confirm password</label>
                            <div class="lg-inp-wrap">
                                <span class="lg-lead">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /></svg>
                                </span>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="lg-inp has-eye" placeholder="Confirm password" required autocomplete="new-password">
                                <button type="button" class="lg-eye" onclick="togglePwd('password_confirmation', this)" aria-label="Show password">
                                    <svg class="eye-show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" /><circle cx="12" cy="12" r="3" /></svg>
                                    <svg class="eye-hide" style="display:none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" /><line x1="1" y1="1" x2="23" y2="23" /></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="lg-btn">Create account</button>
                    </form>

                    <div class="lg-or">or</div>

                    <a href="{{ route('auth.google') }}" class="lg-social">
                        <svg viewBox="0 0 48 48">
                            <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.4 29.2 35.5 24 35.5c-6.4 0-11.5-5.1-11.5-11.5S17.6 12.5 24 12.5c2.9 0 5.6 1.1 7.6 2.9l5.7-5.7C33.6 6.2 29 4.5 24 4.5 13.2 4.5 4.5 13.2 4.5 24S13.2 43.5 24 43.5 43.5 34.8 43.5 24c0-1.2-.1-2.3-.3-3.5z" />
                            <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 13 24 13c2.9 0 5.6 1.1 7.6 2.9l5.7-5.7C33.6 6.7 29 5 24 5 16.3 5 9.7 9.4 6.3 14.7z" />
                            <path fill="#4CAF50" d="M24 43c5 0 9.5-1.6 13-4.5l-6-5.1c-1.9 1.3-4.3 2.1-7 2.1-5.2 0-9.6-3.3-11.2-7.9l-6.5 5C9.5 38.6 16.2 43 24 43z" />
                            <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.1-4.1 5.4l6 5.1c-.4.4 6.4-4.7 6.4-14.5 0-1.2-.1-2.3-.4-3.5z" />
                        </svg>
                        Sign up with Google
                    </a>

                    <p class="lg-signup">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
                    <p class="lg-terms">By signing up, you agree to our <a href="#">Terms of Service</a> and <a href="{{ url('/privacy') }}">Privacy Policy</a>.</p>
                </section>
            </div>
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
        var widths = ['0%', '25%', '50%', '75%', '100%'];
        var colors = ['#e6e3f2', '#e53935', '#fb8c00', '#fdd835', '#43a047'];
        fill.style.width = widths[score];
        fill.style.background = colors[score];
    }

    function togglePwd(id, btn) {
        const inp = document.getElementById(id);
        const show = btn.querySelector('.eye-show');
        const hide = btn.querySelector('.eye-hide');
        const reveal = inp.type === 'password';
        inp.type = reveal ? 'text' : 'password';
        show.style.display = reveal ? 'none' : 'block';
        hide.style.display = reveal ? 'block' : 'none';
        btn.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
    }
</script>
@endpush