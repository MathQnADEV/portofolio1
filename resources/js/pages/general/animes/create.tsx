import { Head } from '@inertiajs/react';
import { AnimeForm } from '@/components/anime-form';
import { PageHeader } from '@/components/panel/page-header';
import { index } from '@/routes/general/animes';

export default function AnimeCreate() {
    return (
        <>
            <Head title="Tambah anime" />
            <PageHeader
                title="Tambah anime"
                back={{ text: 'Semua anime', href: index.url() }}
            />
            <section className="panel-section is-putih">
                <AnimeForm />
            </section>
        </>
    );
}
