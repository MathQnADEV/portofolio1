import '../../css/panel.css';
import type { ReactNode } from 'react';
import { LogoMark } from '@/components/logo';

type Props = {
    title?: string;
    description?: string;
    children: ReactNode;
};

/** Halaman masuk: lambang sebesar poster di kiri, formulir di kanan. */
export default function AuthLayout({ title, description, children }: Props) {
    return (
        <main className="auth">
            <div className="auth__mark" aria-hidden="true">
                <LogoMark />
            </div>
            <div className="auth__form">
                <h1>{title}</h1>
                <p>{description}</p>
                {children}
            </div>
        </main>
    );
}
