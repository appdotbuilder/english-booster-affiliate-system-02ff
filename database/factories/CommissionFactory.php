<?php

namespace Database\Factories;

use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commission>
 */
class CommissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $baseAmount = $this->faker->randomFloat(2, 100000, 5000000);
        $commissionRate = $this->faker->randomFloat(2, 10, 30);
        $commissionAmount = $baseAmount * ($commissionRate / 100);

        return [
            'affiliate_id' => User::factory(),
            'enrollment_id' => StudentEnrollment::factory(),
            'base_amount' => $baseAmount,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected', 'paid']),
            'approved_at' => $this->faker->optional(0.7)->dateTimeBetween('-1 month', 'now'),
            'approved_by' => User::factory(),
            'paid_at' => $this->faker->optional(0.3)->dateTimeBetween('-2 weeks', 'now'),
            'paid_by' => User::factory(),
            'payment_method' => $this->faker->optional()->randomElement(['bank_transfer', 'e_wallet', 'cash']),
            'payment_reference' => $this->faker->optional()->numerify('PAY-########'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the commission is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }

    /**
     * Indicate that the commission is paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
            'approved_at' => $this->faker->dateTimeBetween('-1 month', '-1 week'),
            'paid_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'payment_method' => 'bank_transfer',
            'payment_reference' => $this->faker->numerify('PAY-########'),
        ]);
    }
}