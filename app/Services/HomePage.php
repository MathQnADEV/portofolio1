<?php

namespace App\Services;

use App\Enums\Locale;
use App\Enums\SectionSource;
use App\Models\Project;
use App\Models\Section;
use App\Models\SiteProfile;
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
            'news' => [
                'pinned' => $this->news->pinned(self::PinnedNews),
                'anchor' => $this->anchorOf(SectionSource::News, $sections),
            ],
            'featured' => $this->featured($this->anchorOf(SectionSource::Projects, $sections)),
            'sections' => $sections->map(fn (Section $section): array => [
                'anchor' => $this->anchor($section),
                'title' => $section->title,
                'subtitle' => (string) $section->subtitle,
                'figure' => $section->imageDetails()['url'] ?? null,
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
     * Bagian yang mendapat nomor, dari atas ke bawah.
     *
     * @return Collection<int, Section>
     */
    private function sections(): Collection
    {
        return Section::query()->published()->inOrder()->get()->toBase()
            ->filter($this->content->exists(...))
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
     * @param  Collection<int, Section>  $sections
     */
    private function anchorOf(SectionSource $source, Collection $sections): ?string
    {
        $section = $sections->first(fn (Section $section): bool => $section->source === $source);

        return $section === null ? null : $this->anchor($section);
    }
}
