import '../../css/site.css';
import '../../css/frame.css';
import type { ReactNode } from 'react';
import { Cursor } from '@/components/site/cursor';
import { PageTransition } from '@/components/site/page-transition';

/** Kerangka halaman publik. Kepala halamannya berbeda-beda, jadi ditulis di halamannya. */
export default function SiteLayout({ children }: { children: ReactNode }) {
    return (
        <>
            {children}
            <PageTransition />
            <Cursor />
        </>
    );
}
