<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = 'Bantuan Darurat '.fake()->city();

        return [
            'user_id' => User::factory()->verifiedOrganization(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'category' => fake()->randomElement(['konflik_sosial', 'bencana_alam', 'medis_darurat']),
            'location_name' => fake()->city().', '.fake()->state(),
            'latitude' => fake()->latitude(-11, 6),
            'longitude' => fake()->longitude(95, 141),
            'description' => fake()->paragraphs(4, true),
            'target_amount' => fake()->randomElement([250_000_000, 500_000_000, 750_000_000]),
            'collected_amount' => 0,
            'status' => 'approved',
            'expired_at' => now()->addDays(fake()->numberBetween(10, 60)),
            'verified_at' => now()->subDays(2),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'verified_at' => null,
            'verified_by' => null,
        ]);
    }

    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'urgent',
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'closed',
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expired_at' => now()->subDay(),
        ]);
    }
}
