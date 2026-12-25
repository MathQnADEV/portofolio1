<?php

namespace App\Services;

use App\Models\Section;
use App\Support\ShownSection;
use Illuminate\Support\Collection;

/**
 * Bagian yang bisa dilihat pengunjung, dari atas ke bawah. Yang tidak punya isi dilewati.
 */
class ShownSections
{
    public function __construct(private readonly SectionContent $content) {}

    /**
     * @return Collection<int, ShownSection>
     */
    public function all(): Collection
    {
        $shown = [];

        foreach (Section::query()->published()->inOrder()->get() as $section) {
            $entries = $this->content->entries($section);

            if ($entries !== []) {
                $shown[] = new ShownSection($section, $entries);
            }
        }

        return new Collection($shown);
    }
}
