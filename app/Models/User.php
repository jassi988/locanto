<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'profile_photo',
        'role',
        'status',
        'current_plan_id',
        'google_id',
        'facebook_id',
        'device_token',
        'last_login_at',
        'email_verified_at',
        'phone_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google_id',
        'facebook_id',
    ];

    protected $casts = [
        'email_verified_at'  => 'datetime',
        'phone_verified_at'  => 'datetime',
        'last_login_at'      => 'datetime',
    ];

    public function currentPlan()
    {
        return $this->belongsTo(Plan::class, 'current_plan_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    public function planUsageCycles()
    {
        return $this->hasMany(PlanUsageCycle::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latestOfMany('starts_at');
    }

    // ── Helpers ──────────────────────────────────────

    public function hasPromotionAccess(): bool
    {
        return (bool) $this->currentPlan?->can_promote;
    }

    public function remainingAdsForCurrentCycle(): ?int
    {
        $plan = $this->currentPlan;

        if (! $plan) {
            return null;
        }

        $cycle = $this->planUsageCycles()
            ->whereDate('cycle_start', '<=', now()->toDateString())
            ->whereDate('cycle_end', '>=', now()->toDateString())
            ->latest('cycle_start')
            ->first();

        return max(0, $plan->max_ads_per_month - ($cycle?->ads_posted_count ?? 0));
    }

    public function defaultAdDurationDays(): ?int
    {
        return $this->currentPlan?->ad_duration_days;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isVerified(): bool
    {
        return $this->email_verified_at !== null || $this->phone_verified_at !== null;
    }

    public function getAvatarUrl(): string
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=f05a00&color=fff';
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}