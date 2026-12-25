<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageRequest;
use App\Models\Achievement;
use App\Services\WebImages;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Gambar sebuah Prestasi, untuk yang buktinya bukan Sertifikat.
 */
class AchievementImageController extends Controller
{
    private const Folder = 'achievements';

    public function __construct(private readonly WebImages $images) {}

    public function update(ImageRequest $request, Achievement $achievement): RedirectResponse
    {
        $this->images->replace($achievement, $request->upload(), self::Folder);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Gambar tersimpan.']);

        return to_route('achievements.edit', $achievement);
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $this->images->remove($achievement);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Gambar dihapus.']);

        return to_route('achievements.edit', $achievement);
    }
}
