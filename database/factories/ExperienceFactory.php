<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'place' => fake()->company(),
            'role' => ['id' => 'Pengembang'],
            'story' => ['id' => fake()->paragraph()],
            'started_on' => '2023-01-01',
            'ended_on' => '2024-01-01',
        ];
    }

    public function current(): static
    {
        return $this->state(['ended_on' => null]);
    }

    public function published(): static
    {
        return $this->state(['published_at' => now()]);
    }
}
