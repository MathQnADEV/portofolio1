<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ExperiencePublicationController extends Controller
{
    public function store(Experience $experience): RedirectResponse
    {
        $experience->publish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pengalaman terbit dan terlihat oleh pengunjung.']);

        return to_route('experiences.edit', $experience);
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->unpublish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pengalaman kembali menjadi Draf dan hilang dari situs.']);

        return to_route('experiences.edit', $experience);
    }
}
