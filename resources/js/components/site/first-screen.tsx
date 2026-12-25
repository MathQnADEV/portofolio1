import { ArrowRight } from 'lucide-react';
import type { ReactNode } from 'react';
import { LocaleSwitcher } from '@/components/locale-switcher';
import { Logo } from '@/components/logo';
import { Emphasis } from '@/components/site/emphasis';
import { useTranslations } from '@/hooks/use-translations';
import { cv } from '@/routes/site';
import type { HomeProps, LocaleCode } from '@/types';

type Props = Omit<HomeProps, 'world'> & { locale: LocaleCode };

/** Layar pertama. Susunannya mengikuti mono, lihat PRD bagian 5.1. */
export function FirstScreen({
    tagline,
    photo,
    hasCv,
    news,
    featured,
    sections,
    locale,
}: Props) {
    const t = useTranslations();

    return (
        <section id="top" className="first" data-scene>
            {photo && (
                <img
                    src={photo.url}
                    alt={t('home.name')}
                    width={photo.width ?? undefined}
                    height={photo.height ?? undefined}
                    fetchPriority="high"
                    data-awaited
                    data-motion="photo"
                    className="first__photo"
                />
            )}
            <div className="first__intro" data-motion="intro">
                <div className="first__bar marked">
                    <nav aria-label={t('menu.sections')}>
                        <ul>
                            {sections.map(({ anchor, title }) => (
                                <li key={anchor}>
                                    <a href={`#${anchor}`}>
                                        <span>{title}</span>
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </nav>
                    <LocaleSwitcher />
                </div>
                <div className="first__left">
                    <div className="first__title">
                        <p>
                            <Emphasis text={tagline ?? t('home.tagline')} />
                        </p>
                        <h1>
                            <Logo />
                            <span>{t('home.name')}</span>
                        </h1>
                    </div>
                    {featured && (
                        <Jump anchor={featured.anchor} className="featured">
                            {featured.cover && (
                                <img src={featured.cover} alt="" />
                            )}
                            <small>{t('home.featured')}</small>
                            <b>{featured.name}</b>
                            <span>{featured.role}</span>
                        </Jump>
                    )}
                </div>
                <div className="first__right">
                    {hasCv && (
                        <a href={cv.url(locale)} className="pill" download>
                            {t('home.cv')}
                            <ArrowRight aria-hidden="true" />
                        </a>
                    )}
                    {news.pinned.length > 0 && (
                        <ul className="pinned" aria-label={t('news.title')}>
                            {news.pinned.map(({ key, type, title, text }) => (
                                <li key={key}>
                                    <Jump anchor={news.anchor}>
                                        <small>
                                            {type === 'achievement'
                                                ? t('news.achievement')
                                                : t('news.certificate')}
                                        </small>
                                        <b>{title}</b>
                                        <span>{text}</span>
                                    </Jump>
                                </li>
                            ))}
                        </ul>
                    )}
                </div>
            </div>
        </section>
    );
}

/** Tautan ke sebuah Bagian, atau kotak biasa bila Bagiannya sedang tidak tampil. */
function Jump({
    anchor,
    className,
    children,
}: {
    anchor: string | null;
    className?: string;
    children: ReactNode;
}) {
    return anchor ? (
        <a href={`#${anchor}`} className={className}>
            {children}
        </a>
    ) : (
        <div className={className}>{children}</div>
    );
}
