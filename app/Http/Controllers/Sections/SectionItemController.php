<?php

namespace App\Http\Controllers\Sections;

use App\Enums\SectionSource;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Http\Requests\SectionItemRequest;
use App\Models\Section;
use App\Models\SectionItem;
use App\Services\SectionImages;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SectionItemController extends Controller
{
    public function create(Section $section): Response
    {
        $this->ensureWrittenByHand($section);

        return Inertia::render('sections/items/create', ['section' => $section->only(['id', 'title'])]);
    }

    public function store(SectionItemRequest $request, Section $section): RedirectResponse
    {
        $this->ensureWrittenByHand($section);

        $item = $section->items()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Isi tersimpan. Sekarang bisa diberi gambar.']);

        return to_route('sections.items.edit', [$section, $item]);
    }

    public function edit(Section $section, SectionItem $item): Response
    {
        return Inertia::render('sections/items/edit', [
            'section' => $section->only(['id', 'title']),
            'item' => [
                'id' => $item->id,
                'title' => $item->title->toArray(),
                'text' => $item->text?->toArray(),
                'url' => $item->url,
                'image' => $item->imageDetails(),
            ],
        ]);
    }

    public function update(SectionItemRequest $request, Section $section, SectionItem $item): RedirectResponse
    {
        $item->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Perubahan tersimpan.']);

        return to_route('sections.items.edit', [$section, $item]);
    }

    public function destroy(Section $section, SectionItem $item, SectionImages $images): RedirectResponse
    {
        $images->deleteItem($item);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Isi dihapus.']);

        return to_route('sections.edit', $section);
    }

    public function reorder(OrderRequest $request, Section $section): RedirectResponse
    {
        SectionItem::saveOrder($section->items(), $request->ids());

        return to_route('sections.edit', $section);
    }

    /** Isi Bagian yang diambil dari Proyek dan sejenisnya diatur di menunya masing-masing. */
    private function ensureWrittenByHand(Section $section): void
    {
        abort_unless($section->source === SectionSource::Custom, 404);
    }
}
