import { Link } from '@inertiajs/react';
import { PosterFace, posterColours } from '@/components/site/poster-face';
import type { Entry } from '@/types';

/** Isi yang punya halaman sendiri, dengan nomornya di daftar lengkap. */
export type GridEntry = { entry: Entry; number: number };

type Props = {
    items: GridEntry[];
    /** Tiga kolom yang lebih pendek, untuk di bawah isi lain. */
    isSmall?: boolean;
};

/** Kotak berwarna tanpa jarak, masing-masing dengan poster yang bisa diangkat. */
export function PosterGrid({ items, isSmall = false }: Props) {
    const Name = isSmall ? 'h3' : 'h2';

    return (
        <ul className="poster-grid" data-small={isSmall || undefined}>
            {items.map(({ entry, number }, index) => (
                <li key={entry.key}>
                    <Link
                        href={entry.url ?? ''}
                        style={posterColours(entry.color)}
                        className="poster-cell"
                    >
                        <span className="poster-name">
                            <span aria-hidden="true">
                                {String(number).padStart(2, '0')}
                            </span>
                            <Name>{entry.title}</Name>
                        </span>
                        <span className="poster">
                            <PosterFace
                                entry={entry}
                                isMain={!isSmall && index < 2}
                            />
                        </span>
                    </Link>
                </li>
            ))}
            {/* Kotak kosong bergaris miring yang mengisi sisa baris. */}
            <li className="poster-grid__rest" aria-hidden="true" />
        </ul>
    );
}
