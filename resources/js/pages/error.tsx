import '../../css/panel.css';
import { Head, Link } from '@inertiajs/react';

type Props = { status: number; homeUrl: string };

const MESSAGES: Record<number, { title: string; text: string }> = {
    403: {
        title: 'Halaman ini tertutup',
        text: 'Akunmu tidak punya izin untuk membukanya.',
    },
    404: {
        title: 'Halaman tidak ditemukan',
        text: 'Alamatnya salah, atau halamannya sudah tidak ada.',
    },
    429: {
        title: 'Terlalu banyak percobaan',
        text: 'Tunggu satu menit, lalu coba lagi.',
    },
    503: {
        title: 'Situs sedang diperbarui',
        text: 'Coba buka lagi beberapa menit lagi.',
    },
};

const FALLBACK = {
    title: 'Ada gangguan di situs',
    text: 'Coba lagi beberapa menit lagi.',
};

export default function ErrorPage({ status, homeUrl }: Props) {
    const { title, text } = MESSAGES[status] ?? FALLBACK;

    return (
        <main className="error-page">
            <Head title={title} />
            <p className="error-page__code">{status}</p>
            <h1>{title}</h1>
            <p>{text}</p>
            <Link href={homeUrl} className="panel-button is-utama">
                Kembali ke awal
            </Link>
        </main>
    );
}
