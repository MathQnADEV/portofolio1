import { Head, Link } from '@inertiajs/react';
import { MoveButtons } from '@/components/panel/move-buttons';
import { PageHeader } from '@/components/panel/page-header';
import { Row } from '@/components/panel/row';
import { StatusBadge } from '@/components/panel/status-badge';
import { saveOrder } from '@/lib/save-order';
import { create, edit, reorder } from '@/routes/achievements';
import type { AchievementListItem } from '@/types';

export default function AchievementIndex({
    achievements,
}: {
    achievements: AchievementListItem[];
}) {
    return (
        <>
            <Head title="Prestasi" />
            <PageHeader
                title="Prestasi"
                count={{
                    value: achievements.filter(({ isPublished }) => isPublished)
                        .length,
                    text: `terbit dari ${achievements.length} prestasi`,
                }}
            >
                <Link href={create()} className="panel-button is-utama">
                    Tambah prestasi
                </Link>
            </PageHeader>
            <section className="panel-section is-putih">
                {achievements.length === 0 ? (
                    <p className="panel-empty">
                        Belum ada prestasi. Catat hasil lombamu yang pertama.
                    </p>
                ) : (
                    <ul className="panel-rows">
                        {achievements.map((achievement, index) => (
                            <Row
                                key={achievement.id}
                                label="Tahun"
                                value={String(achievement.year)}
                                title={achievement.name}
                                text={`${achievement.result} · ${achievement.organizer}`}
                                href={edit.url(achievement.id)}
                            >
                                {!achievement.hasProof && (
                                    <span className="panel-badge is-bahaya">
                                        Belum ada bukti
                                    </span>
                                )}
                                <StatusBadge
                                    published={achievement.isPublished}
                                />
                                <MoveButtons
                                    name={achievement.name}
                                    index={index}
                                    count={achievements.length}
                                    onMove={(to) =>
                                        saveOrder({
                                            prop: 'achievements',
                                            items: achievements,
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
