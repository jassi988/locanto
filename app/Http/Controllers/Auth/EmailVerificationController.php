<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailVerificationController extends Controller
{
    public function __construct(private readonly OtpService $otpService)
    {
    }

    // ── Show OTP verification page ──────────────────
    public function showOtpForm(Request $request)
    {
        $user = Auth::user();

        // Already verified — nothing to do here
        if ($user->isVerified()) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-email', ['user' => $user]);
    }

    // ── Verify submitted OTP ─────────────────────────
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = Auth::user();

        if ($user->isVerified()) {
            if ($request->ajax()) {
                return response()->json(['success' => true, 'redirect' => route('dashboard')]);
            }
            return redirect()->route('dashboard');
        }

        if (! $this->otpService->verify($user, $request->otp)) {
            $message = 'Invalid or expired OTP.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->withErrors(['otp' => $message]);
        }

        // Send welcome / notification email now that the account is verified
        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
            Log::error('Welcome mail failed: ' . $e->getMessage());
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'redirect' => route('dashboard')]);
        }

        return redirect()->route('dashboard')->with('success', 'Your email has been verified!');
    }

    // ── Resend OTP ────────────────────────────────────
    public function resend(Request $request)
    {
        $user = Auth::user();

        if ($user->isVerified()) {
            if ($request->ajax()) {
                return response()->json(['success' => true, 'redirect' => route('dashboard')]);
            }
            return redirect()->route('dashboard');
        }

        $this->otpService->generateAndSend($user);

        $message = 'A new OTP has been sent to your email.';

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('status', $message);
    }
}