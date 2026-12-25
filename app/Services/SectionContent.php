<?php

namespace App\Services;

use App\Enums\SectionSource;
use App\Models\Achievement;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Section;
use App\Models\SiteProfile;
use App\Support\Entry;

/**
 * Isi sebuah Bagian yang boleh dilihat pengunjung.
 */
class SectionContent
{
    public function __construct(private readonly News $news) {}

    /**
     * @return list<Entry>
     */
    public function entries(Section $section): array
    {
        $limit = $section->item_limit;

        return match ($section->source) {
            SectionSource::News => $this->news->latest($limit),
            SectionSource::Projects => array_values(Project::query()->published()->featuredFirst()->with('photos')->limit($limit)->get()
                ->map(Entry::project(...))->all()),
            SectionSource::Achievements => array_values(Achievement::query()->published()->inOrder()->with('certificate')->limit($limit)->get()
                ->map(Entry::achievement(...))->all()),
            SectionSource::Certificates => array_values(Certificate::query()->published()->newestFirst()->limit($limit)->get()
                ->map(Entry::certificate(...))->all()),
            SectionSource::About => $this->about(),
            SectionSource::Custom => array_values($section->items()->get()->map(Entry::item(...))->all()),
        };
    }

    /** Bagian tanpa isi dilewati di situs dan tidak ikut dinomori, walau ditampilkan. */
    public function exists(Section $section): bool
    {
        return $this->entries($section) !== [];
    }

    /**
     * @return list<Entry>
     */
    private function about(): array
    {
        $about = SiteProfile::current()->about;

        return $about === null ? [] : [Entry::about($about)];
    }
}
