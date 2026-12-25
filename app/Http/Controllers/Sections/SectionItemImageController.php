<?php

namespace App\Http\Controllers\Sections;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Models\Section;
use App\Models\SectionItem;
use App\Services\Sections;
use App\Services\WebImages;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class SectionItemImageController extends Controller
{
    public function __construct(private readonly WebImages $images) {}

    public function update(ImageRequest $request, Section $section, SectionItem $item): RedirectResponse
    {
        $this->images->replace($item, $request->upload(), Sections::Folder);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Gambar tersimpan.']);

        return to_route('sections.items.edit', [$section, $item]);
    }

    public function destroy(Section $section, SectionItem $item): RedirectResponse
    {
        $this->images->remove($item);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Gambar dihapus.']);

        return to_route('sections.items.edit', [$section, $item]);
    }
}
