import '../../../css/home.css';
import { Head, usePage } from '@inertiajs/react';
import { useEffect, useRef } from 'react';
import { Logo } from '@/components/logo';
import { FirstScreen } from '@/components/site/first-screen';
import { Opening } from '@/components/site/opening';
import { ScrollButton } from '@/components/site/scroll-button';
import { SectionMarker } from '@/components/site/section-marker';
import { SiteMenu } from '@/components/site/site-menu';
import { WorldStage } from '@/components/site/world-stage';
import { useActiveScene } from '@/hooks/use-active-scene';
import { useReducedMotion } from '@/hooks/use-reduced-motion';
import { useTranslations } from '@/hooks/use-translations';
import type { HomeProps, LocaleProps } from '@/types';

export default function Home({ world, ...content }: HomeProps) {
    const t = useTranslations();
    const { locale } = usePage<{ locale: LocaleProps }>().props;
    const { sections } = content;
    const root = useRef<HTMLDivElement>(null);
    const active = useActiveScene(root);
    const isStill = useReducedMotion();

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
                <SiteMenu {...content} world={world} locale={locale.current} />
            </header>
            <main>
                <FirstScreen {...content} locale={locale.current} />
                {sections.map(({ anchor, title, subtitle }) => (
                    <section
                        key={anchor}
                        id={anchor}
                        className="part"
                        aria-labelledby={`${anchor}-title`}
                        data-scene
                    >
                        <h2 id={`${anchor}-title`} className="sr-only">
                            {title}: {subtitle}
                        </h2>
                    </section>
                ))}
            </main>
            <SectionMarker sections={sections} active={active} />
            <ScrollButton sections={sections} active={active} />
            <Opening />
        </div>
    );
}
