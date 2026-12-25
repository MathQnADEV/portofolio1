<?php

namespace App\Services;

use App\Enums\Locale;
use App\Enums\SectionSource;
use App\Enums\SitePage;
use App\Models\Project;
use App\Models\SiteProfile;
use App\Support\Entry;
use App\Support\ShownSection;
use Illuminate\Support\Arr;

/**
 * Satu-satunya tempat yang menyusun data halaman depan, supaya isi Draf tidak mungkin ikut terkirim.
 */
class HomePage
{
    /** Tempat di kanan layar pertama hanya cukup untuk dua. */
    private const PinnedNews = 2;

    public function __construct(
        private readonly News $news,
        private readonly ShownSections $sections,
        private readonly SiteFrame $frame,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function data(Locale $locale): array
    {
        $profile = SiteProfile::current();
        $sections = $this->sections->all();

        return [
            ...$this->frame->closing(),
            'tagline' => $profile->tagline === null ? null : (string) $profile->tagline,
            'photo' => $profile->imageDetails(),
            'hasCv' => $profile->cvFor($locale) !== null,
            'news' => [
                'pinned' => array_map(
                    fn (Entry $entry): array => Arr::only($entry->toArray(), ['key', 'type', 'title', 'text']),
                    $this->news->pinned(self::PinnedNews),
                ),
                'anchor' => $sections
                    ->first(fn (ShownSection $shown): bool => $shown->section->source === SectionSource::News)
                    ?->anchor(),
            ],
            'featured' => $this->featured(),
            'sections' => $sections->map(fn (ShownSection $shown): array => [
                'anchor' => $shown->anchor(),
                'title' => $shown->section->title,
                'subtitle' => (string) $shown->section->subtitle,
                'layout' => $shown->section->layout->value,
                'accent' => $shown->section->accent->value,
                'figure' => $shown->section->imageDetails(),
                'entries' => array_map(fn (Entry $entry): array => $entry->toArray(), $shown->entries),
                'more' => SitePage::of($shown->section->source)?->url(),
            ]),
        ];
    }

    /**
     * Proyek unggulan teratas.
     *
     * @return array{name: string|null, role: string|null, cover: string|null, url: string|null}|null
     */
    private function featured(): ?array
    {
        $project = Project::query()->published()->where('is_featured', true)->inOrder()->with('photos')->first();

        if ($project === null) {
            return null;
        }

        $entry = Entry::project($project);

        return [
            'name' => $entry->title,
            'role' => $entry->text,
            'cover' => $entry->image['url'] ?? null,
            'url' => $entry->url,
        ];
    }
}
