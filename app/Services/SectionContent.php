<?php

namespace App\Services;

use App\Enums\SectionSource;
use App\Models\Achievement;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Section;
use App\Models\SiteProfile;

/**
 * Isi sebuah Bagian yang boleh dilihat pengunjung.
 */
class SectionContent
{
    /** Bagian tanpa isi dilewati di situs dan tidak ikut dinomori, walau ditampilkan. */
    public function exists(Section $section): bool
    {
        return match ($section->source) {
            SectionSource::News => $this->hasNews(),
            SectionSource::Projects => Project::query()->published()->exists(),
            SectionSource::Achievements => Achievement::query()->published()->exists(),
            SectionSource::Certificates => Certificate::query()->published()->exists(),
            SectionSource::About => SiteProfile::current()->about !== null,
            SectionSource::Custom => $section->items()->exists(),
        };
    }

    /** Kabar tersusun dari ketiga isi ini. */
    private function hasNews(): bool
    {
        return Project::query()->published()->exists()
            || Achievement::query()->published()->exists()
            || Certificate::query()->published()->exists();
    }
}
