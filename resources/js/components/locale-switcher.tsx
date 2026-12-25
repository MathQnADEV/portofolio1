import { usePage } from '@inertiajs/react';
import { useTranslations } from '@/hooks/use-translations';
import type { LocaleCode, LocaleProps } from '@/types';

const ONE_YEAR = 60 * 60 * 24 * 365;

/** Dibaca server saat pengunjung membuka alamat tanpa bahasa, lihat Locale.php. */
function rememberLocale(code: LocaleCode): void {
    const secure = location.protocol === 'https:' ? '; secure' : '';

    document.cookie = `locale=${code}; path=/; max-age=${ONE_YEAR}; samesite=lax${secure}`;
}

/**
 * Tautan ke halaman yang sama dalam bahasa lain.
 *
 * Sengaja `<a>` biasa, bukan `<Link>`: tanda bahasa halaman dan font Jepang
 * ditulis server, jadi halamannya harus dimuat penuh.
 */
export function LocaleSwitcher() {
    const { locale } = usePage<{ locale: LocaleProps }>().props;
    const t = useTranslations();

    return (
        <nav className="locale-switcher" aria-label={t('language')}>
            <ul>
                {locale.options.map(({ code, label, name, url }) => (
                    <li key={code}>
                        <a
                            href={url}
                            hrefLang={code}
                            lang={code}
                            aria-label={`${label}: ${name}`}
                            aria-current={
                                code === locale.current ? 'true' : undefined
                            }
                            onClick={() => rememberLocale(code)}
                        >
                            <span>{label}</span>
                        </a>
                    </li>
                ))}
            </ul>
        </nav>
    );
}
