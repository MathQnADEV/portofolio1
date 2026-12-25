import { Form, Head } from '@inertiajs/react';
import { ExperienceForm } from '@/components/experience-form';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { PageHeader } from '@/components/panel/page-header';
import { PublicationButton } from '@/components/panel/publication-button';
import { StatusBadge } from '@/components/panel/status-badge';
import { destroy, index, publish, unpublish } from '@/routes/experiences';
import type { ExperienceDetails } from '@/types';

export default function ExperienceEdit({
    experience,
}: {
    experience: ExperienceDetails;
}) {
    const name = experience.place;

    return (
        <>
            <Head title={name} />
            <PageHeader
                title={name}
                back={{ text: 'Semua pengalaman', href: index.url() }}
                status={<StatusBadge published={experience.isPublished} />}
            >
                <PublicationButton
                    published={experience.isPublished}
                    publish={publish.form(experience.id)}
                    unpublish={unpublish.form(experience.id)}
                />
            </PageHeader>
            <section className="panel-section is-putih">
                <ExperienceForm experience={experience} />
            </section>
            <section className="panel-section">
                <h2>Hapus pengalaman</h2>
                <p>Untuk menyembunyikannya sementara, cukup jadikan draf.</p>
                <ConfirmDialog
                    action="Hapus pengalaman"
                    title={`Hapus ${name}?`}
                    text="Isinya hilang selamanya."
                >
                    <Form {...destroy.form(experience.id)}>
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
