import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';

type Props = {
    title: string;
    /** Satu angka terpenting di halaman ini. */
    count?: { value: number; text: string };
    /** Halaman daftar tempat isi ini berasal. */
    back?: { text: string; href: string };
    /** Lencana di atas judul. */
    status?: ReactNode;
    /** Tombol di sisi kanan. */
    children?: ReactNode;
};

export function PageHeader({ title, count, back, status, children }: Props) {
    return (
        <header className="panel-header">
            <div>
                {(back || status) && (
                    <div className="panel-header__top">
                        {back && (
                            <Link href={back.href} className="panel-link">
                                {back.text}
                            </Link>
                        )}
                        {status}
                    </div>
                )}
                {count && (
                    <p className="panel-header__count">
                        <b>{count.value}</b>
                        <span>{count.text}</span>
                    </p>
                )}
                <h1>{title}</h1>
            </div>
            {children && <div className="panel-actions">{children}</div>}
        </header>
    );
}
