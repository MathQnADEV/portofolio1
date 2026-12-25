import type { Entry } from './home';
import type { StoredImage } from './section';

/** Satu baris menu, lihat App\Services\SiteFrame. */
export type MenuItem = {
    title: string;
    subtitle: string;
    /** Halaman lain, atau `#bagian` di halaman yang sama. */
    url: string;
    isCurrent?: boolean;
};

/** Layar terakhir setiap halaman. */
export type SiteClosing = {
    world: { large: string; small: string } | null;
    contact: {
        email: string | null;
        linkedin: string | null;
        github: string | null;
    };
};

/** Yang sama di semua halaman lanjutan. */
export type SiteFrame = SiteClosing & {
    menu: MenuItem[];
    /** Alamat gambar Tokoh yang boleh menemani menu. */
    figures: string[];
    /** Kabar terbaru yang disematkan. */
    latest: { title: string | null; text: string | null } | null;
    hasCv: boolean;
};

export type ProjectListProps = {
    frame: SiteFrame;
    projects: Entry[];
    notes: string[];
};

export type ProjectPageProps = {
    closing: SiteClosing;
    project: {
        name: string;
        year: number;
        role: string;
        summary: string;
        story: string;
        technologies: string[];
        siteUrl: string | null;
        repoUrl: string | null;
        /** Warna poster, `#rrggbb`. */
        color: string;
        photos: StoredImage[];
    };
    /** Semua Proyek yang Terbit, supaya tetangganya bisa ditautkan. */
    projects: Entry[];
    /** Tempat Proyek ini di `projects`, mulai dari nol. */
    position: number;
};
