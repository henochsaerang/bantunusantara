<?php

namespace App\Models;

use Database\Factories\CampaignUpdateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class CampaignUpdate extends Model implements HasMedia
{
    /** @use HasFactory<CampaignUpdateFactory> */
    use HasFactory, InteractsWithMedia, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'campaign_id',
        'user_id',
        'post_location',
        'title',
        'content',
        'source_verification',
        'is_sensitive',
        'incident_time',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_sensitive' => 'boolean',
            'incident_time' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('story_photos');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getSnippetAttribute(): string
    {
        return Str::limit(strip_tags($this->content), 180);
    }

    public function getPhotosCountAttribute(): int
    {
        return $this->getMedia('story_photos')->count();
    }
}
