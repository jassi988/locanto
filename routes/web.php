<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Ad\AdController;
use App\Http\Controllers\Ad\AdReportController;
use App\Http\Controllers\Admin\AdAdminController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\HomeController;
use Spatie\Sitemap\SitemapGenerator;





Route::get('/generate-sitemap', function () {
    SitemapGenerator::create(config('app.url'))
        ->writeToFile(public_path('sitemap.xml'));

    return 'Sitemap generated successfully!';
});
// ── Guest routes (redirect to dashboard if logged in) ──
Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'submit'])->name('register.submit');

    // Login
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'submit'])->name('login.submit');

    // Google OAuth
    Route::get('/auth/google',          [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

    // Forgot Password - Laravel built-in flow
    Route::get('/password/email',   [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email',  [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/otp',     [ForgotPasswordController::class, 'showOtpForm'])->name('password.otp.form');
    Route::post('/password/otp',    [ForgotPasswordController::class, 'verifyOtp'])->name('password.otp.verify');
    Route::get('/password/reset',   [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/password/reset',  [ForgotPasswordController::class, 'reset'])->name('password.update');
    // Alias so the framework's default password-reset contract (used by
    // User::sendPasswordResetNotification) resolves to a real route instead
    // of throwing, even though this app's actual flow is OTP-based above.
    Route::get('/password/reset-redirect', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');

});

// ── Authenticated routes ────────────────────────────────
Route::middleware(['auth', 'active.user'])->group(function () {

    // Logout (must stay accessible even if unverified)
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

    // Email verification (OTP) — reachable while unverified
    Route::get('/verify-email',         [EmailVerificationController::class, 'showOtpForm'])->name('verify.email.form');
    Route::post('/verify-email',        [EmailVerificationController::class, 'verifyOtp'])->name('verify.email.verify');
    Route::post('/verify-email/resend', [EmailVerificationController::class, 'resend'])->name('verify.email.resend');

});

Route::middleware(['auth', 'active.user', 'verified.email'])->group(function () {

    // Dashboard (placeholder)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});

// ── Home page ───────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/escorts', [SearchController::class, 'index'])->name('search');
Route::get('/escorts/results', [SearchController::class, 'index'])->name('search.results');

// ─────────────────────────────────────────────────────────────────────────────
// AUTHENTICATED USER — manage own ads
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'active.user', 'verified.email'])->group(function () {
    Route::get('/private/my-ads', [AdController::class, 'index'])->name('ads.index');

    // Legacy redirect or keep resource
    Route::get('/ads', function() { return redirect()->route('ads.index'); });

    // Standard CRUD
    Route::resource('ads', AdController::class)->except(['index', 'show']);

    // Extra actions
    Route::post('/ads/{ad}/pause',  [AdController::class, 'pause'])->name('ads.pause');
    Route::post('/ads/{ad}/resume', [AdController::class, 'resume'])->name('ads.resume');

    // Billing history (Profile submenu)
    Route::get('/private/billing-history', function() {
        return view('profile.billing-history');
    })->name('profile.billing');

});

// ─────────────────────────────────────────────────────────────────────────────
// PUBLIC — anyone can view active ads
// ─────────────────────────────────────────────────────────────────────────────
Route::get('/ads/{ad}',             [AdController::class, 'show'])->name('ads.show');
Route::post('/ads/{ad}/contact',    [AdController::class, 'trackContact'])->name('ads.contact');
Route::post('/ads/{ad}/report',     [AdReportController::class, 'store'])->middleware('auth')->name('ads.report');


// ─────────────────────────────────────────────────────────────────────────────
// ADMIN — manage all ads
// ─────────────────────────────────────────────────────────────────────────────
// routes/web.php

Route::middleware(['auth', 'active.user', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // ── STATIC routes FIRST (before any {ad} wildcard) ──
    Route::get('/ads',               [AdAdminController::class, 'index'])->name('ads.index');
    Route::get('/ads/create',        [AdAdminController::class, 'createads'])->name('ads.create');
    Route::get('/ads/settings',      [AdAdminController::class, 'settings'])->name('ads.settings');
    Route::post('/ads/settings',     [AdAdminController::class, 'updateSettings'])->name('ads.settings.update');

    // ── DYNAMIC {ad} routes AFTER ──
    Route::post('/ads/{ad}/approve',      [AdAdminController::class, 'approve'])->name('ads.approve');
    Route::post('/ads/{ad}/reject',       [AdAdminController::class, 'reject'])->name('ads.reject');
    Route::post('/ads/{ad}/renew',        [AdAdminController::class, 'renew'])->name('ads.renew');
    Route::post('/ads/{ad}/promote',      [AdAdminController::class, 'promote'])->name('ads.promote');
    Route::post('/ads/{ad}/force-expire', [AdAdminController::class, 'forceExpire'])->name('ads.forceExpire');

});