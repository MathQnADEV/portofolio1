<?php

namespace App\Http\Controllers\Sections;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Http\Requests\SectionRequest;
use App\Models\Section;
use App\Models\SectionItem;
use App\Services\SectionContent;
use App\Services\SectionImages;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SectionController extends Controller
{
    public function __construct(private readonly SectionContent $content) {}

    public function index(): Response
    {
        return Inertia::render('sections/index', [
            'sections' => Section::query()->inOrder()->get()->map(fn (Section $section): array => [
                'id' => $section->id,
                'title' => $section->title,
                'layout' => $section->layout->value,
                'source' => $section->source->value,
                'isPublished' => $section->isPublished(),
                'hasContent' => $this->content->exists($section),
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('sections/create');
    }

    public function store(SectionRequest $request): RedirectResponse
    {
        $section = Section::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Bagian tersimpan dan masih tersembunyi.']);

        return to_route('sections.edit', $section);
    }

    public function edit(Section $section): Response
    {
        return Inertia::render('sections/edit', [
            'section' => [
                'id' => $section->id,
                'title' => $section->title,
                'subtitle' => $section->subtitle->toArray(),
                'layout' => $section->layout->value,
                'source' => $section->source->value,
                'itemLimit' => $section->item_limit,
                'accent' => $section->accent->value,
                'isBuiltIn' => $section->is_built_in,
                'isPublished' => $section->isPublished(),
                'hasContent' => $this->content->exists($section),
                'image' => $section->imageDetails(),
            ],
            'items' => $section->items()->get()->map(fn (SectionItem $item): array => [
                'id' => $item->id,
                'title' => (string) $item->title,
                'site' => $item->url === null ? null : (string) parse_url($item->url, PHP_URL_HOST),
                'hasImage' => $item->image_path !== null,
            ]),
        ]);
    }

    public function update(SectionRequest $request, Section $section): RedirectResponse
    {
        $section->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Perubahan tersimpan.']);

        return to_route('sections.edit', $section);
    }

    public function destroy(Section $section, SectionImages $images): RedirectResponse
    {
        $images->deleteSection($section);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Bagian dihapus.']);

        return to_route('sections.index');
    }

    public function reorder(OrderRequest $request): RedirectResponse
    {
        Section::saveOrder(Section::query(), $request->ids());

        return to_route('sections.index');
    }
}
