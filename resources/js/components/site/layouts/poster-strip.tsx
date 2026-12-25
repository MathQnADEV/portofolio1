import type { CSSProperties } from 'react';
import { EntryImage } from '@/components/site/entry-image';
import { EntryLink } from '@/components/site/entry-link';
import { readableOn } from '@/lib/readable-on';
import type { Entry, HomeSection } from '@/types';

/** Aksen terang selalu dibaca dengan tulisan gelap, lihat app.css. */
function colours({ color }: Entry): CSSProperties {
    return {
        '--poster': color ?? 'var(--aksen-muda)',
        '--poster-text': color ? readableOn(color) : '#222222',
    } as CSSProperties;
}

/** Poster berjajar yang bergeser ke samping mengikuti gulir, lihat lib/home-motion.ts. */
export function PosterStrip({ entries }: HomeSection) {
    return (
        <div className="posters">
            <ul data-motion="track">
                {entries.map((entry, index) => (
                    <li
                        key={entry.key}
                        style={colours(entry)}
                        className="posters__column"
                        data-reveal="rise"
                    >
                        <div className="posters__name">
                            <span>{String(index + 1).padStart(2, '0')}</span>
                            <h3>{entry.title}</h3>
                        </div>
                        <EntryLink url={entry.url} className="poster">
                            {entry.image ? (
                                <EntryImage image={entry.image} />
                            ) : (
                                <span
                                    className="poster__blank"
                                    aria-hidden="true"
                                >
                                    {entry.title}
                                </span>
                            )}
                            <span className="poster__text">
                                <b>{entry.text ?? entry.title}</b>
                                {entry.detail && <small>{entry.detail}</small>}
                            </span>
                        </EntryLink>
                    </li>
                ))}
            </ul>
        </div>
    );
}
