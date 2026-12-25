export type LocaleCode = 'id' | 'en' | 'ja';

export type LocaleOption = {
    code: LocaleCode;
    /** Tulisan di tombol, misalnya JP. */
    label: string;
    /** Nama bahasa menurut penuturnya. */
    name: string;
    /** Halaman yang sedang dibuka, dalam bahasa ini. */
    url: string;
};

/** Hanya dikirim ke halaman publik, lihat SetLocale.php. */
export type LocaleProps = {
    current: LocaleCode;
    options: LocaleOption[];
};

/** Isi `lang/{bahasa}/site.php`. */
export type Translations = { [key: string]: string | Translations };
