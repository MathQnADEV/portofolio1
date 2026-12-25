import { Form, Head } from '@inertiajs/react';
import { AchievementForm } from '@/components/achievement-form';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { ImageSlot } from '@/components/panel/image-slot';
import { PageHeader } from '@/components/panel/page-header';
import { PublicationButton } from '@/components/panel/publication-button';
import { StatusBadge } from '@/components/panel/status-badge';
import { destroy, index, publish, unpublish } from '@/routes/achievements';
import {
    destroy as destroyImage,
    update as updateImage,
} from '@/routes/achievements/image';
import type { AchievementDetails, ProofOption, StoredImage } from '@/types';

type Props = {
    achievement: AchievementDetails;
    image: StoredImage | null;
    certificates: ProofOption[];
};

export default function AchievementEdit({
    achievement,
    image,
    certificates,
}: Props) {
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
                <h2>Gambar</h2>
                <p>
                    Tampil di kartunya. Bila kosong, dipakai gambar Sertifikat
                    yang menjadi buktinya.
                </p>
                <ImageSlot
                    name="gambar"
                    hint="JPG, PNG, atau WebP, paling besar 15 MB."
                    accept="image/jpeg,image/png,image/webp"
                    image={image}
                    uploadUrl={updateImage.url(achievement.id)}
                    remove={destroyImage.form(achievement.id)}
                />
            </section>
            <section className="panel-section is-putih">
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
