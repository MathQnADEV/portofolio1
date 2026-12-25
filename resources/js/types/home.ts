import type { StoredImage } from './section';

export type NewsEntry = {
    key: string;
    type: 'achievement' | 'certificate';
    title: string;
    text: string;
};

export type HomeSection = {
    /** Alamat di halaman ini, tanpa tanda pagar. */
    anchor: string;
    title: string;
    subtitle: string;
    /** Alamat gambar Tokoh. */
    figure: string | null;
};

export type HomeProps = {
    tagline: string | null;
    photo: StoredImage | null;
    world: { large: string; small: string } | null;
    hasCv: boolean;
    news: { pinned: NewsEntry[]; anchor: string | null };
    featured: {
        name: string;
        role: string;
        cover: string | null;
        anchor: string | null;
    } | null;
    /** Hanya Bagian yang mendapat nomor. */
    sections: HomeSection[];
};
