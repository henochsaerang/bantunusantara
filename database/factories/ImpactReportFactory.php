<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\ImpactReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ImpactReport>
 */
class ImpactReportFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'reported_by' => User::factory()->verifiedOrganization(),
            'post_name' => 'Posko '.fake()->city(),
            'reference_source' => fake()->randomElement([
                'Data Puskesmas setempat',
                'Posko BPBD Kabupaten',
                'Palang Merah Indonesia',
            ]),
            'fatalities_count' => fake()->numberBetween(0, 12),
            'injured_count' => fake()->numberBetween(0, 60),
            'displaced_count' => fake()->numberBetween(50, 900),
            'urgent_needs' => 'Tenda pengungsi, air bersih, makanan siap saji',
            'verification_status' => 'unverified',
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => 'verified',
            'verified_at' => now()->subHours(6),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => 'rejected',
            'rejection_reason' => 'Sumber data belum dapat dikonfirmasi.',
            'verified_at' => now()->subHours(3),
        ]);
    }
}
