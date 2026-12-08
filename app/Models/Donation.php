<?php

namespace App\Models;

use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Donation extends Model
{
    /** @use HasFactory<DonationFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'campaign_id',
        'user_id',
        'donor_name',
        'donor_phone',
        'is_anonymous',
        'amount',
        'payment_method',
        'payment_status',
        'reference_code',
        'message',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'donor_phone',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // UU PDP: nomor telepon donatur dienkripsi di database.
            'donor_phone' => 'encrypted',
            'is_anonymous' => 'boolean',
            'amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Donation $donation): void {
            if (blank($donation->reference_code)) {
                $donation->reference_code = static::generateReferenceCode();
            }
        });
    }

    public static function generateReferenceCode(): string
    {
        do {
            $code = 'BN-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (static::where('reference_code', $code)->exists());

        return $code;
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('payment_status', 'paid');
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->is_anonymous ? 'Hamba Allah' : $this->donor_name;
    }

    public function getInitialsAttribute(): string
    {
        return $this->is_anonymous ? 'HA' : inisial($this->donor_name);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return config("bantunusantara.payment_methods.{$this->payment_method}.label", $this->payment_method);
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->payment_status === 'paid';
    }
}
