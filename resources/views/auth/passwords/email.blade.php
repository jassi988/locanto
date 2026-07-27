@extends('layouts.app')

@section('title', 'Reset Password – Deep Escorts')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        .pr-wrap {
            --pr-bg: #eeeaff;
            --pr-purple: #6c47ff;
            --pr-purple-dark: #5535e8;
            --pr-purple-light: #ede8ff;
            --pr-purple-mid: #a78bfa;
            --pr-text: #1a1340;
            --pr-text-muted: #7b7b9d;
            --pr-white: #ffffff;
            --pr-card-bg: #1a1340;
            --pr-input-border: #d5d0f5;
            --pr-green: #22c55e;
            font-family: 'Inter', sans-serif;
            background: var(--pr-bg);
            min-height: calc(100vh - 68px);
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 0;
            border-radius: 16px;
            overflow: hidden;
        }

        .pr-wrap * {
            box-sizing: border-box;
        }

        .pr-wrap button {
            font-family: inherit;
        }

        @keyframes prFadeUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes prPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: .7;
            }

            50% {
                transform: scale(1.09);
                opacity: 1;
            }
        }

        @keyframes prFloatEnv {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-13px);
            }
        }

        @keyframes prPopIn {
            from {
                transform: scale(0);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes prFly1 {

            0%,
            100% {
                transform: translate(0, 0) rotate(-10deg);
            }

            50% {
                transform: translate(7px, -10px) rotate(6deg);
            }
        }

        @keyframes prFly2 {

            0%,
            100% {
                transform: translate(0, 0) rotate(8deg);
            }

            50% {
                transform: translate(-6px, 7px) rotate(-8deg);
            }
        }

        @keyframes prTwinkle {

            0%,
            100% {
                transform: scale(1);
                opacity: .5;
            }

            50% {
                transform: scale(1.7);
                opacity: 1;
            }
        }

        @keyframes prSpin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ── MAIN ── */
        .pr-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 16px 0;
        }

        .pr-hero {
            width: 100%;
            max-width: 900px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            animation: prFadeUp .7s .1s ease both;
        }

        /* ── ILLUSTRATION ── */
        .pr-illustration {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 340px;
        }

        .pr-illus-glow {
            position: absolute;
            width: 290px;
            height: 290px;
            background: radial-gradient(circle, rgba(108, 71, 255, .14) 0%, transparent 70%);
            border-radius: 50%;
            animation: prPulse 3s ease-in-out infinite;
        }

        .pr-envelope-wrap {
            position: relative;
            z-index: 2;
            animation: prFloatEnv 4s ease-in-out infinite;
        }

        .pr-envelope-svg {
            filter: drop-shadow(0 18px 40px rgba(108, 71, 255, .28));
        }

        .pr-check-badge {
            position: absolute;
            bottom: 24px;
            right: 24px;
            width: 42px;
            height: 42px;
            background: var(--pr-green);
            border-radius: 50%;
            border: 4px solid white;
            display: grid;
            place-items: center;
            box-shadow: 0 4px 14px rgba(34, 197, 94, .4);
            animation: prPopIn .5s .9s cubic-bezier(.34, 1.56, .64, 1) both;
        }

        .pr-plane {
            position: absolute;
            z-index: 2;
        }

        .pr-plane-1 {
            top: 22px;
            left: 30px;
            animation: prFly1 5s ease-in-out infinite;
        }

        .pr-plane-2 {
            top: 60px;
            right: 10px;
            animation: prFly2 5s 1.5s ease-in-out infinite;
        }

        .pr-plane-3 {
            bottom: 55px;
            left: 10px;
            animation: prFly1 5s 2.5s ease-in-out infinite;
        }

        .pr-sparkle {
            position: absolute;
            border-radius: 50%;
            background: var(--pr-purple-mid);
            animation: prTwinkle 2.5s ease-in-out infinite;
        }

        /* ── CARD ── */
        .pr-card {
            background: var(--pr-white);
            border-radius: 20px;
            padding: 38px 34px;
            box-shadow: 0 8px 40px rgba(108, 71, 255, .12);
        }

        .pr-card-icon {
            width: 50px;
            height: 50px;
            background: var(--pr-purple-light);
            border-radius: 14px;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
        }

        .pr-card h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--pr-text);
            margin-bottom: 8px;
            line-height: 1.2;
        }

        .pr-card .pr-sub {
            font-size: 13.5px;
            color: var(--pr-text-muted);
            line-height: 1.65;
            margin-bottom: 22px;
        }

        .pr-card label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--pr-text);
            margin-bottom: 6px;
        }

        .pr-input-wrap {
            position: relative;
            margin-bottom: 6px;
        }

        .pr-input-wrap .pr-input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .pr-input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1.5px solid var(--pr-input-border);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: var(--pr-text);
            background: white;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .pr-input::placeholder {
            color: #b5b2d1;
        }

        .pr-input:focus {
            border-color: var(--pr-purple);
            box-shadow: 0 0 0 3px rgba(108, 71, 255, .18);
        }

        .pr-input.pr-error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, .15);
        }

        .pr-input.pr-success {
            border-color: var(--pr-green);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, .15);
        }

        .pr-error-text {
            display: block;
            color: #ef4444;
            font-size: 12.5px;
            margin-bottom: 14px;
            min-height: 1px;
        }

        .pr-alert-success {
            background: #e4f7ec;
            color: #167a45;
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13.5px;
            text-align: center;
        }

        .pr-btn-send {
            width: 100%;
            padding: 13px;
            background: var(--pr-purple);
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            color: white;
            cursor: pointer;
            font-family: inherit;
            transition: background .2s, transform .15s, box-shadow .2s;
            margin: 8px 0 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .pr-btn-send:not(:disabled):hover {
            background: var(--pr-purple-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 71, 255, .4);
        }

        .pr-btn-send:active {
            transform: translateY(0) !important;
        }

        .pr-btn-send:disabled {
            opacity: .85;
            cursor: not-allowed;
        }

        .pr-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, .4);
            border-top-color: white;
            border-radius: 50%;
            animation: prSpin .7s linear infinite;
        }

        .pr-secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 12.5px;
            color: var(--pr-text-muted);
            margin-bottom: 22px;
        }

        .pr-divider {
            height: 1px;
            background: var(--pr-input-border);
            margin-bottom: 18px;
        }

        .pr-back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--pr-purple);
            text-decoration: none;
            transition: gap .2s;
        }

        .pr-back-link:hover {
            gap: 12px;
        }

        /* ── FEATURES ── */
        .pr-features {
            width: 100%;
            max-width: 900px;
            margin: 40px 0 0;
            background: var(--pr-card-bg);
            border-radius: 20px 20px 0 0;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            overflow: hidden;
        }

        .pr-feature {
            padding: 24px 20px;
            border-right: 1px solid rgba(255, 255, 255, .08);
            transition: background .2s, opacity .5s, transform .5s;
            opacity: 0;
            transform: translateY(20px);
        }

        .pr-feature.pr-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .pr-feature:last-child {
            border-right: none;
        }

        .pr-feature:hover {
            background: rgba(255, 255, 255, .05);
        }

        .pr-feature-icon {
            width: 36px;
            height: 36px;
            background: rgba(108, 71, 255, .28);
            border-radius: 10px;
            display: grid;
            place-items: center;
            margin-bottom: 10px;
        }

        .pr-feature h4 {
            font-size: 13px;
            font-weight: 700;
            color: white;
            margin-bottom: 4px;
        }

        .pr-feature p {
            font-size: 11.5px;
            color: rgba(255, 255, 255, .45);
            line-height: 1.55;
        }

        /* ── TOAST ── */
        .pr-toast {
            position: fixed;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: var(--pr-green);
            color: white;
            padding: 12px 26px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(34, 197, 94, .4);
            transition: transform .4s cubic-bezier(.34, 1.56, .64, 1), opacity .4s;
            opacity: 0;
            z-index: 999;
            white-space: nowrap;
            pointer-events: none;
        }

        .pr-toast.pr-error-toast {
            background: #ef4444;
            box-shadow: 0 8px 24px rgba(239, 68, 68, .4);
        }

        .pr-toast.pr-show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 660px) {
            .pr-illustration {
                display: none;
            }

            .pr-hero {
                grid-template-columns: 1fr;
            }

            .pr-features {
                grid-template-columns: repeat(2, 1fr);
            }

            .pr-feature:nth-child(2) {
                border-right: none;
            }

            .pr-feature:nth-child(3) {
                border-right: 1px solid rgba(255, 255, 255, .08);
            }
        }

        @media (max-width: 380px) {
            .pr-features {
                grid-template-columns: 1fr;
            }

            .pr-feature {
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, .08);
            }
        }

        @media (max-width: 500px) {
            .pr-card {
                padding: 30px 22px;
            }

            .pr-main {
                padding: 24px 12px 0;
            }
        }
    </style>
@endpush

@section('content')
    <div class="pr-wrap" id="prApp">
        <div class="pr-main">
            <section class="pr-hero">

                {{-- ===== ILLUSTRATION ===== --}}
                <div class="pr-illustration">
                    <div class="pr-illus-glow"></div>

                    <svg class="pr-plane pr-plane-1" width="26" height="26" viewBox="0 0 24 24" fill="none">
                        <path d="M2 12l19-9-7 19-3-8-9-2z" fill="#6c47ff" opacity="0.85" />
                    </svg>
                    <svg class="pr-plane pr-plane-2" width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M2 12l19-9-7 19-3-8-9-2z" fill="#a78bfa" opacity="0.8" />
                    </svg>
                    <svg class="pr-plane pr-plane-3" width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M2 12l19-9-7 19-3-8-9-2z" fill="#6c47ff" opacity="0.7" />
                    </svg>

                    <span class="pr-sparkle" style="top:18%; left:12%; width:6px; height:6px;"></span>
                    <span class="pr-sparkle" style="top:70%; left:8%; width:4px; height:4px; animation-delay:.6s;"></span>
                    <span class="pr-sparkle" style="top:30%; right:8%; width:5px; height:5px; animation-delay:1.2s;"></span>
                    <span class="pr-sparkle"
                        style="bottom:12%; right:18%; width:4px; height:4px; animation-delay:1.8s;"></span>

                    <div class="pr-envelope-wrap">
                        <svg class="pr-envelope-svg" width="220" height="170" viewBox="0 0 220 170" fill="none">
                            <rect x="15" y="25" width="190" height="130" rx="14" fill="#fff" stroke="#6c47ff"
                                stroke-width="3" />
                            <path d="M15 39l95 65 95-65" stroke="#6c47ff" stroke-width="3" stroke-linecap="round"
                                stroke-linejoin="round" fill="none" />
                            <circle cx="110" cy="90" r="26" fill="#ede8ff" />
                            <path d="M110 76v20M100 86h20" stroke="#6c47ff" stroke-width="3.5" stroke-linecap="round" />
                        </svg>
                        <div class="pr-check-badge">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="M5 13l4 4L19 7" stroke="#fff" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- ===== CARD ===== --}}
                <div class="pr-card">
                    <div class="pr-card-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M4 4h16v16H4V4z" stroke="#6c47ff" stroke-width="2" stroke-linejoin="round" />
                            <path d="M4 6l8 7 8-7" stroke="#6c47ff" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h1>Reset Your Password</h1>
                    <p class="pr-sub">Enter your email address and we'll send you a 6-digit OTP to reset your password.</p>

                    @if (session('status'))
                        <div class="pr-alert-success">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" id="prForm" novalidate>
                        @csrf
                        <label for="prEmail">Email Address</label>
                        <div class="pr-input-wrap">
                            <svg class="pr-input-icon" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M4 4h16v16H4V4z" stroke="#9b96c4" stroke-width="2" stroke-linejoin="round" />
                                <path d="M4 6l8 7 8-7" stroke="#9b96c4" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <input type="email" name="email" id="prEmail"
                                class="pr-input @error('email') pr-error @enderror" placeholder="you@example.com"
                                value="{{ old('email') }}" required autocomplete="email">
                        </div>
                        <span class="pr-error-text" id="prErrorText">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </span>

                        <button type="submit" class="pr-btn-send" id="prSendBtn">
                            <span id="prBtnLabel">Send OTP</span>
                        </button>
                    </form>

                    <div class="pr-secure-note">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z" stroke="#7b7b9d"
                                stroke-width="1.8" stroke-linejoin="round" />
                        </svg>
                        Your information is safe and secure
                    </div>

                    <div class="pr-divider"></div>

                    <a href="{{ route('login') }}" class="pr-back-link">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                            <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        Back to Login
                    </a>
                </div>
            </section>

            {{-- ===== FEATURES ===== --}}
            <section class="pr-features" id="prFeatures">
                <div class="pr-feature">
                    <div class="pr-feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z" stroke="#a78bfa"
                                stroke-width="1.8" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h4>Secure Process</h4>
                    <p>Your password reset is encrypted and fully secure.</p>
                </div>
                <div class="pr-feature">
                    <div class="pr-feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9" stroke="#a78bfa" stroke-width="1.8" />
                            <path d="M12 7v5l3 3" stroke="#a78bfa" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                    </div>
                    <h4>Instant OTP</h4>
                    <p>Receive your 6-digit code within seconds.</p>
                </div>
                <div class="pr-feature">
                    <div class="pr-feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M4 4h16v16H4V4z" stroke="#a78bfa" stroke-width="1.8" stroke-linejoin="round" />
                            <path d="M4 6l8 7 8-7" stroke="#a78bfa" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h4>Email Verified</h4>
                    <p>Only the registered account owner can reset access.</p>
                </div>
                <div class="pr-feature">
                    <div class="pr-feature-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z" stroke="#a78bfa"
                                stroke-width="1.8" stroke-linejoin="round" />
                            <path d="M9 12l2 2 4-4" stroke="#a78bfa" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h4>24/7 Support</h4>
                    <p>Need help? Our team is always here for you.</p>
                </div>
            </section>
        </div>
    </div>

    <div class="pr-toast" id="prToast"></div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('prForm');
                const emailInp = document.getElementById('prEmail');
                const errorText = document.getElementById('prErrorText');
                const sendBtn = document.getElementById('prSendBtn');
                const btnLabel = document.getElementById('prBtnLabel');
                const toast = document.getElementById('prToast');

                function showToast(message, isError) {
                    toast.textContent = message;
                    toast.classList.toggle('pr-error-toast', Boolean(isError));
                    toast.classList.add('pr-show');
                    setTimeout(() => toast.classList.remove('pr-show'), 3200);
                }

                function setError(message) {
                    emailInp.classList.remove('pr-success');
                    emailInp.classList.add('pr-error');
                    errorText.textContent = message || '';
                }

                function clearError() {
                    emailInp.classList.remove('pr-error');
                    errorText.textContent = '';
                }

                function isValidEmail(value) {
                    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
                }

                emailInp.addEventListener('input', clearError);

                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const email = emailInp.value.trim();
                    if (!isValidEmail(email)) {
                        setError('Please enter a valid email address.');
                        emailInp.focus();
                        return;
                    }
                    clearError();

                    sendBtn.disabled = true;
                    btnLabel.innerHTML = '<span class="pr-spinner"></span> Sending...';

                    fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                            },
                            body: JSON.stringify({
                                email: email
                            })
                        })
                        .then(async (r) => {
                            const data = await r.json().catch(() => ({}));
                            if (r.ok && data.success) {
                                emailInp.classList.remove('pr-error');
                                emailInp.classList.add('pr-success');
                                showToast(data.message || 'OTP sent! Check your inbox.', false);
                                setTimeout(function() {
                                    window.location.href = data.redirect ||
                                        "{{ route('password.otp.form') }}";
                                }, 1200);
                            } else {
                                setError(data.message ||
                                    'We couldn\'t find an account with that email.');
                                showToast(data.message || 'Something went wrong.', true);
                                sendBtn.disabled = false;
                                btnLabel.textContent = 'Send OTP';
                            }
                        })
                        .catch(function() {
                            showToast('Network error. Please try again.', true);
                            sendBtn.disabled = false;
                            btnLabel.textContent = 'Send OTP';
                        });
                });

                // Reveal feature cards on scroll into view
                const features = document.querySelectorAll('#prFeatures .pr-feature');
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry, i) => {
                            if (entry.isIntersecting) {
                                setTimeout(() => entry.target.classList.add('pr-visible'), i * 90);
                                observer.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.2
                    });
                    features.forEach((f) => observer.observe(f));
                } else {
                    features.forEach((f) => f.classList.add('pr-visible'));
                }
            });
        </script>
    @endpush
@endsection
