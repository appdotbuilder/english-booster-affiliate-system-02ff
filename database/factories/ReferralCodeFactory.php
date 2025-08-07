<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ReferralCode>
 */
class ReferralCodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'affiliate_id' => User::factory(),
            'code' => strtoupper($this->faker->unique()->bothify('???-####')),
            'type' => $this->faker->randomElement(['general', 'program-specific']),
            'program_id' => $this->faker->optional()->randomElement(Program::pluck('id')->toArray()),
            'is_active' => $this->faker->boolean(90),
            'usage_count' => $this->faker->numberBetween(0, 50),
            'usage_limit' => $this->faker->optional()->numberBetween(10, 100),
            'expires_at' => $this->faker->optional()->dateTimeBetween('now', '+1 year'),
        ];
    }

    /**
     * Indicate that the referral code is general.
     */
    public function general(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'general',
            'program_id' => null,
        ]);
    }

    /**
     * Indicate that the referral code is program-specific.
     */
    public function programSpecific(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'program-specific',
            'program_id' => Program::factory(),
        ]);
    }
}