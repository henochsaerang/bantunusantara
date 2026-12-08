<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'user_id' => null,
            'donor_name' => fake()->name(),
            'donor_phone' => '08'.fake()->numerify('##########'),
            'is_anonymous' => false,
            'amount' => fake()->randomElement([25_000, 50_000, 100_000, 250_000, 500_000]),
            'payment_method' => fake()->randomElement(['QRIS', 'VA BCA', 'VA Mandiri']),
            'payment_status' => 'paid',
            'reference_code' => Donation::generateReferenceCode(),
            'message' => fake()->optional()->sentence(),
        ];
    }

    public function anonymous(): static
    {
        return $this->state(fn (array $attributes) => [
            'donor_name' => 'Hamba Allah',
            'donor_phone' => null,
            'is_anonymous' => true,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => 'pending',
        ]);
    }
}
