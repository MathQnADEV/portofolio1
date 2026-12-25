import type { ReactNode } from 'react';

type Props = {
    title: string;
    /** Satu angka terpenting di halaman ini. */
    count?: { value: number; text: string };
    /** Tombol di sisi kanan. */
    children?: ReactNode;
};

export function PageHeader({ title, count, children }: Props) {
    return (
        <header className="panel-header">
            <div>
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
