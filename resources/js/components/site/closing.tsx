import { Logo } from '@/components/logo';
import { CircularText } from '@/components/site/circular-text';
import { useTranslations } from '@/hooks/use-translations';
import type { SiteClosing } from '@/types';

/** Alamat penutup di halaman ini. Tidak mungkin sama dengan Bagian, yang selalu berakhiran nomor. */
export const CLOSING = 'closing';

/** Layar terakhir: logo dengan tulisan melingkar dan cara menghubungi Shaquille. */
export function Closing({ contact }: Pick<SiteClosing, 'contact'>) {
    const t = useTranslations();
    const links = [
        { text: 'Email', href: contact.email && `mailto:${contact.email}` },
        { text: 'LinkedIn', href: contact.linkedin },
        { text: 'GitHub', href: contact.github },
    ].filter(({ href }) => href);

    return (
        <footer id={CLOSING} className="closing" data-scene>
            <div className="closing__badge">
                <CircularText text="Shaquille Rashaun ★ Makassar" />
                <Logo />
            </div>
            {links.length > 0 && (
                <nav aria-label={t('closing.title')} className="marked">
                    <ul>
                        {links.map(({ text, href }) => (
                            <li key={text}>
                                <a
                                    href={href ?? undefined}
                                    rel="me noreferrer"
                                    target={
                                        text === 'Email' ? undefined : '_blank'
                                    }
                                >
                                    <span>{text}</span>
                                </a>
                            </li>
                        ))}
                    </ul>
                </nav>
            )}
            <p>© {new Date().getFullYear()} Shaquille Rashaun</p>
        </footer>
    );
}
