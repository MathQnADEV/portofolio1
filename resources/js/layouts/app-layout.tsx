import '../../css/panel.css';
import { Link, router, usePage } from '@inertiajs/react';
import type { MouseEvent, ReactNode } from 'react';
import { Logo } from '@/components/logo';
import { dashboard, home, logout } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import { index as projects } from '@/routes/projects';

const HOME = dashboard.url();

const MENU = [
    { text: 'Ringkasan', href: HOME },
    { text: 'Proyek', href: projects.url() },
];

/** Halaman di dalam sebuah menu ikut menandai menunya. */
function isCurrent(path: string, href: string): boolean {
    return path === href || (href !== HOME && path.startsWith(`${href}/`));
}

function closePopover(event: MouseEvent): void {
    event.currentTarget.closest<HTMLElement>('[popover]')?.hidePopover();
}

/** Kerangka panel admin: satu menu di atas, isi selebar layar. */
export default function AppLayout({ children }: { children: ReactNode }) {
    const { props, url } = usePage();
    const { user } = props.auth;
    const path = url.split('?')[0];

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
                <ul>
                    {MENU.map(({ text, href }) => (
                        <li key={href}>
                            <Link
                                href={href}
                                aria-current={
                                    isCurrent(path, href) ? 'page' : undefined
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
