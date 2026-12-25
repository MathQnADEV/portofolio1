import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { PageHeader } from '@/components/panel/page-header';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';

const TABS = [
    { text: 'Profil', href: editProfile.url() },
    { text: 'Keamanan', href: editSecurity.url() },
];

export default function SettingsLayout({ children }: { children: ReactNode }) {
    const { url } = usePage();

    return (
        <>
            <PageHeader title="Pengaturan akun" />
            <nav className="panel-tabs" aria-label="Pengaturan akun">
                {TABS.map(({ text, href }) => (
                    <Link
                        key={href}
                        href={href}
                        aria-current={url.startsWith(href) ? 'page' : undefined}
                    >
                        {text}
                    </Link>
                ))}
            </nav>
            {children}
        </>
    );
}
