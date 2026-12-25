<?php

namespace Database\Factories;

use App\Models\FavoriteAnime;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FavoriteAnime>
 */
class FavoriteAnimeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ['id' => fake()->sentence(2)],
            'reason' => ['id' => fake()->sentence()],
            'official_url' => fake()->url(),
        ];
    }

    public function published(): static
    {
        return $this->state(['published_at' => now()]);
    }
}
