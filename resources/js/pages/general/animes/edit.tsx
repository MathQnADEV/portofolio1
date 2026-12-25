import { Form, Head } from '@inertiajs/react';
import { AnimeForm } from '@/components/anime-form';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { PageHeader } from '@/components/panel/page-header';
import { PublicationButton } from '@/components/panel/publication-button';
import { StatusBadge } from '@/components/panel/status-badge';
import { destroy, index, publish, unpublish } from '@/routes/general/animes';
import type { AnimeDetails } from '@/types';

export default function AnimeEdit({ anime }: { anime: AnimeDetails }) {
    const name = anime.title.id;

    return (
        <>
            <Head title={name} />
            <PageHeader
                title={name}
                back={{ text: 'Semua anime', href: index.url() }}
                status={<StatusBadge published={anime.isPublished} />}
            >
                <PublicationButton
                    published={anime.isPublished}
                    publish={publish.form(anime.id)}
                    unpublish={unpublish.form(anime.id)}
                />
            </PageHeader>
            <section className="panel-section is-putih">
                <AnimeForm anime={anime} />
            </section>
            <section className="panel-section">
                <h2>Hapus anime</h2>
                <p>Untuk menyembunyikannya sementara, cukup jadikan draf.</p>
                <ConfirmDialog
                    action="Hapus anime"
                    title={`Hapus ${name}?`}
                    text="Isinya hilang selamanya."
                >
                    <Form {...destroy.form(anime.id)}>
                        {({ processing }) => (
                            <button
                                className="panel-button is-bahaya"
                                disabled={processing}
                            >
                                Hapus selamanya
                            </button>
                        )}
                    </Form>
                </ConfirmDialog>
            </section>
        </>
    );
}
