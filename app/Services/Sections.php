<?php

namespace App\Services;

use App\Exceptions\ActionRefused;
use App\Models\Section;
use App\Models\SectionItem;

/**
 * Menghapus Bagian dan isinya beserta gambarnya, supaya file dan barisnya selalu sejalan.
 */
class Sections
{
    /** Folder untuk Tokoh dan gambar isi Bagian. */
    public const Folder = 'sections';

    public function __construct(private readonly WebImages $images) {}

    /**
     * @throws ActionRefused
     */
    public function delete(Section $section): void
    {
        $section->ensureCanBeDeleted();

        /** @var list<string|null> $paths */
        $paths = $section->items()->pluck('image_path')->push($section->image_path)->all();

        $section->delete();

        $this->images->delete($paths);
    }

    public function deleteItem(SectionItem $item): void
    {
        $item->delete();

        $this->images->delete([$item->image_path]);
    }
}
