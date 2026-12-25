import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { PageHeader } from '@/components/panel/page-header';
import { index as animes } from '@/routes/general/animes';
import { edit as editCv } from '@/routes/general/cv';
import { edit as editProfile } from '@/routes/general/profile';
import { edit as editWorld } from '@/routes/general/world';

const TABS = [
    { text: 'Profil', href: editProfile.url() },
    { text: 'CV', href: editCv.url() },
    { text: 'Dunia', href: editWorld.url() },
    { text: 'Anime favorit', href: animes.url() },
];

/** Isi umum situs, satu tab untuk satu urusan. */
export default function GeneralLayout({ children }: { children: ReactNode }) {
    const path = usePage().url.split('?')[0];

    return (
        <>
            <PageHeader title="Umum" />
            <nav className="panel-tabs" aria-label="Umum">
                {TABS.map(({ text, href }) => (
                    <Link
                        key={href}
                        href={href}
                        aria-current={path === href ? 'page' : undefined}
                    >
                        {text}
                    </Link>
                ))}
            </nav>
            {children}
        </>
    );
}
