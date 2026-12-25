import '../../css/site.css';
import type { ReactNode } from 'react';
import { LocaleSwitcher } from '@/components/locale-switcher';

/** Kerangka halaman publik. */
export default function SiteLayout({ children }: { children: ReactNode }) {
    return (
        <>
            <header className="site-header">
                <LocaleSwitcher />
            </header>
            {children}
        </>
    );
}
