import type { ReactNode } from 'react';
import { EntryLink } from '@/components/site/entry-link';
import { PosterFace, posterColours } from '@/components/site/poster-face';
import type { HomeSection } from '@/types';

/** Poster berjajar yang bergeser ke samping mengikuti gulir, lihat lib/home-motion.ts. */
export function PosterStrip({
    entries,
    children,
}: HomeSection & { children?: ReactNode }) {
    return (
        <div className="posters">
            <ul data-motion="track">
                {entries.map((entry, index) => (
                    <li
                        key={entry.key}
                        style={posterColours(entry.color)}
                        className="posters__column"
                        data-reveal="rise"
                    >
                        <div className="poster-name">
                            <span>{String(index + 1).padStart(2, '0')}</span>
                            <h3>{entry.title}</h3>
                        </div>
                        <EntryLink url={entry.url} className="poster">
                            <PosterFace entry={entry} />
                        </EntryLink>
                    </li>
                ))}
            </ul>
            {children}
        </div>
    );
}
