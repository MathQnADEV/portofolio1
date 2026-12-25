import { useRef, useState, type CSSProperties } from 'react';
import { LocaleSwitcher } from '@/components/locale-switcher';
import { useTranslations } from '@/hooks/use-translations';
import { cv } from '@/routes/site';
import type { HomeProps, LocaleCode } from '@/types';

type Props = Pick<
    HomeProps,
    'world' | 'photo' | 'hasCv' | 'news' | 'sections'
> & {
    locale: LocaleCode;
};

/** Tombol menu dan menu layar penuh. Fokus dan tombol Esc diurus `<dialog>`. */
export function SiteMenu({
    world,
    photo,
    hasCv,
    news,
    sections,
    locale,
}: Props) {
    const t = useTranslations();
    const dialog = useRef<HTMLDialogElement>(null);
    const [figure, setFigure] = useState<string | null>(null);
    const latest = news.pinned[0];

    const open = () => {
        const figures = sections.flatMap(({ figure }) => figure?.url ?? []);

        setFigure(
            figures[Math.floor(Math.random() * figures.length)] ??
                photo?.url ??
                null,
        );
        dialog.current?.showModal();
    };

    const close = () => dialog.current?.close();

    return (
        <>
            <button
                type="button"
                className="menu-button"
                aria-label={t('menu.open')}
                aria-haspopup="dialog"
                onClick={open}
            >
                <i />
                <i />
            </button>
            <dialog
                ref={dialog}
                className="menu"
                aria-label="Menu"
                data-lenis-prevent
            >
                {world && (
                    <img
                        src={world.small}
                        alt=""
                        loading="lazy"
                        className="menu__world"
                    />
                )}
                {figure && <img src={figure} alt="" className="menu__figure" />}
                <div className="menu__panel marked">
                    <ul>
                        <li>
                            <a href="#top" onClick={close}>
                                <span>Top</span>
                            </a>
                        </li>
                        {sections.map(({ anchor, title, subtitle }, index) => (
                            <li
                                key={anchor}
                                style={{ '--i': index + 1 } as CSSProperties}
                            >
                                <a href={`#${anchor}`} onClick={close}>
                                    <span>{title}</span>
                                    <small>{subtitle}</small>
                                </a>
                            </li>
                        ))}
                    </ul>
                    <div className="menu__extra">
                        {hasCv && (
                            <a href={cv.url(locale)} download>
                                <span>{t('home.cv')}</span>
                            </a>
                        )}
                        <LocaleSwitcher />
                    </div>
                </div>
                {latest && (
                    <p className="menu__news">
                        <b>{t('news.title')}</b>
                        <span>
                            {latest.title}, {latest.text}
                        </span>
                    </p>
                )}
                <button
                    type="button"
                    className="menu-button is-close"
                    aria-label={t('menu.close')}
                    onClick={close}
                >
                    <i />
                    <i />
                </button>
            </dialog>
        </>
    );
}
