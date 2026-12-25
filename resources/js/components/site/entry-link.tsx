import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { useTranslations } from '@/hooks/use-translations';

type Props = { url: string | null; className?: string; children: ReactNode };

/** Tautan ke halaman lain di situs ini, ke situs luar, atau isinya saja bila tidak punya tautan. */
export function EntryLink({ url, className, children }: Props) {
    const t = useTranslations();

    if (!url) {
        return <span className={className}>{children}</span>;
    }

    if (url.startsWith('/')) {
        return (
            <Link href={url} className={className}>
                {children}
            </Link>
        );
    }

    return (
        <a href={url} target="_blank" rel="noreferrer" className={className}>
            {children}
            <span className="sr-only"> ({t('link.new_tab')})</span>
        </a>
    );
}
