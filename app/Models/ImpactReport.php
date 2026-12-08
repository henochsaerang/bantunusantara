<?php

namespace App\Models;

use Database\Factories\ImpactReportFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ImpactReport extends Model implements HasMedia
{
    /** @use HasFactory<ImpactReportFactory> */
    use HasFactory, InteractsWithMedia, LogsActivity;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'campaign_id',
        'reported_by',
        'post_name',
        'reference_source',
        'fatalities_count',
        'injured_count',
        'displaced_count',
        'urgent_needs',
        'verification_status',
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
            'fatalities_count' => 'integer',
            'injured_count' => 'integer',
            'displaced_count' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('source_documents');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('verification_status', 'verified');
    }

    public function scopeUnverified(Builder $query): Builder
    {
        return $query->where('verification_status', 'unverified');
    }

    public function getStatusLabelAttribute(): string
    {
        return config("bantunusantara.impact_status.{$this->verification_status}", Str::headline($this->verification_status));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->verification_status) {
            'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-amber-50 text-amber-800 border-amber-200',
        };
    }

    public function getTotalAffectedAttribute(): int
    {
        return (int) $this->fatalities_count + (int) $this->injured_count + (int) $this->displaced_count;
    }

    public function getHasSourceDocumentAttribute(): bool
    {
        return $this->hasMedia('source_documents');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('impact_report')
            ->logOnly([
                'post_name',
                'reference_source',
                'fatalities_count',
                'injured_count',
                'displaced_count',
                'verification_status',
                'verified_by',
                'rejection_reason',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function getDescriptionForEvent(string $eventName): string
    {
        return match ($eventName) {
            'created' => 'Laporan dampak agregat dibuat',
            'updated' => 'Data laporan dampak diperbarui',
            'deleted' => 'Laporan dampak dihapus',
            default => $eventName,
        };
    }
}
