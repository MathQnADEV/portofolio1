import type { SiteClosing } from './page';
import type { Accent, SectionLayout, StoredImage } from './section';

/** Bentuknya sama dari sumber mana pun, lihat App\Support\Entry. */
export type Entry = {
    key: string;
    type: 'project' | 'achievement' | 'certificate' | 'item' | 'about';
    /** YYYY-MM-DD, saat isinya Terbit. */
    date: string | null;
    title: string | null;
    text: string | null;
    detail: string | null;
    image: StoredImage | null;
    /** Warna poster. */
    color: string | null;
    /** Diawali garis miring bila halamannya ada di situs ini. */
    url: string | null;
};

export type HomeSection = {
    /** Alamat di halaman ini, tanpa tanda pagar. */
    anchor: string;
    title: string;
    subtitle: string;
    layout: SectionLayout;
    accent: Accent;
    /** Tokoh. */
    figure: StoredImage | null;
    entries: Entry[];
    /** Halaman yang memuat semua isinya, bila sudah ada. */
    more: string | null;
};

export type HomeProps = SiteClosing & {
    tagline: string | null;
    photo: StoredImage | null;
    hasCv: boolean;
    news: {
        pinned: Pick<Entry, 'key' | 'type' | 'title' | 'text'>[];
        anchor: string | null;
    };
    featured: {
        name: string;
        role: string;
        cover: string | null;
        url: string;
    } | null;
    /** Hanya Bagian yang mendapat nomor. */
    sections: HomeSection[];
};
