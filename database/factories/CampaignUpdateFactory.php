<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\CampaignUpdate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CampaignUpdate>
 */
class CampaignUpdateFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'user_id' => User::factory()->verifiedOrganization(),
            'post_location' => fake()->city().' — Posko Lapangan',
            'title' => fake()->sentence(6),
            'content' => fake()->paragraphs(2, true),
            'source_verification' => fake()->randomElement(['Posko BPBD', 'Puskesmas setempat', 'Palang Merah Indonesia']),
            'is_sensitive' => true,
            'incident_time' => now()->subHours(fake()->numberBetween(1, 48)),
        ];
    }
}
