<?php

namespace App\Enums;

/**
 * Halaman lanjutan yang sudah ada, menurut urutannya di menu.
 *
 * Halaman baru cukup ditambahkan di sini dan di `lang/{bahasa}/site.php`, lalu masuk ke menu sendiri.
 */
enum SitePage: string
{
    case Projects = 'projects';

    public static function of(SectionSource $source): ?self
    {
        foreach (self::cases() as $page) {
            if ($page->source() === $source) {
                return $page;
            }
        }

        return null;
    }

    /** Sumber isi yang sama di halaman depan. Bagiannya memberi halaman ini judul dan nomor. */
    public function source(): SectionSource
    {
        return match ($this) {
            self::Projects => SectionSource::Projects,
        };
    }

    public function url(): string
    {
        return route("site.{$this->value}.index", ['locale' => app()->getLocale()], absolute: false);
    }
}
