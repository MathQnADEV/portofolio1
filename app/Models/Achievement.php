<?php

namespace App\Models;

use App\Concerns\HasImage;
use App\Concerns\Publishable;
use App\Concerns\Sortable;
use App\Exceptions\ActionRefused;
use App\Support\TranslatedText;
use Database\Factories\AchievementFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Hasil lomba atau pengakuan. Buktinya sebuah Sertifikat, tautan, atau keduanya.
 *
 * @property int $id
 * @property TranslatedText $name
 * @property TranslatedText $result
 * @property string $organizer
 * @property int $year
 * @property bool $is_team
 * @property bool $is_pinned
 * @property int|null $certificate_id
 * @property string|null $proof_url
 * @property-read Certificate|null $certificate
 */
#[Fillable(['name', 'result', 'organizer', 'year', 'is_team', 'is_pinned', 'certificate_id', 'proof_url'])]
class Achievement extends Model
{
    /** @use HasFactory<AchievementFactory> */
    use HasFactory, HasImage, Publishable, Sortable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'name' => TranslatedText::class,
            'result' => TranslatedText::class,
            'year' => 'integer',
            'is_team' => 'boolean',
            'is_pinned' => 'boolean',
            'certificate_id' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Certificate, $this>
     */
    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    /**
     * Gambar untuk pengunjung: miliknya sendiri, atau gambar Sertifikatnya bila sudah Terbit.
     *
     * @return array{url: string, width: int|null, height: int|null}|null
     */
    public function cardImage(): ?array
    {
        return $this->imageDetails()
            ?? ($this->certificate?->isPublished() === true ? $this->certificate->imageDetails() : null);
    }

    /** Sertifikat yang masih Draf bukan bukti, karena pengunjung tidak bisa melihatnya. */
    public function hasVisibleProof(): bool
    {
        return $this->proof_url !== null || $this->certificate?->isPublished() === true;
    }

    /**
     * @throws ActionRefused
     */
    protected function ensureCanBePublished(): void
    {
        if (! $this->hasVisibleProof()) {
            throw new ActionRefused('Prestasi ini belum punya bukti yang bisa dilihat pengunjung. Isi tautannya, atau pilih Sertifikat yang sudah Terbit.');
        }
    }
}
