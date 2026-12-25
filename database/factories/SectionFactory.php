<?php

namespace Database\Factories;

use App\Enums\Accent;
use App\Enums\SectionLayout;
use App\Enums\SectionSource;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Section>
 */
class SectionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->word(),
            'subtitle' => ['id' => fake()->sentence(2)],
            'layout' => SectionLayout::Story,
            'source' => SectionSource::Custom,
            'accent' => Accent::Ember,
        ];
    }

    public function published(): static
    {
        return $this->state(['published_at' => now()]);
    }
}
