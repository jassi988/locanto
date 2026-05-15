<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // ── Show login page ─────────────────────────────
    public function show()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    // ── Handle login form submit ────────────────────
    public function submit(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials = [
            'email'    => $request->input('email'),
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Update last login
            Auth::user()->update(['last_login_at' => now()]);

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'These credentials do not match our records.']);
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