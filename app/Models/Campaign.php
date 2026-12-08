<?php

namespace App\Models;

use Database\Factories\CampaignFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Campaign extends Model implements HasMedia
{
    /** @use HasFactory<CampaignFactory> */
    use HasFactory, InteractsWithMedia, LogsActivity, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'location_name',
        'latitude',
        'longitude',
        'description',
        'target_amount',
        'collected_amount',
        'status',
        'expired_at',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'target_amount' => 'decimal:2',
            'collected_amount' => 'decimal:2',
            'expired_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Campaign $campaign): void {
            if (blank($campaign->slug)) {
                $base = Str::slug($campaign->title) ?: 'kampanye';
                $slug = $base;
                $counter = 1;

                while (static::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = $base.'-'.(++$counter);
                }

                $campaign->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(CampaignUpdate::class);
    }

    public function impactReports(): HasMany
    {
        return $this->hasMany(ImpactReport::class);
    }

    public function verifiedImpactReports(): HasMany
    {
        return $this->impactReports()->where('verification_status', 'verified');
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(Disbursement::class);
    }

    public function latestVerifiedReport(): HasOne
    {
        return $this->hasOne(ImpactReport::class)
            ->where('verification_status', 'verified')
            ->latestOfMany('verified_at');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    /**
     * Kampanye yang sudah tayang di ruang publik.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereIn('status', ['approved', 'urgent']);
    }

    public function scopeUrgent(Builder $query): Builder
    {
        return $query->where('status', 'urgent');
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->whereNotNull('verified_at');
    }

    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    public function getCategoryLabelAttribute(): string
    {
        return config("bantunusantara.categories.{$this->category}.label", Str::headline($this->category));
    }

    public function getStatusLabelAttribute(): string
    {
        return config("bantunusantara.campaign_status.{$this->status}", Str::headline($this->status));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'urgent' => 'bg-rose-50 text-rose-700 border-rose-200',
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
            'rejected' => 'bg-slate-100 text-slate-600 border-slate-200',
            default => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }

    public function getIsUrgentAttribute(): bool
    {
        return $this->status === 'urgent';
    }

    public function getProgressPercentageAttribute(): float
    {
        $target = (float) $this->target_amount;

        if ($target <= 0) {
            return 0.0;
        }

        return round(min(100, ((float) $this->collected_amount / $target) * 100), 1);
    }

    public function getDaysRemainingAttribute(): int
    {
        return sisa_hari($this->expired_at);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expired_at !== null && $this->expired_at->isPast();
    }

    /**
     * Tombol donasi otomatis terkunci bila kampanye kedaluwarsa, belum
     * terverifikasi, atau organisasi penggalang belum diverifikasi admin.
     */
    public function getIsDonationOpenAttribute(): bool
    {
        return in_array($this->status, ['approved', 'urgent'], true)
            && ! $this->is_expired
            && (bool) optional($this->user)->is_verified_organization;
    }

    public function getDonationClosedReasonAttribute(): ?string
    {
        if ($this->is_donation_open) {
            return null;
        }

        if (in_array($this->status, ['pending', 'rejected'], true)) {
            return 'Kampanye belum lolos verifikasi admin.';
        }

        if ($this->status === 'closed') {
            return 'Kampanye telah ditutup oleh moderator.';
        }

        if ($this->is_expired) {
            return 'Masa aktif penggalangan dana telah berakhir.';
        }

        if (! optional($this->user)->is_verified_organization) {
            return 'Organisasi penggalang belum terverifikasi.';
        }

        return 'Donasi sedang tidak tersedia.';
    }

    /**
     * @return array{fatalities:int, injured:int, displaced:int, post_count:int, reports_count:int}
     */
    public function impactTotals(): array
    {
        $reports = $this->relationLoaded('verifiedImpactReports')
            ? $this->verifiedImpactReports
            : $this->verifiedImpactReports()->get();

        return [
            'fatalities' => (int) $reports->sum('fatalities_count'),
            'injured' => (int) $reports->sum('injured_count'),
            'displaced' => (int) $reports->sum('displaced_count'),
            'post_count' => $reports->pluck('post_name')->filter()->unique()->count(),
            'reports_count' => $reports->count(),
        ];
    }

    /**
     * @return array{fatalities:int, injured:int, displaced:int, post_count:int, reports_count:int}
     */
    public function getImpactTotalsAttribute(): array
    {
        return $this->impactTotals();
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('cover') ?: null;
    }

    public function totalDisbursed(): float
    {
        return (float) $this->disbursements()->where('status', 'disbursed')->sum('amount');
    }

    public function reservedAmount(): float
    {
        return (float) $this->disbursements()
            ->whereIn('status', ['approved', 'disbursed'])
            ->sum('amount');
    }

    /**
     * Saldo tersedia = dana terkumpul - seluruh pencairan (disetujui + sudah disalurkan).
     */
    public function availableBalance(): float
    {
        return max(0, (float) $this->collected_amount - $this->reservedAmount());
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('campaign')
            ->logOnly(['title', 'status', 'target_amount', 'collected_amount', 'expired_at', 'verified_by', 'verified_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function getDescriptionForEvent(string $eventName): string
    {
        return match ($eventName) {
            'created' => 'Kampanye baru dibuat',
            'updated' => 'Data kampanye diperbarui',
            'deleted' => 'Kampanye dihapus',
            default => $eventName,
        };
    }
}
