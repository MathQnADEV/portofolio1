import { Head, Link, usePage } from '@inertiajs/react';
import { useRef, type ReactNode } from 'react';
import { LocaleSwitcher } from '@/components/locale-switcher';
import { Logo } from '@/components/logo';
import { Letters } from '@/components/site/letters';
import { PageClosing } from '@/components/site/page-closing';
import { SiteMenu } from '@/components/site/site-menu';
import { useIsPast } from '@/hooks/use-is-past';
import { useTranslations } from '@/hooks/use-translations';
import { home } from '@/routes/site';
import type { LocaleProps, SiteFrame } from '@/types';

type Props = {
    frame: SiteFrame;
    /** Keterangan pendek di sisi kanan kepala halaman. */
    notes?: string[];
    children: ReactNode;
};

const twoDigits = (value: number) => String(value).padStart(2, '0');

/**
 * Kerangka halaman lanjutan: menu mendatar, kepala bernomor, isi, dan penutup.
 * Judul dan nomornya dari menu, lihat App\Services\SiteFrame.
 */
export function Page({ frame, notes = [], children }: Props) {
    const t = useTranslations();
    const { locale } = usePage<{ locale: LocaleProps }>().props;
    const intro = useRef<HTMLDivElement>(null);
    const isPast = useIsPast(intro);
    const homeUrl = home.url(locale.current);
    const position = frame.menu.findIndex(({ isCurrent }) => isCurrent);
    const { title, subtitle } = frame.menu[position];

    return (
        <div className="page" data-past={isPast}>
            <Head title={title} />
            <header>
                <div className="head">
                    <Link
                        href={homeUrl}
                        className="head__logo"
                        aria-label={t('home.title')}
                    >
                        <Logo />
                    </Link>
                    <SiteMenu
                        {...frame}
                        items={frame.menu}
                        top={homeUrl}
                        locale={locale.current}
                    />
                </div>
                <div className="page__bar marked">
                    <nav aria-label={t('menu.pages')}>
                        <ul>
                            {frame.menu.map((item) => (
                                <li key={item.url}>
                                    <Link
                                        href={item.url}
                                        aria-current={
                                            item.isCurrent ? 'page' : undefined
                                        }
                                    >
                                        <span>{item.title}</span>
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </nav>
                    <LocaleSwitcher />
                </div>
            </header>
            <main id="top" tabIndex={-1}>
                <div ref={intro} className="page__head">
                    <Link
                        href={homeUrl}
                        className="page__logo"
                        aria-label={t('home.title')}
                    >
                        <Logo />
                    </Link>
                    <div className="page__title">
                        <h1 className="sr-only">
                            {title}: {subtitle}
                        </h1>
                        <p aria-hidden="true">
                            <b>
                                <Letters text={twoDigits(position + 1)} />
                            </b>
                            <span>
                                <small>PAGE</small>
                                {twoDigits(frame.menu.length)}
                            </span>
                            <i>
                                <Letters text={subtitle} />
                            </i>
                        </p>
                        <strong aria-hidden="true">
                            <Letters text={title} />
                        </strong>
                    </div>
                    <ul className="page__notes">
                        {[t('home.name'), ...notes].map((note) => (
                            <li key={note}>{note}</li>
                        ))}
                    </ul>
                </div>
                <div className="page__content">{children}</div>
            </main>
            <PageClosing {...frame} />
        </div>
    );
}
