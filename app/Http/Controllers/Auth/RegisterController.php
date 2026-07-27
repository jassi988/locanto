<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\User;
use App\Services\OtpService;
use App\Services\Plans\PlanResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function __construct(
        private readonly PlanResolver $planResolver,
        private readonly OtpService $otpService,
    ) {
    }

    // ── Show register page ──────────────────────────
    public function show(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $countries = Country::where('status', 'active')->orderBy('name')->get();
        $selectedCountry = $this->detectCountry($request, $countries) ?? $countries->first();

        return view('auth.register', compact('countries', 'selectedCountry'));
    }

    // ── Handle register form submit ─────────────────
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique' => 'This email address is already registered.',
        ]);

        // Create user
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status'   => 'active',
            'key'      => $validated['password']
        ]);

        $this->planResolver->assignDefaultPlan($user);

        Auth::login($user);

        // Send email OTP so the user can verify their address
        $this->otpService->generateAndSend($user);

        return redirect()->route('verify.email.form')
            ->with('success', 'Welcome to Deep Escorts, ' . $user->name . '! Please verify your email to continue.');
    }

    private function detectCountry(Request $request, $countries): ?Country
    {
        $localeCountry = strtoupper((string) $request->server('GEOIP_COUNTRY_CODE', ''));

        if ($localeCountry !== '') {
            $match = $countries->firstWhere('iso_code', $localeCountry);
            if ($match) {
                return $match;
            }
        }

        $acceptLanguage = (string) $request->server('HTTP_ACCEPT_LANGUAGE', '');
        if (preg_match('/-([A-Za-z]{2})\b/', $acceptLanguage, $matches)) {
            $browserCountry = strtoupper($matches[1]);
            return $countries->firstWhere('iso_code', $browserCountry);
        }

        return null;
    }
}