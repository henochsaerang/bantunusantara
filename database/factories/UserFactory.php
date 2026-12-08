<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'phone' => '08'.fake()->numerify('##########'),
            'organization_name' => null,
            'legal_permit_number' => null,
            'is_verified_organization' => false,
            'organization_verified_at' => null,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function verifiedOrganization(): static
    {
        return $this->state(fn (array $attributes) => [
            'organization_name' => 'Yayasan '.fake()->company(),
            'legal_permit_number' => 'AHU-'.fake()->numerify('#######').'.AH.01.04.TAHUN '.fake()->year(),
            'is_verified_organization' => true,
            'organization_verified_at' => now()->subDays(12),
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'organization_name' => null,
            'legal_permit_number' => null,
            'is_verified_organization' => false,
        ]);
    }
}
