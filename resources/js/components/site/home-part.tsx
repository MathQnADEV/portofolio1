import { EntryImage } from '@/components/site/entry-image';
import { CardStack } from '@/components/site/layouts/card-stack';
import { ListLayout } from '@/components/site/layouts/list-layout';
import { PosterStrip } from '@/components/site/layouts/poster-strip';
import { StoryLayout } from '@/components/site/layouts/story-layout';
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
    switch (section.layout) {
        case 'list':
            return <ListLayout {...section} />;
        case 'story':
            return <StoryLayout {...section} />;
        case 'cards':
            return <CardStack {...section} isActive={isActive} />;
        case 'posters':
            return <PosterStrip {...section} />;
    }
}
