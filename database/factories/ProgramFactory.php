<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Program>
 */
class ProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['online', 'offline', 'group', 'branch']);
        
        return [
            'name' => $this->faker->sentence(3),
            'type' => $type,
            'category' => $this->faker->randomElement(['Kids', 'Teen', 'TOEFL', 'General', 'Speaking']),
            'location' => $type === 'online' ? null : $this->faker->city(),
            'duration' => $this->faker->randomElement(['2 weeks', '1 month', '2 months', '6 weeks', 'Flexible']),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 100000, 5000000),
            'commission_rate' => $this->faker->randomFloat(2, 10, 30),
            'is_active' => $this->faker->boolean(90),
        ];
    }

    /**
     * Indicate that the program is online.
     */
    public function online(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'online',
            'location' => null,
        ]);
    }

    /**
     * Indicate that the program is offline.
     */
    public function offline(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'offline',
            'location' => 'Pare, Kediri',
        ]);
    }
}