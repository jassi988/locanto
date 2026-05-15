<?php
// ─────────────────────────────────────────────────────────────────────────────
// app/Models/Ad.php
// ─────────────────────────────────────────────────────────────────────────────
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Ad extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'district_id',
        'title',
        'description',
        'slug',
        'name',
        'gender',
        'nationality',
        'ethnicity',
        'age',
        'whatsapp_number',
        'alt_contact',
        'status',
        'active_days',
        'published_at',
        'expires_at',
        'paused_at',
        'is_promoted',
        'promoted_at',
        'promoted_until',
        'views_count',
        'contact_clicks',
        'sort_order',
        'rejection_reason',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'published_at'  => 'datetime',
        'expires_at'    => 'datetime',
        'paused_at'     => 'datetime',
        'promoted_at'   => 'datetime',
        'promoted_until' => 'datetime',
        'approved_at'   => 'datetime',
        'is_promoted'   => 'boolean',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
    public function district()
    {
        return $this->belongsTo(District::class);
    }
    public function bodyDetail()
    {
        return $this->hasOne(AdBodyDetail::class);
    }
    public function images()
    {
        return $this->hasMany(AdImage::class)->orderBy('sort_order');
    }
    public function coverImage()
    {
        return $this->hasOne(AdImage::class)->where('is_cover', true);
    }
    public function services()
    {
        return $this->belongsToMany(Service::class, 'ad_services');
    }
    public function reports()
    {
        return $this->hasMany(AdReport::class);
    }
    public function promotions()
    {
        return $this->hasMany(AdPromotion::class);
    }
    public function renewals()
    {
        return $this->hasMany(AdRenewal::class);
    }
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive(Builder $q)
    {
        return $q->where('status', 'active');
    }
    public function scopeDraft(Builder $q)
    {
        return $q->where('status', 'draft');
    }
    public function scopePending(Builder $q)
    {
        return $q->where('status', 'pending');
    }
    public function scopeExpired(Builder $q)
    {
        return $q->where('status', 'expired');
    }
    public function scopePromoted(Builder $q)
    {
        return $q->where('is_promoted', true)->where('promoted_until', '>', now());
    }
    public function scopeSearchable(Builder $q)
    {
        return $q->where('status', 'active')
            ->whereNotNull('published_at')
            ->where(function (Builder $query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }
    public function scopePromotedFirst(Builder $q)
    {
        return $q->orderByDesc('is_promoted')->orderByDesc('published_at');
    }
    public function scopeInDistrict(Builder $q, $districtId)
    {
        return $q->where('district_id', $districtId);
    }

    public function scopeVisible(Builder $q)
    {
        return $q->where('status', 'active')
            ->whereNotNull('published_at')
            ->where(function (Builder $query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }
    public function isPromoted(): bool
    {
        return $this->is_promoted && $this->promoted_until?->isFuture();
    }

    public function daysLeft(): int
    {
        if (!$this->expires_at) return 0;
        return max(0, (int) now()->diffInDays($this->expires_at, false));
    }

    public function publish(): void
    {
        $settings = AdSetting::get();
        $plan     = $this->plan ?? $this->user?->currentPlan;
        $days     = $this->active_days ?: ($plan?->ad_duration_days ?? 30);

        $this->update([
            'plan_id'      => $plan?->id,
            'status'       => $settings->require_approval ? 'pending' : 'active',
            'active_days'  => $days,
            'published_at' => now(),
            'expires_at'   => now()->addDays($days),
            'slug'         => $this->slug ?? Str::slug($this->title) . '-' . Str::random(6),
        ]);
    }

    public function approve(?int $approvedBy = null): void
    {
        $this->update([
            'status'      => 'active',
            'approved_by' => $approvedBy,
            'approved_at' => now(),
        ]);
    }

    public function reject(string $reason): void
    {
        $this->update([
            'status'           => 'rejected',
            'rejection_reason' => $reason,
            'is_promoted'      => false,
            'promoted_at'      => null,
            'promoted_until'   => null,
        ]);
    }

    public function promote(?\DateTimeInterface $until = null): void
    {
        $this->update([
            'is_promoted'    => true,
            'promoted_at'    => now(),
            'promoted_until' => $until ?? now()->addDays(7),
        ]);
    }

    public function removePromotion(): void
    {
        $this->update([
            'is_promoted'    => false,
            'promoted_at'    => null,
            'promoted_until' => null,
        ]);
    }

    public function markAsExpired(): void
    {
        $this->update([
            'status'         => 'expired',
            'is_promoted'    => false,
            'promoted_at'    => null,
            'promoted_until' => null,
        ]);
    }

    public function expire(): void
    {
        $this->markAsExpired();
    }

    public function pause(): void
    {
        $this->update(['status' => 'paused', 'paused_at' => now()]);
    }

    public function resume(): void
    {
        $this->update(['status' => 'active', 'paused_at' => null]);
    }

    public function incrementView(): void
    {
        $this->increment('views_count');
    }

    public function incrementContactClick(): void
    {
        $this->increment('contact_clicks');
    }
}
