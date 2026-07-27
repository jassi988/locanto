@extends('layouts.app')

@section('title', 'Verify OTP')

@push('styles')
    <style>
        .otpv-page {
            min-height: calc(100vh - 68px);
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg);
            padding: 32px 16px;
        }

        .otpv-card {
            position: relative;
            background: var(--white);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(61, 31, 189, 0.12);
            width: 100%;
            max-width: 400px;
            padding: 28px 28px 32px;
            overflow: hidden;
        }

        .otpv-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            color: var(--text);
            background: transparent;
            border: none;
            cursor: pointer;
            text-decoration: none;
            margin-bottom: 6px;
            transition: background 0.2s;
        }

        .otpv-back:hover {
            background: var(--purple-bg);
        }

        .otpv-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 26px;
        }

        .otpv-logo span {
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 1px;
            color: var(--brand-purple);
        }

        .otpv-title {
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 10px;
        }

        .otpv-subtitle {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .otpv-email {
            text-align: center;
            margin-top: 6px;
            margin-bottom: 22px;
            font-weight: 800;
            color: var(--brand-purple);
            font-size: 15px;
            word-break: break-all;
        }

        .otpv-email a {
            color: var(--brand-purple);
            margin-left: 6px;
            display: inline-flex;
            vertical-align: middle;
        }

        .otpv-illustration {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 4px auto 26px;
            width: 190px;
            height: 150px;
            position: relative;
        }

        .otpv-illustration .otpv-blob {
            position: absolute;
            inset: 0;
            background: var(--purple-bg);
            border-radius: 50%;
            transform: scale(0.9);
            z-index: 0;
        }

        .otpv-illustration svg {
            position: relative;
            z-index: 1;
        }

        .otpv-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 12px;
        }

        .otpv-boxes {
            display: flex;
            gap: 8px;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .otpv-box {
            width: 46px;
            height: 54px;
            border: 2px solid var(--border);
            border-radius: 10px;
            text-align: center;
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            -moz-appearance: textfield;
        }

        .otpv-box::-webkit-outer-spin-button,
        .otpv-box::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .otpv-box:focus {
            border-color: var(--brand-purple);
            box-shadow: 0 0 0 3px rgba(61, 31, 189, 0.12);
        }

        .otpv-box.filled {
            border-color: var(--brand-purple);
        }

        .otpv-resend-row {
            text-align: center;
            font-size: 13.5px;
            color: var(--muted);
            margin-bottom: 22px;
        }

        .otpv-resend-row b,
        .otpv-timer {
            color: var(--brand-purple);
            font-weight: 800;
        }

        .otpv-resend-btn {
            background: none;
            border: none;
            color: var(--brand-purple);
            font-weight: 800;
            cursor: pointer;
            padding: 0;
            font-size: 13.5px;
            text-decoration: underline;
        }

        .otpv-resend-btn:disabled {
            color: var(--muted);
            cursor: not-allowed;
            text-decoration: none;
        }

        .otpv-btn {
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
            cursor: pointer;
            border: none;
            text-transform: uppercase;
            transition: opacity 0.2s, background 0.2s;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .otpv-btn-primary {
            background: var(--brand-purple);
            color: #fff;
            margin-bottom: 12px;
        }

        .otpv-btn-primary:hover {
            background: var(--purple-dark);
        }

        .otpv-btn-primary:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .otpv-btn-outline {
            background: transparent;
            color: var(--brand-purple);
            border: 2px solid var(--brand-purple);
            margin-bottom: 20px;
        }

        .otpv-btn-outline:hover {
            background: var(--purple-bg);
        }

        .otpv-secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--muted);
            font-size: 12.5px;
            text-align: center;
        }

        .otpv-secure svg {
            flex-shrink: 0;
        }

        .otpv-alert {
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13.5px;
            text-align: center;
        }

        .otpv-alert-danger {
            background: #fce9ee;
            color: #9c2249;
        }

        .otpv-alert-success {
            background: #e4f7ec;
            color: #167a45;
        }

        /* ---------- Success screen ---------- */
        .otpv-success {
            display: none;
            text-align: center;
        }

        .otpv-success.active {
            display: block;
        }

        .otpv-card.success-active .otpv-form-state {
            display: none;
        }

        .otpv-confetti {
            position: absolute;
            border-radius: 2px;
        }

        .otpv-success-icon-wrap {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 10px auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .otpv-success-icon-wrap .otpv-blob {
            position: absolute;
            inset: 0;
            background: var(--purple-bg);
            border-radius: 50%;
        }

        .otpv-success-icon {
            position: relative;
            z-index: 1;
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand-purple), var(--purple-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 26px rgba(61, 31, 189, 0.35);
            animation: otpvPop 0.4s ease;
        }

        @keyframes otpvPop {
            0% {
                transform: scale(0.4);
                opacity: 0;
            }

            70% {
                transform: scale(1.08);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }

        .otpv-success-title {
            font-size: 21px;
            font-weight: 800;
            color: var(--text);
            line-height: 1.35;
            margin-bottom: 10px;
        }

        .otpv-success-title span {
            color: var(--brand-purple);
            display: block;
        }

        .otpv-success-sub {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 22px;
            padding: 0 10px;
        }

        .otpv-verified-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--purple-bg);
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 22px;
            text-align: left;
        }

        .otpv-verified-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .otpv-verified-info {
            flex: 1;
            min-width: 0;
        }

        .otpv-verified-info small {
            display: block;
            color: var(--muted);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 2px;
        }

        .otpv-verified-info strong {
            display: block;
            color: var(--text);
            font-size: 13.5px;
            font-weight: 800;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .otpv-verified-pill {
            background: #d5f3e2;
            color: #167a45;
            font-size: 11px;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 20px;
            letter-spacing: 0.4px;
            flex-shrink: 0;
        }
    </style>
@endpush

@section('content')
    <div class="otpv-page">
        <div class="otpv-card" id="otpvCard">

            {{-- ================= OTP ENTRY STATE ================= --}}
            <div class="otpv-form-state" id="otpvFormState">

                <a href="{{ route('password.request') }}" class="otpv-back" aria-label="Back">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </a>

                <div class="otpv-logo">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                        <path d="M3 19L9 8l4 6 2-3 6 8H3z" fill="#3d1fbd" />
                    </svg>
                    <span>DEEP</span>
                </div>

                <div class="otpv-title">Verify Your Email</div>
                <div class="otpv-subtitle">We have sent a 6-digit OTP to</div>
                <div class="otpv-email">
                    {{ session('reset_email') }}
                    <a href="{{ route('password.request') }}" aria-label="Change email">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                            <path d="M12 20h9" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4 12.5-12.5z" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

                @if (session('status'))
                    <div class="otpv-alert otpv-alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="otpv-alert otpv-alert-danger">{{ $errors->first() }}</div>
                @endif
                <div id="otpv-js-alert" class="otpv-alert" style="display:none;"></div>

                <div class="otpv-illustration">
                    <div class="otpv-blob"></div>
                    <svg width="120" height="110" viewBox="0 0 120 110" fill="none">
                        <rect x="10" y="18" width="80" height="58" rx="8" fill="#fff" stroke="#3d1fbd"
                            stroke-width="2.5" />
                        <path d="M10 24l40 28 40-28" stroke="#3d1fbd" stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <circle cx="93" cy="70" r="24" fill="#3d1fbd" />
                        <rect x="82" y="68" width="22" height="17" rx="3" fill="#fff" />
                        <path d="M86 68v-6a7 7 0 0114 0v6" stroke="#fff" stroke-width="3" stroke-linecap="round" />
                        <circle cx="93" cy="76" r="2.4" fill="#3d1fbd" />
                    </svg>
                </div>

                <form method="POST" action="{{ route('password.otp.verify') }}" id="otpvForm">
                    @csrf
                    <input type="hidden" name="otp" id="otpvHidden">

                    <div class="otpv-label">Enter 6-digit OTP</div>
                    <div class="otpv-boxes" id="otpvBoxes">
                        <input type="text" class="otpv-box" inputmode="numeric" maxlength="1"
                            autocomplete="one-time-code">
                        <input type="text" class="otpv-box" inputmode="numeric" maxlength="1">
                        <input type="text" class="otpv-box" inputmode="numeric" maxlength="1">
                        <input type="text" class="otpv-box" inputmode="numeric" maxlength="1">
                        <input type="text" class="otpv-box" inputmode="numeric" maxlength="1">
                        <input type="text" class="otpv-box" inputmode="numeric" maxlength="1">
                    </div>
                    @error('otp')
                        <span
                            style="color:#cc355d; font-size:13px; display:block; margin-top:-10px; margin-bottom:14px;">{{ $message }}</span>
                    @enderror

                    <div class="otpv-resend-row">
                        Didn't receive the code?
                        <span id="otpvResendWrap">
                            Resend OTP in <span class="otpv-timer" id="otpvTimer">00:45</span>
                        </span>
                        <button type="button" id="otpvResendBtn" class="otpv-resend-btn" style="display:none;">Resend
                            OTP</button>
                    </div>

                    <button type="submit" class="otpv-btn otpv-btn-primary" id="otpvSubmitBtn">Verify OTP</button>
                    <a href="{{ route('password.request') }}" class="otpv-btn otpv-btn-outline">Change Email</a>
                </form>

                <div class="otpv-secure">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z" stroke="currentColor"
                            stroke-width="1.8" stroke-linejoin="round" />
                        <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    Your verification code is 100% secure
                </div>
            </div>

            {{-- ================= SUCCESS STATE ================= --}}
            <div class="otpv-success" id="otpvSuccess">
                <svg class="otpv-confetti"
                    style="top:6px;left:20px;width:8px;height:8px;background:#22c55e;transform:rotate(20deg)"
                    viewBox="0 0 8 8"></svg>
                <svg class="otpv-confetti"
                    style="top:0;right:40px;width:10px;height:10px;background:#a78bfa;transform:rotate(45deg)"
                    viewBox="0 0 8 8"></svg>
                <svg class="otpv-confetti"
                    style="top:60px;right:10px;width:7px;height:7px;background:#f97316;transform:rotate(30deg)"
                    viewBox="0 0 8 8"></svg>
                <svg class="otpv-confetti"
                    style="top:90px;left:6px;width:7px;height:7px;background:#a78bfa;transform:rotate(10deg)"
                    viewBox="0 0 8 8"></svg>

                <div class="otpv-success-icon-wrap">
                    <div class="otpv-blob"></div>
                    <div class="otpv-success-icon">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none">
                            <path d="M5 13l4 4L19 7" stroke="#fff" stroke-width="3" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>

                <div class="otpv-success-title">Email Verified<span>Successfully!</span></div>
                <div class="otpv-success-sub">Your email address has been verified successfully.</div>

                <div class="otpv-verified-card">
                    <div class="otpv-verified-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M3 6l9 6 9-6" stroke="#3d1fbd" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="#3d1fbd"
                                stroke-width="2" />
                        </svg>
                    </div>
                    <div class="otpv-verified-info">
                        <small>Verified Email</small>
                        <strong id="otpvVerifiedEmail">{{ session('reset_email') }}</strong>
                    </div>
                    <span class="otpv-verified-pill">VERIFIED</span>
                </div>

                <a href="{{ route('password.reset.form') }}" class="otpv-btn otpv-btn-primary"
                    id="otpvContinueBtn">Continue</a>
                <a href="{{ route('login') }}" class="otpv-btn otpv-btn-outline">Back to Login</a>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const boxes = Array.from(document.querySelectorAll('.otpv-box'));
                const hidden = document.getElementById('otpvHidden');
                const form = document.getElementById('otpvForm');
                const submitBtn = document.getElementById('otpvSubmitBtn');
                const card = document.getElementById('otpvCard');
                const formState = document.getElementById('otpvFormState');
                const successState = document.getElementById('otpvSuccess');
                const alertBox = document.getElementById('otpv-js-alert');

                function syncHidden() {
                    hidden.value = boxes.map(b => b.value).join('');
                }

                boxes.forEach((box, i) => {
                    box.addEventListener('input', function() {
                        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1);
                        this.classList.toggle('filled', this.value !== '');
                        if (this.value && i < boxes.length - 1) boxes[i + 1].focus();
                        syncHidden();
                    });
                    box.addEventListener('keydown', function(e) {
                        if (e.key === 'Backspace' && !this.value && i > 0) {
                            boxes[i - 1].focus();
                        }
                    });
                    box.addEventListener('paste', function(e) {
                        e.preventDefault();
                        const digits = (e.clipboardData.getData('text') || '').replace(/[^0-9]/g, '')
                            .slice(0, boxes.length);
                        digits.split('').forEach((d, idx) => {
                            if (boxes[idx]) {
                                boxes[idx].value = d;
                                boxes[idx].classList.add('filled');
                            }
                        });
                        syncHidden();
                        const next = boxes[Math.min(digits.length, boxes.length - 1)];
                        if (next) next.focus();
                    });
                });
                if (boxes[0]) boxes[0].focus();

                function showAlert(msg, success) {
                    alertBox.textContent = msg;
                    alertBox.className = 'otpv-alert ' + (success ? 'otpv-alert-success' : 'otpv-alert-danger');
                    alertBox.style.display = 'block';
                    setTimeout(() => alertBox.style.display = 'none', 5000);
                }

                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    syncHidden();
                    if (hidden.value.length !== 6) {
                        showAlert('Please enter the full 6-digit OTP.', false);
                        return;
                    }

                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Verifying...';

                    fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                            },
                            body: JSON.stringify({
                                otp: hidden.value
                            })
                        })
                        .then(async r => {
                            const data = await r.json().catch(() => ({}));
                            if (r.ok && data.success) {
                                card.classList.add('success-active');
                                successState.classList.add('active');
                                setTimeout(function() {
                                    window.location.href = data.redirect ||
                                        "{{ route('password.reset.form') }}";
                                }, 1800);
                            } else {
                                showAlert(data.message || 'Invalid or expired OTP.', false);
                                boxes.forEach(b => {
                                    b.value = '';
                                    b.classList.remove('filled');
                                });
                                syncHidden();
                                if (boxes[0]) boxes[0].focus();
                                submitBtn.disabled = false;
                                submitBtn.textContent = 'Verify OTP';
                            }
                        })
                        .catch(() => {
                            showAlert('Something went wrong. Please try again.', false);
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Verify OTP';
                        });
                });

                // Resend timer
                const resendBtn = document.getElementById('otpvResendBtn');
                const resendWrap = document.getElementById('otpvResendWrap');
                const timerEl = document.getElementById('otpvTimer');
                let timerInterval;

                function startTimer(seconds) {
                    resendWrap.style.display = 'inline';
                    resendBtn.style.display = 'none';
                    clearInterval(timerInterval);
                    timerInterval = setInterval(function() {
                        const m = String(Math.floor(seconds / 60)).padStart(2, '0');
                        const s = String(seconds % 60).padStart(2, '0');
                        timerEl.textContent = m + ':' + s;
                        seconds--;
                        if (seconds < 0) {
                            clearInterval(timerInterval);
                            resendWrap.style.display = 'none';
                            resendBtn.style.display = 'inline';
                        }
                    }, 1000);
                }
                startTimer(45);

                resendBtn.addEventListener('click', function() {
                    resendBtn.disabled = true;
                    resendBtn.textContent = 'Sending...';

                    fetch("{{ route('password.email') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                            },
                            body: JSON.stringify({
                                email: '{{ session('reset_email') }}'
                            })
                        })
                        .then(r => r.json())
                        .then(data => {
                            showAlert(data.message || 'OTP resent!', data.success !== false);
                            resendBtn.disabled = false;
                            resendBtn.textContent = 'Resend OTP';
                            startTimer(45);
                        })
                        .catch(() => {
                            showAlert('Failed to resend OTP. Please try again.', false);
                            resendBtn.disabled = false;
                            resendBtn.textContent = 'Resend OTP';
                        });
                });
            });
        </script>
    @endpush
@endsection
