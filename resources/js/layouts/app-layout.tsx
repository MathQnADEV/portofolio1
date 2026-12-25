import '../../css/panel.css';
import { Link, router, usePage } from '@inertiajs/react';
import { useEffect, useRef, type MouseEvent, type ReactNode } from 'react';
import { Logo } from '@/components/logo';
import { dashboard, home, logout } from '@/routes';
import { index as achievements } from '@/routes/achievements';
import { index as certificates } from '@/routes/certificates';
import { index as experiences } from '@/routes/experiences';
import { edit as general } from '@/routes/general/profile';
import { edit as editProfile } from '@/routes/profile';
import { index as projects } from '@/routes/projects';
import { index as sections } from '@/routes/sections';

const HOME = dashboard.url();

/** `section` diisi bila halaman pertamanya bukan induk dari halaman lainnya. */
const MENU: { text: string; href: string; section?: string }[] = [
    { text: 'Ringkasan', href: HOME },
    { text: 'Proyek', href: projects.url() },
    { text: 'Prestasi', href: achievements.url() },
    { text: 'Sertifikat', href: certificates.url() },
    { text: 'Pengalaman', href: experiences.url() },
    { text: 'Bagian', href: sections.url() },
    { text: 'Umum', href: general.url(), section: `${HOME}/general` },
];

/** Halaman di dalam sebuah menu ikut menandai menunya. */
function isCurrent(path: string, section: string): boolean {
    return (
        path === section || (section !== HOME && path.startsWith(`${section}/`))
    );
}

function closePopover(event: MouseEvent): void {
    event.currentTarget.closest<HTMLElement>('[popover]')?.hidePopover();
}

/** Kerangka panel admin: satu menu di atas, isi selebar layar. */
export default function AppLayout({ children }: { children: ReactNode }) {
    const { props, url } = usePage();
    const { user } = props.auth;
    const path = url.split('?')[0];
    const menu = useRef<HTMLUListElement>(null);

    // Di HP menunya bisa digeser, jadi halaman yang dibuka dibawa ke dalam layar.
    useEffect(() => {
        menu.current
            ?.querySelector('[aria-current]')
            ?.scrollIntoView({ inline: 'center', block: 'nearest' });
    }, [path]);

    return (
        <div className="panel">
            <nav className="panel-nav" aria-label="Menu admin">
                <Link
                    href={dashboard()}
                    className="panel-nav__logo"
                    aria-label="Ke ringkasan"
                >
                    <Logo />
                </Link>
                <ul ref={menu}>
                    {MENU.map(({ text, href, section = href }) => (
                        <li key={href}>
                            <Link
                                href={href}
                                aria-current={
                                    isCurrent(path, section)
                                        ? 'page'
                                        : undefined
                                }
                            >
                                {text}
                            </Link>
                        </li>
                    ))}
                </ul>
                <button
                    type="button"
                    className="panel-nav__account"
                    popoverTarget="akun"
                >
                    Akun
                </button>
                <div id="akun" popover="auto" className="panel-popover">
                    <header>
                        {user.name}
                        <small>{user.email}</small>
                    </header>
                    <ul>
                        <li>
                            <Link href={editProfile()} onClick={closePopover}>
                                Pengaturan akun
                            </Link>
                        </li>
                        <li>
                            <a href={home.url()}>Lihat situs</a>
                        </li>
                        <li>
                            <Link
                                href={logout()}
                                as="button"
                                onClick={() => router.flushAll()}
                            >
                                Keluar
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>
            <main>{children}</main>
            <footer className="panel-foot">
                Panel admin portofolio Shaquille Rashaun
            </footer>
        </div>
    );
}
