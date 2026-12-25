<?php

namespace App\Models;

use App\Concerns\Publishable;
use App\Exceptions\ActionRefused;
use App\Services\WebImages;
use App\Support\TranslatedText;
use Database\Factories\CertificateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Sertifikat beserta Kredensialnya. Gambar dan PDF-nya dikelola oleh App\Services\Certificates.
 *
 * @property int $id
 * @property TranslatedText $name
 * @property string $issuer
 * @property Carbon $issued_on
 * @property Carbon|null $expires_on
 * @property string|null $credential_id
 * @property string|null $credential_url
 * @property string|null $image_path
 * @property int|null $image_width
 * @property int|null $image_height
 * @property string|null $pdf_path
 */
#[Fillable(['name', 'issuer', 'issued_on', 'expires_on', 'credential_id', 'credential_url'])]
class Certificate extends Model
{
    /** @use HasFactory<CertificateFactory> */
    use HasFactory, Publishable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'name' => TranslatedText::class,
            'issued_on' => 'date',
            'expires_on' => 'date',
        ];
    }

    /**
     * Prestasi yang memakai Sertifikat ini sebagai bukti.
     *
     * @return HasMany<Achievement, $this>
     */
    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    /**
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function newestFirst(Builder $query): void
    {
        $query->orderByDesc('issued_on')->orderByDesc('id');
    }

    /** Masih berlaku sampai hari terakhirnya habis, menurut waktu Makassar. */
    public function isExpired(): bool
    {
        return $this->expires_on !== null
            && $this->expires_on->toDateString() < now(config('app.display_timezone'))->toDateString();
    }

    public function imageUrl(): ?string
    {
        return $this->image_path === null ? null : Storage::disk(WebImages::Disk)->url($this->image_path);
    }

    /**
     * Prestasi yang sudah Terbit tidak boleh kehilangan satu-satunya bukti yang bisa dilihat pengunjung.
     *
     * @throws ActionRefused
     */
    public function ensureCanBeHidden(): void
    {
        if (! $this->isPublished()) {
            return;
        }

        $dependent = $this->achievements()->published()->whereNull('proof_url')->first();

        if ($dependent !== null) {
            throw new ActionRefused("Sertifikat ini satu-satunya bukti untuk Prestasi \"{$dependent->name}\". Beri Prestasi itu bukti lain dulu, atau jadikan Draf.");
        }
    }
}
