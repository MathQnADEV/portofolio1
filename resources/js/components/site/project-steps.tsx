import { Link, usePage } from '@inertiajs/react';
import { useTranslations } from '@/hooks/use-translations';
import { index } from '@/routes/site/projects';
import type { Entry, LocaleProps } from '@/types';

type Props = { projects: Entry[]; position: number };

/** Garis di kotak 80 x 80: silang untuk menutup, sudut untuk sebelum dan sesudah. */
const LINES = {
    close: 'M0 0 80 80M80 0 0 80',
    previous: 'M40 0 0 40 40 80',
    next: 'M40 0 80 40 40 80',
};

/** Kotak hitam yang menempel di tepi layar selama ceritanya dibaca. */
export function ProjectSteps({ projects, position }: Props) {
    const t = useTranslations();
    const { locale } = usePage<{ locale: LocaleProps }>().props;
    const count = projects.length;
    // Sesudah yang terakhir kembali ke yang pertama.
    const previous = projects[(position - 1 + count) % count];
    const next = projects[(position + 1) % count];

    return (
        <nav className="steps" aria-label={t('types.project')}>
            <div>
                <Step
                    kind="close"
                    url={index.url(locale.current)}
                    label={t('projects.all')}
                />
                {count > 1 && (
                    <>
                        <Step
                            kind="previous"
                            url={previous.url}
                            label={`${t('projects.previous')}: ${previous.title}`}
                        />
                        <Step
                            kind="next"
                            url={next.url}
                            label={`${t('projects.next')}: ${next.title}`}
                        />
                    </>
                )}
            </div>
        </nav>
    );
}

function Step({
    kind,
    url,
    label,
}: {
    kind: keyof typeof LINES;
    url: string | null;
    label: string;
}) {
    return (
        <Link
            href={url ?? ''}
            className="step"
            data-kind={kind}
            aria-label={label}
            title={label}
        >
            <svg viewBox="0 0 80 80" aria-hidden="true">
                <path d={LINES[kind]} vectorEffect="non-scaling-stroke" />
            </svg>
        </Link>
    );
}
