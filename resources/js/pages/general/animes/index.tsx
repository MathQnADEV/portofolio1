import { Head, Link } from '@inertiajs/react';
import { MoveButtons } from '@/components/panel/move-buttons';
import { Row } from '@/components/panel/row';
import { StatusBadge } from '@/components/panel/status-badge';
import { saveOrder } from '@/lib/save-order';
import { create, edit, reorder } from '@/routes/general/animes';
import type { AnimeListItem } from '@/types';

export default function AnimeIndex({ animes }: { animes: AnimeListItem[] }) {
    return (
        <>
            <Head title="Anime favorit" />
            <section className="panel-section is-putih">
                <div className="panel-actions is-atas">
                    <Link href={create()} className="panel-button is-utama">
                        Tambah anime
                    </Link>
                </div>
                {animes.length === 0 ? (
                    <p className="panel-empty">
                        Belum ada anime. Mulai dari yang paling sering kamu
                        rekomendasikan.
                    </p>
                ) : (
                    <ul className="panel-rows">
                        {animes.map((anime, index) => (
                            <Row
                                key={anime.id}
                                label="Urutan"
                                value={String(index + 1)}
                                title={anime.title}
                                text={anime.site}
                                href={edit.url(anime.id)}
                            >
                                <StatusBadge published={anime.isPublished} />
                                <MoveButtons
                                    name={anime.title}
                                    index={index}
                                    count={animes.length}
                                    onMove={(to) =>
                                        saveOrder({
                                            prop: 'animes',
                                            items: animes,
                                            from: index,
                                            to,
                                            url: reorder.url(),
                                        })
                                    }
                                />
                            </Row>
                        ))}
                    </ul>
                )}
            </section>
        </>
    );
}
