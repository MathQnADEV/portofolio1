<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Status punya alamat sendiri, supaya tidak bisa ikut berubah lewat formulir isi.
 */
class ProjectPublicationController extends Controller
{
    public function store(Project $project): RedirectResponse
    {
        $project->publish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Proyek terbit dan terlihat oleh pengunjung.']);

        return to_route('projects.edit', $project);
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->unpublish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Proyek kembali menjadi Draf dan hilang dari situs.']);

        return to_route('projects.edit', $project);
    }
}
