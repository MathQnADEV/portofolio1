<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Http\Requests\ProjectPhotoRequest;
use App\Models\Project;
use App\Models\ProjectPhoto;
use App\Services\ProjectPhotos;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ProjectPhotoController extends Controller
{
    public function __construct(private readonly ProjectPhotos $photos) {}

    public function store(ProjectPhotoRequest $request, Project $project): RedirectResponse
    {
        $uploads = $request->photos();

        $this->photos->add($project, $uploads);

        Inertia::flash('toast', ['type' => 'success', 'message' => count($uploads).' foto ditambahkan.']);

        return to_route('projects.edit', $project);
    }

    public function destroy(Project $project, ProjectPhoto $photo): RedirectResponse
    {
        $this->photos->remove($photo);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto dihapus.']);

        return to_route('projects.edit', $project);
    }

    public function reorder(OrderRequest $request, Project $project): RedirectResponse
    {
        ProjectPhoto::saveOrder($project->photos(), $request->ids());

        return to_route('projects.edit', $project);
    }
}
