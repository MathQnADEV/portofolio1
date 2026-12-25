<?php

namespace Database\Factories;

use App\Models\Achievement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Achievement>
 */
class AchievementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['id' => fake()->sentence(3)],
            'result' => ['id' => 'Peringkat '.fake()->numberBetween(1, 10)],
            'organizer' => fake()->company(),
            'year' => fake()->numberBetween(2020, 2026),
            'is_team' => false,
            'certificate_id' => null,
            'proof_url' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(['published_at' => now()]);
    }
}
