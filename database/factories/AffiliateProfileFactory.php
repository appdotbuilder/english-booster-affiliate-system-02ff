<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AffiliateProfile>
 */
class AffiliateProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'bank_name' => $this->faker->randomElement(['BCA', 'Mandiri', 'BRI', 'BNI', 'CIMB Niaga']),
            'bank_account_number' => $this->faker->numerify('##########'),
            'bank_account_name' => $this->faker->name(),
            'commission_rate' => $this->faker->randomFloat(2, 5, 30),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected', 'deactivated']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the affiliate profile is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }

    /**
     * Indicate that the affiliate profile is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'approved_at' => null,
            'approved_by' => null,
        ]);
    }
}