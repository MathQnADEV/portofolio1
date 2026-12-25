<?php

namespace App\Http\Controllers\General;

use App\Http\Controllers\Controller;
use App\Http\Requests\CutoutImageRequest;
use App\Models\SiteProfile;
use App\Services\WebImages;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Foto Shaquille di layar pertama.
 */
class PhotoController extends Controller
{
    private const Folder = 'profile';

    public function __construct(private readonly WebImages $images) {}

    public function update(CutoutImageRequest $request): RedirectResponse
    {
        $this->images->replace(SiteProfile::current(), $request->upload(), self::Folder);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto tersimpan.']);

        return to_route('general.profile.edit');
    }

    public function destroy(): RedirectResponse
    {
        $this->images->remove(SiteProfile::current());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto dihapus.']);

        return to_route('general.profile.edit');
    }
}
