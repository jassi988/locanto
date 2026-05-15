@extends('layouts.app')

@section('title', 'Create Account – Deep Escorts')

@push('styles')
<style>
    .auth-page { min-height: 100vh; background: linear-gradient(135deg, #f7f7ff 0%, #ece9ff 100%); display: grid; place-items: center; padding: 28px 16px; }
    .auth-shell { width: min(1080px, 100%); min-height: 720px; display: grid; grid-template-columns: 1fr 480px; background: #fff; border-radius: 28px; overflow: hidden; box-shadow: 0 28px 80px rgba(39, 24, 126, .18); }
    .auth-visual { position: relative; background: radial-gradient(circle at 70% 28%, #7b66ff 0%, #5a3df0 36%, #27187E 100%); color: #fff; padding: 42px; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; }
    .auth-visual::before { content: ''; position: absolute; width: 360px; height: 360px; border-radius: 50%; background: rgba(255,255,255,.12); right: -110px; top: -70px; }
    .auth-visual::after { content: ''; position: absolute; width: 240px; height: 240px; border-radius: 44% 56% 50% 50%; background: rgba(143,131,247,.48); left: -70px; bottom: 54px; }
    .auth-brand { position: relative; z-index: 1; color: #fff; text-decoration: none; font-size: 32px; font-weight: 900; letter-spacing: .8px; }
    .auth-brand span { color: #bdb5ff; }
    .auth-copy { position: relative; z-index: 1; max-width: 430px; }
    .auth-copy h1 { font-size: 52px; line-height: .98; margin-bottom: 18px; font-weight: 900; }
    .auth-copy p { color: #ebe8ff; font-size: 18px; line-height: 1.6; font-weight: 700; }
    .auth-card { padding: 40px 38px; display: flex; flex-direction: column; justify-content: center; }
    .auth-title { font-size: 30px; font-weight: 900; color: #1b1550; margin-bottom: 6px; }
    .auth-sub { font-size: 14px; color: #6f6a8f; margin-bottom: 22px; line-height: 1.55; font-weight: 700; }
    .field-label { font-size: 13px; font-weight: 800; color: #352a78; margin-bottom: 7px; display: block; }
    .mb-field { margin-bottom: 14px; }
    .combo-field { position: relative; }
    .combo-field .inp { padding-right: 78px; }
    .combo-toggle { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: #ece9ff; border: none; border-radius: 9px; padding: 6px 11px; font-size: 11px; font-weight: 900; font-family: 'Nunito', sans-serif; color: #27187E; cursor: pointer; }
    .field-hint { font-size: 11px; color: #8b86a8; margin-top: 5px; }
    .privacy-note { font-size: 11px; color: #8b86a8; text-align: center; margin-top: 12px; line-height: 1.6; }
    .privacy-note a, .footer-link a { color: #5a3df0; text-decoration: none; font-weight: 900; }
    .footer-link { font-size: 13px; color: #8b86a8; text-align: center; margin-top: 16px; font-weight: 700; }
    .strength-bar { height: 3px; border-radius: 2px; margin-top: 6px; background: #e0e0e0; overflow: hidden; }
    .strength-fill { height: 100%; width: 0; border-radius: 2px; transition: width .3s, background .3s; }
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
                <h1>Create your account</h1>
                <p>Join Deep Escorts with the same purple theme and start posting, managing, and growing your ads faster.</p>
            </div>
        </aside>

        <main class="auth-card">
            <div class="auth-title">Create account</div>
            <div class="auth-sub">Join Deep Escorts and start using your account in seconds.</div>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-bottom:16px;">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" novalidate>
                @csrf

                <div class="mb-field">
                    <label for="name" class="field-label">Full name</label>
                    <input type="text" id="name" name="name" class="inp @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Jane Doe" required autofocus autocomplete="name">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-field">
                    <label for="email" class="field-label">Email</label>
                    <input type="email" id="email" name="email" class="inp @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@example.com" required autocomplete="email">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>


                <div class="mb-field">
                    <label for="password" class="field-label">Password</label>
                    <div class="pwd-wrapper">
                        <input type="password" id="password" name="password" class="inp @error('password') is-invalid @enderror" placeholder="Min. 8 characters" required autocomplete="new-password" oninput="checkStrength(this.value)">
                        <button type="button" class="pwd-toggle" onclick="togglePwd('password', this)" aria-label="Show password">
                            <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="eye-hide" style="display:none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-field" style="margin-bottom:20px">
                    <div class="mb-field" style="margin-bottom:20px">
                        <label for="password_confirmation" class="field-label">Confirm password</label>
                        <div class="pwd-wrapper">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="inp" placeholder="Repeat your password" required autocomplete="new-password">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('password_confirmation', this)" aria-label="Show password">
                                <svg class="eye-show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-hide" style="display:none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-orange">Create account</button>
            </form>

            <div class="divider"><div class="divider-line"></div><div class="divider-text">Or</div><div class="divider-line"></div></div>

            <a href="{{ route('auth.google') }}" class="social-btn" style="text-decoration:none;"><div class="g-icon"></div>Sign up with Google</a>
            <button class="social-btn"><div class="fb-icon">f</div>Sign up with Facebook</button>

            <div class="privacy-note">For more information, please see our <a href="#">Privacy policy.</a></div>
            <div class="footer-link">Already have an account? <a href="{{ route('login') }}">Log in</a></div>
        </main>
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
    var map = {0:'0%',1:'25%',2:'50%',3:'75%',4:'100%'};
    var col = {0:'#e0e0e0',1:'#e53935',2:'#fb8c00',3:'#fdd835',4:'#43a047'};
    fill.style.width = map[score];
    fill.style.background = col[score];
}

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
