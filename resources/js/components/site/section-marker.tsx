import { Letters } from '@/components/site/letters';
import type { HomeSection } from '@/types';

type Props = { sections: HomeSection[]; active: number };

const twoDigits = (value: number) => String(value).padStart(2, '0');

/**
 * Nomor dan judul Bagian di kiri bawah. Diam di tempat, hanya isinya yang
 * berganti. Untuk pembaca layar, judulnya ada di Bagiannya masing-masing.
 */
export function SectionMarker({ sections, active }: Props) {
    const section = sections[active - 1];

    if (!section) {
        return null;
    }

    return (
        <div className="marker" data-aksen={section.accent} aria-hidden="true">
            <p>
                <b key={active}>
                    <Letters text={twoDigits(active)} />
                </b>
                <span>
                    <small>SECTION</small>
                    {twoDigits(sections.length)}
                </span>
                <i>{section.subtitle}</i>
            </p>
            <strong key={active}>
                <Letters text={section.title} />
            </strong>
        </div>
    );
}
