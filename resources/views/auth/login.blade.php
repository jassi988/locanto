@extends('layouts.app')

@section('title', 'Log In – Deep Escorts')

@push('styles')
<style>
    .auth-page { min-height: 100vh; background: linear-gradient(135deg, #f7f7ff 0%, #ece9ff 100%); display: grid; place-items: center; padding: 28px 16px; }
    .auth-shell { width: min(1040px, 100%); min-height: 680px; display: grid; grid-template-columns: 1fr 460px; background: #fff; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 80px rgba(39, 24, 126, .18); }
    .auth-visual { position: relative; background: radial-gradient(circle at 70% 28%, #7b66ff 0%, #5a3df0 36%, #27187E 100%); color: #fff; padding: 42px; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; }
    .auth-visual::before { content: ''; position: absolute; width: 360px; height: 360px; border-radius: 50%; background: rgba(255,255,255,.12); right: -110px; top: -70px; }
    .auth-visual::after { content: ''; position: absolute; width: 240px; height: 240px; border-radius: 44% 56% 50% 50%; background: rgba(143,131,247,.48); left: -70px; bottom: 54px; }
    .auth-brand { position: relative; z-index: 1; color: #fff; text-decoration: none; font-size: 32px; font-weight: 900; letter-spacing: .8px; }
    .auth-brand span { color: #bdb5ff; }
    .auth-copy { position: relative; z-index: 1; max-width: 420px; }
    .auth-copy h1 { font-size: 54px; line-height: .98; margin-bottom: 18px; font-weight: 900; }
    .auth-copy p { color: #ebe8ff; font-size: 18px; line-height: 1.6; font-weight: 700; }
    .auth-card { padding: 42px 38px; display: flex; flex-direction: column; justify-content: center; }
    .auth-title { font-size: 30px; font-weight: 900; color: #1b1550; margin-bottom: 6px; }
    .auth-sub { font-size: 14px; color: #6f6a8f; margin-bottom: 24px; line-height: 1.55; font-weight: 700; }
    .field-label { font-size: 13px; font-weight: 800; color: #352a78; margin-bottom: 7px; display: block; }
    .mb-field { margin-bottom: 16px; }
    .combo-field { position: relative; }
    .combo-field .inp { padding-right: 78px; }
    .combo-toggle { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: #ece9ff; border: none; border-radius: 9px; padding: 6px 11px; font-size: 11px; font-weight: 900; font-family: 'Nunito', sans-serif; color: #27187E; cursor: pointer; }
    .forgot-link { font-size: 12px; color: #5a3df0; font-weight: 800; text-decoration: none; }
    .remember-row { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; }
    .remember-row input[type=checkbox] { accent-color: #5a3df0; width: 16px; height: 16px; }
    .remember-row label { font-size: 12px; color: #6f6a8f; font-weight: 700; cursor: pointer; }
    .privacy-note { font-size: 11px; color: #8b86a8; text-align: center; margin-top: 12px; line-height: 1.6; }
    .privacy-note a, .footer-link a { color: #5a3df0; text-decoration: none; font-weight: 900; }
    .footer-link { font-size: 13px; color: #8b86a8; text-align: center; margin-top: 16px; font-weight: 700; }
    .pwd-wrapper { position: relative; }
    .pwd-wrapper .inp { padding-right: 42px; width: 100%; box-sizing: border-box; }
    .pwd-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #8b86a8; padding: 0; display: flex; align-items: center; justify-content: center; transition: color .2s; }
    .pwd-toggle:hover { color: #5a3df0; }
    .pwd-toggle svg { width: 18px; height: 18px; }
    @media (max-width: 860px) { .auth-page { display: block; padding: 0; background: #fff; } .auth-shell { min-height: 100vh; display: block; border-radius: 0; box-shadow: none; } .auth-visual { display: none; } .auth-card { min-height: 100vh; padding: 28px 20px 34px; justify-content: center; } .auth-title { font-size: 26px; } }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-shell">
        <aside class="auth-visual">
            <a href="{{ route('home') }}" class="auth-brand">Deep Escorts<span>IN</span></a>
            <div class="auth-copy">
                <h1>Welcome back</h1>
                <p>Manage your ads, track contacts, and continue with the Deep Escorts purple experience.</p>
            </div>
        </aside>

        <main class="auth-card">
            <div class="auth-title">Log in</div>
            <div class="auth-sub">Sign in to continue to your account.</div>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-bottom:16px;">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" novalidate>
                @csrf

                <div class="mb-field">
                    <label for="email" class="field-label">Email</label>
                    <input type="email" id="email" name="email" class="inp @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@example.com" required autofocus autocomplete="username">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-field" style="margin-bottom:8px">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
                        <label for="password" class="field-label" style="margin-bottom:0">Password</label>
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    </div>
                    <div class="pwd-wrapper">
                        <input type="password" id="password" name="password" class="inp @error('password') is-invalid @enderror" placeholder="Your password" required autocomplete="current-password">
                        <button type="button" class="pwd-toggle" onclick="togglePwd('password', this)" aria-label="Show password">
                            <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg class="eye-hide" style="display:none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>
                    @error('password')<div class="invalid-feedback" style="margin-top:5px">{{ $message }}</div>@enderror
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Keep me signed in</label>
                </div>

                <button type="submit" class="btn-orange">Log in</button>
            </form>

            <div class="divider"><div class="divider-line"></div><div class="divider-text">Or</div><div class="divider-line"></div></div>

            <a href="{{ route('auth.google') }}" class="social-btn" style="text-decoration:none;"><div class="g-icon"></div>Continue with Google</a>
            <button class="social-btn"><div class="fb-icon">f</div>Continue with Facebook</button>

            <div class="privacy-note">For more information, please see our <a href="#">Privacy policy.</a></div>
            <div class="footer-link">Don't have an account? <a href="{{ route('register') }}">Sign up</a></div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    const eyeShow = btn.querySelector('.eye-show');
    const eyeHide = btn.querySelector('.eye-hide');

    if (inp.type === 'password') {
        inp.type = 'text';
        eyeShow.style.display = 'none';
        eyeHide.style.display = 'block';
        btn.setAttribute('aria-label', 'Hide password');
    } else {
        inp.type = 'password';
        eyeShow.style.display = 'block';
        eyeHide.style.display = 'none';
        btn.setAttribute('aria-label', 'Show password');
    }
}
</script>
@endpush
