import type { TranslatedText } from './project';

export type SectionLayout = 'list' | 'story' | 'cards' | 'posters';

export type SectionSource =
    | 'news'
    | 'projects'
    | 'achievements'
    | 'certificates'
    | 'about'
    | 'custom';

export type Accent = 'bara' | 'salju' | 'kuningan' | 'bata' | 'daun';

export type StoredImage = {
    url: string;
    width: number | null;
    height: number | null;
};

export type SectionListItem = {
    id: number;
    title: string;
    layout: SectionLayout;
    source: SectionSource;
    isPublished: boolean;
    /** Bagian tanpa isi yang Terbit dilewati di situs. */
    hasContent: boolean;
};

export type SectionDetails = {
    id: number;
    title: string;
    subtitle: TranslatedText;
    layout: SectionLayout;
    source: SectionSource;
    itemLimit: number;
    accent: Accent;
    isBuiltIn: boolean;
    isPublished: boolean;
    hasContent: boolean;
    /** Tokoh. */
    image: StoredImage | null;
};

export type SectionItemListItem = {
    id: number;
    title: string;
    site: string | null;
    hasImage: boolean;
};

export type SectionItemDetails = {
    id: number;
    title: TranslatedText;
    text: TranslatedText | null;
    url: string | null;
    image: StoredImage | null;
};
