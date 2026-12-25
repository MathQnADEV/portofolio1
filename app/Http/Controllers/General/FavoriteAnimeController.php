<?php

namespace App\Http\Controllers\General;

use App\Http\Controllers\Controller;
use App\Http\Requests\FavoriteAnimeRequest;
use App\Http\Requests\OrderRequest;
use App\Models\FavoriteAnime;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class FavoriteAnimeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('general/animes/index', [
            'animes' => FavoriteAnime::query()->inOrder()->get()->map(fn (FavoriteAnime $anime): array => [
                'id' => $anime->id,
                'title' => (string) $anime->title,
                'site' => (string) parse_url($anime->official_url, PHP_URL_HOST),
                'isPublished' => $anime->isPublished(),
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('general/animes/create');
    }

    public function store(FavoriteAnimeRequest $request): RedirectResponse
    {
        $anime = FavoriteAnime::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Anime tersimpan sebagai Draf.']);

        return to_route('general.animes.edit', $anime);
    }

    public function edit(FavoriteAnime $anime): Response
    {
        return Inertia::render('general/animes/edit', [
            'anime' => [
                'id' => $anime->id,
                'title' => $anime->title->toArray(),
                'reason' => $anime->reason->toArray(),
                'officialUrl' => $anime->official_url,
                'isPublished' => $anime->isPublished(),
            ],
        ]);
    }

    public function update(FavoriteAnimeRequest $request, FavoriteAnime $anime): RedirectResponse
    {
        $anime->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Perubahan tersimpan.']);

        return to_route('general.animes.edit', $anime);
    }

    public function destroy(FavoriteAnime $anime): RedirectResponse
    {
        $anime->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Anime dihapus.']);

        return to_route('general.animes.index');
    }

    public function reorder(OrderRequest $request): RedirectResponse
    {
        FavoriteAnime::saveOrder(FavoriteAnime::query(), $request->ids());

        return to_route('general.animes.index');
    }
}
