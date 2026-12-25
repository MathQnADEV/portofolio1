<?php

namespace App\Http\Controllers;

use App\Http\Requests\AchievementRequest;
use App\Http\Requests\OrderRequest;
use App\Models\Achievement;
use App\Models\Certificate;
use App\Services\WebImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class AchievementController extends Controller
{
    /**
     * Show all achievements in the order visitors will see them.
     */
    public function index(): Response
    {
        return Inertia::render('achievements/index', [
            'achievements' => Achievement::query()
                ->inOrder()
                ->with('certificate')
                ->get()
                ->map(fn (Achievement $achievement): array => [
                    'id' => $achievement->id,
                    'name' => (string) $achievement->name,
                    'result' => (string) $achievement->result,
                    'organizer' => $achievement->organizer,
                    'year' => $achievement->year,
                    'hasProof' => $achievement->hasVisibleProof(),
                    'isPublished' => $achievement->isPublished(),
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('achievements/create', ['certificates' => $this->certificates()]);
    }

    public function store(AchievementRequest $request): RedirectResponse
    {
        $achievement = Achievement::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Prestasi tersimpan sebagai Draf.']);

        return to_route('achievements.edit', $achievement);
    }

    public function edit(Achievement $achievement): Response
    {
        return Inertia::render('achievements/edit', [
            'achievement' => [
                'id' => $achievement->id,
                'name' => $achievement->name->toArray(),
                'result' => $achievement->result->toArray(),
                'organizer' => $achievement->organizer,
                'year' => $achievement->year,
                'isTeam' => $achievement->is_team,
                'certificateId' => $achievement->certificate_id,
                'proofUrl' => $achievement->proof_url,
                'isPinned' => $achievement->is_pinned,
                'isPublished' => $achievement->isPublished(),
            ],
            'image' => $achievement->imageDetails(),
            'certificates' => $this->certificates(),
        ]);
    }

    public function update(AchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        $achievement->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Perubahan tersimpan.']);

        return to_route('achievements.edit', $achievement);
    }

    public function destroy(Achievement $achievement, WebImages $images): RedirectResponse
    {
        $achievement->delete();
        $images->delete([$achievement->image_path]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Prestasi dihapus.']);

        return to_route('achievements.index');
    }

    public function reorder(OrderRequest $request): RedirectResponse
    {
        Achievement::saveOrder(Achievement::query(), $request->ids());

        return to_route('achievements.index');
    }

    /**
     * Certificates that can be picked as proof.
     *
     * @return Collection<int, array{id: int, name: string, isPublished: bool}>
     */
    private function certificates(): Collection
    {
        return Certificate::query()->newestFirst()->get()->toBase()->map(fn (Certificate $certificate): array => [
            'id' => $certificate->id,
            'name' => "{$certificate->name} ({$certificate->issuer})",
            'isPublished' => $certificate->isPublished(),
        ]);
    }
}
