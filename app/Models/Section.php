<?php

namespace App\Models;

use App\Concerns\HasImage;
use App\Concerns\Publishable;
use App\Concerns\Sortable;
use App\Enums\Accent;
use App\Enums\SectionLayout;
use App\Enums\SectionSource;
use App\Exceptions\ActionRefused;
use App\Support\TranslatedText;
use Database\Factories\SectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu Bagian di halaman depan. Terbit berarti ditampilkan, dan Draf berarti disembunyikan.
 *
 * Gambarnya adalah Tokoh yang menemani Bagian ini, dikelola oleh App\Services\SectionImages.
 *
 * @property int $id
 * @property string $title
 * @property TranslatedText $subtitle
 * @property SectionLayout $layout
 * @property SectionSource $source
 * @property int $item_limit
 * @property Accent $accent
 * @property bool $is_built_in
 */
#[Fillable(['title', 'subtitle', 'layout', 'source', 'item_limit', 'accent'])]
class Section extends Model
{
    /** @use HasFactory<SectionFactory> */
    use HasFactory, HasImage, Publishable, Sortable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtitle' => TranslatedText::class,
            'layout' => SectionLayout::class,
            'source' => SectionSource::class,
            'item_limit' => 'integer',
            'accent' => Accent::class,
            'is_built_in' => 'boolean',
        ];
    }

    /**
     * Isi yang ditulis sendiri. Tetap tersimpan walau sumber isinya diganti.
     *
     * @return HasMany<SectionItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(SectionItem::class)->inOrder();
    }

    /** Dari bawah, supaya tidak menggeser nomor Bagian yang sudah ada. */
    protected function initialPosition(): int
    {
        return (int) self::query()->max('position') + 1;
    }

    /**
     * @throws ActionRefused
     */
    public function ensureCanBeDeleted(): void
    {
        if ($this->is_built_in) {
            throw new ActionRefused("{$this->title} adalah Bagian bawaan, jadi tidak bisa dihapus. Sembunyikan saja.");
        }
    }
}
