<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'organization_name',
        'legal_permit_number',
        'is_verified_organization',
        'organization_verified_at',
        'verification_note',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'phone',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            // UU PDP No. 27/2022: enkripsi data pribadi di level aplikasi.
            'phone' => 'encrypted',
            'is_verified_organization' => 'boolean',
            'organization_verified_at' => 'datetime',
        ];
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function reportsSubmitted(): HasMany
    {
        return $this->hasMany(ImpactReport::class, 'reported_by');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isVolunteer(): bool
    {
        return $this->hasRole('relawan');
    }

    public function canModerate(): bool
    {
        return $this->hasRole('admin') && $this->hasPermissionTo('moderation.access');
    }

    public function getInitialsAttribute(): string
    {
        return inisial($this->name);
    }

    public function getOrganizationLabelAttribute(): string
    {
        return $this->organization_name ?: 'Relawan Independen';
    }

    public function getIsOrganizationVerifiedAttribute(): bool
    {
        return (bool) $this->is_verified_organization;
    }
}
