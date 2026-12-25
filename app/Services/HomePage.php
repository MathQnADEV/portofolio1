<?php

namespace App\Services;

use App\Enums\Locale;
use App\Enums\SectionSource;
use App\Models\Project;
use App\Models\Section;
use App\Models\SiteProfile;
use App\Support\Entry;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Satu-satunya tempat yang menyusun data halaman depan, supaya isi Draf tidak mungkin ikut terkirim.
 */
class HomePage
{
    /** Tempat di kanan layar pertama hanya cukup untuk dua. */
    private const PinnedNews = 2;

    public function __construct(
        private readonly News $news,
        private readonly SectionContent $content,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function data(Locale $locale): array
    {
        $profile = SiteProfile::current();
        $sections = $this->sections();

        return [
            'tagline' => $profile->tagline === null ? null : (string) $profile->tagline,
            'photo' => $profile->imageDetails(),
            'world' => $profile->worldUrls(),
            'hasCv' => $profile->cvFor($locale) !== null,
            'contact' => [
                'email' => $profile->email,
                'linkedin' => $profile->linkedin_url,
                'github' => $profile->github_url,
            ],
            'news' => [
                'pinned' => array_map(
                    fn (Entry $entry): array => Arr::only($entry->toArray(), ['key', 'type', 'title', 'text']),
                    $this->news->pinned(self::PinnedNews),
                ),
                'anchor' => $this->anchorOf(SectionSource::News, $sections),
            ],
            'featured' => $this->featured($this->anchorOf(SectionSource::Projects, $sections)),
            'sections' => $sections->map(fn (array $shown): array => [
                'anchor' => $this->anchor($shown['section']),
                'title' => $shown['section']->title,
                'subtitle' => (string) $shown['section']->subtitle,
                'layout' => $shown['section']->layout->value,
                'accent' => $shown['section']->accent->value,
                'figure' => $shown['section']->imageDetails(),
                'entries' => array_map(fn (Entry $entry): array => $entry->toArray(), $shown['entries']),
            ]),
        ];
    }

    /**
     * Proyek unggulan teratas.
     *
     * @return array{name: string, role: string, cover: string|null, anchor: string|null}|null
     */
    private function featured(?string $anchor): ?array
    {
        $project = Project::query()->published()->where('is_featured', true)->inOrder()->first();

        return $project === null ? null : [
            'name' => $project->name,
            'role' => (string) $project->role,
            'cover' => $project->photos()->first()?->url(),
            'anchor' => $anchor,
        ];
    }

    /**
     * Bagian yang mendapat nomor beserta isinya, dari atas ke bawah.
     *
     * @return Collection<int, array{section: Section, entries: non-empty-list<Entry>}>
     */
    private function sections(): Collection
    {
        return Section::query()->published()->inOrder()->get()->toBase()
            ->map(fn (Section $section): array => ['section' => $section, 'entries' => $this->content->entries($section)])
            ->filter(fn (array $shown): bool => $shown['entries'] !== [])
            ->values();
    }

    /** Alamat sebuah Bagian di halaman ini. Id-nya ikut, karena dua Bagian boleh berjudul sama. */
    private function anchor(Section $section): string
    {
        return Str::slug("{$section->title} {$section->id}");
    }

    /**
     * Bagian pertama yang isinya dari sumber ini.
     *
     * @param  Collection<int, array{section: Section, entries: non-empty-list<Entry>}>  $sections
     */
    private function anchorOf(SectionSource $source, Collection $sections): ?string
    {
        $shown = $sections->first(fn (array $shown): bool => $shown['section']->source === $source);

        return $shown === null ? null : $this->anchor($shown['section']);
    }
}
