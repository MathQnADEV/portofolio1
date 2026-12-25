import '../../css/panel.css';
import { Head, Link } from '@inertiajs/react';

type Props = {
    status: number;
    title: string;
    text: string;
    home: { label: string; url: string };
};

/** Teksnya dari `lang/{bahasa}/errors.php`, dipilih di AppServiceProvider. */
export default function ErrorPage({ status, title, text, home }: Props) {
    return (
        <main className="error-page">
            <Head title={title} />
            <p className="error-page__code">{status}</p>
            <h1>{title}</h1>
            <p>{text}</p>
            <Link href={home.url} className="panel-button is-utama">
                {home.label}
            </Link>
        </main>
    );
}
