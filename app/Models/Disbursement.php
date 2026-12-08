<?php

namespace App\Models;

use Database\Factories\DisbursementFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Disbursement extends Model implements HasMedia
{
    /** @use HasFactory<DisbursementFactory> */
    use HasFactory, InteractsWithMedia, LogsActivity;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'campaign_id',
        'requested_by',
        'amount',
        'purpose',
        'description',
        'status',
        'approved_by',
        'approved_at',
        'disbursed_at',
        'rejection_reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'approved_at' => 'datetime',
            'disbursed_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('disbursement_proofs');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Pencairan yang mengurangi saldo tersedia.
     */
    public function scopeReserved(Builder $query): Builder
    {
        return $query->whereIn('status', ['approved', 'disbursed']);
    }

    public function getStatusLabelAttribute(): string
    {
        return config("bantunusantara.disbursement_status.{$this->status}", Str::headline($this->status));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'disbursed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'approved' => 'bg-sky-50 text-sky-700 border-sky-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-amber-50 text-amber-800 border-amber-200',
        };
    }

    public function getProofsCountAttribute(): int
    {
        return $this->getMedia('disbursement_proofs')->count();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('disbursement')
            ->logOnly(['amount', 'purpose', 'status', 'approved_by', 'disbursed_at', 'rejection_reason'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function getDescriptionForEvent(string $eventName): string
    {
        return match ($eventName) {
            'created' => 'Pengajuan pencairan dana dibuat',
            'updated' => 'Data pencairan dana diperbarui',
            'deleted' => 'Pencairan dana dihapus',
            default => $eventName,
        };
    }
}
