<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'year' => fake()->numberBetween(2020, 2026),
            'role' => ['id' => 'Pengembang Full-Stack'],
            'summary' => ['id' => fake()->sentence()],
            'story' => ['id' => fake()->paragraph()],
            'technologies' => ['Laravel', 'React'],
            'site_url' => fake()->url(),
            'repo_url' => null,
            'poster_color' => '#b0381c',
            'is_featured' => false,
        ];
    }

    public function published(): static
    {
        return $this->state(['published_at' => now()]);
    }
}
