import type { LocaleCode } from './locale';
import type { TranslatedText } from './project';

export type SiteProfile = {
    tagline: TranslatedText;
    about: TranslatedText;
    email: string | null;
    linkedinUrl: string | null;
    githubUrl: string | null;
};

export type Cv = {
    code: LocaleCode;
    /** Alamat unduh yang tidak pernah berubah. */
    url: string;
    file: { size: string; uploadedAt: string } | null;
};

export type World = {
    originalUrl: string;
    resultUrl: string | null;
    /** Jari-jari daratan, persen dari setengah lebar gambar asli. */
    horizon: number;
};

export type AnimeListItem = {
    id: number;
    title: string;
    site: string;
    isPublished: boolean;
};

export type AnimeDetails = {
    id: number;
    title: TranslatedText;
    reason: TranslatedText;
    officialUrl: string;
    isPublished: boolean;
};
