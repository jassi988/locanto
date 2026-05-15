<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\OtpVerification;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite; // ✅ Correct Facade import

class AuthController extends Controller
{
    protected OtpService $otpService;

    /**
     * Inject OtpService via constructor
     */
    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    // =========================================================
    // SHOW FORMS
    // =========================================================

    /**
     * Show the login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Show the registration form.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Show the OTP verification screen.
     * Guards against direct access without a session.
     */
    public function showVerifyOtp(): View|RedirectResponse
    {
        if (! session('otp_user_id')) {
            return redirect()->route('register');
        }

        $user = User::find(session('otp_user_id'));

        if (! $user) {
            return redirect()->route('register');
        }

        return view('auth.verify-otp', compact('user'));
    }

    // =========================================================
    // REGISTER
    // =========================================================

    /**
     * Handle registration.
     * Creates user, sends OTP, redirects to verify screen.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Create user — email_verified_at is null until OTP verified
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']), // ✅ Always hash, never store plain
            'key' => $validated['password'],
        ]);

        // Generate OTP and email it
        $this->otpService->generateAndSend($user);

        // Store user ID in session for OTP screen
        session(['otp_user_id' => $user->id]);

        return redirect()
            ->route('otp.show')
            ->with('success', 'Account created! Please check your email for the 6-digit verification code.');
    }

    // =========================================================
    // LOGIN
    // =========================================================

    /**
     * Handle login.
     * Blocks unverified users and redirects them to OTP screen.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // User exists but email not verified — resend OTP and redirect
        if ($user && ! $user->isVerified()) {
            $this->otpService->generateAndSend($user);
            session(['otp_user_id' => $user->id]);

            return redirect()
                ->route('otp.show')
                ->with('info', 'Please verify your email. A new code has been sent to ' . $user->email);
        }

        // Attempt normal authentication
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate(); // Prevent session fixation

            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        // Generic error — avoids user enumeration
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'These credentials do not match our records.']);
    }

    // =========================================================
    // OTP VERIFICATION
    // =========================================================

    /**
     * Verify the OTP entered by the user.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'digits:6'],
        ]);

        if (! session('otp_user_id')) {
            return redirect()->route('register')
                ->withErrors(['otp' => 'Session expired. Please register again.']);
        }

        $user = User::find(session('otp_user_id'));

        if (! $user) {
            return redirect()->route('register')
                ->withErrors(['otp' => 'User not found. Please register again.']);
        }

        // Run OTP verification via service
        $verified = $this->otpService->verify($user, $request->otp);

        if (! $verified) {
            return back()->withErrors([
                'otp' => 'Invalid or expired code. Please try again or request a new one.',
            ]);
        }

        // Clear OTP session data
        session()->forget('otp_user_id');

        // Log the user in after successful verification
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Email verified! Welcome to Deep Escorts, ' . $user->name . '!');
    }

    /**
     * Resend a fresh OTP to the user.
     */
    public function resendOtp(): RedirectResponse
    {
        if (! session('otp_user_id')) {
            return redirect()->route('register');
        }

        $user = User::find(session('otp_user_id'));

        if (! $user) {
            return redirect()->route('register');
        }

        $this->otpService->generateAndSend($user);

        return back()->with('success', 'A new verification code has been sent to ' . $user->email);
    }

    // =========================================================
    // DASHBOARD
    // =========================================================

    /**
     * Show the authenticated user's dashboard.
     */
    public function dashboard(): View
    {
        return view('dashboard', [
            'user' => Auth::user(),
        ]);
    }

    // =========================================================
    // LOGOUT
    // =========================================================

    /**
     * Log the user out and destroy the session completely.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();      // Destroy session data
        $request->session()->regenerateToken(); // Regenerate CSRF token

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out successfully.');
    }

    // =========================================================
    // GOOGLE OAUTH
    // =========================================================

    /**
     * Redirect user to Google's OAuth consent screen.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect(); // ✅ Using Facade correctly
    }

    /**
     * Handle callback from Google.
     * Finds or creates user, logs them in, redirects to dashboard.
     */
    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

        } catch (\Exception $e) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Google authentication failed. Please try again.']);
        }

        // Find by google_id first, then fall back to email match
        $user = User::where('google_id', $googleUser->getId())
                    ->orWhere('email', $googleUser->getEmail())
                    ->first();

        if ($user) {
            // Update social fields if user already exists
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        } else {
            // Brand new user — created via Google (no password needed)
            $user = User::create([
                'name'               => $googleUser->getName(),
                'email'              => $googleUser->getEmail(),
                'google_id'          => $googleUser->getId(),
                'avatar'             => $googleUser->getAvatar(),
                'password'           => null,
                'email_verified_at'  => now(), // Google accounts are pre-verified
            ]);
        }

        // Log the user in
        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Welcome, ' . $user->name . '! Signed in with Google.');
    }
}