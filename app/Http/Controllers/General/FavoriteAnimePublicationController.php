<?php

namespace App\Http\Controllers\General;

use App\Http\Controllers\Controller;
use App\Models\FavoriteAnime;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class FavoriteAnimePublicationController extends Controller
{
    public function store(FavoriteAnime $anime): RedirectResponse
    {
        $anime->publish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Anime terbit dan terlihat oleh pengunjung.']);

        return to_route('general.animes.edit', $anime);
    }

    public function destroy(FavoriteAnime $anime): RedirectResponse
    {
        $anime->unpublish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Anime kembali menjadi Draf dan hilang dari situs.']);

        return to_route('general.animes.edit', $anime);
    }
}
