<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\Disbursement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Disbursement>
 */
class DisbursementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'requested_by' => User::factory()->verifiedOrganization(),
            'amount' => fake()->randomElement([10_000_000, 25_000_000, 50_000_000]),
            'purpose' => fake()->randomElement(['Logistik pangan', 'Tenda darurat', 'Layanan kesehatan']),
            'description' => fake()->paragraph(),
            'status' => 'requested',
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_at' => now()->subDay(),
        ]);
    }

    public function disbursed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'disbursed',
            'approved_at' => now()->subDays(2),
            'disbursed_at' => now()->subDay(),
        ]);
    }
}
