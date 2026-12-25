<?php

namespace App\Http\Controllers\Sections;

use App\Http\Controllers\Controller;
use App\Http\Requests\CutoutImageRequest;
use App\Models\Section;
use App\Services\Sections;
use App\Services\WebImages;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

/**
 * Tokoh yang menemani sebuah Bagian.
 */
class SectionImageController extends Controller
{
    public function __construct(private readonly WebImages $images) {}

    public function update(CutoutImageRequest $request, Section $section): RedirectResponse
    {
        $this->images->replace($section, $request->upload(), Sections::Folder);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tokoh tersimpan.']);

        return to_route('sections.edit', $section);
    }

    public function destroy(Section $section): RedirectResponse
    {
        $this->images->remove($section);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tokoh dihapus.']);

        return to_route('sections.edit', $section);
    }
}
