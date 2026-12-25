import { ArrowDown, ArrowUp } from 'lucide-react';
import { useTranslations } from '@/hooks/use-translations';
import type { HomeSection } from '@/types';

type Props = { sections: HomeSection[]; active: number };

/** Tombol bulat di kanan bawah: ke layar berikutnya, lalu kembali ke atas. */
export function ScrollButton({ sections, active }: Props) {
    const t = useTranslations();
    const next = sections[active];

    if (sections.length === 0) {
        return null;
    }

    return (
        <a href={next ? `#${next.anchor}` : '#top'} className="scroll-button">
            <span className="scroll-ring">
                <i />
                <i />
            </span>
            <span aria-hidden="true">{next ? 'Scroll Down' : 'To Top'}</span>
            <span className="sr-only">
                {next ? t('home.next') : t('home.top')}
            </span>
            {next ? (
                <ArrowDown aria-hidden="true" />
            ) : (
                <ArrowUp aria-hidden="true" />
            )}
        </a>
    );
}
