<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class AchievementPublicationController extends Controller
{
    public function store(Achievement $achievement): RedirectResponse
    {
        $achievement->publish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Prestasi terbit dan terlihat oleh pengunjung.']);

        return to_route('achievements.edit', $achievement);
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $achievement->unpublish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Prestasi kembali menjadi Draf dan hilang dari situs.']);

        return to_route('achievements.edit', $achievement);
    }
}
