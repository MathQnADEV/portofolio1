<?php

namespace App\Enums;

use Illuminate\Http\Request;

/**
 * Bahasa situs. Nilainya dipakai di alamat, di folder `lang`, dan di atribut `lang` halaman.
 */
enum Locale: string
{
    case Indonesian = 'id';
    case English = 'en';
    case Japanese = 'ja';

    /** Bahasa yang ditulis Shaquille. Dua bahasa lainnya diterjemahkan dari sini. */
    public const Source = self::Indonesian;

    /** Dipakai bila bahasa pengunjung tidak kita sediakan. */
    public const Fallback = self::English;

    /** Diisi browser saat pengunjung memilih bahasa, lihat locale-switcher.tsx. */
    public const Cookie = 'locale';

    /**
     * Bahasa untuk pengunjung ini: dari alamatnya, lalu pilihan terakhirnya, lalu bahasa browsernya.
     */
    public static function forRequest(Request $request): self
    {
        $chosen = $request->cookie(self::Cookie);

        return self::tryFrom((string) $request->segment(1))
            ?? (is_string($chosen) ? self::tryFrom($chosen) : null)
            ?? self::fromBrowser($request);
    }

    private static function fromBrowser(Request $request): self
    {
        // Bila tidak ada yang cocok, Symfony mengembalikan bahasa pertama di daftar ini.
        $available = array_unique([self::Fallback->value, ...array_column(self::cases(), 'value')]);

        return self::from((string) $request->getPreferredLanguage($available));
    }

    /** Tulisan di tombol ganti bahasa. */
    public function label(): string
    {
        return $this === self::Japanese ? 'JP' : strtoupper($this->value);
    }

    /** Nama bahasa menurut penuturnya. */
    public function nativeName(): string
    {
        return match ($this) {
            self::Indonesian => 'Bahasa Indonesia',
            self::English => 'English',
            self::Japanese => '日本語',
        };
    }
}
