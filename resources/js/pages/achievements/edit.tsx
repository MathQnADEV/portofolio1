import { Form, Head } from '@inertiajs/react';
import { AchievementForm } from '@/components/achievement-form';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { PageHeader } from '@/components/panel/page-header';
import { PublicationButton } from '@/components/panel/publication-button';
import { StatusBadge } from '@/components/panel/status-badge';
import { destroy, index, publish, unpublish } from '@/routes/achievements';
import type { AchievementDetails, ProofOption } from '@/types';

type Props = { achievement: AchievementDetails; certificates: ProofOption[] };

export default function AchievementEdit({ achievement, certificates }: Props) {
    const name = achievement.name.id;

    return (
        <>
            <Head title={name} />
            <PageHeader
                title={name}
                back={{ text: 'Semua prestasi', href: index.url() }}
                status={<StatusBadge published={achievement.isPublished} />}
            >
                <PublicationButton
                    published={achievement.isPublished}
                    publish={publish.form(achievement.id)}
                    unpublish={unpublish.form(achievement.id)}
                />
            </PageHeader>
            <section className="panel-section is-putih">
                <AchievementForm
                    achievement={achievement}
                    certificates={certificates}
                />
            </section>
            <section className="panel-section">
                <h2>Hapus prestasi</h2>
                <p>Untuk menyembunyikannya sementara, cukup jadikan draf.</p>
                <ConfirmDialog
                    action="Hapus prestasi"
                    title={`Hapus ${name}?`}
                    text="Prestasi ini hilang selamanya. Sertifikat buktinya tetap ada."
                >
                    <Form {...destroy.form(achievement.id)}>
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
