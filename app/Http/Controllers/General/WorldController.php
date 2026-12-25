<?php

namespace App\Http\Controllers\General;

use App\Http\Controllers\Controller;
use App\Http\Requests\WorldRequest;
use App\Models\SiteProfile;
use App\Services\WorldImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WorldController extends Controller
{
    public function edit(): Response
    {
        $profile = SiteProfile::current();

        return Inertia::render('general/world', [
            'world' => $profile->world_original === null ? null : [
                // Ikut berubah saat gambarnya diganti, supaya browser tidak menampilkan yang lama.
                'originalUrl' => route('general.world.original', ['v' => md5($profile->world_original)], absolute: false),
                'resultUrl' => $profile->worldUrls()['small'] ?? null,
                'horizon' => $profile->world_horizon,
            ],
        ]);
    }

    public function update(WorldRequest $request, WorldImage $world): RedirectResponse
    {
        $world->save(SiteProfile::current(), $request->integer('horizon'), $request->upload());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Dunia tersimpan untuk desktop dan HP.']);

        return to_route('general.world.edit');
    }

    /**
     * The untouched image, so the size of the land can be adjusted on it.
     */
    public function original(): StreamedResponse
    {
        $disk = Storage::disk(WorldImage::OriginalDisk);
        $path = SiteProfile::current()->world_original;

        abort_if($path === null || ! $disk->exists($path), 404);

        return $disk->response($path, headers: [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }
}
