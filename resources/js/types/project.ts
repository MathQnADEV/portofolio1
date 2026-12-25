import type { LocaleCode } from './locale';

/** Satu teks dalam tiga bahasa. Kosong berarti belum diterjemahkan. */
export type TranslatedText = Record<LocaleCode, string>;

export type ProjectListItem = {
    id: number;
    name: string;
    year: number;
    role: string;
    isPublished: boolean;
    isFeatured: boolean;
    photosCount: number;
};

export type ProjectDetails = {
    id: number;
    name: string;
    year: number;
    role: TranslatedText;
    summary: TranslatedText;
    story: TranslatedText;
    technologies: string[];
    siteUrl: string | null;
    repoUrl: string | null;
    posterColor: string;
    isFeatured: boolean;
    isPublished: boolean;
    /** Halamannya untuk pengunjung. Belum bisa dibuka selama masih Draf. */
    siteAddress: string;
};

export type ProjectPhoto = {
    id: number;
    url: string;
    width: number;
    height: number;
};
