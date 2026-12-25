<?php

namespace App\Http\Controllers;

use App\Enums\Locale;
use App\Http\Requests\OrderRequest;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectPhoto;
use App\Services\ProjectPhotos;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Show all projects in the order visitors will see them.
     */
    public function index(): Response
    {
        return Inertia::render('projects/index', [
            'projects' => Project::query()
                ->inOrder()
                ->withCount('photos')
                ->get()
                ->map(fn (Project $project): array => [
                    'id' => $project->id,
                    'name' => $project->name,
                    'year' => $project->year,
                    'role' => (string) $project->role,
                    'isPublished' => $project->isPublished(),
                    'isFeatured' => $project->is_featured,
                    'photosCount' => (int) $project->getAttribute('photos_count'),
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('projects/create');
    }

    /**
     * Store a new project as a draft, then continue with its photos.
     */
    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = Project::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Proyek tersimpan sebagai Draf. Sekarang tambahkan fotonya.']);

        return to_route('projects.edit', $project);
    }

    public function edit(Project $project): Response
    {
        return Inertia::render('projects/edit', [
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
                'year' => $project->year,
                'role' => $project->role->toArray(),
                'summary' => $project->summary->toArray(),
                'story' => $project->story->toArray(),
                'technologies' => $project->technologies,
                'siteUrl' => $project->site_url,
                'repoUrl' => $project->repo_url,
                'posterColor' => $project->poster_color,
                'isFeatured' => $project->is_featured,
                'isPublished' => $project->isPublished(),
                'siteAddress' => route('site.projects.show', ['locale' => Locale::Source, 'slug' => $project->slug]),
            ],
            'photos' => $project->photos->map(fn (ProjectPhoto $photo): array => [
                'id' => $photo->id,
                'url' => $photo->url(),
                'width' => $photo->width,
                'height' => $photo->height,
            ]),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Perubahan tersimpan.']);

        return to_route('projects.edit', $project);
    }

    /**
     * Delete the project together with its photo files.
     */
    public function destroy(Project $project, ProjectPhotos $photos): RedirectResponse
    {
        $photos->deleteProject($project);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Proyek {$project->name} dihapus."]);

        return to_route('projects.index');
    }

    public function reorder(OrderRequest $request): RedirectResponse
    {
        Project::saveOrder(Project::query(), $request->ids());

        return to_route('projects.index');
    }
}
