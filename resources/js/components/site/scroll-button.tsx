import { ArrowDown, ArrowUp } from 'lucide-react';
import type { ReactNode } from 'react';
import { CLOSING } from '@/components/site/closing';
import { useTranslations } from '@/hooks/use-translations';
import type { HomeSection } from '@/types';

type Props = {
    sections: HomeSection[];
    active: number;
    onTop: () => void;
};

/** Tombol bulat di kanan bawah: ke layar berikutnya, lalu kembali ke atas. */
export function ScrollButton({ sections, active, onTop }: Props) {
    const t = useTranslations();
    const anchors = [...sections.map(({ anchor }) => anchor), CLOSING];
    const next = anchors[active];
    // Warnanya mengikuti Bagian yang sedang dilihat.
    const accent = sections[active - 1]?.accent ?? 'bara';

    if (next) {
        return (
            <a href={`#${next}`} className="scroll-button" data-aksen={accent}>
                <Face text="Scroll Down" label={t('home.next')}>
                    <ArrowDown aria-hidden="true" />
                </Face>
            </a>
        );
    }

    return (
        <button
            type="button"
            className="scroll-button"
            data-aksen={accent}
            onClick={onTop}
        >
            <ToTopFace />
        </button>
    );
}

/** Isi tombol bulat yang mengembalikan halaman ke atas. */
export function ToTopFace() {
    const t = useTranslations();

    return (
        <Face text="To Top" label={t('home.top')}>
            <ArrowUp aria-hidden="true" />
        </Face>
    );
}

function Face({
    text,
    label,
    children,
}: {
    text: string;
    label: string;
    children: ReactNode;
}) {
    return (
        <>
            <span className="scroll-ring">
                <i />
                <i />
            </span>
            <span aria-hidden="true">{text}</span>
            <span className="sr-only">{label}</span>
            {children}
        </>
    );
}
