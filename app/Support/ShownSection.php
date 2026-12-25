<?php

namespace App\Support;

use App\Models\Section;
use Illuminate\Support\Str;

/**
 * Bagian yang mendapat nomor di halaman depan, beserta isinya.
 */
final readonly class ShownSection
{
    /**
     * @param  non-empty-list<Entry>  $entries
     */
    public function __construct(
        public Section $section,
        public array $entries,
    ) {}

    /** Alamatnya di halaman depan, tanpa tanda pagar. Id-nya ikut, karena dua Bagian boleh berjudul sama. */
    public function anchor(): string
    {
        return Str::slug("{$this->section->title} {$this->section->id}");
    }
}
