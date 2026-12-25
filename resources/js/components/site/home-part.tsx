import { ArrowRight } from 'lucide-react';
import { EntryImage } from '@/components/site/entry-image';
import { EntryLink } from '@/components/site/entry-link';
import { CardStack } from '@/components/site/layouts/card-stack';
import { ListLayout } from '@/components/site/layouts/list-layout';
import { PosterStrip } from '@/components/site/layouts/poster-strip';
import { StoryLayout } from '@/components/site/layouts/story-layout';
import { useTranslations } from '@/hooks/use-translations';
import type { HomeSection } from '@/types';

type Props = { section: HomeSection; isActive: boolean };

/** Satu Bagian: isinya dalam salah satu dari empat Tata letak, ditemani Tokohnya. */
export function HomePart({ section, isActive }: Props) {
    const { anchor, title, subtitle, layout, accent, figure } = section;

    return (
        <section
            id={anchor}
            className="part"
            aria-labelledby={`${anchor}-title`}
            data-scene
            data-layout={layout}
            data-aksen={accent}
        >
            <h2 id={`${anchor}-title`} className="sr-only">
                {title}: {subtitle}
            </h2>
            {figure && (
                <div className="part__figure" data-motion="figure">
                    <EntryImage image={figure} />
                </div>
            )}
            <Content section={section} isActive={isActive} />
        </section>
    );
}

function Content({ section, isActive }: Props) {
    const more = section.more && <SeeAll url={section.more} />;

    switch (section.layout) {
        case 'list':
            return (
                <>
                    <ListLayout {...section} />
                    {more}
                </>
            );
        case 'story':
            return (
                <>
                    <StoryLayout {...section} />
                    {more}
                </>
            );
        case 'cards':
            return (
                <>
                    <CardStack {...section} isActive={isActive} />
                    {more}
                </>
            );
        // Pitanya diam di layar selama posternya bergeser, jadi tombolnya ikut di dalamnya.
        case 'posters':
            return <PosterStrip {...section}>{more}</PosterStrip>;
    }
}

/** Ke halaman yang memuat semua isi dari sumber yang sama. */
function SeeAll({ url }: { url: string }) {
    const t = useTranslations();

    return (
        <EntryLink url={url} className="pill part__more">
            {t('link.more')}
            <ArrowRight aria-hidden="true" />
        </EntryLink>
    );
}
