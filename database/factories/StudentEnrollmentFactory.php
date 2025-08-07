<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\ReferralCode;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentEnrollment>
 */
class StudentEnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $program = Program::factory()->create();
        
        return [
            'student_name' => $this->faker->name(),
            'student_email' => $this->faker->unique()->safeEmail(),
            'student_phone' => $this->faker->phoneNumber(),
            'student_address' => $this->faker->address(),
            'program_id' => $program->id,
            'affiliate_id' => User::factory(),
            'referral_code_id' => ReferralCode::factory(),
            'program_price' => $program->price,
            'referral_source' => $this->faker->randomElement(['link', 'code', 'direct']),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
            'enrolled_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'confirmed_at' => $this->faker->optional(0.7)->dateTimeBetween('-2 months', 'now'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the enrollment is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
            'confirmed_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }

    /**
     * Indicate that the enrollment is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'confirmed_at' => null,
        ]);
    }
}