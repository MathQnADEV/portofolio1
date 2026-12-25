import type { CSSProperties } from 'react';
import { EntryImage } from '@/components/site/entry-image';
import { readableOn } from '@/lib/readable-on';
import type { Entry } from '@/types';

/** Warna poster dan tulisannya. Aksen terang selalu dibaca dengan tulisan gelap, lihat app.css. */
export function posterColours(color: string | null): CSSProperties {
    return {
        '--poster': color ?? 'var(--aksen-muda)',
        '--poster-text': color ? readableOn(color) : '#222222',
    } as CSSProperties;
}

type Props = { entry: Entry; isMain?: boolean };

/** Isi kartu poster: gambar, peran, dan ringkasannya. */
export function PosterFace({ entry, isMain }: Props) {
    return (
        <>
            {entry.image ? (
                <EntryImage image={entry.image} isMain={isMain} />
            ) : (
                <span className="poster__blank" aria-hidden="true">
                    {entry.title}
                </span>
            )}
            <span className="poster__text">
                <b>{entry.text ?? entry.title}</b>
                {entry.detail && <small>{entry.detail}</small>}
            </span>
        </>
    );
}
