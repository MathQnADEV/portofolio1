<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectPhoto;
use App\Support\Entry;
use Illuminate\Database\Eloquent\Collection;

/**
 * Data halaman Proyek untuk pengunjung. Yang masih Draf tidak pernah diambil.
 */
class ProjectPages
{
    /**
     * @return array<string, mixed>
     */
    public function index(): array
    {
        $projects = $this->projects();

        return [
            'projects' => $this->entries($projects),
            'notes' => $projects->isEmpty() ? [] : [
                trans_choice('site.projects.count', $projects->count()),
                $this->years($projects),
            ],
        ];
    }

    /**
     * Satu Proyek di antara Proyek lainnya, supaya tetangganya bisa ditautkan.
     *
     * @return array<string, mixed>|null
     */
    public function show(string $slug): ?array
    {
        $projects = $this->projects();
        $position = $projects->search(fn (Project $project): bool => $project->slug === $slug);

        if ($position === false) {
            return null;
        }

        $project = $projects[$position];

        return [
            'projects' => $this->entries($projects),
            'position' => $position,
            'project' => [
                'name' => $project->name,
                'year' => $project->year,
                'role' => (string) $project->role,
                'summary' => (string) $project->summary,
                'story' => (string) $project->story,
                'technologies' => $project->technologies,
                'siteUrl' => $project->site_url,
                'repoUrl' => $project->repo_url,
                'color' => $project->poster_color,
                'photos' => $project->photos->map(fn (ProjectPhoto $photo): array => $photo->details())->all(),
            ],
        ];
    }

    /**
     * @return Collection<int, Project>
     */
    private function projects(): Collection
    {
        return Project::query()->published()->featuredFirst()->with('photos')->get();
    }

    /**
     * @param  Collection<int, Project>  $projects
     * @return list<array<string, mixed>>
     */
    private function entries(Collection $projects): array
    {
        return array_values($projects->map(fn (Project $project): array => Entry::project($project)->toArray())->all());
    }

    /**
     * @param  Collection<int, Project>  $projects
     */
    private function years(Collection $projects): string
    {
        return collect([$projects->min('year'), $projects->max('year')])->unique()->implode('–');
    }
}
