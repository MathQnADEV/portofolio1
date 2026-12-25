import '../../../css/poster.css';
import '../../../css/home.css';
import '../../../css/home-parts.css';
import { Head, usePage } from '@inertiajs/react';
import { useEffect, useRef } from 'react';
import { Logo } from '@/components/logo';
import { Closing } from '@/components/site/closing';
import { FirstScreen } from '@/components/site/first-screen';
import { HomePart } from '@/components/site/home-part';
import { Opening } from '@/components/site/opening';
import { ScrollButton } from '@/components/site/scroll-button';
import { SectionMarker } from '@/components/site/section-marker';
import { SiteMenu } from '@/components/site/site-menu';
import { WorldCurtain, WorldStage } from '@/components/site/world-stage';
import { useActiveScene } from '@/hooks/use-active-scene';
import { useReducedMotion } from '@/hooks/use-reduced-motion';
import { useTranslations } from '@/hooks/use-translations';
import { goToTop } from '@/lib/go-to-top';
import type { HomeProps, LocaleProps } from '@/types';

export default function Home({ world, contact, ...content }: HomeProps) {
    const t = useTranslations();
    const { locale } = usePage<{ locale: LocaleProps }>().props;
    const { sections } = content;
    const root = useRef<HTMLDivElement>(null);
    const curtain = useRef<HTMLDivElement>(null);
    const active = useActiveScene(root);
    const isStill = useReducedMotion();
    const figures = sections.flatMap(({ figure }) => figure?.url ?? []);
    const ownPhoto = content.photo ? [content.photo.url] : [];

    useEffect(() => {
        if (isStill) {
            return;
        }

        let stop: (() => void) | undefined;
        let isCancelled = false;

        void import('@/lib/home-motion').then(({ startHomeMotion }) => {
            if (!isCancelled && root.current) {
                stop = startHomeMotion(root.current);
            }
        });

        return () => {
            isCancelled = true;
            stop?.();
        };
    }, [isStill, sections]);

    return (
        <div ref={root} className="home" data-first={active === 0}>
            <Head title={t('home.title')} />
            <WorldStage world={world} />
            <header className="head">
                <a
                    href="#top"
                    className="head__logo"
                    aria-label={t('home.top')}
                >
                    <Logo />
                </a>
                <SiteMenu
                    items={sections.map(({ anchor, title, subtitle }) => ({
                        title,
                        subtitle,
                        url: `#${anchor}`,
                    }))}
                    top="#top"
                    world={world}
                    figures={figures.length > 0 ? figures : ownPhoto}
                    latest={content.news.pinned[0] ?? null}
                    hasCv={content.hasCv}
                    locale={locale.current}
                />
            </header>
            <main>
                <FirstScreen {...content} locale={locale.current} />
                {sections.map((section, index) => (
                    <HomePart
                        key={section.anchor}
                        section={section}
                        isActive={active === index + 1}
                    />
                ))}
            </main>
            <Closing contact={contact} />
            <SectionMarker sections={sections} active={active} />
            <ScrollButton
                sections={sections}
                active={active}
                onTop={() => void goToTop(isStill ? null : curtain.current)}
            />
            <WorldCurtain ref={curtain} world={world} />
            <Opening />
        </div>
    );
}
