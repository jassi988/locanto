@extends('layouts.app')

@section('title', 'Verify OTP')

@push('styles')
<style>
    .auth-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        padding: 20px;
    }
    .auth-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        width: 100%;
        max-width: 420px;
        padding: 40px;
    }
    .auth-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .auth-header h1 {
        color: #f05a00;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .auth-header p {
        color: #666;
        font-size: 14px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        color: #333;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }
    .inp {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
        box-sizing: border-box;
    }
    .inp:focus {
        outline: none;
        border-color: #f05a00;
        box-shadow: 0 0 0 3px rgba(240,90,0,0.1);
    }
    .inp::placeholder {
        color: #999;
    }
    .btn-orange {
        width: 100%;
        padding: 14px;
        background: #f05a00;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }
    .btn-orange:hover {
        background: #d95400;
    }
    .btn-orange:disabled {
        background: #ccc;
        cursor: not-allowed;
    }
    .auth-footer {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
    }
    .auth-footer a {
        color: #f05a00;
        text-decoration: none;
        font-weight: 600;
    }
    .auth-footer a:hover {
        text-decoration: underline;
    }
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .text-danger {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }
    .password-requirements {
        font-size: 12px;
        color: #666;
        margin-top: 5px;
    }
    .resend-btn {
        background: none;
        border: none;
        color: #f05a00;
        font-weight: 600;
        cursor: pointer;
        padding: 0;
        font-size: 14px;
    }
    .resend-btn:hover {
        text-decoration: underline;
    }
    .resend-btn:disabled {
        color: #999;
        cursor: not-allowed;
        text-decoration: none;
    }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Deep Escorts 🐼</h1>
            <p>Enter OTP & set your new password</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <div id="js-alert" class="alert" style="display: none;"></div>

        <form method="POST" action="{{ route('password.verify') }}">
            @csrf
            <div class="form-group">
                <label for="otp">Enter 6-digit OTP</label>
                <input type="text" name="otp" id="otp" class="inp" placeholder="000000" maxlength="6" required style="text-align: center; letter-spacing: 8px; font-size: 20px;">
                @error('otp')
                    <span class="text-danger">{{ $message }}</span>
                @enderror

                <div style="display: flex; justify-content: space-between; margin-top: 8px; align-items: center;">
                    <small style="color: #666;">Check your email for the code</small>
                    <button type="button" id="resendOtpBtn" class="resend-btn">Resend OTP</button>
                </div>
            </div>

            <div class="form-group">
                <label for="password">New Password</label>
                <input type="password" name="password" id="password" class="inp" placeholder="Min 8 characters" required>
                <p class="password-requirements">Must be at least 8 characters</p>
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="inp" placeholder="Repeat password" required>
                @error('password_confirmation')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-orange">Reset Password</button>
        </form>

        <div class="auth-footer">
            <a href="{{ route('password.request') }}">← Request new OTP</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Only allow digits in OTP field
        const otpInput = document.getElementById('otp');
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }
        });

        // Resend OTP logic
        const resendBtn = document.getElementById('resendOtpBtn');
        const alertBox = document.getElementById('js-alert');
        let timerInterval;

        function startResendTimer(seconds) {
            resendBtn.disabled = true;

            timerInterval = setInterval(function() {
                resendBtn.innerText = 'Resend OTP in ' + seconds + 's';
                seconds--;

                if (seconds < 0) {
                    clearInterval(timerInterval);
                    resendBtn.disabled = false;
                    resendBtn.innerText = 'Resend OTP';
                }
            }, 1000);
        }

        function showAlert(message, isSuccess) {
            alertBox.innerText = message;
            alertBox.className = 'alert ' + (isSuccess ? 'alert-success' : 'alert-danger');
            alertBox.style.display = 'block';

            setTimeout(function() {
                alertBox.style.display = 'none';
            }, 5000);
        }

        // Initialize 60s timer since they just got an email
        startResendTimer(60);

        resendBtn.addEventListener('click', function() {
            resendBtn.disabled = true;
            resendBtn.innerText = 'Sending...';

            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            if (!csrfToken) {
                csrfToken = '{{ csrf_token() }}';
            }

            fetch("{{ route('password.resend') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    showAlert(data.message, true);
                    startResendTimer(60);
                } else {
                    showAlert(data.message, false);
                    if (data.seconds) {
                        startResendTimer(data.seconds);
                    } else {
                        resendBtn.disabled = false;
                        resendBtn.innerText = 'Resend OTP';
                    }
                }
            })
            .catch(function(error) {
                console.error('Error:', error);
                showAlert('Failed to resend OTP. Please try again.', false);
                resendBtn.disabled = false;
                resendBtn.innerText = 'Resend OTP';
            });
        });
    });
</script>
@endpush
@endsection