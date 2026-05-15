<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Plans\PlanResolver;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function __construct(private readonly PlanResolver $planResolver)
    {
    }

    // ── Redirect to Google ──────────────────────────
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // ── Handle Google callback ──────────────────────
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Throwable $e) {
            logger()->error('Google OAuth callback failed', [
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('login')
                ->withErrors(['email' => 'Google login failed. Please try again.']);
        }

        // Find or create user
        $user = User::updateOrCreate(
            ['google_id' => $googleUser->getId()],
            [
                'name'               => $googleUser->getName(),
                'email'              => $googleUser->getEmail(),
                'profile_photo'      => $googleUser->getAvatar(),
                'email_verified_at'  => now(),
                'status'             => 'active',
                'password'           => null,
            ]
        );

        $this->planResolver->ensureUserHasPlan($user);

        Auth::login($user, true);
        $user->update(['last_login_at' => now()]);

        return redirect()->route('dashboard');
    }
}