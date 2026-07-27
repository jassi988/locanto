<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerified
{
    /**
     * Handle an incoming request.
     *
     * Blocks access to protected routes until the user has verified their
     * email (or phone) via OTP. Users created through Google OAuth are
     * treated as verified automatically (see GoogleController).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isVerified()) {
            return redirect()->route('verify.email.form')
                ->with('notice', 'Please verify your email address to continue.');
        }

        return $next($request);
    }
}