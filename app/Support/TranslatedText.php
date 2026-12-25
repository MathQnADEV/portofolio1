<?php

namespace App\Support;

use App\Enums\Locale;
use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use JsonException;
use Stringable;

/**
 * Satu teks dalam tiga bahasa, disimpan di satu kolom JSON.
 *
 * Pasang di `casts()` sebuah model: `'summary' => TranslatedText::class`. Sebagai string, isinya
 * mengikuti bahasa halaman. Bahasa yang belum diterjemahkan menampilkan versi Indonesia.
 *
 * @implements Arrayable<string, string>
 */
final readonly class TranslatedText implements Arrayable, Castable, Stringable
{
    /**
     * @param  array<string, string>  $versions
     */
    private function __construct(private array $versions) {}

    /**
     * @param  array<array-key, mixed>  $versions  Teks per kode bahasa. Yang kosong dianggap belum diterjemahkan.
     */
    public static function from(array $versions): self
    {
        $filled = [];

        foreach (Locale::cases() as $locale) {
            $text = $versions[$locale->value] ?? null;

            if (is_string($text) && trim($text) !== '') {
                $filled[$locale->value] = trim($text);
            }
        }

        return new self($filled);
    }

    public function in(Locale $locale): string
    {
        return $this->versions[$locale->value] ?? $this->versions[Locale::Source->value] ?? '';
    }

    public function isEmpty(): bool
    {
        return $this->versions === [];
    }

    public function __toString(): string
    {
        return $this->in(Locale::tryFrom(app()->getLocale()) ?? Locale::Source);
    }

    /**
     * Ketiga versi apa adanya, untuk formulir di panel admin.
     *
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return array_merge(array_fill_keys(array_column(Locale::cases(), 'value'), ''), $this->versions);
    }

    /**
     * @param  array<array-key, mixed>  $arguments
     * @return CastsAttributes<self, self|array<array-key, mixed>>
     */
    public static function castUsing(array $arguments): CastsAttributes
    {
        return new class implements CastsAttributes
        {
            /**
             * @param  array<string, mixed>  $attributes
             *
             * @throws JsonException
             */
            public function get(Model $model, string $key, mixed $value, array $attributes): ?TranslatedText
            {
                return is_string($value)
                    ? TranslatedText::from((array) json_decode($value, true, flags: JSON_THROW_ON_ERROR))
                    : null;
            }

            /**
             * @param  array<string, mixed>  $attributes
             *
             * @throws JsonException
             */
            public function set(Model $model, string $key, mixed $value, array $attributes): ?string
            {
                $text = match (true) {
                    $value instanceof TranslatedText => $value,
                    is_array($value) => TranslatedText::from($value),
                    $value === null => null,
                    default => throw new InvalidArgumentException("Kolom {$key} harus berisi teks per bahasa."),
                };

                return $text === null || $text->isEmpty()
                    ? null
                    : json_encode(array_filter($text->toArray(), fn (string $version): bool => $version !== ''), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            }
        };
    }
}
