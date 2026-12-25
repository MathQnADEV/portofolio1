<?php

namespace App\Services;

use App\Enums\Locale;
use App\Enums\SitePage;
use App\Models\SiteProfile;
use App\Support\ShownSection;
use Illuminate\Support\Collection;

/**
 * Yang sama di semua halaman lanjutan: menu, nomor halaman, dan penutup.
 */
class SiteFrame
{
    public function __construct(
        private readonly ShownSections $sections,
        private readonly News $news,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function data(Locale $locale, SitePage $current): array
    {
        $profile = SiteProfile::current();
        $sections = $this->sections->all();
        $latest = $this->news->pinned(1)[0] ?? null;

        return [
            ...$this->closing(),
            'menu' => $this->menu($sections, $current),
            'figures' => $this->figures($sections) ?: array_filter([$profile->imageDetails()['url'] ?? null]),
            'latest' => $latest === null ? null : ['title' => $latest->title, 'text' => $latest->text],
            'hasCv' => $profile->cvFor($locale) !== null,
        ];
    }

    /**
     * Dunia dan cara menghubungi Shaquille, di layar terakhir setiap halaman.
     *
     * @return array<string, mixed>
     */
    public function closing(): array
    {
        $profile = SiteProfile::current();

        return [
            'world' => $profile->worldUrls(),
            'contact' => [
                'email' => $profile->email,
                'linkedin' => $profile->linkedin_url,
                'github' => $profile->github_url,
            ],
        ];
    }

    /**
     * Menunya sama dengan nomor di halaman depan. Bagian yang sudah punya halaman sendiri menuju ke
     * sana, dan halaman yang Bagiannya sedang tidak tampil menyusul di belakang.
     *
     * @param  Collection<int, ShownSection>  $sections
     * @return list<array{title: string, subtitle: string, url: string, isCurrent: bool}>
     */
    private function menu(Collection $sections, SitePage $current): array
    {
        $home = route('site.home', ['locale' => app()->getLocale()], absolute: false);
        $menu = [];
        $listed = [];

        foreach ($sections as $shown) {
            $page = SitePage::of($shown->section->source);

            // Bagian kedua dari sumber yang sama tetap menuju tempatnya sendiri.
            if ($page !== null && in_array($page, $listed, true)) {
                $page = null;
            }

            $listed[] = $page;
            $url = $page?->url() ?? "{$home}#{$shown->anchor()}";
            $menu[] = [
                'title' => $shown->section->title,
                'subtitle' => (string) $shown->section->subtitle,
                'url' => $url,
                'isCurrent' => $url === $current->url(),
            ];
        }

        foreach (SitePage::cases() as $page) {
            if (! in_array($page, $listed, true)) {
                $menu[] = [
                    'title' => __("site.{$page->value}.title"),
                    'subtitle' => __("site.{$page->value}.subtitle"),
                    'url' => $page->url(),
                    'isCurrent' => $page->url() === $current->url(),
                ];
            }
        }

        return $menu;
    }

    /**
     * Tokoh yang boleh menemani menu.
     *
     * @param  Collection<int, ShownSection>  $sections
     * @return list<string>
     */
    private function figures(Collection $sections): array
    {
        return array_values($sections
            ->map(fn (ShownSection $shown): ?string => $shown->section->imageDetails()['url'] ?? null)
            ->filter()
            ->all());
    }
}
