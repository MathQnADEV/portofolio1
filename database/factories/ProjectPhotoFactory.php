<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\ProjectPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ProjectPhoto>
 */
class ProjectPhotoFactory extends Factory
{
    /**
     * Hanya barisnya. Untuk foto dengan file sungguhan, pakai App\Services\ProjectPhotos.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'path' => 'projects/'.Str::random(40).'.webp',
            'width' => 1600,
            'height' => 900,
            'position' => 1,
        ];
    }
}
