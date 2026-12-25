<?php

namespace App\Models;

use App\Concerns\HasImage;
use App\Concerns\Sortable;
use App\Support\TranslatedText;
use Database\Factories\SectionItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu isi yang ditulis sendiri di sebuah Bagian. Tidak punya status, jadi ikut tampil bersama Bagiannya.
 *
 * @property int $id
 * @property int $section_id
 * @property TranslatedText $title
 * @property TranslatedText|null $text
 * @property string|null $url
 * @property-read Section $section
 */
#[Fillable(['title', 'text', 'url'])]
class SectionItem extends Model
{
    /** @use HasFactory<SectionItemFactory> */
    use HasFactory, HasImage, Sortable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'title' => TranslatedText::class,
            'text' => TranslatedText::class,
        ];
    }

    /**
     * @return BelongsTo<Section, $this>
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    protected function initialPosition(): int
    {
        return (int) self::query()->where('section_id', $this->section_id)->max('position') + 1;
    }
}
