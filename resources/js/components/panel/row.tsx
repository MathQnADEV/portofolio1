import type { ReactNode } from 'react';

type Props = {
    /** Kolom kiri: keterangan kecil dan nilai yang paling dicari. */
    label: string;
    value: string;
    title: string;
    text?: string;
    /** Status atau tombol di sisi kanan. */
    children?: ReactNode;
};

/** Satu baris daftar. Dipakai di dalam `<ul className="panel-rows">`. */
export function Row({ label, value, title, text, children }: Props) {
    return (
        <li className="panel-row">
            <div className="panel-row__lead">
                <small>{label}</small>
                <b>{value}</b>
            </div>
            <div className="panel-row__body">
                <h3>{title}</h3>
                {text && <p>{text}</p>}
            </div>
            {children && <div className="panel-actions">{children}</div>}
        </li>
    );
}
