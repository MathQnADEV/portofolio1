<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ExperienceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('experiences/index', [
            'experiences' => Experience::query()->newestFirst()->get()->map(fn (Experience $experience): array => [
                'id' => $experience->id,
                'place' => $experience->place,
                'role' => (string) $experience->role,
                'startedOn' => $experience->started_on->translatedFormat('M Y'),
                'endedOn' => $experience->ended_on?->translatedFormat('M Y'),
                'isPublished' => $experience->isPublished(),
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('experiences/create');
    }

    public function store(ExperienceRequest $request): RedirectResponse
    {
        $experience = Experience::query()->create($request->details());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pengalaman tersimpan sebagai Draf.']);

        return to_route('experiences.edit', $experience);
    }

    public function edit(Experience $experience): Response
    {
        return Inertia::render('experiences/edit', [
            'experience' => [
                'id' => $experience->id,
                'place' => $experience->place,
                'role' => $experience->role->toArray(),
                'story' => $experience->story->toArray(),
                'startedOn' => $experience->started_on->format('Y-m'),
                'endedOn' => $experience->ended_on?->format('Y-m'),
                'isCurrent' => $experience->isCurrent(),
                'isPublished' => $experience->isPublished(),
            ],
        ]);
    }

    public function update(ExperienceRequest $request, Experience $experience): RedirectResponse
    {
        $experience->update($request->details());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Perubahan tersimpan.']);

        return to_route('experiences.edit', $experience);
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pengalaman dihapus.']);

        return to_route('experiences.index');
    }
}
