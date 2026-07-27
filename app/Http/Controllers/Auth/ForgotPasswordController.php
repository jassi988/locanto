<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    // Show "Enter your email" form
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    // Send OTP to email
    public function sendResetLinkEmail(Request $request)
    {
        $validator = validator($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'We couldn\'t find an account with that email address.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first('email'),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', $request->email)->first();

        $this->otpService->generateAndSend($user);

        // Store email in session to use on OTP verify page
        session(['reset_email' => $request->email]);

        if ($request->ajax()) {
            return response()->json([
                'success'  => true,
                'message'  => 'OTP sent! Check your inbox.',
                'redirect' => route('password.otp.form'),
            ]);
        }

        return redirect()->route('password.otp.form')
                         ->with('status', 'OTP sent to your email!');
    }

    // Show OTP input form
    public function showOtpForm()
    {
        return view('auth.otp');
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $user = User::where('email', session('reset_email'))->first();

        if (!$user) {
            $message = 'Session expired. Please try again.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->withErrors(['otp' => $message]);
        }

        if (!$this->otpService->verify($user, $request->otp)) {
            $message = 'Invalid or expired OTP.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->withErrors(['otp' => $message]);
        }

        // OTP verified — store token to allow password reset
        session(['reset_verified' => true]);

        if ($request->ajax()) {
            return response()->json([
                'success'  => true,
                'redirect' => route('password.reset.form'),
            ]);
        }

        return redirect()->route('password.reset.form');
    }

    // Show new password form
    public function showResetForm()
    {
        if (!session('reset_verified')) {
            return redirect()->route('password.request');
        }
        return view('auth.passwords.reset');
    }

    // Save new password
    public function reset(Request $request)
    {
        if (!session('reset_verified')) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', session('reset_email'))->first();

        $user->forceFill([
            'password' => Hash::make($request->password),
        ])->setRememberToken(Str::random(60));

        $user->save();

        // Clear session
        session()->forget(['reset_email', 'reset_verified']);

        return redirect()->route('login')
                         ->with('success', 'Password reset successfully!');
    }
}